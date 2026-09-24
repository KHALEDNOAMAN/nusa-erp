<x-app-layout>
    <div class="space-y-6" x-data="inventoryTerminal()">
        
        <!-- Toast Notification (AJAX live) -->
        <div x-show="toast.show" x-transition.opacity
             :class="toast.type === 'error' ? 'bg-red-900 border-red-800' : 'bg-zinc-900 border-zinc-700'"
             class="fixed top-4 right-4 z-[100] border text-white px-5 py-3 rounded-lg shadow-xl text-xs font-bold uppercase tracking-wider flex items-center gap-3 max-w-sm"
             x-cloak>
            <span x-text="toast.type === 'error' ? '⚠️' : '🎉'"></span>
            <span x-text="toast.message"></span>
            <button @click="toast.show = false" class="ml-auto font-black text-lg hover:opacity-70">×</button>
        </div>

        <!-- Top Overview Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 select-none">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Item Produk</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="products.length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Stok Kumulatif</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="sumTotalStock()"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Produk Stok Menipis</span>
                <h2 class="text-3xl font-black mt-2 text-red-500" x-text="countLowStock()"></h2>
            </div>
        </div>

        <!-- Filter & Actions Bar -->
        <div class="flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center">
            <!-- Search & Cat Filter -->
            <div class="flex flex-1 flex-wrap gap-4 max-w-2xl">
                <div class="relative flex-1 min-w-[200px]">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-zinc-400">🔍</span>
                    <input type="text" x-model="searchQuery" placeholder="Cari SKU / nama produk..." 
                           class="w-full pl-9 pr-4 py-2 text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md focus:outline-none focus:ring-1 focus:ring-black dark:focus:ring-white">
                </div>
                <select x-model="activeCategory" class="text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    <option value="all">Semua Kategori</option>
                    <template x-for="cat in categories" :key="cat.id">
                        <option :value="cat.id" x-text="cat.name"></option>
                    </template>
                </select>
                <label class="inline-flex items-center text-xs font-semibold text-zinc-600 dark:text-zinc-400 cursor-pointer select-none gap-2 px-3 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2">
                    <input type="checkbox" x-model="showOnlyLowStock" class="rounded text-black focus:ring-0 bg-transparent border-zinc-300 dark:border-zinc-700">
                    <span class="flex items-center gap-1">⚠️ <span class="hidden sm:inline">Stok</span> Kritis</span>
                </label>
            </div>

            <!-- Add Product Button -->
            <button @click="openAddModal()" 
                    class="bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-3 px-6 rounded-md transition-colors whitespace-nowrap">
                Tambah Produk
            </button>
        </div>

        <!-- Main Product Table -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs select-none">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-850 border-b border-zinc-200 dark:border-zinc-800 font-bold text-zinc-500 uppercase tracking-wider">
                            <th class="p-4">Info Produk & SKU</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4 text-right">Harga Beli</th>
                            <th class="p-4 text-right">Harga Jual</th>
                            <th class="p-4 text-center">Stok</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 font-medium">
                        <template x-for="prod in filteredProducts()" :key="prod.id">
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-850/50 transition">
                                <td class="p-4">
                                    <span class="font-bold text-zinc-900 dark:text-zinc-100 block text-sm" x-text="prod.name"></span>
                                    <span class="text-[10px] text-zinc-400 font-bold" x-text="'SKU: ' + prod.sku"></span>
                                </td>
                                <td class="p-4 text-zinc-600 dark:text-zinc-400" x-text="prod.category ? prod.category.name : 'Umum'"></td>
                                <td class="p-4 text-right font-semibold" x-text="formatRupiah(prod.cost_price)"></td>
                                <td class="p-4 text-right font-black" x-text="formatRupiah(prod.selling_price)"></td>
                                <td class="p-4 text-center">
                                    <div class="inline-flex items-center gap-2">
                                        <span :class="getStockBadgeClass(prod)" 
                                              class="px-2 py-0.5 rounded-full font-bold text-[10px]"
                                              x-text="prod.total_stock">
                                        </span>
                                        <span class="text-[10px] text-zinc-400" x-text="prod.unit ? prod.unit.name : 'pcs'"></span>
                                    </div>
                                </td>
                                <td class="p-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <!-- Adjust Stock Button -->
                                        <button @click="openAdjustModal(prod)" 
                                                class="border border-zinc-200 dark:border-zinc-800 hover:border-zinc-400 px-2.5 py-1.5 rounded font-bold hover:bg-zinc-50 dark:hover:bg-zinc-800 text-[10px] uppercase transition-colors">
                                            Penyesuaian
                                        </button>
                                        <!-- Edit Button -->
                                        <button @click="openEditModal(prod)" 
                                                class="border border-zinc-200 dark:border-zinc-800 hover:border-zinc-400 px-2.5 py-1.5 rounded font-bold hover:bg-zinc-50 dark:hover:bg-zinc-800 text-[10px] uppercase transition-colors">
                                            Edit
                                        </button>
                                        <!-- Delete AJAX -->
                                        <button @click="deleteProduct(prod)" :disabled="loading"
                                                class="border border-red-200 dark:border-red-950 hover:border-red-400 px-2.5 py-1.5 rounded font-bold text-red-500 hover:bg-red-50/50 text-[10px] uppercase transition-colors disabled:opacity-50">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <!-- Empty State -->
                        <tr x-show="filteredProducts().length === 0">
                            <td colspan="6" class="p-12 text-center text-zinc-400">
                                <span class="text-3xl">📦</span>
                                <p class="text-xs font-semibold mt-2">Belum ada produk terdaftar atau tidak sesuai kata kunci.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL 1: TAMBAH / EDIT PRODUK -->
        <div x-show="showAddModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg max-w-lg w-full p-6" @click.outside="showAddModal = false">
                <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-zinc-800 dark:text-zinc-100" x-text="editMode ? 'Edit Detail Produk' : 'Tambah Produk Baru'"></h3>
                    <button @click="showAddModal = false" class="text-zinc-400 hover:text-zinc-655 font-black text-lg">×</button>
                </div>

                <form :action="editMode ? '{{ route("tenant.inventory.products.update", ["tenant" => request()->route("tenant"), "product" => ":id"]) }}'.replace(':id', activeProduct.id) : '{{ route("tenant.inventory.products.store", ["tenant" => request()->route("tenant")]) }}'" 
                      method="POST" class="space-y-4 text-xs font-semibold"
                      @submit.prevent="submitProductForm($el)">
                    @csrf
                    <template x-if="editMode">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Name -->
                        <div class="col-span-2">
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Nama Produk</label>
                            <input type="text" name="name" x-model="form.name" required
                                   class="w-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <!-- SKU -->
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Kode SKU</label>
                            <input type="text" name="sku" x-model="form.sku" required
                                   class="w-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <!-- Unit -->
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Satuan Unit</label>
                            <select name="unit_id" x-model="form.unit_id" required
                                    class="w-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                                <option value="">Pilih Satuan</option>
                                <template x-for="un in units" :key="un.id">
                                    <option :value="un.id" x-text="un.name"></option>
                                </template>
                            </select>
                        </div>
                        <!-- Category -->
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Kategori</label>
                            <select name="category_id" x-model="form.category_id" required
                                    class="w-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                                <option value="">Pilih Kategori</option>
                                <template x-for="cat in categories" :key="cat.id">
                                    <option :value="cat.id" x-text="cat.name"></option>
                                </template>
                            </select>
                        </div>
                        <!-- Min Stock -->
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Stok Minimum</label>
                            <input type="number" name="min_stock" x-model="form.min_stock" required min="0"
                                   class="w-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <!-- Cost Price -->
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Harga Beli (Modal)</label>
                            <input type="number" name="cost_price" x-model="form.cost_price" required min="0"
                                   class="w-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <!-- Selling Price -->
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Harga Jual</label>
                            <input type="number" name="selling_price" x-model="form.selling_price" required min="0"
                                   class="w-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <!-- Initial Stock (Only visible in Create Mode) -->
                        <div x-show="!editMode" class="col-span-2">
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Stok Awal (Gudang Utama)</label>
                            <input type="number" name="initial_stock" x-model="form.initial_stock" :required="!editMode" min="0"
                                   class="w-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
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
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL 2: PENYESUAIAN STOK -->
        <div x-show="showAdjustModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg max-w-md w-full p-6" @click.outside="showAdjustModal = false">
                <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
                    <div>
                        <h3 class="font-bold text-sm uppercase tracking-wider text-zinc-800 dark:text-zinc-100">Penyesuaian Stok Manual</h3>
                        <p class="text-[10px] text-zinc-400 mt-1" x-text="activeProduct.name + ' (Stok: ' + activeProduct.total_stock + ')'"></p>
                    </div>
                    <button @click="showAdjustModal = false" class="text-zinc-400 hover:text-zinc-655 font-black text-lg">×</button>
                </div>

                <form :action="'{{ route("tenant.inventory.products.adjust-stock", ["tenant" => request()->route("tenant"), "product" => ":id"]) }}'.replace(':id', activeProduct.id)" 
                      method="POST" class="space-y-4 text-xs font-semibold"
                      @submit.prevent="submitAdjustStock($el)">
                    @csrf

                    <!-- Adjust Type -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Tipe Penyesuaian</label>
                        <select name="type" required class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                            <option value="in">📈 Stok Masuk (Penambahan)</option>
                            <option value="out">📉 Stok Keluar (Pengurangan)</option>
                        </select>
                    </div>

                    <!-- Quantity -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Jumlah Kuantitas</label>
                        <input type="number" step="0.01" name="quantity" required min="0.01"
                               class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Keterangan / Catatan</label>
                        <textarea name="notes" rows="3" required placeholder="Alasan penyesuaian (misal: Barang Rusak, Stock Opname bulanan)..."
                                  class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black"></textarea>
                    </div>

                    <!-- Submit Actions -->
                    <div class="mt-6 flex gap-3 pt-3 border-t border-zinc-100 dark:border-zinc-800">
                        <button type="button" @click="showAdjustModal = false" 
                                class="w-1/2 border border-zinc-300 dark:border-zinc-700 rounded-md py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-650 hover:bg-zinc-50">
                            Batal
                        </button>
                        <button type="submit" 
                                class="w-1/2 bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-2.5 rounded-md transition-colors">
                            Simpan Penyesuaian
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Alpine.js Inventory State Coordination -->
    <script>
        function inventoryTerminal() {
            return {
                products: {!! json_encode($products) !!},
                categories: {!! json_encode($categories) !!},
                units: {!! json_encode($units) !!},
                searchQuery: '',
                activeCategory: 'all',
                showOnlyLowStock: false,
                showAddModal: false,
                showAdjustModal: false,
                editMode: false,
                activeProduct: {},
                loading: false,
                formError: '',
                toast: { show: false, message: '', type: 'success' },
                form: {
                    name: '',
                    sku: '',
                    category_id: '',
                    unit_id: '',
                    cost_price: 0,
                    selling_price: 0,
                    min_stock: 0,
                    initial_stock: 0
                },

                filteredProducts() {
                    return this.products.filter(p => {
                        const matchSearch = p.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                                            p.sku.toLowerCase().includes(this.searchQuery.toLowerCase());
                        const matchCat = this.activeCategory === 'all' || p.category_id === parseInt(this.activeCategory);
                        const matchLowStock = !this.showOnlyLowStock || parseFloat(p.total_stock || 0) <= parseFloat(p.min_stock || 0);
                        return matchSearch && matchCat && matchLowStock;
                    });
                },

                sumTotalStock() {
                    return this.products.reduce((sum, p) => sum + parseFloat(p.total_stock || 0), 0);
                },

                countLowStock() {
                    return this.products.filter(p => parseFloat(p.total_stock || 0) <= parseFloat(p.min_stock || 0)).length;
                },

                getStockBadgeClass(product) {
                    const stock = parseFloat(product.total_stock || 0);
                    const min = parseFloat(product.min_stock || 0);
                    
                    if (stock === 0) {
                        return 'bg-red-50 text-red-700 dark:bg-red-950/20 dark:text-red-400 border border-red-200 dark:border-red-900';
                    }
                    if (stock <= min) {
                        return 'bg-yellow-50 text-yellow-700 dark:bg-yellow-950/20 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-900';
                    }
                    return 'bg-green-50 text-green-700 dark:bg-green-950/20 dark:text-green-400 border border-green-200 dark:border-green-900';
                },

                openAddModal() {
                    this.editMode = false;
                    this.form = {
                        name: '',
                        sku: 'SKU-' + Math.random().toString(36).substr(2, 6).toUpperCase(),
                        category_id: this.categories.length > 0 ? this.categories[0].id : '',
                        unit_id: this.units.length > 0 ? this.units[0].id : '',
                        cost_price: 0,
                        selling_price: 0,
                        min_stock: 5,
                        initial_stock: 0
                    };
                    this.showAddModal = true;
                },

                openEditModal(product) {
                    this.editMode = true;
                    this.activeProduct = product;
                    this.form = {
                        name: product.name,
                        sku: product.sku,
                        category_id: product.category_id,
                        unit_id: product.unit_id,
                        cost_price: parseInt(product.cost_price),
                        selling_price: parseInt(product.selling_price),
                        min_stock: product.min_stock,
                        initial_stock: 0 // Not editable
                    };
                    this.showAddModal = true;
                },

                openAdjustModal(product) {
                    this.activeProduct = product;
                    this.showAdjustModal = true;
                },

                confirmDelete(form) {
                    if (confirm('Apakah Anda yakin ingin menghapus produk ini secara permanen?')) {
                        form.submit();
                    }
                },

                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                async submitProductForm(formEl) {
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
                            if (!this.editMode) {
                                this.products.unshift(data.data);
                            } else {
                                const idx = this.products.findIndex(p => p.id === data.data.id);
                                if (idx !== -1) this.products.splice(idx, 1, data.data);
                            }
                            this.showAddModal = false;
                            this.showToast(data.message);
                        } else {
                            this.formError = data.message || 'Terjadi kesalahan.';
                            this.showToast(data.message, 'error');
                        }
                    } catch (e) {
                        this.showToast('Koneksi gagal.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                async submitAdjustStock(formEl) {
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
                            const idx = this.products.findIndex(p => p.id === this.activeProduct.id);
                            if (idx !== -1) this.products[idx].total_stock = data.total_stock;
                            this.showAdjustModal = false;
                            formEl.reset();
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

                async deleteProduct(prod) {
                    if (!confirm('Hapus produk "' + prod.name + '"?')) return;
                    this.loading = true;
                    try {
                        const form = new FormData();
                        form.append('_method', 'DELETE');
                        form.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const response = await fetch(`/t/{{ request()->route('tenant') }}/inventory/products/${prod.id}`, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: form
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.products = this.products.filter(p => p.id !== prod.id);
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

                formatRupiah(number) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(number);
                }
            };
        }
    </script>
</x-app-layout>
