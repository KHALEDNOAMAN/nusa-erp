<x-app-layout>
    <div class="space-y-6" x-data="financeTerminal()">
        
        <!-- Toast Notification (AJAX live) -->
        <div x-show="toast.show" x-transition.opacity
             :class="toast.type === 'error' ? 'bg-red-900 border-red-800' : 'bg-zinc-900 border-zinc-700'"
             class="fixed top-4 right-4 z-[100] border text-white px-5 py-3 rounded-lg shadow-xl text-xs font-bold uppercase tracking-wider flex items-center gap-3 max-w-sm"
             x-cloak>
            <span x-text="toast.type === 'error' ? '⚠️' : '🎉'"></span>
            <span x-text="toast.message"></span>
            <button @click="toast.show = false" class="ml-auto font-black text-lg hover:opacity-70">×</button>
        </div>

        <!-- Summary stats — 100% Alpine Reactive -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 select-none">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Kas Aktif</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="formatRupiah(accounts.reduce((s, a) => s + parseFloat(a.balance), 0))"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Pemasukan</span>
                <h2 class="text-3xl font-black mt-2 text-green-500" x-text="formatRupiah(transactions.filter(t => t.type === 'income').reduce((s, t) => s + parseFloat(t.amount), 0))"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Pengeluaran</span>
                <h2 class="text-3xl font-black mt-2 text-red-500" x-text="formatRupiah(transactions.filter(t => t.type === 'expense').reduce((s, t) => s + parseFloat(t.amount), 0))"></h2>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <!-- LEFT PANEL: Daftar Rekening Kas -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-6 space-y-4 select-none">
                <div class="flex justify-between items-center">
                    <h3 class="text-xs font-black uppercase tracking-wider text-zinc-800 dark:text-zinc-150">Rekening Kas & Bank</h3>
                    <button @click="openManageAccountsModal()" class="text-[10px] text-zinc-400 hover:text-black dark:hover:text-white font-bold uppercase tracking-widest">
                        Kelola
                    </button>
                </div>
                <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    <template x-for="acc in accounts" :key="acc.id">
                        <div class="flex justify-between items-center py-3">
                            <div>
                                <span class="font-bold text-zinc-800 dark:text-zinc-100 text-sm block" x-text="acc.name"></span>
                                <span class="text-[9px] uppercase tracking-widest font-bold text-zinc-400" x-text="acc.type"></span>
                            </div>
                            <strong class="text-zinc-900 dark:text-white text-sm" x-text="formatRupiah(acc.balance)"></strong>
                        </div>
                    </template>
                </div>
            </div>

            <!-- RIGHT PANEL: Buku Besar Transaksi -->
            <div class="lg:col-span-2 space-y-4">
                <!-- Search & Filters -->
                <div class="flex flex-col sm:flex-row gap-4 justify-between items-stretch sm:items-center">
                    <div class="relative flex-1 max-w-md">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-zinc-400">🔍</span>
                        <input type="text" x-model="searchQuery" placeholder="Cari keterangan transaksi..." 
                               class="w-full pl-9 pr-4 py-2 text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md focus:outline-none focus:ring-1 focus:ring-black dark:focus:ring-white">
                    </div>
                    
                    <div class="flex gap-2">
                        <button @click="openManageCategoriesModal()" 
                                class="border border-zinc-200 dark:border-zinc-800 hover:border-zinc-400 dark:hover:border-zinc-650 bg-white dark:bg-zinc-900 text-zinc-700 dark:text-zinc-300 font-bold text-xs uppercase tracking-widest py-3 px-4 rounded-md transition-colors whitespace-nowrap">
                            Kategori
                        </button>
                        <button @click="openAddModal()" 
                                class="bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-3 px-6 rounded-md transition-colors whitespace-nowrap">
                            Catat Transaksi
                        </button>
                    </div>
                </div>

                <!-- Ledger Table -->
                <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs select-none">
                            <thead>
                                <tr class="bg-zinc-50 dark:bg-zinc-850 border-b border-zinc-200 dark:border-zinc-800 font-bold text-zinc-500 uppercase tracking-wider">
                                    <th class="p-4">Tanggal / Akun</th>
                                    <th class="p-4">Kategori / Keterangan</th>
                                    <th class="p-4 text-center">Tipe</th>
                                    <th class="p-4 text-right">Jumlah</th>
                                    <th class="p-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 font-medium">
                                <template x-for="trx in filteredTransactions()" :key="trx.id">
                                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-850/50 transition">
                                        <td class="p-4">
                                            <span class="font-bold text-zinc-900 dark:text-zinc-100 block text-sm" x-text="formatDate(trx.transaction_date)"></span>
                                            <span class="text-[10px] text-zinc-400 font-bold" x-text="trx.account ? trx.account.name : '-'"></span>
                                        </td>
                                        <td class="p-4">
                                            <span class="font-bold text-zinc-700 dark:text-zinc-300 block" x-text="trx.category ? trx.category.name : 'Penyesuaian'"></span>
                                            <span class="text-[10px] text-zinc-450 mt-0.5 block" x-text="trx.description"></span>
                                        </td>
                                        <td class="p-4 text-center">
                                            <span :class="trx.type === 'income' ? 'bg-green-50 text-green-700 dark:bg-green-950/20 dark:text-green-400' : 'bg-red-50 text-red-700 dark:bg-red-950/20 dark:text-red-400'" 
                                                  class="px-2 py-0.5 rounded text-[9px] uppercase tracking-wider font-black"
                                                  x-text="trx.type === 'income' ? 'Masuk' : 'Keluar'">
                                            </span>
                                        </td>
                                        <td class="p-4 text-right font-black text-sm" :class="trx.type === 'income' ? 'text-green-600' : 'text-red-500'" x-text="(trx.type === 'income' ? '+ ' : '- ') + formatRupiah(trx.amount)"></td>
                                        <td class="p-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <button @click="deleteTransaction(trx)" :disabled="loading"
                                                        class="border border-red-200 dark:border-red-950 hover:border-red-400 px-2.5 py-1.5 rounded font-bold text-red-500 hover:bg-red-50/50 text-[10px] uppercase transition-colors disabled:opacity-50">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="filteredTransactions().length === 0">
                                    <td colspan="5" class="p-12 text-center text-zinc-400">
                                        <span class="text-3xl">⚖️</span>
                                        <p class="text-xs font-semibold mt-2">Belum ada transaksi buku besar tercatat.</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>

        <!-- MODAL TRANSAKSI MANUAL -->
        <div x-show="showAddModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg max-w-md w-full p-6" @click.outside="showAddModal = false">
                <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-zinc-800 dark:text-zinc-100">Catat Transaksi Manual</h3>
                    <button @click="showAddModal = false" class="text-zinc-400 hover:text-zinc-650 font-black text-lg">×</button>
                </div>

                <form action="{{ route('tenant.finance.transactions.store', ['tenant' => request()->route('tenant')]) }}" 
                      method="POST" class="space-y-4 text-xs font-semibold"
                      @submit.prevent="submitAddTransaction($el)">
                    @csrf

                    <!-- Transaction Type -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Tipe Transaksi</label>
                        <select name="type" x-model="form.type" required class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                            <option value="income">📈 Kas Masuk (Pemasukan)</option>
                            <option value="expense">📉 Kas Keluar (Pengeluaran)</option>
                        </select>
                    </div>

                    <!-- Account Selection -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Pilih Rekening Kas</label>
                        <select name="account_id" required class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                            <option value="">Pilih Rekening</option>
                            <template x-for="acc in accounts" :key="acc.id">
                                <option :value="acc.id" x-text="acc.name + ' (Saldo: ' + formatRupiah(acc.balance) + ')'"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Category Selection -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Pilih Kategori Transaksi</label>
                        <select name="category_id" class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                            <option value="">Pilih Kategori (Opsional)</option>
                            <template x-for="cat in filteredCategories()" :key="cat.id">
                                <option :value="cat.id" x-text="cat.name"></option>
                            </template>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Amount -->
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Nominal (Rupiah)</label>
                            <input type="number" name="amount" required min="0.01" step="0.01"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <!-- Date -->
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Tanggal</label>
                            <input type="date" name="transaction_date" required x-model="form.date"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Deskripsi / Catatan</label>
                        <textarea name="description" rows="2" required placeholder="Tuliskan keterangan detail transaksi..."
                                  class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black"></textarea>
                    </div>

                    <!-- Submit Actions -->
                    <div class="mt-6 flex gap-3 pt-3 border-t border-zinc-100 dark:border-zinc-800">
                        <button type="button" @click="showAddModal = false" 
                                class="w-1/2 border border-zinc-300 dark:border-zinc-700 rounded-md py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-650 hover:bg-zinc-50">
                            Batal
                        </button>
                        <button type="submit" 
                                class="w-1/2 bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-2.5 rounded-md transition-colors">
                            Simpan Transaksi
                        </button>
                    </div>
                </form>
                  </div>

        <!-- MODAL KELOLA REKENING -->
        <div x-show="showManageAccountsModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg max-w-lg w-full p-6" @click.outside="showManageAccountsModal = false">
                <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-zinc-800 dark:text-zinc-100">Kelola Rekening Kas & Bank</h3>
                    <button @click="showManageAccountsModal = false" class="text-zinc-400 hover:text-zinc-650 font-black text-lg">×</button>
                </div>

                <!-- Form Tambah / Edit -->
                <form @submit.prevent="submitAccountForm($el)" class="space-y-4 border-b border-zinc-100 dark:border-zinc-800 pb-4 mb-4 text-xs font-semibold">
                    <input type="hidden" name="id" x-model="accountForm.id">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Nama Rekening</label>
                            <input type="text" name="name" x-model="accountForm.name" required placeholder="e.g. Bank Mandiri, Kas Kecil"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Tipe Rekening</label>
                            <select name="type" x-model="accountForm.type" required class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                                <option value="cash">Uang Tunai (Cash)</option>
                                <option value="bank">Rekening Bank</option>
                                <option value="credit">Kartu Kredit / Hutang</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 items-end">
                        <div>
                            <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Saldo Awal / Saat Ini</label>
                            <input type="number" name="balance" x-model="accountForm.balance" required step="0.01"
                                   class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        </div>
                        <div class="flex gap-2">
                            <button type="button" x-show="accountForm.isEdit" @click="resetAccountForm()"
                                    class="w-1/2 border border-zinc-350 dark:border-zinc-700 dark:text-zinc-300 rounded-md py-2 text-[10px] uppercase tracking-wider font-bold">
                                Batal
                            </button>
                            <button type="submit" :class="accountForm.isEdit ? 'bg-blue-600 dark:bg-blue-700' : 'bg-zinc-900 dark:bg-zinc-100 dark:text-zinc-900'"
                                    class="text-white hover:opacity-90 font-bold text-[10px] uppercase tracking-widest py-2.5 rounded-md transition-colors"
                                    :class="accountForm.isEdit ? 'w-1/2' : 'w-full'">
                                <span x-text="accountForm.isEdit ? 'Simpan' : '+ Tambah'"></span>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- List Account Table/List -->
                <div class="max-h-60 overflow-y-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-zinc-200 dark:border-zinc-800 font-bold text-zinc-400">
                                <th class="py-2">Rekening</th>
                                <th class="py-2 text-right">Saldo</th>
                                <th class="py-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-850">
                            <template x-for="acc in accounts" :key="acc.id">
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-850/50">
                                    <td class="py-2.5">
                                        <span class="font-bold text-zinc-800 dark:text-zinc-100 block" x-text="acc.name"></span>
                                        <span class="text-[9px] text-zinc-400 uppercase tracking-widest font-black" x-text="acc.type"></span>
                                    </td>
                                    <td class="py-2.5 text-right font-bold text-zinc-950 dark:text-white" x-text="formatRupiah(acc.balance)"></td>
                                    <td class="py-2.5 text-right space-x-2">
                                        <button @click="editAccount(acc)" class="text-blue-500 hover:underline">Edit</button>
                                        <button @click="deleteAccount(acc)" class="text-red-500 hover:underline">Hapus</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODAL KELOLA KATEGORI -->
        <div x-show="showManageCategoriesModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg max-w-lg w-full p-6" @click.outside="showManageCategoriesModal = false">
                <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-zinc-800 dark:text-zinc-100">Kelola Kategori Transaksi</h3>
                    <button @click="showManageCategoriesModal = false" class="text-zinc-400 hover:text-zinc-650 font-black text-lg">×</button>
                </div>

                <!-- Form Tambah -->
                <form @submit.prevent="submitCategoryForm($el)" class="space-y-4 border-b border-zinc-100 dark:border-zinc-800 pb-4 mb-4 text-xs font-semibold">
                    <div class="grid grid-cols-3 gap-4 items-end">
                        <div class="col-span-2 space-y-4">
                            <div>
                                <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Nama Kategori</label>
                                <input type="text" name="name" x-model="categoryForm.name" required placeholder="e.g. Listrik & Air, Penjualan Kopi"
                                       class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                            </div>
                            <div>
                                <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Tipe Kategori</label>
                                <select name="type" x-model="categoryForm.type" required class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                                    <option value="expense">📉 Pengeluaran (Expense)</option>
                                    <option value="income">📈 Pemasukan (Income)</option>
                                </select>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Warna</label>
                                <input type="color" name="color" x-model="categoryForm.color" class="w-full h-8 p-0 border-0 bg-transparent rounded cursor-pointer">
                            </div>
                            <button type="submit" 
                                    class="w-full bg-zinc-900 dark:bg-zinc-100 dark:text-zinc-900 text-white hover:bg-zinc-850 font-bold text-[10px] uppercase tracking-widest py-2.5 rounded-md transition-colors">
                                + Tambah
                            </button>
                        </div>
                    </div>
                </form>

                <!-- List Category -->
                <div class="max-h-60 overflow-y-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-zinc-200 dark:border-zinc-800 font-bold text-zinc-400">
                                <th class="py-2">Kategori</th>
                                <th class="py-2 text-center">Tipe</th>
                                <th class="py-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-850">
                            <template x-for="cat in categories" :key="cat.id">
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-850/50">
                                    <td class="py-2.5 flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full" :style="'background-color: ' + cat.color"></span>
                                        <span class="font-bold text-zinc-800 dark:text-zinc-100" x-text="cat.name"></span>
                                    </td>
                                    <td class="py-2.5 text-center">
                                        <span :class="cat.type === 'income' ? 'text-green-600 bg-green-50 dark:bg-green-950/20' : 'text-red-500 bg-red-50 dark:bg-red-950/20'" 
                                              class="px-2 py-0.5 rounded text-[9px] uppercase tracking-wider font-bold"
                                              x-text="cat.type === 'income' ? 'Masuk' : 'Keluar'"></span>
                                    </td>
                                    <td class="py-2.5 text-right">
                                        <button @click="deleteCategory(cat)" class="text-red-500 hover:underline">Hapus</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Alpine.js Finance State Coordinator -->
    <script>
        function financeTerminal() {
            return {
                transactions: {!! json_encode($transactions) !!},
                accounts: {!! json_encode($accounts) !!},
                categories: {!! json_encode($categories) !!},
                searchQuery: '',
                showAddModal: false,
                showManageAccountsModal: false,
                showManageCategoriesModal: false,
                loading: false,
                formError: '',
                toast: { show: false, message: '', type: 'success' },
                form: {
                    type: 'expense',
                    date: new Date().toISOString().split('T')[0]
                },
                accountForm: {
                    id: '',
                    name: '',
                    type: 'cash',
                    balance: 0,
                    isEdit: false
                },
                categoryForm: {
                    name: '',
                    type: 'expense',
                    color: '#3b82f6'
                },

                filteredTransactions() {
                    return this.transactions.filter(t => {
                        return t.description.toLowerCase().includes(this.searchQuery.toLowerCase());
                    });
                },

                filteredCategories() {
                    return this.categories.filter(c => c.type === this.form.type);
                },

                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                openAddModal() {
                    this.showAddModal = true;
                },

                openManageAccountsModal() {
                    this.resetAccountForm();
                    this.showManageAccountsModal = true;
                },

                openManageCategoriesModal() {
                    this.categoryForm = { name: '', type: 'expense', color: '#3b82f6' };
                    this.showManageCategoriesModal = true;
                },

                editAccount(acc) {
                    this.accountForm = {
                        id: acc.id,
                        name: acc.name,
                        type: acc.type,
                        balance: acc.balance,
                        isEdit: true
                    };
                },

                resetAccountForm() {
                    this.accountForm = {
                        id: '',
                        name: '',
                        type: 'cash',
                        balance: 0,
                        isEdit: false
                    };
                },

                async submitAccountForm(formEl) {
                    this.loading = true;
                    try {
                        let url = `/t/{{ request()->route('tenant') }}/finance/accounts`;
                        if (this.accountForm.isEdit) {
                            url += `/${this.accountForm.id}`;
                        }
                        
                        const formData = new FormData(formEl);
                        if (this.accountForm.isEdit) {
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
                            this.accounts = data.accounts;
                            this.resetAccountForm();
                            formEl.reset();
                            this.showToast(data.message);
                        } else {
                            this.showToast(data.message || 'Terjadi kesalahan.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Gagal memproses rekening.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                async deleteAccount(acc) {
                    if (!confirm('Apakah Anda yakin ingin menghapus/menonaktifkan rekening ini?')) return;
                    this.loading = true;
                    try {
                        const form = new FormData();
                        form.append('_method', 'DELETE');
                        form.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const response = await fetch(`/t/{{ request()->route('tenant') }}/finance/accounts/${acc.id}`, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: form
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.accounts = data.accounts;
                            this.showToast(data.message);
                        } else {
                            this.showToast(data.message, 'error');
                        }
                    } catch (e) {
                        this.showToast('Gagal memproses rekening.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                async submitCategoryForm(formEl) {
                    this.loading = true;
                    try {
                        const formData = new FormData(formEl);
                        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                        const response = await fetch(`/t/{{ request()->route('tenant') }}/finance/categories`, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: formData
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.categories = data.categories;
                            this.categoryForm = { name: '', type: 'expense', color: '#3b82f6' };
                            formEl.reset();
                            this.showToast(data.message);
                        } else {
                            this.showToast(data.message || 'Terjadi kesalahan.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Gagal menyimpan kategori.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                async deleteCategory(cat) {
                    if (!confirm('Apakah Anda yakin ingin menghapus kategori ini?')) return;
                    this.loading = true;
                    try {
                        const form = new FormData();
                        form.append('_method', 'DELETE');
                        form.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const response = await fetch(`/t/{{ request()->route('tenant') }}/finance/categories/${cat.id}`, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: form
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.categories = data.categories;
                            this.showToast(data.message);
                        } else {
                            this.showToast(data.message, 'error');
                        }
                    } catch (e) {
                        this.showToast('Gagal menghapus kategori.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                async submitAddTransaction(formEl) {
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
                            this.transactions.unshift(data.transaction);
                            this.accounts = data.accounts; // Live saldo update!
                            this.showAddModal = false;
                            formEl.reset();
                            this.form.type = 'expense';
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

                async deleteTransaction(trx) {
                    if (!confirm('Hapus catatan transaksi ini? Saldo rekening akan dikembalikan.')) return;
                    this.loading = true;
                    try {
                        const form = new FormData();
                        form.append('_method', 'DELETE');
                        form.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const response = await fetch(`/t/{{ request()->route('tenant') }}/finance/transactions/${trx.id}`, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: form
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.transactions = this.transactions.filter(t => t.id !== trx.id);
                            this.accounts = data.accounts; // Live saldo revert!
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
                    if (confirm('Apakah Anda yakin ingin menghapus catatan transaksi ini? Tindakan ini akan mengembalikan nominal transaksi ke saldo rekening.')) {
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
