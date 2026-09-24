<x-app-layout>
    <div class="space-y-6" x-data="purchaseTerminal()">
        
        <!-- Toast Notification (AJAX live) -->
        <div x-show="toast.show" x-transition.opacity
             :class="toast.type === 'error' ? 'bg-red-900 border-red-800' : 'bg-zinc-900 border-zinc-700'"
             class="fixed top-4 right-4 z-[100] border text-white px-5 py-3 rounded-lg shadow-xl text-xs font-bold uppercase tracking-wider flex items-center gap-3 max-w-sm"
             x-cloak>
            <span x-text="toast.type === 'error' ? '⚠️' : '🎉'"></span>
            <span x-text="toast.message"></span>
            <button @click="toast.show = false" class="ml-auto font-black text-lg hover:opacity-70">×</button>
        </div>

        <!-- Summary Stats Cards — 100% Alpine Reactive -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 select-none">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Pengeluaran Pengadaan</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="formatRupiah(orders.reduce((s, o) => s + parseFloat(o.total), 0))"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Transaksi PO</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="orders.length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">PO Diterima &amp; Selesai</span>
                <h2 class="text-3xl font-black mt-2 text-green-500" x-text="orders.filter(o => o.status === 'received').length"></h2>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center">
            <!-- Search -->
            <div class="relative flex-1 max-w-lg">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-zinc-400">🔍</span>
                <input type="text" x-model="searchQuery" placeholder="Cari nomor PO / supplier..." 
                       class="w-full pl-9 pr-4 py-2 text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md focus:outline-none focus:ring-1 focus:ring-black dark:focus:ring-white">
            </div>

            <!-- Create PO Trigger -->
            <button @click="openAddModal()" 
                    class="bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-3 px-6 rounded-md transition-colors whitespace-nowrap">
                Tambah Order Pembelian
            </button>
        </div>

        <!-- Orders Table -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs select-none">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-850 border-b border-zinc-200 dark:border-zinc-800 font-bold text-zinc-500 uppercase tracking-wider">
                            <th class="p-4">No. PO / Tanggal</th>
                            <th class="p-4">Penyuplai (Supplier)</th>
                            <th class="p-4">Tipe Barang</th>
                            <th class="p-4 text-center">Status Barang</th>
                            <th class="p-4 text-center">Status Bayar</th>
                            <th class="p-4 text-right">Total Tagihan</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 font-medium">
                        <template x-for="ord in filteredOrders()" :key="ord.id">
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-850/50 transition">
                                <td class="p-4">
                                    <span class="font-bold text-zinc-900 dark:text-zinc-100 block text-sm" x-text="ord.order_number"></span>
                                    <span class="text-[10px] text-zinc-400 font-bold" x-text="formatDate(ord.order_date)"></span>
                                </td>
                                <td class="p-4 text-zinc-700 dark:text-zinc-300" x-text="ord.supplier ? ord.supplier.name : '-'"></td>
                                <td class="p-4 text-zinc-650 dark:text-zinc-450">Pengadaan Barang</td>
                                <td class="p-4 text-center">
                                    <span :class="ord.status === 'received' ? 'bg-green-50 text-green-700 dark:bg-green-950/20 dark:text-green-400 border border-green-200' : 'bg-zinc-100 text-zinc-600'" 
                                          class="px-2 py-0.5 rounded-full text-[9px] uppercase tracking-wider font-bold"
                                          x-text="ord.status">
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <span :class="ord.payment_status === 'paid' ? 'bg-zinc-900 text-white dark:bg-white dark:text-black font-bold' : 'border border-zinc-200 text-zinc-500'" 
                                          class="px-2 py-0.5 rounded text-[9px] uppercase tracking-wider"
                                          x-text="ord.payment_status">
                                    </span>
                                </td>
                                <td class="p-4 text-right font-black text-sm" x-text="formatRupiah(ord.total)"></td>
                                <td class="p-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <!-- View Detail / PO Invoice -->
                                        <a :href="'{{ route("tenant.purchase.orders.show", ["tenant" => request()->route("tenant"), "order" => ":id"]) }}'.replace(':id', ord.id)" 
                                           class="border border-zinc-200 dark:border-zinc-800 hover:border-zinc-400 px-2.5 py-1.5 rounded font-bold hover:bg-zinc-50 dark:hover:bg-zinc-800 text-[10px] uppercase transition-colors inline-block text-center">
                                            Faktur / Detail
                                        </a>
                                        <!-- Delete AJAX -->
                                        <button @click="deleteOrder(ord)" :disabled="loading"
                                                class="border border-red-200 dark:border-red-950 hover:border-red-400 px-2.5 py-1.5 rounded font-bold text-red-500 hover:bg-red-50/50 text-[10px] uppercase transition-colors disabled:opacity-50">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <!-- Empty State -->
                        <tr x-show="filteredOrders().length === 0">
                            <td colspan="7" class="p-12 text-center text-zinc-400">
                                <span class="text-3xl">📝</span>
                                <p class="text-xs font-semibold mt-2">Belum ada transaksi pembelian restock.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL INPUT PO BARU -->
        <div x-show="showAddModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg max-w-md w-full p-6" @click.outside="showAddModal = false">
                <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-zinc-800 dark:text-zinc-100">Tambah Order Pembelian Baru</h3>
                    <button @click="showAddModal = false" class="text-zinc-400 hover:text-zinc-650 font-black text-lg">×</button>
                </div>

                <form action="{{ route('tenant.purchase.orders.store', ['tenant' => request()->route('tenant')]) }}" 
                      method="POST" class="space-y-4 text-xs font-semibold"
                      @submit.prevent="submitAddOrder($el)">
                    @csrf

                    <!-- Supplier Selection -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Pilih Penyuplai (Supplier)</label>
                        <select name="supplier_id" required class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                            <option value="">Pilih Supplier</option>
                            <template x-for="sup in suppliers" :key="sup.id">
                                <option :value="sup.id" x-text="sup.name"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Product Selection -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Pilih Produk Barang</label>
                        <select name="product_id" required class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                            <option value="">Pilih Produk</option>
                            <template x-for="prod in products" :key="prod.id">
                                <option :value="prod.id" x-text="prod.name + ' (Stok: ' + prod.total_stock + ')'"></option>
                            </template>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Qty -->
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Jumlah Kuantiti</label>
                            <input type="number" name="quantity" required min="0.01" step="0.01"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <!-- Price -->
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Harga Beli Satuan (Modal)</label>
                            <input type="number" name="unit_price" required min="0"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                    </div>

                    <!-- Submit Actions -->
                    <div class="mt-6 flex gap-3 pt-3 border-t border-zinc-100 dark:border-zinc-800">
                        <button type="button" @click="showAddModal = false" 
                                class="w-1/2 border border-zinc-300 dark:border-zinc-700 rounded-md py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-650 hover:bg-zinc-50">
                            Batal
                        </button>
                        <button type="submit" 
                                class="w-1/2 bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-2.5 rounded-md transition-colors">
                            Simpan Order PO
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Alpine.js Purchase State Coordinator -->
    <script>
        function purchaseTerminal() {
            return {
                orders: {!! json_encode($orders) !!},
                suppliers: {!! json_encode($suppliers) !!},
                products: {!! json_encode($products) !!},
                searchQuery: '',
                showAddModal: false,
                loading: false,
                formError: '',
                toast: { show: false, message: '', type: 'success' },

                filteredOrders() {
                    return this.orders.filter(o => {
                        const supName = o.supplier ? o.supplier.name.toLowerCase() : '';
                        return o.order_number.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                               supName.includes(this.searchQuery.toLowerCase());
                    });
                },

                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                openAddModal() {
                    this.showAddModal = true;
                },

                async submitAddOrder(formEl) {
                    this.loading = true;
                    this.formError = '';
                    try {
                        const response = await fetch(formEl.action, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: new FormData(formEl)
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.orders.unshift(data.data);
                            this.showAddModal = false;
                            formEl.reset();
                            this.showToast(data.message);
                        } else {
                            this.formError = data.message || 'Terjadi kesalahan.';
                        }
                    } catch (e) {
                        this.formError = 'Koneksi gagal.';
                    } finally {
                        this.loading = false;
                    }
                },

                async deleteOrder(ord) {
                    if (!confirm('Hapus PO #' + ord.order_number + '?')) return;
                    this.loading = true;
                    try {
                        const form = new FormData();
                        form.append('_method', 'DELETE');
                        form.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const response = await fetch(`/t/{{ request()->route('tenant') }}/purchase/orders/${ord.id}`, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: form
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.orders = this.orders.filter(o => o.id !== ord.id);
                            this.showToast(data.message);
                        } else {
                            this.showToast(data.message, 'error');
                        }
                    } catch (e) {
                        this.showToast('Koneksi gagal.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                confirmDelete(form) {
                    if (confirm('Apakah Anda yakin ingin menghapus transaksi pembelian PO ini?')) {
                        form.submit();
                    }
                },

                formatRupiah(number) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(number);
                },

                formatDate(dateString) {
                    if (!dateString) return '';
                    const d = new Date(dateString);
                    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                }
            };
        }
    </script>
</x-app-layout>
