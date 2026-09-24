<x-app-layout>
    <div class="space-y-6" x-data="crmTerminal()">
        
        <!-- Toast Notification -->
        <div x-show="toast.show" x-transition.opacity
             :class="toast.type === 'error' ? 'bg-red-900 border-red-800' : 'bg-zinc-900 border-zinc-700'"
             class="fixed top-4 right-4 z-[100] border text-white px-5 py-3 rounded-lg shadow-xl text-xs font-bold uppercase tracking-wider flex items-center gap-3 max-w-sm"
             x-cloak>
            <span x-text="toast.type === 'error' ? '⚠️' : '🎉'"></span>
            <span x-text="toast.message"></span>
            <button @click="toast.show = false" class="ml-auto font-black text-lg hover:opacity-70">×</button>
        </div>

        <!-- Stats Cards — 100% Alpine Reactive -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 select-none">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Pelanggan</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="customers.length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Member Loyalitas</span>
                <h2 class="text-3xl font-black mt-2 text-blue-500" x-text="customers.filter(c => c.customer_type === 'member').length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Pelanggan VIP</span>
                <h2 class="text-3xl font-black mt-2 text-amber-500" x-text="customers.filter(c => c.customer_type === 'vip').length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Poin Loyalitas</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" 
                    x-text="customers.reduce((s, c) => s + c.loyalty_points, 0).toLocaleString()"></h2>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="flex flex-col sm:flex-row gap-4 justify-between items-stretch sm:items-center">
            <div class="relative flex-1 max-w-lg">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-zinc-400">🔍</span>
                <input type="text" x-model="searchQuery" placeholder="Cari nama / no. HP / email pelanggan..." 
                       class="w-full pl-9 pr-4 py-2 text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md focus:outline-none focus:ring-1 focus:ring-black dark:focus:ring-white">
            </div>
            <button @click="showAddModal = true"
                    class="bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-3 px-6 rounded-md transition-colors whitespace-nowrap">
                Tambah Pelanggan
            </button>
        </div>

        <!-- Customer Table -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs select-none">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-850 border-b border-zinc-200 dark:border-zinc-800 font-bold text-zinc-500 uppercase tracking-wider">
                            <th class="p-4">Nama Pelanggan</th>
                            <th class="p-4">Kontak</th>
                            <th class="p-4 text-center">Tipe</th>
                            <th class="p-4 text-center">Total Transaksi</th>
                            <th class="p-4 text-center">Poin Loyalitas</th>
                            <th class="p-4">Bergabung Sejak</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 font-medium">
                        <template x-for="cust in filteredCustomers()" :key="cust.id">
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-850/50 transition">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-zinc-200 dark:bg-zinc-700 flex items-center justify-center font-black text-xs text-zinc-600 dark:text-zinc-300 shrink-0"
                                             x-text="cust.name.charAt(0).toUpperCase()">
                                        </div>
                                        <div>
                                            <span class="font-bold text-zinc-900 dark:text-zinc-100 block text-sm" x-text="cust.name"></span>
                                            <span class="text-[10px] text-zinc-400" x-text="cust.address ? cust.address.substring(0, 35) + '...' : '-'"></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="font-bold text-zinc-700 dark:text-zinc-300 block" x-text="cust.phone || '-'"></span>
                                    <span class="text-[10px] text-zinc-400" x-text="cust.email || '-'"></span>
                                </td>
                                <td class="p-4 text-center">
                                    <span :class="{
                                        'bg-amber-50 text-amber-700 border border-amber-200': cust.customer_type === 'vip',
                                        'bg-blue-50 text-blue-700 border border-blue-200': cust.customer_type === 'member',
                                        'bg-zinc-100 text-zinc-600 border border-zinc-200': cust.customer_type === 'regular'
                                    }" class="px-2.5 py-0.5 rounded-full text-[9px] uppercase tracking-wider font-extrabold"
                                       x-text="cust.customer_type">
                                    </span>
                                </td>
                                <td class="p-4 text-center font-black text-sm text-zinc-700 dark:text-zinc-300" 
                                    x-text="(cust.orders_count ?? 0) + ' txn'">
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <span class="text-amber-500 font-black text-sm" x-text="cust.loyalty_points.toLocaleString()"></span>
                                        <span class="text-[9px] text-zinc-400 font-bold">pts</span>
                                    </div>
                                </td>
                                <td class="p-4 text-zinc-500 text-xs" x-text="formatDate(cust.created_at)"></td>
                                <td class="p-4 text-right">
                                    <button @click="deleteCustomer(cust)" 
                                            :disabled="loading"
                                            class="border border-red-200 dark:border-red-950 hover:border-red-400 px-2.5 py-1.5 rounded font-bold text-red-500 hover:bg-red-50/50 text-[10px] uppercase tracking-wider transition-colors disabled:opacity-50">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredCustomers().length === 0">
                            <td colspan="7" class="p-12 text-center text-zinc-400">
                                <span class="text-3xl">👥</span>
                                <p class="text-xs font-semibold mt-2">Belum ada data pelanggan CRM terdaftar.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL TAMBAH PELANGGAN -->
        <div x-show="showAddModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg max-w-md w-full p-6" @click.outside="showAddModal = false">
                <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-zinc-800 dark:text-zinc-100">Tambah Pelanggan Baru</h3>
                    <button @click="showAddModal = false" class="text-zinc-400 hover:text-zinc-600 font-black text-lg">×</button>
                </div>

                <form id="addCustomerForm" @submit.prevent="submitAddCustomer($el)" class="space-y-4 text-xs font-semibold">
                    @csrf

                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Nama Lengkap Pelanggan</label>
                        <input type="text" name="name" required placeholder="Tuliskan nama lengkap..."
                               class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">No. Telepon / HP</label>
                            <input type="text" name="phone" placeholder="08xx-xxxx-xxxx"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Email</label>
                            <input type="email" name="email" placeholder="email@domain.com"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Alamat</label>
                        <textarea name="address" rows="2" placeholder="Tuliskan alamat lengkap..."
                                  class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black"></textarea>
                    </div>

                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Tipe / Tier Pelanggan</label>
                        <div class="grid grid-cols-3 gap-2">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="customer_type" value="regular" checked class="sr-only peer">
                                <span class="block text-center py-2 border border-zinc-200 dark:border-zinc-700 rounded-md text-[10px] font-bold uppercase peer-checked:bg-zinc-900 peer-checked:text-white peer-checked:border-zinc-900 transition-all">Regular</span>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="customer_type" value="member" class="sr-only peer">
                                <span class="block text-center py-2 border border-zinc-200 dark:border-zinc-700 rounded-md text-[10px] font-bold uppercase peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 transition-all">Member</span>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="customer_type" value="vip" class="sr-only peer">
                                <span class="block text-center py-2 border border-zinc-200 dark:border-zinc-700 rounded-md text-[10px] font-bold uppercase peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-500 transition-all">VIP</span>
                            </label>
                        </div>
                    </div>

                    <div x-show="formError" class="text-red-500 text-[10px] font-bold" x-text="formError"></div>

                    <div class="flex gap-3 pt-3 border-t border-zinc-100 dark:border-zinc-800">
                        <button type="button" @click="showAddModal = false"
                                class="w-1/2 border border-zinc-300 dark:border-zinc-700 rounded-md py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-600 hover:bg-zinc-50">
                            Batal
                        </button>
                        <button type="submit" :disabled="loading"
                                class="w-1/2 bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-2.5 rounded-md transition-colors disabled:opacity-60">
                            <span x-show="!loading">Daftarkan</span>
                            <span x-show="loading">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        function crmTerminal() {
            return {
                customers: {!! json_encode($customers) !!},
                searchQuery: '',
                showAddModal: false,
                loading: false,
                formError: '',
                toast: { show: false, message: '', type: 'success' },

                filteredCustomers() {
                    if (!this.searchQuery) return this.customers;
                    const q = this.searchQuery.toLowerCase();
                    return this.customers.filter(c =>
                        c.name.toLowerCase().includes(q)
                        || (c.phone && c.phone.includes(q))
                        || (c.email && c.email.toLowerCase().includes(q))
                    );
                },

                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                async submitAddCustomer(formEl) {
                    this.loading = true;
                    this.formError = '';
                    try {
                        const response = await fetch('{{ route("tenant.crm.customers.store", ["tenant" => request()->route("tenant")]) }}', {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: new FormData(formEl)
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.customers.unshift(data.data);
                            this.showAddModal = false;
                            formEl.reset();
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

                async deleteCustomer(cust) {
                    if (!confirm('Hapus data pelanggan "' + cust.name + '" dari CRM?')) return;
                    this.loading = true;
                    try {
                        const form = new FormData();
                        form.append('_method', 'DELETE');
                        form.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const response = await fetch(`/t/{{ request()->route('tenant') }}/crm/customers/${cust.id}`, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: form
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.customers = this.customers.filter(c => c.id !== cust.id);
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

                formatDate(dateString) {
                    if (!dateString) return '-';
                    return new Date(dateString).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                }
            };
        }
    </script>
</x-app-layout>
