<?php

namespace App\Domains\Inventory\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Inventory\Models\StockOpnameSession;
use App\Domains\Inventory\Models\StockOpnameItem;
use App\Domains\Inventory\Models\Product;
use App\Domains\Inventory\Models\ProductStock;
use App\Domains\Inventory\Models\StockMovement;
use App\Domains\Inventory\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class StockOpnameController extends Controller
{
    public function index()
    {
        $tenantId = app('currentTenantId');

        $sessions = StockOpnameSession::where('tenant_id', $tenantId)
            ->with(['warehouse', 'creator'])
            ->latest()
            ->get();

        $warehouses = Warehouse::where('tenant_id', $tenantId)->where('is_active', true)->get();
        $products = Product::where('tenant_id', $tenantId)->where('is_active', true)->with('stocks')->get();

        return view('inventory.opname.index', compact('sessions', 'warehouses', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'opname_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            $tenantId = app('currentTenantId');

            $sessionNumber = 'OPN-' . date('Ymd') . '-' . str_pad(
                StockOpnameSession::where('tenant_id', $tenantId)->count() + 1, 4, '0', STR_PAD_LEFT
            );

            $session = StockOpnameSession::create([
                'tenant_id' => $tenantId,
                'warehouse_id' => $request->warehouse_id,
                'session_number' => $sessionNumber,
                'opname_date' => $request->opname_date,
                'status' => 'open',
                'notes' => $request->notes,
                'created_by' => Auth::id(),
            ]);

            // Pre-populate all active products with system quantity snapshot
            $products = Product::where('tenant_id', $tenantId)->where('is_active', true)->get();
            foreach ($products as $product) {
                $systemQty = ProductStock::where('product_id', $product->id)
                    ->where('warehouse_id', $request->warehouse_id)
                    ->value('quantity') ?? 0;

                StockOpnameItem::create([
                    'session_id' => $session->id,
                    'product_id' => $product->id,
                    'system_quantity' => $systemQty,
                    'physical_quantity' => null,
                    'difference' => null,
                ]);
            }

            if ($request->ajax()) {
                $freshSessions = StockOpnameSession::where('tenant_id', $tenantId)->with(['warehouse', 'creator'])->latest()->get();
                return response()->json([
                    'success' => true,
                    'message' => "Sesi stock opname {$sessionNumber} berhasil dibuat.",
                    'sessions' => $freshSessions,
                    'redirect' => route('tenant.inventory.opname.show', ['tenant' => request()->route('tenant'), 'opname' => $session->id])
                ]);
            }

            return redirect()->route('tenant.inventory.opname.show', ['tenant' => request()->route('tenant'), 'opname' => $session->id]);
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal membuat sesi opname: ' . $e->getMessage());
        }
    }

    public function show($tenant, StockOpnameSession $opname)
    {
        $tenantId = app('currentTenantId');
        if ($opname->tenant_id !== $tenantId) abort(403);

        $opname->load(['items.product.unit', 'warehouse', 'creator']);

        return view('inventory.opname.show', compact('opname'));
    }

    public function updateItem(Request $request, $tenant, StockOpnameSession $opname, StockOpnameItem $item)
    {
        $tenantId = app('currentTenantId');
        if ($opname->tenant_id !== $tenantId) abort(403);
        if ($opname->status === 'finalized') {
            return response()->json(['success' => false, 'message' => 'Sesi sudah difinalisasi.'], 422);
        }

        $request->validate(['physical_quantity' => 'required|numeric|min:0']);

        $physicalQty = (float) $request->physical_quantity;
        $diff = $physicalQty - (float) $item->system_quantity;

        $item->update([
            'physical_quantity' => $physicalQty,
            'difference' => $diff,
        ]);

        return response()->json([
            'success' => true,
            'item' => $item,
            'difference_formatted' => ($diff >= 0 ? '+' : '') . number_format($diff, 2)
        ]);
    }

    public function finalize(Request $request, $tenant, StockOpnameSession $opname)
    {
        $tenantId = app('currentTenantId');
        if ($opname->tenant_id !== $tenantId) abort(403);
        if ($opname->status === 'finalized') {
            return response()->json(['success' => false, 'message' => 'Sesi sudah difinalisasi.'], 422);
        }

        try {
            DB::transaction(function () use ($opname, $tenantId) {
                $opname->load('items');

                foreach ($opname->items as $item) {
                    if (is_null($item->physical_quantity)) continue;

                    $diff = (float) $item->difference;
                    if ($diff == 0) continue;

                    // Adjust stock to match physical count
                    $stock = ProductStock::firstOrCreate(
                        ['tenant_id' => $tenantId, 'product_id' => $item->product_id, 'warehouse_id' => $opname->warehouse_id],
                        ['quantity' => 0]
                    );
                    $stock->quantity = (float) $item->physical_quantity;
                    $stock->save();

                    // Record stock movement for adjustment
                    StockMovement::create([
                        'tenant_id' => $tenantId,
                        'product_id' => $item->product_id,
                        'warehouse_id' => $opname->warehouse_id,
                        'type' => 'opname',
                        'quantity' => abs($diff),
                        'reference_type' => StockOpnameSession::class,
                        'reference_id' => $opname->id,
                        'notes' => "Stock Opname #{$opname->session_number}. Selisih: " . ($diff >= 0 ? '+' : '') . $diff,
                        'created_by' => Auth::id(),
                    ]);
                }

                $opname->update([
                    'status' => 'finalized',
                    'finalized_by' => Auth::id(),
                    'finalized_at' => now(),
                ]);
            });

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Stock opname berhasil difinalisasi. Stok telah disesuaikan.']);
            }
            return redirect()->back()->with('success', 'Stock opname berhasil difinalisasi.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, $tenant, StockOpnameSession $opname)
    {
        $tenantId = app('currentTenantId');
        if ($opname->tenant_id !== $tenantId) abort(403);
        if ($opname->status === 'finalized') {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Sesi yang sudah difinalisasi tidak dapat dihapus.'], 422);
            }
            return redirect()->back()->with('error', 'Sesi yang sudah difinalisasi tidak dapat dihapus.');
        }

        $opname->delete();

        if ($request->ajax()) {
            $freshSessions = StockOpnameSession::where('tenant_id', $tenantId)->with(['warehouse', 'creator'])->latest()->get();
            return response()->json(['success' => true, 'message' => 'Sesi opname dihapus.', 'sessions' => $freshSessions]);
        }
        return redirect()->back()->with('success', 'Sesi opname dihapus.');
    }
}
