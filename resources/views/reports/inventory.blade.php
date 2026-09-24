<x-app-layout>
    <div class="space-y-6">
        <!-- Tab Navigation -->
        <div class="flex border-b border-zinc-200 dark:border-zinc-800 mb-6 gap-6 text-[10px] font-bold uppercase tracking-widest">
            <a href="{{ route('tenant.reports.sales', ['tenant' => request()->route('tenant')]) }}" class="pb-3 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200">Laporan Penjualan</a>
            <a href="{{ route('tenant.reports.purchase', ['tenant' => request()->route('tenant')]) }}" class="pb-3 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200">Laporan Pembelian</a>
            <a href="{{ route('tenant.reports.inventory', ['tenant' => request()->route('tenant')]) }}" class="pb-3 border-b-2 border-zinc-900 dark:border-white text-zinc-900 dark:text-white">Laporan Stok</a>
            <a href="{{ route('tenant.reports.finance', ['tenant' => request()->route('tenant')]) }}" class="pb-3 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200">Laporan Keuangan</a>
        </div>

        <!-- Export Button -->
        <div class="flex justify-end">
            <a href="{{ route('tenant.reports.export', ['tenant' => request()->route('tenant'), 'type' => 'inventory']) }}"
               class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-widest py-2 px-5 rounded-md transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </a>
        </div>

        <!-- KPI Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 select-none">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Item Produk</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100">{{ $totalProducts }}</h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Estimasi Nilai Aset Stok</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100">{{ format_currency($totalStockValue) }}</h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Produk Stok Menipis</span>
                <h2 class="text-3xl font-black mt-2 text-red-500">{{ $lowStockCount }}</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <!-- LEFT PANEL: Ringkasan Nilai Stok Aset per Produk -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-6 space-y-4 select-none lg:col-span-1">
                <h3 class="text-xs font-black uppercase tracking-wider text-zinc-800 dark:text-zinc-150">Aset Nilai Stok Teratas</h3>
                <div class="divide-y divide-zinc-100 dark:divide-zinc-800 text-xs">
                    @foreach($products->sortByDesc(fn($p) => $p->total_stock * $p->cost_price)->take(10) as $p)
                        <div class="flex justify-between items-center py-3">
                            <div class="min-w-0">
                                <span class="font-bold text-zinc-800 dark:text-zinc-100 block truncate">{{ $p->name }}</span>
                                <span class="text-[9px] uppercase tracking-widest font-bold text-zinc-400">
                                    {{ $p->total_stock }} {{ $p->unit?->name ?? 'pcs' }} × {{ format_currency($p->cost_price) }}
                                </span>
                            </div>
                            <strong class="text-zinc-900 dark:text-white ml-4 font-black">
                                {{ format_currency($p->total_stock * $p->cost_price) }}
                            </strong>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- RIGHT PANEL: Histori Perubahan / Mutasi Stok Terkini -->
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
                    <div class="p-4 border-b border-zinc-100 dark:border-zinc-800">
                        <h3 class="text-xs font-black uppercase tracking-wider text-zinc-850 dark:text-zinc-150">Log Pergerakan Mutasi Stok Terakhir</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs select-none">
                            <thead>
                                <tr class="bg-zinc-50 dark:bg-zinc-850 border-b border-zinc-200 dark:border-zinc-800 font-bold text-zinc-500 uppercase tracking-wider">
                                    <th class="p-4">Tanggal</th>
                                    <th class="p-4">Produk</th>
                                    <th class="p-4 text-center">Tipe</th>
                                    <th class="p-4 text-center">Kuantitas</th>
                                    <th class="p-4">Keterangan / Notes</th>
                                    <th class="p-4">Oleh</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 font-medium">
                                @forelse($movements as $move)
                                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-850/50 transition">
                                        <td class="p-4 text-zinc-500 whitespace-nowrap">
                                            {{ $move->created_at->format('d M Y H:i') }}
                                        </td>
                                        <td class="p-4">
                                            <span class="font-bold text-zinc-800 dark:text-zinc-100 block">{{ $move->product?->name ?? 'Produk' }}</span>
                                            <span class="text-[9px] text-zinc-400 font-bold uppercase">SKU: {{ $move->product?->sku ?? '-' }}</span>
                                        </td>
                                        <td class="p-4 text-center">
                                            <span class="px-2 py-0.5 rounded text-[9px] uppercase tracking-wider font-extrabold {{ $move->type === 'in' ? 'bg-green-55 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                                {{ $move->type === 'in' ? 'Masuk' : 'Keluar' }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-center font-black text-sm text-zinc-850 dark:text-zinc-100">
                                            {{ $move->type === 'in' ? '+' : '-' }}{{ (float) $move->quantity }}
                                        </td>
                                        <td class="p-4 text-zinc-600 dark:text-zinc-300">
                                            {{ $move->notes ?? '-' }}
                                        </td>
                                        <td class="p-4 text-zinc-500 font-bold whitespace-nowrap">
                                            {{ $move->creator?->name ?? 'Sistem' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="p-12 text-center text-zinc-400">
                                            <span class="text-3xl">📦</span>
                                            <p class="text-xs font-semibold mt-2">Belum ada mutasi stok tercatat.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
