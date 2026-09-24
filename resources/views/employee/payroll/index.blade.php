<x-app-layout>
    @php $tenant = $currentTenant->slug; @endphp
    <div class="space-y-6" x-data="payrollTerminal()">

        <!-- Toast -->
        <div x-show="toast.show" x-transition.opacity
             :class="toast.type === 'error' ? 'bg-red-900 border-red-800' : 'bg-zinc-900 border-zinc-700'"
             class="fixed top-4 right-4 z-[100] border text-white px-5 py-3 rounded-lg shadow-xl text-xs font-bold uppercase tracking-wider flex items-center gap-3 max-w-sm" x-cloak>
            <span x-text="toast.type === 'error' ? '⚠️' : '✅'"></span>
            <span x-text="toast.message"></span>
            <button @click="toast.show = false" class="ml-auto font-black text-lg">×</button>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Gaji Dibayarkan</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100">Rp {{ number_format($totalPaid, 0, ',', '.') }}</h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Run Penggajian</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100">{{ $totalRuns }}</h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Karyawan Aktif</span>
                <h2 class="text-3xl font-black mt-2 text-green-500">{{ $employees->count() }}</h2>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="flex justify-between items-center gap-4">
            <h2 class="text-sm font-black uppercase tracking-wider">Riwayat Penggajian</h2>
            <button @click="showModal = true" class="bg-black text-white text-xs font-bold uppercase tracking-wider px-5 py-2 rounded-md hover:bg-zinc-800 flex items-center gap-2">
                ＋ Proses Penggajian Baru
            </button>
        </div>

        <!-- Payroll Runs Table -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-950 border-b border-zinc-200 dark:border-zinc-800">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Periode</th>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Tanggal Bayar</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Total Bruto</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Potongan</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Total Net</th>
                            <th class="text-center px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Karyawan</th>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Status</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-if="runs.length === 0">
                            <tr><td colspan="8" class="text-center py-10 text-zinc-400 text-xs font-semibold">Belum ada data penggajian. Klik "Proses Penggajian Baru".</td></tr>
                        </template>
                        <template x-for="run in runs" :key="run.id">
                            <tr class="border-b border-zinc-100 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="px-4 py-3 font-bold" x-text="run.period"></td>
                                <td class="px-4 py-3 text-xs text-zinc-500" x-text="run.pay_date"></td>
                                <td class="px-4 py-3 text-right font-semibold" x-text="formatRupiah(run.total_gross)"></td>
                                <td class="px-4 py-3 text-right text-red-500 font-semibold" x-text="formatRupiah(run.total_deductions)"></td>
                                <td class="px-4 py-3 text-right font-black text-green-600" x-text="formatRupiah(run.total_net)"></td>
                                <td class="px-4 py-3 text-center" x-text="run.slips?.length ?? 0"></td>
                                <td class="px-4 py-3">
                                    <span :class="{
                                        'bg-green-100 text-green-800': run.status === 'paid',
                                        'bg-amber-100 text-amber-800': run.status === 'processed',
                                        'bg-zinc-100 text-zinc-600': run.status === 'draft'
                                    }" class="text-[10px] font-black uppercase px-2 py-1 rounded-full" x-text="run.status"></span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-2">
                                        <a :href="`/t/{{ $tenant }}/employee/payroll/${run.id}`"
                                           class="text-xs font-bold text-blue-600 hover:text-blue-800 px-3 py-1 border border-blue-200 rounded-md hover:bg-blue-50">
                                            Detail
                                        </a>
                                        <button x-show="run.status !== 'paid'" @click="finalizeRun(run.id)"
                                                class="text-xs font-bold text-green-600 hover:text-green-800 px-3 py-1 border border-green-200 rounded-md hover:bg-green-50">
                                            Bayarkan
                                        </button>
                                        <button x-show="run.status !== 'paid'" @click="deleteRun(run.id)"
                                                class="text-xs font-bold text-red-500 hover:text-red-700 px-3 py-1 border border-red-200 rounded-md hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Create Payroll Modal -->
        <div x-show="showModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto" @click.outside="showModal = false">
                <div class="p-6 border-b border-zinc-100 dark:border-zinc-800">
                    <h2 class="text-sm font-black uppercase tracking-widest">Proses Penggajian Baru</h2>
                    <p class="text-xs text-zinc-400 mt-1">Sistem akan menghitung gaji untuk {{ $employees->count() }} karyawan aktif.</p>
                </div>
                <form @submit.prevent="submitPayroll">
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-1">Periode (YYYY-MM) *</label>
                                <input type="month" x-model="form.period" required value="{{ date('Y-m') }}"
                                       class="w-full border border-zinc-200 dark:border-zinc-700 rounded-md px-3 py-2 text-sm bg-white dark:bg-zinc-800 focus:outline-none focus:ring-1 focus:ring-black">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-1">Tanggal Bayar *</label>
                                <input type="date" x-model="form.pay_date" required value="{{ date('Y-m-d') }}"
                                       class="w-full border border-zinc-200 dark:border-zinc-700 rounded-md px-3 py-2 text-sm bg-white dark:bg-zinc-800 focus:outline-none focus:ring-1 focus:ring-black">
                            </div>
                        </div>

                        <!-- Payroll Components -->
                        @if($components->count() > 0)
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2">Komponen Gaji (Opsional)</label>
                            <div class="space-y-2">
                                @foreach($components as $comp)
                                <label class="flex items-center justify-between p-3 border border-zinc-200 dark:border-zinc-700 rounded-md cursor-pointer hover:bg-zinc-50 dark:hover:bg-zinc-800">
                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" @change="toggleComponent({{ $comp->id }}, $event.target.checked)"
                                               class="rounded border-zinc-300">
                                        <div>
                                            <div class="text-xs font-bold">{{ $comp->name }}</div>
                                            <div class="text-[10px] text-zinc-400">{{ $comp->type === 'allowance' ? '+ Tunjangan' : '− Potongan' }}</div>
                                        </div>
                                    </div>
                                    <div class="text-xs font-bold text-zinc-600">
                                        @if($comp->is_percentage) {{ number_format($comp->default_amount, 0) }}%
                                        @else Rp {{ number_format($comp->default_amount, 0, ',', '.') }} @endif
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @else
                        <div class="p-3 bg-amber-50 border border-amber-200 rounded-md text-xs text-amber-700">
                            <strong>ℹ️</strong> Belum ada komponen gaji. Penggajian akan dihitung berdasarkan gaji pokok saja.
                        </div>
                        @endif
                    </div>
                    <div class="p-6 pt-0 flex justify-end gap-3">
                        <button type="button" @click="showModal = false" class="text-xs font-bold uppercase px-4 py-2 border border-zinc-200 rounded-md hover:bg-zinc-50">Batal</button>
                        <button type="submit" :disabled="loading" class="text-xs font-bold uppercase px-5 py-2 bg-black text-white rounded-md hover:bg-zinc-800 disabled:opacity-50">
                            <span x-show="!loading">Proses Penggajian</span>
                            <span x-show="loading">Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const payrollComponents = {!! json_encode($components) !!};

        function payrollTerminal() {
            return {
                runs: {!! json_encode($runs) !!},
                showModal: false,
                loading: false,
                toast: { show: false, message: '', type: 'success' },
                form: { period: '{{ date("Y-m") }}', pay_date: '{{ date("Y-m-d") }}', components: [] },

                formatRupiah(v) { return 'Rp ' + parseInt(v || 0).toLocaleString('id-ID'); },
                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                toggleComponent(id, checked) {
                    const comp = payrollComponents.find(c => c.id === id);
                    if (!comp) return;
                    if (checked) {
                        this.form.components.push({ id: comp.id, amount: comp.default_amount });
                    } else {
                        this.form.components = this.form.components.filter(c => c.id !== id);
                    }
                },

                async submitPayroll() {
                    this.loading = true;
                    try {
                        const res = await fetch('/t/{{ $tenant }}/employee/payroll', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                            body: JSON.stringify(this.form)
                        });
                        const data = await res.json();
                        if (data.success) {
                            this.runs = data.runs;
                            this.showModal = false;
                            this.showToast(data.message);
                        } else {
                            this.showToast(data.message || 'Gagal.', 'error');
                        }
                    } catch(e) { this.showToast('Kesalahan jaringan.', 'error'); }
                    finally { this.loading = false; }
                },

                async finalizeRun(id) {
                    if (!confirm('Tandai penggajian ini sebagai dibayarkan? Pengeluaran akan dicatat di buku kas.')) return;
                    const res = await fetch(`/t/{{ $tenant }}/employee/payroll/${id}/finalize`, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    if (data.success) {
                        const idx = this.runs.findIndex(r => r.id === id);
                        if (idx !== -1) this.runs[idx].status = 'paid';
                        this.showToast(data.message);
                    } else { this.showToast(data.message, 'error'); }
                },

                async deleteRun(id) {
                    if (!confirm('Hapus data penggajian ini?')) return;
                    const res = await fetch(`/t/{{ $tenant }}/employee/payroll/${id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    if (data.success) { this.runs = data.runs; this.showToast(data.message); }
                    else { this.showToast(data.message, 'error'); }
                }
            };
        }
    </script>
</x-app-layout>
