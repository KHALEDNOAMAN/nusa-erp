<?php

namespace App\Domains\Sales\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Sales\Models\SaleReturn;
use App\Domains\Sales\Models\SaleReturnItem;
use App\Domains\Sales\Models\SaleOrder;
use App\Domains\Sales\Models\Customer;
use App\Domains\Inventory\Models\Product;
use App\Domains\Inventory\Models\ProductStock;
use App\Domains\Inventory\Models\StockMovement;
use App\Domains\Finance\Models\Transaction;
use App\Domains\Finance\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class SaleReturnController extends Controller
{
    public function index()
    {
        $tenantId = app('currentTenantId');

        $returns = SaleReturn::where('tenant_id', $tenantId)
            ->with(['customer', 'saleOrder', 'creator'])
            ->latest()
            ->get();

        $customers = Customer::orderBy('name')->get();
        $orders = SaleOrder::where('tenant_id', $tenantId)
            ->with('items.product')
            ->where('payment_status', '!=', 'unpaid')
            ->latest()
            ->get();

        $totalReturns = $returns->count();
        $totalRefundAmount = $returns->sum('total_refund');

        return view('sales.returns.index', compact(
            'returns', 'customers', 'orders', 'totalReturns', 'totalRefundAmount'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sale_order_id' => 'required|exists:sale_orders,id',
            'return_date' => 'required|date',
            'reason' => 'required|string|max:500',
            'refund_method' => 'required|in:cash,credit_note,exchange',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $tenantId = app('currentTenantId');
                $saleOrder = SaleOrder::findOrFail($request->sale_order_id);

                // Generate return number
                $returnNumber = 'RET-' . date('Ymd') . '-' . str_pad(
                    SaleReturn::where('tenant_id', $tenantId)->count() + 1, 4, '0', STR_PAD_LEFT
                );

                // Calculate total refund
                $totalRefund = 0;
                foreach ($request->items as $item) {
                    $totalRefund += (float) $item['quantity'] * (float) $item['unit_price'];
                }

                // Create return header
                $return = SaleReturn::create([
                    'tenant_id' => $tenantId,
                    'sale_order_id' => $saleOrder->id,
                    'customer_id' => $saleOrder->customer_id,
                    'return_number' => $returnNumber,
                    'return_date' => $request->return_date,
                    'status' => 'completed',
                    'refund_method' => $request->refund_method,
                    'total_refund' => $totalRefund,
                    'reason' => $request->reason,
                    'created_by' => Auth::id(),
                ]);

                // Create return items + restock
                $warehouse = \App\Domains\Inventory\Models\Warehouse::where('is_default', true)->first();
                foreach ($request->items as $item) {
                    $subtotal = (float) $item['quantity'] * (float) $item['unit_price'];

                    SaleReturnItem::create([
                        'sale_return_id' => $return->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $subtotal,
                    ]);

                    // Restock the returned product
                    if ($warehouse) {
                        $stock = ProductStock::firstOrCreate(
                            ['tenant_id' => $tenantId, 'product_id' => $item['product_id'], 'warehouse_id' => $warehouse->id],
                            ['quantity' => 0]
                        );
                        $stock->quantity += (float) $item['quantity'];
                        $stock->save();

                        StockMovement::create([
                            'tenant_id' => $tenantId,
                            'product_id' => $item['product_id'],
                            'warehouse_id' => $warehouse->id,
                            'type' => 'in',
                            'quantity' => $item['quantity'],
                            'reference_type' => SaleReturn::class,
                            'reference_id' => $return->id,
                            'notes' => "Retur penjualan #{$returnNumber}",
                            'created_by' => Auth::id(),
                        ]);
                    }
                }

                // If cash refund, deduct from finance account
                if ($request->refund_method === 'cash') {
                    $account = Account::where('tenant_id', $tenantId)->where('is_active', true)->first();
                    if ($account) {
                        Transaction::create([
                            'tenant_id' => $tenantId,
                            'account_id' => $account->id,
                            'type' => 'expense',
                            'amount' => $totalRefund,
                            'description' => "Refund Retur Penjualan #{$returnNumber}",
                            'reference_type' => SaleReturn::class,
                            'reference_id' => $return->id,
                            'transaction_date' => $request->return_date,
                            'created_by' => Auth::id(),
                        ]);
                        $account->balance -= $totalRefund;
                        $account->save();
                    }
                }

                return $return;
            });

            if ($request->ajax()) {
                $tenantId = app('currentTenantId');
                $freshReturns = SaleReturn::where('tenant_id', $tenantId)->with(['customer', 'saleOrder', 'creator'])->latest()->get();
                return response()->json([
                    'success' => true,
                    'message' => 'Retur penjualan berhasil diproses.',
                    'returns' => $freshReturns
                ]);
            }

            return redirect()->back()->with('success', 'Retur penjualan berhasil diproses.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal memproses retur: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, $tenant, SaleReturn $return)
    {
        $tenantId = app('currentTenantId');
        if ($return->tenant_id !== $tenantId) abort(403);

        try {
            $return->delete();
            if ($request->ajax()) {
                $freshReturns = SaleReturn::where('tenant_id', $tenantId)->with(['customer', 'saleOrder', 'creator'])->latest()->get();
                return response()->json(['success' => true, 'message' => 'Retur dihapus.', 'returns' => $freshReturns]);
            }
            return redirect()->back()->with('success', 'Retur berhasil dihapus.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal menghapus retur: ' . $e->getMessage());
        }
    }
}
