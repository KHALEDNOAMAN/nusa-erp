<?php

namespace App\Domains\Tenant\Http\Controllers;

use App\Core\Abstracts\BaseController;
use Illuminate\View\View;
use App\Domains\Sales\Models\SaleOrder;
use App\Domains\Sales\Models\SaleOrderItem;
use App\Domains\Purchase\Models\PurchaseOrder;
use App\Domains\Sales\Models\Customer;
use App\Domains\Purchase\Models\Supplier;
use App\Domains\Inventory\Models\Product;
use App\Domains\Inventory\Models\StockMovement;
use App\Domains\Finance\Models\Transaction;
use Illuminate\Support\Carbon;

class DashboardController extends BaseController
{
    /**
     * Display the tenant dashboard dynamically.
     */
    public function index(string $tenantSlug): View
    {
        $tenant = app('currentTenant');
        $tenantId = app('currentTenantId');

        // 1. Calculate stats dynamically
        // Sales
        $totalSalesVal = (float) SaleOrder::where('tenant_id', $tenantId)->sum('total');
        $currentMonthSales = (float) SaleOrder::where('tenant_id', $tenantId)
            ->whereMonth('order_date', Carbon::now()->month)
            ->whereYear('order_date', Carbon::now()->year)
            ->sum('total');
        $lastMonthSales = (float) SaleOrder::where('tenant_id', $tenantId)
            ->whereMonth('order_date', Carbon::now()->subMonth()->month)
            ->whereYear('order_date', Carbon::now()->subMonth()->year)
            ->sum('total');
        $salesChange = 0.0;
        if ($lastMonthSales > 0) {
            $salesChange = round((($currentMonthSales - $lastMonthSales) / $lastMonthSales) * 100, 1);
        } elseif ($currentMonthSales > 0) {
            $salesChange = 100.0;
        }

        // Purchases
        $totalPurchasesVal = (float) PurchaseOrder::where('tenant_id', $tenantId)->sum('total');
        $currentMonthPurchases = (float) PurchaseOrder::where('tenant_id', $tenantId)
            ->whereMonth('order_date', Carbon::now()->month)
            ->whereYear('order_date', Carbon::now()->year)
            ->sum('total');
        $lastMonthPurchases = (float) PurchaseOrder::where('tenant_id', $tenantId)
            ->whereMonth('order_date', Carbon::now()->subMonth()->month)
            ->whereYear('order_date', Carbon::now()->subMonth()->year)
            ->sum('total');
        $purchasesChange = 0.0;
        if ($lastMonthPurchases > 0) {
            $purchasesChange = round((($currentMonthPurchases - $lastMonthPurchases) / $lastMonthPurchases) * 100, 1);
        } elseif ($currentMonthPurchases > 0) {
            $purchasesChange = 100.0;
        }

        // Profit
        $totalProfitVal = $totalSalesVal - $totalPurchasesVal;
        $currentMonthProfit = $currentMonthSales - $currentMonthPurchases;
        $lastMonthProfit = $lastMonthSales - $lastMonthPurchases;
        $profitChange = 0.0;
        if ($lastMonthProfit > 0) {
            $profitChange = round((($currentMonthProfit - $lastMonthProfit) / $lastMonthProfit) * 100, 1);
        } elseif ($currentMonthProfit > 0) {
            $profitChange = 100.0;
        }

        // Sales today
        $salesTodayVal = (float) SaleOrder::where('tenant_id', $tenantId)
            ->whereDate('order_date', Carbon::today())
            ->sum('total');
        $salesTodayCount = SaleOrder::where('tenant_id', $tenantId)
            ->whereDate('order_date', Carbon::today())
            ->count();

        $stats = [
            'total_sales' => [
                'value' => $totalSalesVal,
                'formatted' => format_currency($totalSalesVal),
                'change' => $salesChange,
            ],
            'total_purchases' => [
                'value' => $totalPurchasesVal,
                'formatted' => format_currency($totalPurchasesVal),
                'change' => $purchasesChange,
            ],
            'profit' => [
                'value' => $totalProfitVal,
                'formatted' => format_currency($totalProfitVal),
                'change' => $profitChange,
            ],
            'sales_today' => [
                'value' => $salesTodayVal,
                'formatted' => format_currency($salesTodayVal),
                'count' => $salesTodayCount,
            ],
            'customers_count' => Customer::where('tenant_id', $tenantId)->count(),
            'suppliers_count' => Supplier::where('tenant_id', $tenantId)->count(),
        ];

        // 2. Chart Data (Last 6 Months)
        $labels = [];
        $salesChart = [];
        $purchasesChart = [];
        $profitChart = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $labels[] = $date->translatedFormat('M');
            
            $mSales = (float) SaleOrder::where('tenant_id', $tenantId)
                ->whereMonth('order_date', $date->month)
                ->whereYear('order_date', $date->year)
                ->sum('total');
            $mPurchases = (float) PurchaseOrder::where('tenant_id', $tenantId)
                ->whereMonth('order_date', $date->month)
                ->whereYear('order_date', $date->year)
                ->sum('total');

            $salesChart[] = $mSales;
            $purchasesChart[] = $mPurchases;
            $profitChart[] = $mSales - $mPurchases;
        }

