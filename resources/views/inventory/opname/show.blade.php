<x-app-layout>
    @php $tenant = $currentTenant->slug; @endphp
    <div class="space-y-6" x-data="opnameDetail()">

        <!-- Toast -->
        <div x-show="toast.show" x-transition.opacity
             :class="toast.type === 'error' ? 'bg-red-900 border-red-800' : 'bg-green-800 border-green-700'"
             class="fixed top-4 right-4 z-[100] border text-white px-5 py-3 rounded-lg shadow-xl text-xs font-bold uppercase tracking-wider flex items-center gap-3 max-w-sm" x-cloak>
            <span x-text="toast.type === 'error' ? '⚠️' : '✅'"></span>
            <span x-text="toast.message"></span>
            <button @click="toast.show = false" class="ml-auto font-black text-lg hover:opacity-70">×</button>
        </div>

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('tenant.inventory.opname.index', $tenant) }}" class="text-xs text-zinc-400 hover:text-zinc-600">← Kembali ke Daftar</a>
                </div>
                <h1 class="text-xl font-black mt-1 text-zinc-800 dark:text-zinc-100">
                    Sesi Stock Opname: <span class="font-mono text-blue-600">{{ $opname->session_number }}</span>
                </h1>
                <div class="flex items-center gap-3 mt-1 text-xs text-zinc-500">
                    <span>📦 Gudang: <strong>{{ $opname->warehouse->name }}</strong></span>
                    <span>·</span>
                    <span>📅 {{ $opname->opname_date->format('d M Y') }}</span>
                    <span>·</span>
                    <span class="font-bold @if($opname->status==='finalized') text-green-600 @else text-amber-600 @endif">
                        {{ $opname->status === 'finalized' ? '✓ Terfinalisasi' : '⏳ ' . ucfirst($opname->status) }}
                    </span>
                </div>
            </div>
            @if($opname->status !== 'finalized')
            <button @click="finalizeOpname()"
                    class="bg-green-600 text-white text-xs font-bold uppercase tracking-wider px-5 py-2.5 rounded-md hover:bg-green-700 flex items-center gap-2">
                ✓ Finalisasi &amp; Sesuaikan Stok
            </button>
            @else
            <div class="text-xs text-zinc-500 text-right">
                Difinalisasi oleh: <strong>{{ $opname->finalizedBy?->name ?? '-' }}</strong><br>
                {{ $opname->finalized_at?->format('d M Y H:i') }}
            </div>
            @endif
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @php
                $total = $opname->items->count();
                $counted = $opname->items->whereNotNull('physical_quantity')->count();
                $surplus = $opname->items->where('difference', '>', 0)->count();
                $deficit = $opname->items->where('difference', '<', 0)->count();
            @endphp
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-4 rounded-lg text-center">
                <div class="text-[10px] text-zinc-400 font-bold uppercase mb-1">Total Produk</div>
                <div class="text-2xl font-black text-zinc-800 dark:text-zinc-100">{{ $total }}</div>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-4 rounded-lg text-center">
                <div class="text-[10px] text-zinc-400 font-bold uppercase mb-1">Sudah Dihitung</div>
                <div class="text-2xl font-black text-blue-600">{{ $counted }}</div>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-4 rounded-lg text-center">
                <div class="text-[10px] text-zinc-400 font-bold uppercase mb-1">Surplus (+)</div>
                <div class="text-2xl font-black text-green-600">{{ $surplus }}</div>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-4 rounded-lg text-center">
                <div class="text-[10px] text-zinc-400 font-bold uppercase mb-1">Defisit (−)</div>
                <div class="text-2xl font-black text-red-500">{{ $deficit }}</div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-100 dark:border-zinc-800 flex justify-between items-center">
                <h3 class="text-xs font-black uppercase tracking-wider">Daftar Item Hitungan</h3>
                <div class="relative">
                    <input type="text" x-model="searchItem" placeholder="Cari produk..."
                           class="text-xs px-3 py-1.5 border border-zinc-200 dark:border-zinc-700 rounded-md bg-white dark:bg-zinc-800 focus:outline-none focus:ring-1 focus:ring-black w-48">
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-950 border-b border-zinc-100 dark:border-zinc-800">
                        <tr>
                            <th class="text-left px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Produk</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Stok Sistem</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Stok Fisik</th>
                            <th class="text-right px-4 py-3 text-[10px] font-black uppercase tracking-wider text-zinc-500">Selisih</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-if="filteredItems.length === 0">
                            <tr><td colspan="4" class="text-center py-8 text-zinc-400 text-xs">Tidak ada produk ditemukan.</td></tr>
                        </template>
                        <template x-for="item in filteredItems" :key="item.id">
                            <tr class="border-b border-zinc-50 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800/30">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-zinc-800 dark:text-zinc-200" x-text="item.product?.name ?? 'Produk #' + item.product_id"></div>
                                    <div class="text-[10px] text-zinc-400" x-text="item.product?.sku ?? ''"></div>
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-zinc-600 dark:text-zinc-300" x-text="parseFloat(item.system_quantity).toFixed(0)"></td>
                                <td class="px-4 py-3 text-right">
                                    @if($opname->status !== 'finalized')
                                    <input type="number" min="0" step="0.01"
                                           :value="item.physical_quantity ?? ''"
                                           @change="updateItem(item, $event.target.value)"
                                           class="w-24 text-right text-xs border border-zinc-200 dark:border-zinc-700 rounded px-2 py-1 bg-white dark:bg-zinc-800 focus:outline-none focus:ring-1 focus:ring-blue-400"
                                           placeholder="Input qty">
                                    @else
                                    <span class="font-mono font-bold" x-text="item.physical_quantity !== null ? parseFloat(item.physical_quantity).toFixed(0) : '-'"></span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold">
                                    <template x-if="item.difference !== null">
                                        <span :class="{
                                            'text-green-600': parseFloat(item.difference) > 0,
                                            'text-red-500': parseFloat(item.difference) < 0,
                                            'text-zinc-400': parseFloat(item.difference) === 0
                                        }" x-text="(parseFloat(item.difference) >= 0 ? '+' : '') + parseFloat(item.difference).toFixed(0)"></span>
                                    </template>
                                    <template x-if="item.difference === null">
                                        <span class="text-zinc-300 text-xs">—</span>
                                    </template>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        function opnameDetail() {
            return {
                items: {!! json_encode($opname->items) !!},
                searchItem: '',
                loading: false,
                toast: { show: false, message: '', type: 'success' },

                get filteredItems() {
                    if (!this.searchItem) return this.items;
                    const q = this.searchItem.toLowerCase();
                    return this.items.filter(i =>
                        (i.product?.name || '').toLowerCase().includes(q) ||
                        (i.product?.sku || '').toLowerCase().includes(q)
                    );
                },

                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                async updateItem(item, value) {
                    if (value === '' || value === null) return;
                    try {
                        const res = await fetch(`/t/{{ $tenant }}/inventory/opname/{{ $opname->id }}/items/${item.id}`, {
                            method: 'PUT',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                            body: JSON.stringify({ physical_quantity: parseFloat(value) })
                        });
                        const data = await res.json();
                        if (data.success) {
                            const idx = this.items.findIndex(i => i.id === item.id);
                            if (idx !== -1) {
                                this.items[idx].physical_quantity = data.item.physical_quantity;
                                this.items[idx].difference = data.item.difference;
                            }
                        } else {
                            this.showToast(data.message || 'Gagal update.', 'error');
                        }
                    } catch(e) {
                        this.showToast('Kesalahan jaringan.', 'error');
                    }
                },

                async finalizeOpname() {
                    const uncounted = this.items.filter(i => i.physical_quantity === null).length;
                    const msg = uncounted > 0
                        ? `Masih ada ${uncounted} produk yang belum dihitung. Finalisasi sekarang? (Produk yang belum dihitung akan diabaikan)`
                        : 'Finalisasi sesi ini? Stok sistem akan disesuaikan dengan hasil hitungan fisik.';
                    if (!confirm(msg)) return;

                    try {
                        const res = await fetch(`/t/{{ $tenant }}/inventory/opname/{{ $opname->id }}/finalize`, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
                        });
                        const data = await res.json();
                        if (data.success) {
                            this.showToast(data.message);
                            setTimeout(() => window.location.reload(), 1500);
                        } else {
                            this.showToast(data.message, 'error');
                        }
                    } catch(e) {
                        this.showToast('Kesalahan jaringan.', 'error');
                    }
                }
            };
        }
    </script>
</x-app-layout>
