<x-app-layout>
    @php $tenant = $currentTenant->slug; @endphp
    <div class="space-y-6" x-data="opnameTerminal()">

        <!-- Toast -->
        <div x-show="toast.show" x-transition.opacity
             :class="toast.type === 'error' ? 'bg-red-900 border-red-800' : 'bg-zinc-900 border-zinc-700'"
             class="fixed top-4 right-4 z-[100] border text-white px-5 py-3 rounded-lg shadow-xl text-xs font-bold uppercase tracking-wider flex items-center gap-3 max-w-sm" x-cloak>
            <span x-text="toast.type === 'error' ? '⚠️' : '✅'"></span>
            <span x-text="toast.message"></span>
            <button @click="toast.show = false" class="ml-auto font-black text-lg hover:opacity-70">×</button>
        </div>

        <!-- Header Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Sesi Opname</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="sessions.length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Sesi Terbuka</span>
                <h2 class="text-3xl font-black mt-2 text-amber-500" x-text="sessions.filter(s => s.status === 'open' || s.status === 'counting').length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Sesi Terfinalisasi</span>
                <h2 class="text-3xl font-black mt-2 text-green-500" x-text="sessions.filter(s => s.status === 'finalized').length"></h2>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center">
            <div class="relative flex-1 max-w-lg">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-zinc-400">🔍</span>
                <input type="text" x-model="searchQuery" placeholder="Cari nomor sesi / gudang..."
                       class="w-full pl-9 pr-4 py-2 text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md focus:outline-none focus:ring-1 focus:ring-black dark:focus:ring-white">
            </div>
            <button @click="showCreateModal = true"
                    class="bg-black text-white text-xs font-bold uppercase tracking-wider px-5 py-2 rounded-md hover:bg-zinc-800 flex items-center gap-2">
                <span>＋</span> Buat Sesi Opname Baru
            </button>
        </div>

        <!-- Sessions Table -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-950 border-b border-zinc-200 dark:border-zinc-800">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">No. Sesi</th>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Gudang</th>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Tanggal</th>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Dibuat oleh</th>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Status</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-if="filteredSessions.length === 0">
                            <tr>
                                <td colspan="6" class="text-center py-10 text-zinc-400 text-xs font-semibold">
                                    Belum ada sesi stock opname. Klik "Buat Sesi Opname Baru" untuk memulai.
                                </td>
                            </tr>
                        </template>
                        <template x-for="session in filteredSessions" :key="session.id">
                            <tr class="border-b border-zinc-100 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="px-4 py-3 font-mono font-bold text-xs" x-text="session.session_number"></td>
                                <td class="px-4 py-3 text-zinc-700 dark:text-zinc-300" x-text="session.warehouse?.name ?? '-'"></td>
                                <td class="px-4 py-3 text-zinc-500 text-xs" x-text="session.opname_date"></td>
                                <td class="px-4 py-3 text-zinc-500 text-xs" x-text="session.creator?.name ?? 'Sistem'"></td>
                                <td class="px-4 py-3">
                                    <span :class="{
                                        'bg-amber-100 text-amber-800': session.status === 'open' || session.status === 'counting',
                                        'bg-green-100 text-green-800': session.status === 'finalized'
                                    }" class="text-[10px] font-black uppercase px-2 py-1 rounded-full" x-text="session.status === 'finalized' ? '✓ Finalized' : '⏳ ' + session.status"></span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a :href="`/t/{{ $tenant }}/inventory/opname/${session.id}`"
                                           class="text-xs font-bold text-blue-600 hover:text-blue-800 px-3 py-1 border border-blue-200 rounded-md hover:bg-blue-50">
                                            Detail
                                        </a>
                                        <button x-show="session.status !== 'finalized'"
                                                @click="deleteSession(session.id)"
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

        <!-- Create Session Modal -->
        <div x-show="showCreateModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-2xl w-full max-w-md" @click.outside="showCreateModal = false">
                <div class="p-6 border-b border-zinc-100 dark:border-zinc-800">
                    <h2 class="text-sm font-black uppercase tracking-widest">Buat Sesi Stock Opname</h2>
                    <p class="text-xs text-zinc-400 mt-1">Sistem akan mengambil snapshot stok semua produk aktif.</p>
                </div>
                <form @submit.prevent="submitCreate">
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-1">Gudang *</label>
                            <select x-model="form.warehouse_id" required class="w-full border border-zinc-200 dark:border-zinc-700 rounded-md px-3 py-2 text-sm bg-white dark:bg-zinc-800 focus:outline-none focus:ring-1 focus:ring-black">
                                <option value="">-- Pilih Gudang --</option>
                                @foreach($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-1">Tanggal Opname *</label>
                            <input type="date" x-model="form.opname_date" required value="{{ date('Y-m-d') }}"
                                   class="w-full border border-zinc-200 dark:border-zinc-700 rounded-md px-3 py-2 text-sm bg-white dark:bg-zinc-800 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-1">Catatan</label>
                            <textarea x-model="form.notes" rows="2" placeholder="Catatan opsional..."
                                      class="w-full border border-zinc-200 dark:border-zinc-700 rounded-md px-3 py-2 text-sm bg-white dark:bg-zinc-800 focus:outline-none focus:ring-1 focus:ring-black resize-none"></textarea>
                        </div>
                    </div>
                    <div class="p-6 pt-0 flex justify-end gap-3">
                        <button type="button" @click="showCreateModal = false" class="text-xs font-bold uppercase px-4 py-2 border border-zinc-200 rounded-md hover:bg-zinc-50">Batal</button>
                        <button type="submit" :disabled="loading" class="text-xs font-bold uppercase px-5 py-2 bg-black text-white rounded-md hover:bg-zinc-800 disabled:opacity-50">
                            <span x-show="!loading">Buat Sesi</span>
                            <span x-show="loading">Memuat...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        function opnameTerminal() {
            return {
                sessions: {!! json_encode($sessions) !!},
                searchQuery: '',
                showCreateModal: false,
                loading: false,
                toast: { show: false, message: '', type: 'success' },
                form: { warehouse_id: '', opname_date: '{{ date("Y-m-d") }}', notes: '' },

                get filteredSessions() {
                    if (!this.searchQuery) return this.sessions;
                    const q = this.searchQuery.toLowerCase();
                    return this.sessions.filter(s =>
                        (s.session_number || '').toLowerCase().includes(q) ||
                        (s.warehouse?.name || '').toLowerCase().includes(q)
                    );
                },

                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                async submitCreate() {
                    this.loading = true;
                    try {
                        const res = await fetch('/t/{{ $tenant }}/inventory/opname', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                            body: JSON.stringify(this.form)
                        });
                        const data = await res.json();
                        if (data.success) {
                            this.sessions = data.sessions;
                            this.showCreateModal = false;
                            this.form = { warehouse_id: '', opname_date: '{{ date("Y-m-d") }}', notes: '' };
                            this.showToast(data.message);
                            if (data.redirect) window.location.href = data.redirect;
                        } else {
                            this.showToast(data.message || 'Gagal.', 'error');
                        }
                    } catch(e) {
                        this.showToast('Terjadi kesalahan jaringan.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                async deleteSession(id) {
                    if (!confirm('Hapus sesi ini?')) return;
                    try {
                        const res = await fetch(`/t/{{ $tenant }}/inventory/opname/${id}`, {
                            method: 'DELETE',
                            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
                        });
                        const data = await res.json();
                        if (data.success) {
                            this.sessions = data.sessions;
                            this.showToast(data.message);
                        } else {
                            this.showToast(data.message, 'error');
                        }
                    } catch(e) {
                        this.showToast('Terjadi kesalahan.', 'error');
                    }
                }
            };
        }
    </script>
</x-app-layout>
