<x-app-layout>
    @php $tenant = $currentTenant->slug; @endphp
    <div class="space-y-6" x-data="purchaseReturnTerminal()">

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
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Retur Pembelian</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="returns.length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Nilai Retur ke Supplier</span>
                <h2 class="text-3xl font-black mt-2 text-amber-500" x-text="formatRupiah(returns.reduce((s, r) => s + parseFloat(r.total_return || 0), 0))"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Refund Diterima</span>
                <h2 class="text-3xl font-black mt-2 text-green-500" x-text="returns.filter(r => r.status === 'completed').length"></h2>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="flex justify-between items-center gap-4">
            <div class="relative flex-1 max-w-lg">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-zinc-400">🔍</span>
                <input type="text" x-model="searchQuery" placeholder="Cari nomor retur / supplier..."
                       class="w-full pl-9 pr-4 py-2 text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md focus:outline-none focus:ring-1 focus:ring-black dark:focus:ring-white">
            </div>
            <button @click="showModal = true" class="bg-black text-white text-xs font-bold uppercase tracking-wider px-5 py-2 rounded-md hover:bg-zinc-800 flex items-center gap-2">
                ＋ Buat Retur Pembelian
            </button>
        </div>

        <!-- Table -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-950 border-b border-zinc-200 dark:border-zinc-800">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">No. Retur</th>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">No. PO</th>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Supplier</th>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Tanggal</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Nilai Retur</th>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Status</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-if="filteredReturns.length === 0">
                            <tr><td colspan="7" class="text-center py-10 text-zinc-400 text-xs font-semibold">Belum ada retur pembelian.</td></tr>
                        </template>
                        <template x-for="ret in filteredReturns" :key="ret.id">
                            <tr class="border-b border-zinc-100 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="px-4 py-3 font-mono font-bold text-xs" x-text="ret.return_number"></td>
                                <td class="px-4 py-3 text-xs text-zinc-500" x-text="ret.purchase_order?.order_number ?? '-'"></td>
                                <td class="px-4 py-3 font-semibold text-zinc-700 dark:text-zinc-300" x-text="ret.supplier?.name ?? '-'"></td>
                                <td class="px-4 py-3 text-xs text-zinc-500" x-text="ret.return_date"></td>
                                <td class="px-4 py-3 text-right font-bold text-amber-600" x-text="formatRupiah(ret.total_return)"></td>
                                <td class="px-4 py-3">
                                    <span class="text-[10px] font-black uppercase px-2 py-1 rounded-full bg-green-100 text-green-800" x-text="ret.status"></span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button @click="deleteReturn(ret.id)" class="text-xs font-bold text-red-500 hover:text-red-700 px-3 py-1 border border-red-200 rounded-md hover:bg-red-50">Hapus</button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Create Modal -->
        <div x-show="showModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto" @click.outside="showModal = false">
                <div class="p-6 border-b border-zinc-100 dark:border-zinc-800">
                    <h2 class="text-sm font-black uppercase tracking-widest">Buat Retur Pembelian</h2>
                </div>
                <form @submit.prevent="submitReturn">
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-1">PO *</label>
                                <select x-model="form.purchase_order_id" @change="loadPOItems()" required
                                        class="w-full border border-zinc-200 dark:border-zinc-700 rounded-md px-3 py-2 text-sm bg-white dark:bg-zinc-800 focus:outline-none focus:ring-1 focus:ring-black">
                                    <option value="">-- Pilih PO --</option>
                                    @foreach($orders as $order)
                                        <option value="{{ $order->id }}">{{ $order->order_number }} — {{ $order->supplier?->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-1">Tanggal Retur *</label>
                                <input type="date" x-model="form.return_date" required value="{{ date('Y-m-d') }}"
                                       class="w-full border border-zinc-200 dark:border-zinc-700 rounded-md px-3 py-2 text-sm bg-white dark:bg-zinc-800 focus:outline-none focus:ring-1 focus:ring-black">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-1">Alasan Retur *</label>
                            <input type="text" x-model="form.reason" required placeholder="Barang cacat, tidak sesuai..."
                                   class="w-full border border-zinc-200 dark:border-zinc-700 rounded-md px-3 py-2 text-sm bg-white dark:bg-zinc-800 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>

                        <!-- Items -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-2">Item Diretur *</label>
                            <div class="border border-zinc-200 dark:border-zinc-700 rounded-md overflow-hidden">
                                <div class="bg-zinc-50 dark:bg-zinc-800 px-3 py-2 text-[10px] font-black uppercase grid grid-cols-4 gap-2 text-zinc-500">
                                    <span class="col-span-2">Produk</span><span class="text-center">Qty</span><span class="text-right">Harga</span>
                                </div>
                                <template x-if="form.items.length === 0">
                                    <div class="px-3 py-4 text-xs text-zinc-400 text-center">Pilih PO terlebih dahulu.</div>
                                </template>
                                <template x-for="(item, idx) in form.items" :key="idx">
                                    <div class="grid grid-cols-4 gap-2 px-3 py-2 border-t border-zinc-100 dark:border-zinc-800 items-center">
                                        <div class="col-span-2 text-xs font-semibold" x-text="item.product_name"></div>
                                        <input type="number" x-model="item.quantity" min="0.01" :max="item.max_qty" step="0.01" required
                                               class="text-xs border border-zinc-200 dark:border-zinc-700 rounded px-2 py-1 bg-white dark:bg-zinc-800 text-center focus:outline-none focus:ring-1 focus:ring-blue-400">
                                        <div class="text-xs text-right text-zinc-500" x-text="'Rp ' + parseInt(item.unit_price).toLocaleString('id-ID')"></div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 pt-0 flex justify-end gap-3">
                        <button type="button" @click="showModal = false" class="text-xs font-bold uppercase px-4 py-2 border border-zinc-200 rounded-md hover:bg-zinc-50">Batal</button>
                        <button type="submit" :disabled="loading || form.items.length === 0" class="text-xs font-bold uppercase px-5 py-2 bg-amber-600 text-white rounded-md hover:bg-amber-700 disabled:opacity-50">
                            <span x-show="!loading">Proses Retur ke Supplier</span>
                            <span x-show="loading">Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const allPOs = {!! json_encode($orders->map(function($o) { return ['id' => $o->id, 'order_number' => $o->order_number, 'items' => $o->items->map(function($i) { return ['product_id' => $i->product_id, 'product_name' => $i->product?->name ?? 'Produk', 'quantity' => $i->quantity, 'unit_price' => $i->unit_price, 'max_qty' => $i->quantity]; })]; })) !!};

        function purchaseReturnTerminal() {
            return {
                returns: {!! json_encode($returns) !!},
                searchQuery: '',
                showModal: false,
                loading: false,
                toast: { show: false, message: '', type: 'success' },
                form: { purchase_order_id: '', return_date: '{{ date("Y-m-d") }}', reason: '', items: [] },

                get filteredReturns() {
                    if (!this.searchQuery) return this.returns;
                    const q = this.searchQuery.toLowerCase();
                    return this.returns.filter(r =>
                        (r.return_number || '').toLowerCase().includes(q) ||
                        (r.supplier?.name || '').toLowerCase().includes(q)
                    );
                },

                formatRupiah(v) { return 'Rp ' + parseInt(v || 0).toLocaleString('id-ID'); },
                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                loadPOItems() {
                    const po = allPOs.find(o => o.id == this.form.purchase_order_id);
                    this.form.items = po ? po.items.map(i => ({ ...i, quantity: 1 })) : [];
                },

                async submitReturn() {
                    this.loading = true;
                    try {
                        const res = await fetch('/t/{{ $tenant }}/purchase/returns', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                            body: JSON.stringify(this.form)
                        });
                        const data = await res.json();
                        if (data.success) {
                            this.returns = data.returns;
                            this.showModal = false;
                            this.form = { purchase_order_id: '', return_date: '{{ date("Y-m-d") }}', reason: '', items: [] };
                            this.showToast(data.message);
                        } else {
                            this.showToast(data.message || 'Gagal.', 'error');
                        }
                    } catch(e) { this.showToast('Kesalahan jaringan.', 'error'); }
                    finally { this.loading = false; }
                },

                async deleteReturn(id) {
                    if (!confirm('Hapus data retur ini?')) return;
                    const res = await fetch(`/t/{{ $tenant }}/purchase/returns/${id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    if (data.success) { this.returns = data.returns; this.showToast(data.message); }
                    else { this.showToast(data.message, 'error'); }
                }
            };
        }
    </script>
</x-app-layout>
