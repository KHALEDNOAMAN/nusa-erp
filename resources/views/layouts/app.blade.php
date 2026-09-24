<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' | NusaERP' : 'NusaERP' }}</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen">
    @php
        $lowStockCount = 0;
        if (app('currentTenantId')) {
            $lowStockCount = \App\Domains\Inventory\Models\Product::where('tenant_id', app('currentTenantId'))
                ->where('is_active', true)
                ->get()
                ->filter(function ($product) {
                    return $product->total_stock <= $product->min_stock;
                })
                ->count();
        }
    @endphp

    <!-- Sidebar -->
    <aside class="sidebar">
        <!-- Logo/Brand -->
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo.png') }}" class="w-11 h-11 object-contain" alt="NusaERP Logo">
            <div class="flex flex-col">
                <span class="font-bold text-white leading-none text-sm tracking-wider"><span class="text-[#38abf8]">Nusa</span><span class="text-[#10b981]">ERP</span></span>
                <span class="text-[10px] text-slate-400 font-medium mt-0.5">SaaS Multitenant</span>
            </div>
        </div>

        <!-- Tenant Selector Info -->
        @if(isset($currentTenant))
            <div class="px-5 py-3 border-b border-white/5 bg-slate-950/30 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-100/10 flex items-center justify-center text-blue-400 font-bold text-xs select-none">
                    {{ strtoupper(substr($currentTenant->name, 0, 2)) }}
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-xs font-semibold text-slate-200 truncate leading-tight">{{ $currentTenant->name }}</span>
                    <span class="text-[10px] text-green-400 font-semibold inline-flex items-center gap-1 mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span>
                        Paket Trial
                    </span>
                </div>
            </div>
        @endif

        <!-- Navigation Links -->
        <nav class="sidebar-nav">
            <a href="{{ route('tenant.dashboard', ['tenant' => $currentTenant->slug]) }}" class="sidebar-item {{ request()->routeIs('tenant.dashboard') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span>Dashboard</span>
            </a>

            <div class="sidebar-section-label">Modul Bisnis</div>

            <a href="{{ route('tenant.pos.index', ['tenant' => $currentTenant->slug]) }}" 
               class="sidebar-item {{ request()->routeIs('tenant.pos.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
                <span>Kasir POS (Premium)</span>
            </a>

            <a href="{{ route('tenant.inventory.products.index', ['tenant' => $currentTenant->slug]) }}" 
               class="sidebar-item {{ request()->routeIs('tenant.inventory.*') ? 'active' : '' }} flex justify-between items-center w-full">
                <div class="flex items-center gap-3">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <span>Inventori & Stok</span>
                </div>
                @if($lowStockCount > 0)
                    <span class="bg-red-500 text-white text-[9px] font-black px-1.5 py-0.5 rounded-full leading-none mr-2">
                        {{ $lowStockCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('tenant.sales.orders.index', ['tenant' => $currentTenant->slug]) }}" 
               class="sidebar-item {{ request()->routeIs('tenant.sales.orders.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span>Penjualan</span>
            </a>

            <a href="{{ route('tenant.purchase.orders.index', ['tenant' => $currentTenant->slug]) }}" 
               class="sidebar-item {{ request()->routeIs('tenant.purchase.orders.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                <span>Pembelian</span>
            </a>

            <a href="{{ route('tenant.purchase.suppliers.index', ['tenant' => $currentTenant->slug]) }}" 
               class="sidebar-item {{ request()->routeIs('tenant.purchase.suppliers.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span>Daftar Supplier</span>
            </a>

            <a href="{{ route('tenant.finance.transactions.index', ['tenant' => $currentTenant->slug]) }}" 
               class="sidebar-item {{ request()->routeIs('tenant.finance.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Keuangan</span>
            </a>

            <a href="{{ route('tenant.reports.sales', ['tenant' => $currentTenant->slug]) }}" 
               class="sidebar-item {{ request()->routeIs('tenant.reports.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <span>Laporan Analitik</span>
            </a>

            <a href="{{ route('tenant.inventory.opname.index', ['tenant' => $currentTenant->slug]) }}" 
               class="sidebar-item {{ request()->routeIs('tenant.inventory.opname.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                <span>Stock Opname</span>
            </a>

            <a href="{{ route('tenant.sales.returns.index', ['tenant' => $currentTenant->slug]) }}" 
               class="sidebar-item {{ request()->routeIs('tenant.sales.returns.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                </svg>
                <span>Retur Penjualan</span>
            </a>

            <a href="{{ route('tenant.purchase.returns.index', ['tenant' => $currentTenant->slug]) }}" 
               class="sidebar-item {{ request()->routeIs('tenant.purchase.returns.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 2 2 2-2 2 2 2-2 4 2z"></path>
                </svg>
                <span>Retur Pembelian</span>
            </a>

            <div class="sidebar-section-label">SDM & Hubungan</div>

            <a href="{{ route('tenant.employee.employees.index', ['tenant' => $currentTenant->slug]) }}" 
               class="sidebar-item {{ request()->routeIs('tenant.employee.employees.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span>Karyawan</span>
            </a>

            <a href="{{ route('tenant.employee.payroll.index', ['tenant' => $currentTenant->slug]) }}" 
               class="sidebar-item {{ request()->routeIs('tenant.employee.payroll.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span>Penggajian</span>
            </a>

            <a href="{{ route('tenant.crm.customers.index', ['tenant' => $currentTenant->slug]) }}" 
               class="sidebar-item {{ request()->routeIs('tenant.crm.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                <span>CRM Pelanggan</span>
            </a>

            <div class="sidebar-section-label">Konfigurasi</div>

            <a href="{{ route('tenant.profile.edit', ['tenant' => $currentTenant->slug]) }}" class="sidebar-item {{ request()->routeIs('tenant.profile.edit') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span>Profil Anda</span>
            </a>

            <a href="{{ route('tenant.settings.index', ['tenant' => $currentTenant->slug]) }}" class="sidebar-item {{ request()->routeIs('tenant.settings.index') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>Pengaturan Toko</span>
            </a>

            <a href="{{ route('tenant.settings.users.index', ['tenant' => $currentTenant->slug]) }}" class="sidebar-item {{ request()->routeIs('tenant.settings.users.*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span>Kelola User & Role</span>
            </a>
        </nav>
    </aside>

    <!-- Topbar Header -->
    <header class="topbar">
        <div class="flex items-center gap-4">
            <!-- Breadcrumbs -->
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-400">
                <span>NusaERP</span>
                <span>/</span>
                <span class="text-slate-600">{{ isset($title) ? $title : 'Dashboard' }}</span>
            </div>
        </div>

        <div class="flex items-center gap-3">
        @php
            /* ── In-App Notification Alerts ── */
            $notifications = collect();
            if (app('currentTenantId')) {
                $tenantId = app('currentTenantId');

                /* 1. Low-stock alerts */
                \App\Domains\Inventory\Models\Product::where('tenant_id', $tenantId)
                    ->where('is_active', true)
                    ->with('stocks')
                    ->get()
                    ->each(function ($product) use (&$notifications) {
                        if ($product->total_stock <= $product->min_stock) {
                            $notifications->push([
                                'type'    => 'warning',
                                'icon'    => '📦',
                                'title'   => 'Stok Hampir Habis',
                                'message' => "{$product->name}: sisa {$product->total_stock} unit",
                            ]);
                        }
                    });

                /* 2. Unpaid / partial sales orders (AR) */
                \App\Domains\Sales\Models\SaleOrder::where('tenant_id', $tenantId)
                    ->whereIn('payment_status', ['unpaid', 'partial'])
                    ->take(5)
                    ->get()
                    ->each(function ($order) use (&$notifications) {
                        $outstanding = (float)$order->total - (float)$order->paid_amount;
                        $notifications->push([
                            'type'    => 'danger',
                            'icon'    => '💰',
                            'title'   => 'Piutang Belum Lunas',
                            'message' => "#{$order->order_number} — sisa Rp " . number_format($outstanding, 0, ',', '.'),
                        ]);
                    });
            }
            $notifCount = $notifications->count();
        @endphp

        <!-- Notification Bell -->
        <div class="relative" x-data="{ openNotif: false }">
            <button @click="openNotif = !openNotif"
                    class="relative w-9 h-9 flex items-center justify-center rounded-lg hover:bg-slate-100 transition-colors focus:outline-none"
                    title="Notifikasi">
                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                @if($notifCount > 0)
                    <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-red-500 text-white text-[9px] font-black rounded-full flex items-center justify-center leading-none">
                        {{ $notifCount > 9 ? '9+' : $notifCount }}
                    </span>
                @endif
            </button>

            <!-- Notification Dropdown -->
            <div x-show="openNotif" @click.away="openNotif = false" x-cloak
                 class="absolute right-0 top-11 w-80 bg-white rounded-xl shadow-2xl border border-slate-200 z-50 overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                    <span class="text-xs font-black uppercase tracking-wider text-slate-700">Notifikasi</span>
                    @if($notifCount > 0)
                        <span class="text-[10px] font-bold text-red-500">{{ $notifCount }} alert aktif</span>
                    @endif
                </div>
                <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                    @forelse($notifications as $notif)
                        <div class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition-colors">
                            <span class="text-lg leading-none mt-0.5">{{ $notif['icon'] }}</span>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-800 leading-tight">{{ $notif['title'] }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5 leading-snug">{{ $notif['message'] }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-8 text-center">
                            <span class="text-2xl">✅</span>
                            <p class="text-xs text-slate-400 font-semibold mt-2">Semua aman! Tidak ada alert aktif.</p>
                        </div>
                    @endforelse
                </div>
                @if($notifCount > 0)
                    <div class="px-4 py-2.5 border-t border-slate-100 bg-slate-50 text-center">
                        <a href="{{ route('tenant.inventory.products.index', ['tenant' => $currentTenant->slug]) }}"
                           class="text-[11px] font-bold text-blue-600 hover:text-blue-700">
                            Lihat Inventori →
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- User Options Dropdown -->

        <div class="flex items-center gap-4" x-data="{ open: false }">
            <!-- Profile Info Toggle -->
            <button @click="open = !open" class="flex items-center gap-3 text-left focus:outline-none select-none cursor-pointer">
                <div class="avatar avatar-sm">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div class="hidden md:flex flex-col">
                    <span class="text-xs font-semibold text-slate-700 leading-none">{{ Auth::user()->name }}</span>
                    <span class="text-[10px] text-slate-400 font-medium mt-0.5">{{ Auth::user()->email }}</span>
                </div>
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open" @click.away="open = false" class="dropdown-menu right-6 top-14">
                <div class="px-4 py-2 border-b border-slate-100">
                    <p class="text-xs text-slate-400">Masuk sebagai</p>
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                </div>
                <a href="{{ route('tenant.profile.edit', ['tenant' => $currentTenant->slug]) }}" class="dropdown-item">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span>Profil Saya</span>
                </a>
                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('tenant.logout', ['tenant' => $currentTenant->slug]) }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-red-600 hover:text-red-700 hover:bg-red-50 w-full text-left">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Keluar Sesi</span>
                    </button>
                </form>
            </div>
        </div>
        </div><!-- end flex gap-3 wrapper -->
    </header>

    <!-- Main Content Wrapper -->
    <main class="main-content">
        <!-- Render Page Views -->
        {{ $slot }}
    </main>

</body>
</html>
