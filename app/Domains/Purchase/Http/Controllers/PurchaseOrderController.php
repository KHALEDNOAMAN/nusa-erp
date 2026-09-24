<?php

namespace App\Domains\Purchase\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Purchase\Models\PurchaseOrder;
use App\Domains\Purchase\Models\PurchaseOrderItem;
use App\Domains\Purchase\Models\Supplier;
use App\Domains\Inventory\Models\Product;
use App\Domains\Inventory\Models\ProductStock;
use App\Domains\Inventory\Models\StockMovement;
use App\Domains\Inventory\Models\Warehouse;
use App\Domains\Finance\Models\Account;
use App\Domains\Finance\Models\Transaction as FinanceTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class PurchaseOrderController extends Controller
{
    /**
     * Tampilkan riwayat order pembelian.
     */
    public function index()
    {
        $orders = PurchaseOrder::with(['supplier', 'user'])
            ->latest()
            ->get();

        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::with('stocks')->where('is_active', true)->orderBy('name')->get();

        // Ringkasan statistika
        $totalExpenses = $orders->sum('total');
        $totalCount = $orders->count();
        $completedCount = $orders->where('status', 'received')->count();

        return view('purchase.orders.index', compact('orders', 'suppliers', 'products', 'totalExpenses', 'totalCount', 'completedCount'));
    }

    /**
     * Buat order pembelian baru & tambahkan stok otomatis.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $tenantId = app('currentTenantId');

                // 1. Dapatkan Gudang Default
                $warehouse = Warehouse::where('is_default', true)->first();
                if (!$warehouse) {
                    throw new Exception('Gudang default tidak ditemukan.');
                }

                // 2. Dapatkan Akun Keuangan Kas Utama
                $account = Account::where('is_active', true)->where('type', 'cash')->first();
                if (!$account) {
                    throw new Exception('Akun kas utama default tidak ditemukan.');
                }

                // 3. Generasikan Nomor PO (PO-YYYYMMDD-XXXX)
                $datePrefix = 'PO-' . now()->format('Ymd') . '-';
                $latestOrder = PurchaseOrder::where('order_number', 'LIKE', $datePrefix . '%')
                    ->orderBy('id', 'desc')
                    ->first();
                
                $nextNumber = 1;
                if ($latestOrder) {
                    $lastNumber = (int) str_replace($datePrefix, '', $latestOrder->order_number);
                    $nextNumber = $lastNumber + 1;
                }
                $orderNumber = $datePrefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

                // 4. Hitung Total Biaya
                $qty = (float) $request->quantity;
                $price = (float) $request->unit_price;
                $totalAmount = $qty * $price;

                // 5. Buat Record PurchaseOrder
                $po = PurchaseOrder::create([
                    'tenant_id' => $tenantId,
                    'supplier_id' => $request->supplier_id,
                    'warehouse_id' => $warehouse->id,
                    'user_id' => Auth::id(),
                    'order_number' => $orderNumber,
                    'order_date' => now(),
                    'status' => 'received', // Langsung selesai untuk mempermudah restock cepat
                    'payment_status' => 'paid', // Langsung lunas dibayar
                    'subtotal' => $totalAmount,
                    'tax_amount' => 0.00,
                    'total' => $totalAmount,
                ]);

                // 6. Buat Record PurchaseOrderItem
                PurchaseOrderItem::create([
                    'purchase_order_id' => $po->id,
                    'product_id' => $request->product_id,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'subtotal' => $totalAmount,
                ]);

                // 7. Update Stok di Tabel persediaan
                $stock = ProductStock::where('product_id', $request->product_id)
                    ->where('warehouse_id', $warehouse->id)
                    ->first();

                if (!$stock) {
                    $stock = ProductStock::create([
                        'tenant_id' => $tenantId,
                        'product_id' => $request->product_id,
                        'warehouse_id' => $warehouse->id,
                        'quantity' => 0.00,
                    ]);
                }
                $stock->quantity += $qty;
                $stock->save();

                // 8. Catat Mutasi Kartu Stok (StockMovement)
                StockMovement::create([
                    'tenant_id' => $tenantId,
                    'product_id' => $request->product_id,
                    'warehouse_id' => $warehouse->id,
                    'type' => 'in',
                    'quantity' => $qty,
                    'reference_type' => PurchaseOrder::class,
                    'reference_id' => $po->id,
                    'notes' => "Restock Beli dari Supplier PO #{$orderNumber}",
                    'created_by' => Auth::id(),
                ]);

                // 9. Catat Transaksi Pengeluaran Keuangan (FinanceTransaction)
                FinanceTransaction::create([
                    'tenant_id' => $tenantId,
                    'account_id' => $account->id,
                    'category_id' => null,
                    'type' => 'expense',
                    'amount' => $totalAmount,
                    'description' => "Pengadaan Stok barang Supplier PO #{$orderNumber}",
                    'reference_type' => PurchaseOrder::class,
                    'reference_id' => $po->id,
                    'transaction_date' => now(),
                    'created_by' => Auth::id(),
                ]);

                // Potong Saldo Akun Kas
                $account->balance -= $totalAmount;
                $account->save();
            });

            if ($request->ajax()) {
                $po->load(['supplier', 'user']);
                return response()->json(['success' => true, 'message' => 'Order pembelian berhasil diproses dan stok ditambahkan.', 'data' => $po]);
            }
            return redirect()->back()->with('success', 'Order pembelian berhasil diproses dan stok telah ditambahkan.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal memproses pembelian: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan detail dokumen Purchase Order.
     */
    public function show($tenant, PurchaseOrder $order)
    {
        // Pastikan PO milik tenant ini
        $tenantId = app('currentTenantId');
        if ($order->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        $order->load(['items.product', 'supplier', 'user', 'warehouse']);

        return view('purchase.orders.show', compact('order'));
    }

    /**
     * Batalkan/Hapus order pembelian (Soft Delete).
     */
    public function destroy(Request $request, $tenant, PurchaseOrder $order)
    {
        $tenantId = app('currentTenantId');
        if ($order->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        try {
            DB::transaction(function () use ($order) {
                $trx = \App\Domains\Finance\Models\Transaction::where('reference_type', PurchaseOrder::class)
                    ->where('reference_id', $order->id)
                    ->first();
                if ($trx) {
                    $account = \App\Domains\Finance\Models\Account::find($trx->account_id);
                    if ($account) {
                        $account->balance += (float) $trx->amount;
                        $account->save();
                    }
                    $trx->delete();
                }
                $order->delete();
            });

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Order pembelian berhasil dihapus. Saldo keuangan telah disesuaikan.']);
            }
            return redirect()->back()->with('success', 'Order pembelian berhasil dihapus. Saldo keuangan telah disesuaikan.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal menghapus order: ' . $e->getMessage());
        }
    }
}
