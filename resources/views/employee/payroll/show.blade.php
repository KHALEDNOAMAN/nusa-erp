<x-app-layout>
    @php $tenant = $currentTenant->slug; @endphp
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('tenant.employee.payroll.index', $tenant) }}" class="text-xs text-zinc-400 hover:text-zinc-600">← Kembali ke Daftar</a>
                <h1 class="text-xl font-black mt-1 text-zinc-800 dark:text-zinc-100">
                    Penggajian Periode: <span class="text-blue-600">{{ $payroll->period }}</span>
                </h1>
            </div>
            <span class="{{ $payroll->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }} text-xs font-black uppercase px-3 py-1.5 rounded-full">
                {{ $payroll->status === 'paid' ? '✓ Dibayarkan' : '⏳ ' . ucfirst($payroll->status) }}
            </span>
        </div>

        <!-- Summary -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-4 rounded-lg text-center">
                <div class="text-[10px] text-zinc-400 font-bold uppercase mb-1">Total Karyawan</div>
                <div class="text-2xl font-black">{{ $payroll->slips->count() }}</div>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-4 rounded-lg text-center">
                <div class="text-[10px] text-zinc-400 font-bold uppercase mb-1">Total Bruto</div>
                <div class="text-2xl font-black">Rp {{ number_format($payroll->total_gross, 0, ',', '.') }}</div>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-4 rounded-lg text-center">
                <div class="text-[10px] text-zinc-400 font-bold uppercase mb-1">Total Potongan</div>
                <div class="text-2xl font-black text-red-500">Rp {{ number_format($payroll->total_deductions, 0, ',', '.') }}</div>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-4 rounded-lg text-center">
                <div class="text-[10px] text-zinc-400 font-bold uppercase mb-1">Total Dibayar</div>
                <div class="text-2xl font-black text-green-600">Rp {{ number_format($payroll->total_net, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Slips Table -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-100 dark:border-zinc-800">
                <h3 class="text-xs font-black uppercase tracking-wider">Slip Gaji Karyawan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-950 border-b border-zinc-100 dark:border-zinc-800">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Karyawan</th>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Departemen</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Gaji Pokok</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Tunjangan</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Potongan</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Gaji Net</th>
                            <th class="text-center px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payroll->slips as $slip)
                        <tr class="border-b border-zinc-50 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800/30">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-zinc-800 dark:text-zinc-200">{{ $slip->employee?->name }}</div>
                                <div class="text-[10px] text-zinc-400">{{ $slip->employee?->position?->name ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-zinc-500">{{ $slip->employee?->department?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-right font-mono text-xs">Rp {{ number_format($slip->base_salary, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-mono text-xs text-green-600">+ Rp {{ number_format($slip->total_allowances, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-mono text-xs text-red-500">− Rp {{ number_format($slip->total_deductions, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-black text-green-700">Rp {{ number_format($slip->net_salary, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('tenant.employee.payroll.slip', [$tenant, $payroll->id, $slip->id]) }}"
                                   target="_blank"
                                   class="text-xs font-bold text-blue-600 hover:text-blue-800 px-3 py-1 border border-blue-200 rounded-md hover:bg-blue-50">
                                    🖨️ Slip
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center py-8 text-zinc-400 text-xs">Tidak ada slip.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
