<?php

namespace App\Domains\Reports\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Sales\Models\SaleOrder;
use App\Domains\Sales\Models\SaleOrderItem;
use App\Domains\Purchase\Models\PurchaseOrder;
use App\Domains\Inventory\Models\Product;
use App\Domains\Inventory\Models\StockMovement;
use App\Domains\Finance\Models\Transaction;
use App\Domains\Finance\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Laporan Penjualan (Sales Report).
     */
    public function sales(Request $request)
    {
        $tenantId = app('currentTenantId');
        
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : Carbon::now()->endOfMonth();

        $orders = SaleOrder::where('tenant_id', $tenantId)
            ->whereBetween('order_date', [$startDate, $endDate])
            ->with(['customer', 'user'])
            ->latest()
            ->get();

        $totalRevenue = $orders->sum('total');
        $totalTransactions = $orders->count();
        $averageOrderValue = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        // Best selling items in this period
        $bestSellers = SaleOrderItem::whereHas('order', function ($query) use ($tenantId, $startDate, $endDate) {
                $query->where('tenant_id', $tenantId)->whereBetween('order_date', [$startDate, $endDate]);
            })
            ->with('product')
            ->selectRaw('product_id, SUM(quantity) as total_qty, SUM(subtotal) as total_subtotal')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        return view('reports.sales', compact(
            'orders', 'totalRevenue', 'totalTransactions', 'averageOrderValue', 'bestSellers', 'startDate', 'endDate'
        ));
    }

    /**
     * Laporan Pembelian (Purchase Report).
     */
    public function purchase(Request $request)
    {
        $tenantId = app('currentTenantId');
        
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : Carbon::now()->endOfMonth();

        $orders = PurchaseOrder::where('tenant_id', $tenantId)
            ->whereBetween('order_date', [$startDate, $endDate])
            ->with(['supplier', 'user'])
            ->latest()
            ->get();

        $totalExpense = $orders->sum('total');
        $totalPO = $orders->count();

        return view('reports.purchase', compact(
            'orders', 'totalExpense', 'totalPO', 'startDate', 'endDate'
        ));
    }

    /**
     * Laporan Inventori (Inventory Report).
     */
    public function inventory()
    {
        $tenantId = app('currentTenantId');

        $products = Product::where('tenant_id', $tenantId)
            ->with(['category', 'unit', 'stocks'])
            ->get();

        $totalProducts = $products->count();
        $totalStockValue = $products->reduce(function ($carry, $product) {
            return $carry + ($product->total_stock * $product->cost_price);
        }, 0);
        
        $lowStockCount = $products->filter(function ($product) {
            return $product->total_stock <= $product->min_stock;
        })->count();

        // Recent stock movements
        $movements = StockMovement::where('tenant_id', $tenantId)
            ->with(['product', 'warehouse', 'creator'])
            ->latest()
            ->take(30)
            ->get();

        return view('reports.inventory', compact(
            'products', 'totalProducts', 'totalStockValue', 'lowStockCount', 'movements'
        ));
    }

    /**
     * Laporan Keuangan (Finance Report).
     */
    public function finance(Request $request)
    {
        $tenantId = app('currentTenantId');

        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : Carbon::now()->endOfMonth();

        $transactions = Transaction::where('tenant_id', $tenantId)
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->with(['account', 'category'])
            ->latest()
            ->get();

        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');
        $netCashFlow = $totalIncome - $totalExpense;

        $accounts = Account::where('tenant_id', $tenantId)->get();

        return view('reports.finance', compact(
            'transactions', 'totalIncome', 'totalExpense', 'netCashFlow', 'accounts', 'startDate', 'endDate'
        ));
    }

    /**
     * Export laporan ke format CSV.
     */
    public function export(Request $request, $tenant, $type): StreamedResponse
    {
        $tenantId = app('currentTenantId');
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : Carbon::now()->startOfMonth();
        $endDate   = $request->input('end_date')   ? Carbon::parse($request->input('end_date'))->endOfDay()   : Carbon::now()->endOfMonth();

        $filename = "laporan_{$type}_" . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($type, $tenantId, $startDate, $endDate) {
            $handle = fopen('php://output', 'w');
            // BOM for Excel UTF-8 compatibility
            fputs($handle, "\xEF\xBB\xBF");

            if ($type === 'sales') {
                fputcsv($handle, ['No Invoice', 'Tanggal', 'Pelanggan', 'Status Bayar', 'Subtotal', 'Diskon', 'Pajak', 'Total']);
                SaleOrder::where('tenant_id', $tenantId)
                    ->whereBetween('order_date', [$startDate, $endDate])
                    ->with('customer')
                    ->orderBy('order_date')
                    ->chunk(200, function ($orders) use ($handle) {
                        foreach ($orders as $o) {
                            fputcsv($handle, [
                                $o->order_number,
                                $o->order_date->format('d/m/Y'),
                                $o->customer?->name ?? 'Walk-in',
                                $o->payment_status,
                                (float) $o->subtotal,
                                (float) $o->discount_amount,
                                (float) $o->tax_amount,
                                (float) $o->total,
                            ]);
                        }
                    });
            } elseif ($type === 'purchase') {
                fputcsv($handle, ['No PO', 'Tanggal', 'Supplier', 'Status', 'Subtotal', 'Pajak', 'Total']);
                PurchaseOrder::where('tenant_id', $tenantId)
                    ->whereBetween('order_date', [$startDate, $endDate])
                    ->with('supplier')
                    ->orderBy('order_date')
                    ->chunk(200, function ($orders) use ($handle) {
                        foreach ($orders as $o) {
                            fputcsv($handle, [
                                $o->order_number,
                                $o->order_date->format('d/m/Y'),
                                $o->supplier?->name ?? '-',
                                $o->status,
                                (float) $o->subtotal,
                                (float) $o->tax_amount,
                                (float) $o->total,
                            ]);
                        }
                    });
            } elseif ($type === 'finance') {
                fputcsv($handle, ['Tanggal', 'Tipe', 'Akun', 'Deskripsi', 'Jumlah']);
                Transaction::where('tenant_id', $tenantId)
                    ->whereBetween('transaction_date', [$startDate, $endDate])
                    ->with('account')
                    ->orderBy('transaction_date')
                    ->chunk(200, function ($transactions) use ($handle) {
                        foreach ($transactions as $t) {
                            fputcsv($handle, [
                                $t->transaction_date->format('d/m/Y'),
                                $t->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                                $t->account?->name ?? '-',
                                $t->description,
                                (float) $t->amount,
                            ]);
                        }
                    });
            } elseif ($type === 'inventory') {
                fputcsv($handle, ['Nama Produk', 'SKU', 'Kategori', 'Stok Total', 'Stok Min', 'Harga Beli', 'Harga Jual', 'Nilai Stok']);
                Product::where('tenant_id', $tenantId)
                    ->with(['category', 'unit', 'stocks'])
                    ->orderBy('name')
                    ->chunk(200, function ($products) use ($handle) {
                        foreach ($products as $p) {
                            fputcsv($handle, [
                                $p->name,
                                $p->sku ?? '-',
                                $p->category?->name ?? '-',
                                $p->total_stock,
                                $p->min_stock,
                                (float) $p->cost_price,
                                (float) $p->selling_price,
                                $p->total_stock * (float) $p->cost_price,
                            ]);
                        }
                    });
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