        $chartData = [
            'labels' => $labels,
            'sales' => $salesChart,
            'purchases' => $purchasesChart,
            'profit' => $profitChart,
        ];

        // 3. Dynamic Low Stock Products
        $lowStockProducts = Product::where('tenant_id', $tenantId)
            ->where('is_active', true)
            ->with(['unit', 'stocks'])
            ->get()
            ->filter(function ($product) {
                return $product->total_stock <= $product->min_stock;
            })
            ->take(5)
            ->map(function ($product) {
                return [
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'stock' => $product->total_stock,
                    'min_stock' => $product->min_stock,
                    'unit' => $product->unit ? $product->unit->name : 'pcs',
                ];
            })
            ->values()
            ->toArray();

        // 4. Dynamic Best Sellers
        $bestSellers = SaleOrderItem::whereHas('order', function ($query) use ($tenantId) {
                $query->where('tenant_id', $tenantId);
            })
            ->with('product')
            ->selectRaw('product_id, SUM(quantity) as total_sold, SUM(subtotal) as total_revenue')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->product ? $item->product->name : 'Produk Terhapus',
                    'sold' => (float) $item->total_sold,
                    'revenue' => format_currency((float) $item->total_revenue),
                ];
            })
            ->toArray();

        // 5. Dynamic Recent Activities
        $activities = [];

        // Recent SaleOrders
        $recentSales = SaleOrder::where('tenant_id', $tenantId)
            ->with('user')
            ->latest()
            ->take(5)
            ->get();
        foreach ($recentSales as $sale) {
            $activities[] = [
                'user' => $sale->user ? $sale->user->name : 'Staf Kasir',
                'action' => 'membuat transaksi POS',
                'detail' => "#" . $sale->order_number . " (" . format_currency($sale->total) . ")",
                'time' => $sale->created_at,
                'icon' => 'shopping-cart',
            ];
        }

        // Recent StockMovements
        $recentMovements = StockMovement::where('tenant_id', $tenantId)
            ->with(['product.unit', 'creator'])
            ->latest()
            ->take(5)
            ->get();
        foreach ($recentMovements as $move) {
            $qtyPrefix = $move->type === 'in' ? '+' : '-';
            $activities[] = [
                'user' => $move->creator ? $move->creator->name : 'Sistem',
                'action' => 'menyesuaikan stok',
                'detail' => ($move->product ? $move->product->name : 'Produk') . " ({$qtyPrefix}" . (float)$move->quantity . " " . ($move->product && $move->product->unit ? $move->product->unit->name : 'pcs') . ")",
                'time' => $move->created_at,
                'icon' => 'adjustments',
            ];
        }

        // Recent Finance Transactions
        $recentTrx = Transaction::where('tenant_id', $tenantId)
            ->with(['account', 'creator'])
            ->latest()
            ->take(5)
            ->get();
        foreach ($recentTrx as $trx) {
            $activities[] = [
                'user' => $trx->creator ? $trx->creator->name : 'Sistem',
                'action' => 'mencatat ' . ($trx->type === 'income' ? 'pemasukan' : 'pengeluaran') . ' manual',
                'detail' => $trx->description . " (" . format_currency($trx->amount) . ")",
                'time' => $trx->created_at,
                'icon' => 'cash',
            ];
        }

        // Sort merged actions
        $recentActivities = collect($activities)
            ->sortByDesc('time')
            ->take(5)
            ->map(function ($act) {
                $act['time'] = $act['time']->diffForHumans();
                return $act;
            })
            ->values()
            ->toArray();

        if (empty($recentActivities)) {
            $recentActivities = [
                [
                    'user' => 'Sistem',
                    'action' => 'memulai dashboard',
                    'detail' => 'Selamat datang di NusaERP!',
                    'time' => 'Baru saja',
                    'icon' => 'check-circle',
                ]
            ];
        }

        return view('dashboard', compact(
            'tenant',
            'stats',
            'chartData',
            'lowStockProducts',
            'bestSellers',
            'recentActivities'
        ));
    }
}
