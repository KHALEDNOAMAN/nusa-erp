<x-app-layout>
    <div class="space-y-6">
        <!-- Tab Navigation -->
        <div class="flex border-b border-zinc-200 dark:border-zinc-800 mb-6 gap-6 text-[10px] font-bold uppercase tracking-widest">
            <a href="{{ route('tenant.reports.sales', ['tenant' => request()->route('tenant')]) }}" class="pb-3 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200">Laporan Penjualan</a>
            <a href="{{ route('tenant.reports.purchase', ['tenant' => request()->route('tenant')]) }}" class="pb-3 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200">Laporan Pembelian</a>
            <a href="{{ route('tenant.reports.inventory', ['tenant' => request()->route('tenant')]) }}" class="pb-3 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200">Laporan Stok</a>
            <a href="{{ route('tenant.reports.finance', ['tenant' => request()->route('tenant')]) }}" class="pb-3 border-b-2 border-zinc-900 dark:border-white text-zinc-900 dark:text-white">Laporan Keuangan</a>
        </div>

        <!-- Date Filter Form -->
        <form method="GET" class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-4 rounded-lg flex flex-wrap gap-4 items-end text-xs font-semibold">
            <div>
                <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate->toDateString() }}" 
                       class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-1.5 px-3 text-xs focus:outline-none focus:ring-1 focus:ring-black">
            </div>
            <div>
                <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ $endDate->toDateString() }}"
                       class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-1.5 px-3 text-xs focus:outline-none focus:ring-1 focus:ring-black">
            </div>
            <button type="submit" class="bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-2 px-5 rounded-md transition-colors">
                Filter Laporan
            </button>
            <a href="{{ route('tenant.reports.export', ['tenant' => request()->route('tenant'), 'type' => 'finance', 'start_date' => $startDate->toDateString(), 'end_date' => $endDate->toDateString()]) }}"
               class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-widest py-2 px-5 rounded-md transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </a>
        </form>

        <!-- KPI Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 select-none">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Kas Pemasukan</span>
                <h2 class="text-3xl font-black mt-2 text-green-500">{{ format_currency($totalIncome) }}</h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Kas Pengeluaran</span>
                <h2 class="text-3xl font-black mt-2 text-red-500">{{ format_currency($totalExpense) }}</h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Arus Kas Bersih (Net)</span>
                <h2 class="text-3xl font-black mt-2 {{ $netCashFlow >= 0 ? 'text-zinc-800 dark:text-zinc-100' : 'text-red-550' }}">{{ format_currency($netCashFlow) }}</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <!-- LEFT PANEL: Rekening Kas Saldo -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-6 space-y-4 select-none lg:col-span-1">
                <h3 class="text-xs font-black uppercase tracking-wider text-zinc-800 dark:text-zinc-150">Rekening Kas &amp; Saldo</h3>
                <div class="divide-y divide-zinc-100 dark:divide-zinc-800 text-xs">
                    @foreach($accounts as $acc)
                        <div class="flex justify-between items-center py-3">
                            <div>
                                <span class="font-bold text-zinc-800 dark:text-zinc-100 block">{{ $acc->name }}</span>
                                <span class="text-[9px] uppercase tracking-widest font-bold text-zinc-400">{{ $acc->type }}</span>
                            </div>
                            <strong class="text-zinc-900 dark:text-white ml-4 font-black">
                                {{ format_currency($acc->balance) }}
                            </strong>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- RIGHT PANEL: Daftar Transaksi -->
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
                    <div class="p-4 border-b border-zinc-100 dark:border-zinc-800">
                        <h3 class="text-xs font-black uppercase tracking-wider text-zinc-850 dark:text-zinc-150">Log Transaksi Kas Terkini</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs select-none">
                            <thead>
                                <tr class="bg-zinc-50 dark:bg-zinc-850 border-b border-zinc-200 dark:border-zinc-800 font-bold text-zinc-500 uppercase tracking-wider">
                                    <th class="p-4">Tanggal</th>
                                    <th class="p-4">Rekening</th>
                                    <th class="p-4">Keterangan</th>
                                    <th class="p-4 text-center">Tipe</th>
                                    <th class="p-4 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 font-medium">
                                @forelse($transactions as $trx)
                                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-850/50 transition">
                                        <td class="p-4 text-zinc-500 whitespace-nowrap">
                                            {{ $trx->transaction_date->format('d M Y') }}
                                        </td>
                                        <td class="p-4 font-bold text-zinc-800 dark:text-zinc-100">
                                            {{ $trx->account?->name ?? 'Rekening' }}
                                        </td>
                                        <td class="p-4 text-zinc-650 dark:text-zinc-350">
                                            {{ $trx->description }}
                                        </td>
                                        <td class="p-4 text-center">
                                            <span class="px-2 py-0.5 rounded text-[9px] uppercase tracking-wider font-extrabold {{ $trx->type === 'income' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-55 text-red-700 border border-red-200' }}">
                                                {{ $trx->type === 'income' ? 'Masuk' : 'Keluar' }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-right font-black text-sm {{ $trx->type === 'income' ? 'text-green-600' : 'text-red-500' }}">
                                            {{ $trx->type === 'income' ? '+' : '-' }} {{ format_currency($trx->amount) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-12 text-center text-zinc-400">
                                            <span class="text-3xl">💰</span>
                                            <p class="text-xs font-semibold mt-2">Tidak ada transaksi keuangan dalam rentang waktu ini.</p>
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
