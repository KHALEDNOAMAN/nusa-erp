<?php

namespace App\Domains\Purchase\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Purchase\Models\PurchaseReturn;
use App\Domains\Purchase\Models\PurchaseReturnItem;
use App\Domains\Purchase\Models\PurchaseOrder;
use App\Domains\Purchase\Models\Supplier;
use App\Domains\Inventory\Models\Product;
use App\Domains\Inventory\Models\ProductStock;
use App\Domains\Inventory\Models\StockMovement;
use App\Domains\Finance\Models\Transaction;
use App\Domains\Finance\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class PurchaseReturnController extends Controller
{
    public function index()
    {
        $tenantId = app('currentTenantId');

        $returns = PurchaseReturn::where('tenant_id', $tenantId)
            ->with(['supplier', 'purchaseOrder', 'creator'])
            ->latest()
            ->get();

        $suppliers = Supplier::where('tenant_id', $tenantId)->orderBy('name')->get();
        $orders = PurchaseOrder::where('tenant_id', $tenantId)
            ->with('items.product')
            ->latest()
            ->get();

        $totalReturns = $returns->count();
        $totalReturnAmount = $returns->sum('total_return');

        return view('purchase.returns.index', compact(
            'returns', 'suppliers', 'orders', 'totalReturns', 'totalReturnAmount'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'return_date' => 'required|date',
            'reason' => 'required|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $tenantId = app('currentTenantId');
                $purchaseOrder = PurchaseOrder::findOrFail($request->purchase_order_id);

                $returnNumber = 'PR-' . date('Ymd') . '-' . str_pad(
                    PurchaseReturn::where('tenant_id', $tenantId)->count() + 1, 4, '0', STR_PAD_LEFT
                );

                $totalReturn = 0;
                foreach ($request->items as $item) {
                    $totalReturn += (float) $item['quantity'] * (float) $item['unit_price'];
                }

                $return = PurchaseReturn::create([
                    'tenant_id' => $tenantId,
                    'purchase_order_id' => $purchaseOrder->id,
                    'supplier_id' => $purchaseOrder->supplier_id,
                    'return_number' => $returnNumber,
                    'return_date' => $request->return_date,
                    'status' => 'completed',
                    'total_return' => $totalReturn,
                    'reason' => $request->reason,
                    'created_by' => Auth::id(),
                ]);

                $warehouse = \App\Domains\Inventory\Models\Warehouse::where('is_default', true)->first();
                foreach ($request->items as $item) {
                    $subtotal = (float) $item['quantity'] * (float) $item['unit_price'];
                    PurchaseReturnItem::create([
                        'purchase_return_id' => $return->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $subtotal,
                    ]);

                    // Deduct stock (items returned to supplier)
                    if ($warehouse) {
                        $stock = ProductStock::where('product_id', $item['product_id'])->where('warehouse_id', $warehouse->id)->first();
                        if ($stock) {
                            $stock->quantity = max(0, $stock->quantity - (float) $item['quantity']);
                            $stock->save();
                        }

                        StockMovement::create([
                            'tenant_id' => $tenantId,
                            'product_id' => $item['product_id'],
                            'warehouse_id' => $warehouse->id,
                            'type' => 'out',
                            'quantity' => $item['quantity'],
                            'reference_type' => PurchaseReturn::class,
                            'reference_id' => $return->id,
                            'notes' => "Retur pembelian ke supplier #{$returnNumber}",
                            'created_by' => Auth::id(),
                        ]);
                    }
                }

                // Record financial income (refund from supplier)
                $account = Account::where('tenant_id', $tenantId)->where('is_active', true)->first();
                if ($account) {
                    Transaction::create([
                        'tenant_id' => $tenantId,
                        'account_id' => $account->id,
                        'type' => 'income',
                        'amount' => $totalReturn,
                        'description' => "Refund Retur Pembelian dari Supplier #{$returnNumber}",
                        'reference_type' => PurchaseReturn::class,
                        'reference_id' => $return->id,
                        'transaction_date' => $request->return_date,
                        'created_by' => Auth::id(),
                    ]);
                    $account->balance += $totalReturn;
                    $account->save();
                }
            });

            if ($request->ajax()) {
                $tenantId = app('currentTenantId');
                $freshReturns = PurchaseReturn::where('tenant_id', $tenantId)->with(['supplier', 'purchaseOrder', 'creator'])->latest()->get();
                return response()->json([
                    'success' => true,
                    'message' => 'Retur pembelian berhasil diproses.',
                    'returns' => $freshReturns
                ]);
            }

            return redirect()->back()->with('success', 'Retur pembelian berhasil diproses.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, $tenant, PurchaseReturn $return)
    {
        $tenantId = app('currentTenantId');
        if ($return->tenant_id !== $tenantId) abort(403);
        $return->delete();

        if ($request->ajax()) {
            $freshReturns = PurchaseReturn::where('tenant_id', $tenantId)->with(['supplier', 'purchaseOrder', 'creator'])->latest()->get();
            return response()->json(['success' => true, 'message' => 'Retur dihapus.', 'returns' => $freshReturns]);
        }
        return redirect()->back()->with('success', 'Retur berhasil dihapus.');
    }
}
