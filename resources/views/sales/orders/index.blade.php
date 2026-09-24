<x-app-layout>
    <div class="space-y-6" x-data="salesTerminal()">
        
        <!-- Toast Notification (AJAX live) -->
        <div x-show="toast.show" x-transition.opacity
             :class="toast.type === 'error' ? 'bg-red-900 border-red-800' : 'bg-zinc-900 border-zinc-700'"
             class="fixed top-4 right-4 z-[100] border text-white px-5 py-3 rounded-lg shadow-xl text-xs font-bold uppercase tracking-wider flex items-center gap-3 max-w-sm"
             x-cloak>
            <span x-text="toast.type === 'error' ? '⚠️' : '🎉'"></span>
            <span x-text="toast.message"></span>
            <button @click="toast.show = false" class="ml-auto font-black text-lg hover:opacity-70">×</button>
        </div>

        <!-- Summary Cards — 100% Alpine Reactive -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 select-none">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Omset Penjualan</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="formatRupiah(orders.reduce((s, o) => s + parseFloat(o.total), 0))"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Total Transaksi</span>
                <h2 class="text-3xl font-black mt-2 text-zinc-800 dark:text-zinc-100" x-text="orders.length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-6 rounded-lg">
                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Transaksi Lunas (Paid)</span>
                <h2 class="text-3xl font-black mt-2 text-green-500" x-text="orders.filter(o => o.payment_status === 'paid').length"></h2>
            </div>
            <div class="bg-white dark:bg-zinc-900 border border-red-100 dark:border-red-900/30 p-6 rounded-lg">
                <span class="text-[10px] text-red-400 font-bold uppercase tracking-wider">Piutang Belum Lunas</span>
                <h2 class="text-3xl font-black mt-2 text-red-500" x-text="formatRupiah(orders.filter(o => o.payment_status !== 'paid').reduce((s, o) => s + Math.max(0, parseFloat(o.total) - parseFloat(o.paid_amount || 0)), 0))"></h2>
            </div>
        </div>


        <!-- Filter & Search -->
        <div class="flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center">
            <div class="relative flex-1 max-w-lg">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-zinc-400">🔍</span>
                <input type="text" x-model="searchQuery" placeholder="Cari nomor order / pelanggan..." 
                       class="w-full pl-9 pr-4 py-2 text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md focus:outline-none focus:ring-1 focus:ring-black dark:focus:ring-white">
            </div>
            
            <button @click="openAddModal()" 
                    class="bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-3 px-6 rounded-md transition-colors whitespace-nowrap">
                Buat Faktur Baru
            </button>
        </div>

        <!-- Orders Table -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs select-none">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-850 border-b border-zinc-200 dark:border-zinc-800 font-bold text-zinc-500 uppercase tracking-wider">
                            <th class="p-4">No. Order / Tanggal</th>
                            <th class="p-4">Pelanggan (CRM)</th>
                            <th class="p-4">Operator / Kasir</th>
                            <th class="p-4">Pembayaran</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-right">Total Transaksi</th>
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
                                <td class="p-4 text-zinc-700 dark:text-zinc-300" x-text="ord.customer ? ord.customer.name : 'Walk-in / Umum'"></td>
                                <td class="p-4 text-zinc-600 dark:text-zinc-400" x-text="ord.user ? ord.user.name : 'Staf'"></td>
                                <td class="p-4 text-zinc-650 dark:text-zinc-400">
                                    <span class="uppercase font-bold" x-text="ord.payment_method"></span>
                                </td>
                                <td class="p-4 text-center">
                                    <span :class="{
                                        'bg-zinc-900 text-white dark:bg-white dark:text-black font-bold': ord.payment_status === 'paid',
                                        'bg-amber-100 text-amber-800': ord.payment_status === 'partial',
                                        'bg-red-100 text-red-700': ord.payment_status === 'unpaid',
                                    }" 
                                          class="px-2 py-0.5 rounded text-[9px] uppercase tracking-wider font-bold"
                                          x-text="ord.payment_status">
                                    </span>
                                </td>
                                <td class="p-4 text-right">
                                    <div class="font-black text-sm" x-text="formatRupiah(ord.total)"></div>
                                    <div class="text-[10px] text-red-500 font-bold" x-show="ord.payment_status !== 'paid'"
                                         x-text="'Sisa: ' + formatRupiah(Math.max(0, parseFloat(ord.total) - parseFloat(ord.paid_amount || 0)))"></div>
                                </td>
                                <td class="p-4 text-right">
                                    <div class="flex justify-end gap-1 flex-wrap">
                                        <!-- Invoice PDF -->
                                        <a :href="`/t/{{ request()->route('tenant') }}/sales/orders/${ord.id}/invoice`" target="_blank"
                                           class="border border-blue-200 hover:border-blue-400 px-2.5 py-1.5 rounded font-bold text-blue-600 hover:bg-blue-50 text-[10px] uppercase transition-colors">
                                            🖨️ Invoice
                                        </a>
                                        <!-- Record Payment -->
                                        <button x-show="ord.payment_status !== 'paid'" @click="openPaymentModal(ord)"
                                                class="border border-green-200 hover:border-green-400 px-2.5 py-1.5 rounded font-bold text-green-600 hover:bg-green-50 text-[10px] uppercase transition-colors">
                                            💳 Bayar
                                        </button>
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
                                <p class="text-xs font-semibold mt-2">Belum ada transaksi penjualan tercatat.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>


    <!-- MODAL CATAT PEMBAYARAN -->
    <div x-show="showPaymentModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" x-cloak>
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-2xl w-full max-w-md" @click.outside="showPaymentModal = false">
            <div class="p-6 border-b border-zinc-100 dark:border-zinc-800">
                <h3 class="font-black text-sm uppercase tracking-wider">Catat Pembayaran</h3>
                <p class="text-xs text-zinc-500 mt-1">
                    Faktur: <strong x-text="paymentOrder?.order_number ?? ''"></strong>
                    · Sisa: <strong class="text-red-500" x-text="formatRupiah(Math.max(0, parseFloat(paymentOrder?.total || 0) - parseFloat(paymentOrder?.paid_amount || 0)))"></strong>
                </p>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-[10px] uppercase text-zinc-400 font-bold mb-1">Jumlah Bayar *</label>
                    <input type="number" x-model="paymentForm.amount" min="0.01" step="0.01" required
                           :placeholder="'Maks: ' + formatRupiah(Math.max(0, parseFloat(paymentOrder?.total || 0) - parseFloat(paymentOrder?.paid_amount || 0)))"
                           class="w-full text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] uppercase text-zinc-400 font-bold mb-1">Metode *</label>
                        <select x-model="paymentForm.payment_method" required class="w-full text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                            <option value="cash">Cash / Tunai</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="qris">QRIS</option>
                            <option value="credit">Kredit</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase text-zinc-400 font-bold mb-1">Tanggal *</label>
                        <input type="date" x-model="paymentForm.payment_date" required
                               class="w-full text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] uppercase text-zinc-400 font-bold mb-1">Akun Kas *</label>
                    <select x-model="paymentForm.account_id" required class="w-full text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                        <option value="">-- Pilih Akun --</option>
                        @foreach(\App\Domains\Finance\Models\Account::where('tenant_id', app('currentTenantId'))->where('is_active', true)->get() as $acc)
                            <option value="{{ $acc->id }}">{{ $acc->name }} ({{ strtoupper($acc->type) }}) — Rp {{ number_format($acc->balance, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] uppercase text-zinc-400 font-bold mb-1">Catatan</label>
                    <input type="text" x-model="paymentForm.notes" placeholder="Opsional..." class="w-full text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                </div>
            </div>
            <div class="p-6 pt-0 flex justify-end gap-3">
                <button type="button" @click="showPaymentModal = false" class="text-xs font-bold uppercase px-4 py-2 border border-zinc-200 rounded-md hover:bg-zinc-50">Batal</button>
                <button type="button" @click="submitPayment()" :disabled="loading" class="text-xs font-bold uppercase px-5 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 disabled:opacity-50">
                    <span x-show="!loading">Simpan Pembayaran</span>
                    <span x-show="loading">Menyimpan...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL INPUT SO BARU (MANUAL) -->
    <div x-show="showAddModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg max-w-md w-full p-6" @click.outside="showAddModal = false">
            <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
                <h3 class="font-bold text-sm uppercase tracking-wider text-zinc-800 dark:text-zinc-100">Buat Faktur Penjualan Baru</h3>
                <button @click="showAddModal = false" class="text-zinc-400 hover:text-zinc-655 font-black text-lg">×</button>
            </div>

            <form action="{{ route('tenant.sales.orders.store', ['tenant' => request()->route('tenant')]) }}" 
                  method="POST" class="space-y-4 text-xs font-semibold"
                  @submit.prevent="submitAddOrder($el)">
                @csrf

                <div x-show="formError" class="bg-red-900/10 border border-red-800/20 text-red-400 p-3 rounded text-[11px]" x-text="formError"></div>

                <!-- Customer Selection -->
                <div>
                    <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Pilih Pelanggan</label>
                    <select name="customer_id" required class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                        <option value="">Pilih Pelanggan</option>
                        <template x-for="cust in customers" :key="cust.id">
                            <option :value="cust.id" x-text="cust.name + ' (' + cust.customer_type + ')'"></option>
                        </template>
                    </select>
                </div>

                <!-- Product Selection -->
                <div>
                    <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Pilih Produk</label>
                    <select name="product_id" required x-model="form.product_id" @change="updateFormPrice()" class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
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
                        <input type="number" name="quantity" required min="0.01" step="0.01" value="1"
                               class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    </div>
                    <!-- Price -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Harga Jual Satuan</label>
                        <input type="number" name="unit_price" x-model="form.unit_price" required min="0"
                               class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    </div>
                </div>

                <!-- Submit Actions -->
                <div class="mt-6 flex gap-3 pt-3 border-t border-zinc-100 dark:border-zinc-800">
                    <button type="button" @click="showAddModal = false" 
                            class="w-1/2 border border-zinc-300 dark:border-zinc-700 rounded-md py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-650 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800">
                        Batal
                    </button>
                    <button type="submit" :disabled="loading"
                            class="w-1/2 bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-2.5 rounded-md transition-colors disabled:opacity-50">
                        Simpan Faktur
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- Alpine.js Sales State Coordinator -->

    <script>
        function salesTerminal() {
            return {
                orders: {!! json_encode($orders) !!},
                customers: {!! json_encode($customers) !!},
                products: {!! json_encode($products) !!},
                searchQuery: '',
                showAddModal: false,
                showPaymentModal: false,
                paymentOrder: null,
                loading: false,
                formError: '',
                toast: { show: false, message: '', type: 'success' },
                form: {
                    product_id: '',
                    unit_price: 0
                },
                paymentForm: {
                    amount: '',
                    payment_method: 'cash',
                    payment_date: '{{ date("Y-m-d") }}',
                    account_id: '',
                    notes: ''
                },

                filteredOrders() {
                    return this.orders.filter(o => {
                        const custName = o.customer ? o.customer.name.toLowerCase() : 'walk-in / umum';
                        return o.order_number.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                               custName.includes(this.searchQuery.toLowerCase());
                    });
                },

                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                openAddModal() {
                    this.formError = '';
                    this.form = {
                        product_id: '',
                        unit_price: 0
                    };
                    this.showAddModal = true;
                },

                updateFormPrice() {
                    const prod = this.products.find(p => p.id == this.form.product_id);
                    if (prod) {
                        this.form.unit_price = parseFloat(prod.selling_price);
                    }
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
                            this.orders = data.orders;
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

                async deleteOrder(ord) {
                    if (!confirm('Hapus transaksi penjualan #' + ord.order_number + '?')) return;
                    this.loading = true;
                    try {
                        const form = new FormData();
                        form.append('_method', 'DELETE');
                        form.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        const response = await fetch(`/t/{{ request()->route('tenant') }}/sales/orders/${ord.id}`, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: form
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.orders = data.orders; // Live sync!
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
                    if (confirm('Apakah Anda yakin ingin menghapus catatan transaksi ini? Tindakan ini tidak dapat dibatalkan.')) {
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
                },

                openPaymentModal(order) {
                    this.paymentOrder = order;
                    this.paymentForm = {
                        amount: Math.max(0, parseFloat(order.total) - parseFloat(order.paid_amount || 0)).toFixed(2),
                        payment_method: 'cash',
                        payment_date: '{{ date("Y-m-d") }}',
                        account_id: '',
                        notes: ''
                    };
                    this.showPaymentModal = true;
                },

                async submitPayment() {
                    if (!this.paymentForm.amount || !this.paymentForm.account_id) {
                        this.showToast('Lengkapi semua field yang wajib diisi.', 'error');
                        return;
                    }
                    this.loading = true;
                    try {
                        const res = await fetch(`/t/{{ request()->route('tenant') }}/sales/orders/${this.paymentOrder.id}/payments`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                            body: JSON.stringify(this.paymentForm)
                        });
                        const data = await res.json();
                        if (data.success) {
                            this.orders = data.orders;
                            this.showPaymentModal = false;
                            this.showToast(data.message);
                        } else {
                            this.showToast(data.message || 'Gagal menyimpan.', 'error');
                        }
                    } catch(e) {
                        this.showToast('Kesalahan jaringan.', 'error');
                    } finally {
                        this.loading = false;
                    }
                }
            };
        }
    </script>
</x-app-layout>
