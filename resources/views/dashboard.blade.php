<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <!-- Page Title & Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Ringkasan Analitik</h1>
            <p class="page-subtitle">Pantau kondisi operasional dan performa keuangan bisnis {{ $tenant->name }}</p>
        </div>
        
        <!-- Quick Action Bar -->
        <div class="flex items-center gap-2">
            <a href="{{ route('tenant.inventory.products.index', ['tenant' => $tenant->slug]) }}" class="btn btn-outline btn-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Tambah Produk
            </a>
            <a href="{{ route('tenant.pos.index', ['tenant' => $tenant->slug]) }}" class="btn btn-primary btn-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
                Buka Kasir POS
            </a>
        </div>
    </div>

    <!-- KPI Stats Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Sales Card -->
        <div class="stat-card">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Penjualan</span>
                <span class="p-2 rounded-lg bg-blue-50 text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </span>
            </div>
            <h3 class="text-2xl font-bold text-slate-800">{{ $stats['total_sales']['formatted'] }}</h3>
            <div class="flex items-center gap-1.5 mt-2">
                <span class="text-xs font-bold text-green-600 bg-green-50 px-1.5 py-0.5 rounded">
                    +{{ $stats['total_sales']['change'] }}%
                </span>
                <span class="text-xs text-slate-400">vs bulan lalu</span>
            </div>
        </div>

        <!-- Purchases Card -->
        <div class="stat-card">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Pembelian</span>
                <span class="p-2 rounded-lg bg-slate-100 text-slate-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </span>
            </div>
            <h3 class="text-2xl font-bold text-slate-800">{{ $stats['total_purchases']['formatted'] }}</h3>
            <div class="flex items-center gap-1.5 mt-2">
                <span class="text-xs font-bold text-green-600 bg-green-50 px-1.5 py-0.5 rounded">
                    {{ $stats['total_purchases']['change'] }}%
                </span>
                <span class="text-xs text-slate-400">vs bulan lalu</span>
            </div>
        </div>

        <!-- Profit Card -->
        <div class="stat-card">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Profit Bersih</span>
                <span class="p-2 rounded-lg bg-green-50 text-green-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </span>
            </div>
            <h3 class="text-2xl font-bold text-slate-800">{{ $stats['profit']['formatted'] }}</h3>
            <div class="flex items-center gap-1.5 mt-2">
                <span class="text-xs font-bold text-green-600 bg-green-50 px-1.5 py-0.5 rounded">
                    +{{ $stats['profit']['change'] }}%
                </span>
                <span class="text-xs text-slate-400">vs bulan lalu</span>
            </div>
        </div>

        <!-- Sales Today Card -->
        <div class="stat-card">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Penjualan Hari Ini</span>
                <span class="p-2 rounded-lg bg-amber-50 text-amber-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </span>
            </div>
            <h3 class="text-2xl font-bold text-slate-800">{{ $stats['sales_today']['formatted'] }}</h3>
            <div class="flex items-center gap-1.5 mt-2 font-medium text-xs text-slate-400">
                <span class="text-slate-600 font-bold">{{ $stats['sales_today']['count'] }} Transaksi</span>
                <span>tercatat hari ini</span>
            </div>
        </div>
    </div>

    <!-- Analytics Charts & Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Monthly Financial Chart (2/3 width) -->
        <div class="card lg:col-span-2">
            <div class="card-header">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Tren Finansial</h3>
                    <p class="text-xs text-slate-400">Grafik perbandingan penjualan, pembelian, dan laba bersih</p>
                </div>
            </div>
            <div class="card-body">
                <div class="relative h-[280px]">
                    <canvas id="financialChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Best Sellers (1/3 width) -->
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Produk Terlaris</h3>
                    <p class="text-xs text-slate-400">Produk terlaris berdasarkan kuantitas penjualan</p>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="divide-y divide-slate-100">
                    @foreach($bestSellers as $index => $item)
                        <div class="flex items-center justify-between p-4 hover:bg-slate-50/50 transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded bg-slate-100 flex items-center justify-center text-xs font-bold text-slate-500">
                                    {{ $index + 1 }}
                                </span>
                                <div class="flex flex-col">
                                    <span class="text-sm font-semibold text-slate-800 leading-tight">{{ $item['name'] }}</span>
                                    <span class="text-xs text-slate-400 mt-0.5">{{ $item['sold'] }} pcs terjual</span>
                                </div>
                            </div>
                            <span class="text-sm font-bold text-slate-800">{{ $item['revenue'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock & Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Low Stock Alerts -->
        <div class="card">
            <div class="card-header">
                <div class="flex items-center gap-2">
                    <h3 class="text-base font-bold text-slate-800">Peringatan Stok Kritis</h3>
                    <span class="badge badge-danger">{{ count($lowStockProducts) }} Produk</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-wrapper border-0 rounded-none">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>SKU</th>
                                <th>Stok Saat Ini</th>
                                <th>Min. Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockProducts as $product)
                                <tr>
                                    <td class="font-semibold text-slate-800">{{ $product['name'] }}</td>
                                    <td class="text-slate-400 font-mono text-xs">{{ $product['sku'] }}</td>
                                    <td class="font-bold text-red-600">{{ $product['stock'] }} {{ $product['unit'] }}</td>
                                    <td class="text-slate-500">{{ $product['min_stock'] }} {{ $product['unit'] }}</td>
                                    <td>
                                        <span class="badge badge-danger">Kritis</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="card">
            <div class="card-header">
                <h3 class="text-base font-bold text-slate-800">Aktivitas Terakhir</h3>
            </div>
            <div class="card-body">
                <div class="flow-root">
                    <ul class="-mb-8">
                        @foreach($recentActivities as $activity)
                            <li>
                                <div class="relative pb-8">
                                    @if (!$loop->last)
                                        <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-slate-200" aria-hidden="true"></span>
                                    @endif
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">
                                                @if($activity['icon'] === 'shopping-cart')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                                @elseif($activity['icon'] === 'adjustments')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                                @elseif($activity['icon'] === 'cash')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                @else
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="flex-1 min-w-0 pt-1.5 flex justify-between space-x-4">
                                            <div>
                                                <p class="text-xs text-slate-500">
                                                    <span class="font-semibold text-slate-800">{{ $activity['user'] }}</span>
                                                    {{ $activity['action'] }}
                                                    <span class="font-semibold text-blue-600">{{ $activity['detail'] }}</span>
                                                </p>
                                            </div>
                                            <div class="text-right text-[10px] whitespace-nowrap text-slate-400">
                                                <time>{{ $activity['time'] }}</time>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart JS Script Injection -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('financialChart').getContext('2d');
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($chartData['labels']),
                    datasets: [
                        {
                            label: 'Penjualan',
                            data: @json($chartData['sales']),
                            borderColor: '#2563EB',
                            backgroundColor: 'rgba(37, 99, 235, 0.05)',
                            borderWidth: 2.5,
                            tension: 0.35,
                            fill: true
                        },
                        {
                            label: 'Laba Bersih',
                            data: @json($chartData['profit']),
                            borderColor: '#22C55E',
                            backgroundColor: 'transparent',
                            borderWidth: 2,
                            tension: 0.35,
                            borderDash: [5, 5]
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                boxWidth: 12,
                                font: {
                                    size: 11,
                                    family: 'Inter'
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#F1F5F9'
                            },
                            ticks: {
                                font: {
                                    size: 10
                                },
                                callback: function(value) {
                                    if (value >= 1000000) {
                                        return 'Rp ' + (value / 1000000) + 'jt';
                                    }
                                    return 'Rp ' + value;
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 10
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
