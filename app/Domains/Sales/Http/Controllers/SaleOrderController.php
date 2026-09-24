<?php

namespace App\Domains\Sales\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Sales\Models\SaleOrder;
use App\Domains\Sales\Models\Customer;
use App\Domains\Inventory\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class SaleOrderController extends Controller
{
    /**
     * Tampilkan riwayat transaksi penjualan.
     */
    public function index()
    {
        $orders = SaleOrder::with(['customer', 'user'])
            ->latest()
            ->get();

        $customers = Customer::orderBy('name')->get();
        $products = Product::with('stocks')->where('is_active', true)->orderBy('name')->get();

        // Ringkasan Statistika
        $totalRevenue = $orders->sum('total');
        $totalCount = $orders->count();
        $paidCount = $orders->where('payment_status', 'paid')->count();

        return view('sales.orders.index', compact('orders', 'customers', 'products', 'totalRevenue', 'totalCount', 'paidCount'));
    }

    /**
     * Simpan faktur penjualan manual.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit_price' => 'required|numeric|min:0',
        ]);

        try {
            $order = DB::transaction(function () use ($request) {
                $tenantId = app('currentTenantId');

                // 1. Dapatkan Gudang Default
                $warehouse = \App\Domains\Inventory\Models\Warehouse::where('is_default', true)->first();
                if (!$warehouse) {
                    throw new Exception('Gudang default tidak ditemukan.');
                }

                // 2. Dapatkan Akun Keuangan Kas Utama
                $account = \App\Domains\Finance\Models\Account::where('is_active', true)->where('type', 'cash')->first();
                if (!$account) {
                    throw new Exception('Akun kas utama default tidak ditemukan.');
                }

                // 3. Cek Stok Produk
                $product = Product::find($request->product_id);
                $stock = \App\Domains\Inventory\Models\ProductStock::where('product_id', $product->id)
                    ->where('warehouse_id', $warehouse->id)
                    ->first();
                
                $qty = (float) $request->quantity;
                $availableQty = $stock ? (float) $stock->quantity : 0;
                if ($availableQty < $qty) {
                    throw new Exception("Stok untuk produk '{$product->name}' tidak mencukupi (Tersedia: {$availableQty}).");
                }

                // 4. Generasikan Nomor SO (SO-YYYYMMDD-XXXX)
                $datePrefix = 'SO-' . now()->format('Ymd') . '-';
                $latestOrder = SaleOrder::where('order_number', 'LIKE', $datePrefix . '%')
                    ->orderBy('id', 'desc')
                    ->first();
                
                $nextNumber = 1;
                if ($latestOrder) {
                    $lastNumber = (int) str_replace($datePrefix, '', $latestOrder->order_number);
                    $nextNumber = $lastNumber + 1;
                }
                $orderNumber = $datePrefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

                // 5. Hitung Total Biaya
                $price = (float) $request->unit_price;
                $totalAmount = $qty * $price;

                // 6. Buat Record SaleOrder
                $order = SaleOrder::create([
                    'tenant_id' => $tenantId,
                    'customer_id' => $request->customer_id,
                    'warehouse_id' => $warehouse->id,
                    'user_id' => Auth::id(),
                    'order_number' => $orderNumber,
                    'order_date' => now(),
                    'status' => 'confirmed',
                    'payment_status' => 'paid',
                    'payment_method' => 'cash',
                    'subtotal' => $totalAmount,
                    'discount_amount' => 0.00,
                    'tax_amount' => 0.00,
                    'total' => $totalAmount,
                    'paid_amount' => $totalAmount,
                ]);

                // 7. Buat Item SaleOrder
                \App\Domains\Sales\Models\SaleOrderItem::create([
                    'sale_order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'subtotal' => $totalAmount,
                ]);

                // 8. Kurangi Stok
                $stock->quantity -= $qty;
                $stock->save();

                // 9. Catat Mutasi Stok
                \App\Domains\Inventory\Models\StockMovement::create([
                    'tenant_id' => $tenantId,
                    'product_id' => $product->id,
                    'warehouse_id' => $warehouse->id,
                    'type' => 'out',
                    'quantity' => $qty,
                    'reference_type' => SaleOrder::class,
                    'reference_id' => $order->id,
                    'notes' => "Penjualan Manual #{$orderNumber}",
                    'created_by' => Auth::id(),
                ]);

                // 10. Catat Pemasukan ke Kas
                $account->balance += $totalAmount;
                $account->save();

                \App\Domains\Finance\Models\Transaction::create([
                    'tenant_id' => $tenantId,
                    'account_id' => $account->id,
                    'type' => 'income',
                    'amount' => $totalAmount,
                    'description' => "Penjualan Manual #{$orderNumber}",
                    'reference_type' => SaleOrder::class,
                    'reference_id' => $order->id,
                    'transaction_date' => now(),
                    'created_by' => Auth::id(),
                ]);

                return $order;
            });

            if ($request->ajax()) {
                $freshOrders = SaleOrder::with(['customer', 'user'])->latest()->get();
                return response()->json([
                    'success' => true,
                    'message' => 'Faktur penjualan berhasil disimpan.',
                    'order' => $order,
                    'orders' => $freshOrders
                ]);
            }

            return redirect()->back()->with('success', 'Faktur penjualan berhasil disimpan.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan faktur: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan detail faktur/invoice penjualan.
     */
    public function show($tenant, SaleOrder $order)
    {
        // Pastikan order ini belongs to tenant saat ini
        $tenantId = app('currentTenantId');
        if ($order->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        $order->load(['items.product', 'customer', 'user', 'warehouse']);

        return view('sales.orders.show', compact('order'));
    }

    /**
     * Hapus transaksi penjualan (Soft Delete).
     */
    public function destroy(Request $request, $tenant, SaleOrder $order)
    {
        $tenantId = app('currentTenantId');
        if ($order->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        try {
            DB::transaction(function () use ($order) {
                // Restore Stock quantity
                $warehouse = \App\Domains\Inventory\Models\Warehouse::where('is_default', true)->first();
                if ($warehouse) {
                    foreach ($order->items as $item) {
                        $stock = \App\Domains\Inventory\Models\ProductStock::where('product_id', $item->product_id)
                            ->where('warehouse_id', $warehouse->id)
                            ->first();
                        if ($stock) {
                            $stock->quantity += (float) $item->quantity;
                            $stock->save();
                        }
                    }
                }

                $trx = \App\Domains\Finance\Models\Transaction::where('reference_type', SaleOrder::class)
                    ->where('reference_id', $order->id)
                    ->first();
                if ($trx) {
                    $account = \App\Domains\Finance\Models\Account::find($trx->account_id);
                    if ($account) {
                        $account->balance -= (float) $trx->amount;
                        $account->save();
                    }
                    $trx->delete();
                }
                
                // Clean stock movements
                \App\Domains\Inventory\Models\StockMovement::where('reference_type', SaleOrder::class)
                    ->where('reference_id', $order->id)
                    ->delete();

                $order->delete();
            });

            if ($request->ajax()) {
                $freshOrders = SaleOrder::with(['customer', 'user'])->latest()->get();
                return response()->json([
                    'success' => true, 
                    'message' => 'Transaksi berhasil dihapus. Saldo keuangan dan stok telah disesuaikan.',
                    'orders' => $freshOrders
                ]);
            }
            return redirect()->back()->with('success', 'Transaksi penjualan berhasil dihapus. Saldo keuangan dan stok telah disesuaikan.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan invoice / faktur formal penjualan (untuk cetak PDF).
     */
    public function invoice($tenant, SaleOrder $order)
    {
        $tenantId = app('currentTenantId');
        if ($order->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        $currentTenant = \App\Domains\Tenant\Models\Tenant::find($tenantId);
        $order->load(['items.product.unit', 'customer', 'user', 'warehouse', 'payments']);

        return view('sales.orders.invoice', compact('order', 'currentTenant'));
    }

    /**
     * Catat pembayaran sebagian / pelunasan faktur.
     */
    public function recordPayment(Request $request, $tenant, SaleOrder $order)
    {
        $tenantId = app('currentTenantId');
        if ($order->tenant_id !== $tenantId) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,transfer,qris,credit',
            'payment_date' => 'required|date',
            'account_id' => 'required|exists:accounts,id',
        ]);

        try {
            DB::transaction(function () use ($request, $order, $tenantId) {
                $paymentAmount = (float) $request->amount;
                $outstanding = (float) $order->total - (float) $order->paid_amount;

                if ($paymentAmount > $outstanding) {
                    throw new Exception("Jumlah pembayaran (Rp " . number_format($paymentAmount) . ") melebihi sisa tagihan (Rp " . number_format($outstanding) . ").");
                }

                // 1. Simpan record payment
                \App\Domains\Sales\Models\SalePayment::create([
                    'tenant_id' => $tenantId,
                    'sale_order_id' => $order->id,
                    'account_id' => $request->account_id,
                    'amount' => $paymentAmount,
                    'payment_method' => $request->payment_method,
                    'payment_date' => $request->payment_date,
                    'notes' => $request->notes,
                    'created_by' => Auth::id(),
                ]);

                // 2. Update paid_amount pada order
                $newPaidAmount = (float) $order->paid_amount + $paymentAmount;
                $order->paid_amount = $newPaidAmount;

                // 3. Update payment_status
                if ($newPaidAmount >= (float) $order->total) {
                    $order->payment_status = 'paid';
                } else {
                    $order->payment_status = 'partial';
                }
                $order->save();

                // 4. Tambah saldo ke akun kas
                $account = \App\Domains\Finance\Models\Account::find($request->account_id);
                if ($account) {
                    $account->balance += $paymentAmount;
                    $account->save();
                }

                // 5. Catat transaksi keuangan (kas masuk)
                \App\Domains\Finance\Models\Transaction::create([
                    'tenant_id' => $tenantId,
                    'account_id' => $request->account_id,
                    'type' => 'income',
                    'amount' => $paymentAmount,
                    'description' => "Pembayaran Faktur #{$order->order_number} ({$request->payment_method})",
                    'reference_type' => SaleOrder::class,
                    'reference_id' => $order->id,
                    'transaction_date' => $request->payment_date,
                    'created_by' => Auth::id(),
                ]);
            });

            if ($request->ajax()) {
                $freshOrders = SaleOrder::with(['customer', 'user'])->latest()->get();
                return response()->json([
                    'success' => true,
                    'message' => 'Pembayaran berhasil dicatat.',
                    'orders' => $freshOrders
                ]);
            }

            return redirect()->back()->with('success', 'Pembayaran berhasil dicatat.');
        } catch (Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', 'Gagal mencatat pembayaran: ' . $e->getMessage());
        }
    }
}
