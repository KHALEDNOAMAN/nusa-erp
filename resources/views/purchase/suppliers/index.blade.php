<x-app-layout>
    <div class="space-y-6" x-data="supplierTerminal()">
        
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
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 select-none">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Supplier Terdaftar</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="suppliers.length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Limit Kredit Supplier</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="formatRupiah(suppliers.reduce((s, sup) => s + parseFloat(sup.credit_limit), 0))"></h2>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center">
            <!-- Search -->
            <div class="relative flex-1 max-w-lg">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-zinc-400">🔍</span>
                <input type="text" x-model="searchQuery" placeholder="Cari nama / email / telepon supplier..." 
                       class="w-full pl-9 pr-4 py-2 text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md focus:outline-none focus:ring-1 focus:ring-black dark:focus:ring-white">
            </div>

            <!-- Create Supplier Trigger -->
            <button @click="openAddModal()" 
                    class="bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-3 px-6 rounded-md transition-colors whitespace-nowrap">
                Tambah Supplier
            </button>
        </div>

        <!-- Suppliers Table -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs select-none">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-850 border-b border-zinc-200 dark:border-zinc-800 font-bold text-zinc-500 uppercase tracking-wider">
                            <th class="p-4">Nama Supplier</th>
                            <th class="p-4">Kontak (Email / Telepon)</th>
                            <th class="p-4">Alamat</th>
                            <th class="p-4 text-center">Jatuh Tempo (Hari)</th>
                            <th class="p-4 text-right">Limit Kredit</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 font-medium">
                        <template x-for="sup in filteredSuppliers()" :key="sup.id">
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-850/50 transition">
                                <td class="p-4">
                                    <span class="font-bold text-zinc-900 dark:text-zinc-100 block text-sm" x-text="sup.name"></span>
                                </td>
                                <td class="p-4">
                                    <span class="block text-zinc-700 dark:text-zinc-300" x-text="sup.email || '-'"></span>
                                    <span class="text-[10px] text-zinc-400 font-bold mt-0.5 block" x-text="sup.phone || '-'"></span>
                                </td>
                                <td class="p-4">
                                    <span class="text-zinc-600 dark:text-zinc-400" x-text="sup.address || '-'"></span>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="font-bold text-zinc-800 dark:text-zinc-200" x-text="sup.payment_terms + ' Hari'"></span>
                                </td>
                                <td class="p-4 text-right font-black text-sm text-zinc-800 dark:text-zinc-200" x-text="formatRupiah(sup.credit_limit)"></td>
                                <td class="p-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button @click="editSupplier(sup)" :disabled="loading"
                                                class="border border-zinc-200 dark:border-zinc-800 hover:border-zinc-400 px-2.5 py-1.5 rounded font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50/50 text-[10px] uppercase transition-colors">
                                            Edit
                                        </button>
                                        <button @click="deleteSupplier(sup)" :disabled="loading"
                                                class="border border-red-200 dark:border-red-950 hover:border-red-400 px-2.5 py-1.5 rounded font-bold text-red-500 hover:bg-red-50/50 text-[10px] uppercase transition-colors disabled:opacity-50">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredSuppliers().length === 0">
                            <td colspan="6" class="p-12 text-center text-zinc-400">
                                <span class="text-3xl">📦</span>
                                <p class="text-xs font-semibold mt-2">Belum ada supplier terdaftar.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ADD / EDIT MODAL -->
        <div x-show="showModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg max-w-md w-full p-6" @click.outside="showModal = false">
                <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-zinc-800 dark:text-zinc-100" x-text="form.isEdit ? 'Edit Supplier' : 'Tambah Supplier Baru'"></h3>
                    <button @click="showModal = false" class="text-zinc-400 hover:text-zinc-650 font-black text-lg">×</button>
                </div>

                <form @submit.prevent="submitForm($el)" class="space-y-4 text-xs font-semibold">
                    <div x-show="formError" class="bg-red-900/10 border border-red-800/20 text-red-400 p-3 rounded text-[11px]" x-text="formError"></div>

                    <!-- Name -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Nama Supplier</label>
                        <input type="text" name="name" x-model="form.name" required placeholder="e.g. PT Maju Bersama"
                               class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    </div>

                    <!-- Email & Phone -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Email</label>
                            <input type="email" name="email" x-model="form.email" placeholder="supplier@mail.com"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">No. HP / Telepon</label>
                            <input type="text" name="phone" x-model="form.phone" placeholder="08xxxxxxxx"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                    </div>

                    <!-- Address -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Alamat Supplier</label>
                        <textarea name="address" x-model="form.address" rows="2" placeholder="Alamat lengkap supplier..."
                                  class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black"></textarea>
                    </div>

                    <!-- Payment Terms & Credit Limit -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Jatuh Tempo (Hari)</label>
                            <input type="number" name="payment_terms" x-model="form.payment_terms" min="0" placeholder="0 (COD)"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Limit Kredit (Rupiah)</label>
                            <input type="number" name="credit_limit" x-model="form.credit_limit" min="0" placeholder="0.00"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                    </div>

                    <!-- Submit Actions -->
                    <div class="mt-6 flex gap-3 pt-3 border-t border-zinc-100 dark:border-zinc-800">
                        <button type="button" @click="showModal = false" 
                                class="w-1/2 border border-zinc-300 dark:border-zinc-700 rounded-md py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-650 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800">
                            Batal
                        </button>
                        <button type="submit" :disabled="loading"
                                class="w-1/2 bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-2.5 rounded-md transition-colors disabled:opacity-50">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Alpine.js Supplier Coordinator -->
    <script>
        function supplierTerminal() {
            return {
                suppliers: {!! json_encode($suppliers) !!},
                searchQuery: '',
                showModal: false,
                loading: false,
                formError: '',
                toast: { show: false, message: '', type: 'success' },
                form: {
                    id: '',
                    name: '',
                    email: '',
                    phone: '',
                    address: '',
                    payment_terms: 0,
                    credit_limit: 0,
                    isEdit: false
                },

                filteredSuppliers() {
                    return this.suppliers.filter(s => {
                        const term = this.searchQuery.toLowerCase();
                        return s.name.toLowerCase().includes(term) || 
                               (s.email && s.email.toLowerCase().includes(term)) ||
                               (s.phone && s.phone.includes(term));
                    });
                },

                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                openAddModal() {
                    this.form = {
                        id: '',
                        name: '',
                        email: '',
                        phone: '',
                        address: '',
                        payment_terms: 0,
                        credit_limit: 0,
                        isEdit: false
                    };
                    this.formError = '';
                    this.showModal = true;
                },

                editSupplier(sup) {
                    this.form = {
                        id: sup.id,
                        name: sup.name,
                        email: sup.email || '',
                        phone: sup.phone || '',
                        address: sup.address || '',
                        payment_terms: sup.payment_terms,
                        credit_limit: sup.credit_limit,
                        isEdit: true
                    };
                    this.formError = '';
                    this.showModal = true;
                },

                async submitForm(formEl) {
                    this.loading = true;
                    this.formError = '';
                    try {
                        let url = `/t/{{ request()->route('tenant') }}/purchase/suppliers`;
                        if (this.form.isEdit) {
                            url += `/${this.form.id}`;
                        }
                        
                        const formData = new FormData(formEl);
                        if (this.form.isEdit) {
                            formData.append('_method', 'PUT');
                        }
                        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                        const response = await fetch(url, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: formData
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.suppliers = data.suppliers;
                            this.showModal = false;
                            this.showToast(data.message);
                        } else {
                            this.formError = data.message || 'Terjadi kesalahan.';
                        }
                    } catch (e) {
                        this.formError = 'Koneksi gagal. Silakan coba lagi.';
                    } finally {
                        this.loading = false;
                    }
                },

                async deleteSupplier(sup) {
                    if (!confirm(`Hapus supplier '${sup.name}'?`)) return;
                    this.loading = true;
                    try {
                        const form = new FormData();
                        form.append('_method', 'DELETE');
                        form.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                        const response = await fetch(`/t/{{ request()->route('tenant') }}/purchase/suppliers/${sup.id}`, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: form
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.suppliers = data.suppliers;
                            this.showToast(data.message);
                        } else {
                            this.showToast(data.message, 'error');
                        }
                    } catch (e) {
                        this.showToast('Gagal menghapus supplier.', 'error');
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
