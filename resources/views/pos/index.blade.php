<x-app-layout>
    <div class="h-[calc(100vh-7rem)] flex gap-6" x-data="posTerminal()">
        
        <!-- BAGIAN KIRI: Katalog Produk -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Header Pencarian & Kategori -->
            <div class="mb-4 flex flex-col xl:flex-row gap-4 justify-between items-start xl:items-center">
                <div class="flex flex-col sm:flex-row gap-4 w-full xl:w-auto">
                    <!-- Search -->
                    <div class="relative w-full sm:w-80">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-zinc-400">🔍</span>
                        <input type="text" x-model="searchQuery" placeholder="Cari produk berdasarkan nama / SKU..." 
                               class="w-full pl-9 pr-4 py-2 text-sm bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md focus:outline-none focus:ring-1 focus:ring-black dark:focus:ring-white focus:border-black dark:focus:border-white">
                    </div>
                    <!-- Barcode Scan Input -->
                    <div class="relative w-full sm:w-60">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-zinc-400">🏷️</span>
                        <input type="text" x-model="barcodeQuery" @keydown.enter.prevent="scanBarcode()" placeholder="Scan Barcode / Tekan Enter..." 
                               id="barcodeInput"
                               class="w-full pl-9 pr-4 py-2 text-sm bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 rounded-md focus:outline-none focus:ring-1 focus:ring-black dark:focus:ring-white">
                    </div>
                </div>

                <!-- Category Filters -->
                <div class="flex gap-2 overflow-x-auto max-w-full pb-1 scrollbar-none">
                    <button @click="activeCategory = 'all'" 
                            :class="activeCategory === 'all' ? 'bg-zinc-900 text-white dark:bg-white dark:text-black' : 'bg-white dark:bg-zinc-900 text-zinc-600 dark:text-zinc-400 border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800'"
                            class="px-3 py-1.5 text-xs font-semibold rounded-md transition-colors whitespace-nowrap">
                        Semua Kategori
                    </button>
                    <template x-for="cat in categories" :key="cat.id">
                        <button @click="activeCategory = cat.id" 
                                :class="activeCategory === cat.id ? 'bg-zinc-900 text-white dark:bg-white dark:text-black' : 'bg-white dark:bg-zinc-900 text-zinc-600 dark:text-zinc-400 border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-50 dark:hover:bg-zinc-800'"
                                class="px-3 py-1.5 text-xs font-semibold rounded-md transition-colors whitespace-nowrap"
                                x-text="cat.name">
                        </button>
                    </template>
                </div>
            </div>

            <!-- Grid Produk Catalog -->
            <div class="flex-1 overflow-y-auto min-h-0 pr-1">
                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4">
                    <template x-for="prod in filteredProducts()" :key="prod.id">
                        <div @click="addToCart(prod)" 
                             class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 p-4 rounded-lg cursor-pointer hover:border-zinc-400 dark:hover:border-zinc-500 hover:shadow-2xs transition group flex flex-col justify-between h-48 select-none">
                            <div>
                                <!-- Product Code / Category -->
                                <span class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider" x-text="prod.category ? prod.category.name : 'Umum'"></span>
                                <!-- Product Name -->
                                <h4 class="text-sm font-bold text-zinc-800 dark:text-zinc-200 group-hover:text-zinc-950 dark:group-hover:text-white line-clamp-2 mt-1" x-text="prod.name"></h4>
                            </div>
                            
                            <div class="mt-4">
                                <!-- Price -->
                                <p class="text-sm font-black" x-text="formatRupiah(prod.selling_price)"></p>
                                <!-- Stock level badge -->
                                <div class="flex justify-between items-center mt-2">
                                    <span class="text-[10px] text-zinc-500">Stok: <strong x-text="prod.total_stock"></strong> <span x-text="prod.unit ? prod.unit.name : 'unit'"></span></span>
                                    <span :class="prod.total_stock <= prod.min_stock ? 'bg-yellow-50 text-yellow-800 dark:bg-yellow-950/20 dark:text-yellow-400' : 'bg-green-50 text-green-800 dark:bg-green-950/20 dark:text-green-400'"
                                          class="px-1.5 py-0.5 rounded text-[8px] font-bold uppercase"
                                          x-text="prod.total_stock <= prod.min_stock ? 'Tipis' : 'Ready'">
                                    </span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                <!-- Empty State -->
                <div x-show="filteredProducts().length === 0" class="text-center py-20">
                    <span class="text-3xl">📦</span>
                    <p class="text-sm text-zinc-500 mt-2 font-medium">Produk tidak ditemukan atau habis.</p>
                </div>
            </div>
        </div>

        <!-- BAGIAN KANAN: Keranjang & Pembayaran -->
        <div class="w-96 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg flex flex-col justify-between select-none">
            
            <!-- Cart Header -->
            <div class="p-4 border-b border-zinc-100 dark:border-zinc-800 flex items-center justify-between shrink-0">
                <h3 class="text-sm font-black uppercase tracking-wide">Keranjang POS</h3>
                <span class="text-xs bg-zinc-100 dark:bg-zinc-800 px-2 py-0.5 rounded-full font-bold" x-text="cartTotalItems() + ' item'"></span>
            </div>

            <!-- List Cart Items -->
            <div class="flex-1 overflow-y-auto p-4 space-y-4">
                <template x-for="(item, index) in cart" :key="item.id">
                    <div class="flex justify-between items-start text-xs border-b border-zinc-50 dark:border-zinc-800/50 pb-3">
                        <div class="flex-1 min-w-0 pr-2">
                            <h5 class="font-bold truncate" x-text="item.name"></h5>
                            <span class="text-[10px] text-zinc-500" x-text="formatRupiah(item.selling_price)"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <!-- Qty adjuster -->
                            <div class="flex items-center border border-zinc-200 dark:border-zinc-700 rounded-md">
                                <button @click="decreaseQty(index)" class="px-2 py-0.5 hover:bg-zinc-100 dark:hover:bg-zinc-800 font-bold">-</button>
                                <span class="px-2 font-semibold text-center w-8" x-text="item.qty"></span>
                                <button @click="increaseQty(index)" class="px-2 py-0.5 hover:bg-zinc-100 dark:hover:bg-zinc-800 font-bold">+</button>
                            </div>
                            <!-- Remove button -->
                            <button @click="removeFromCart(index)" class="text-red-500 hover:text-red-600 px-1 font-bold">×</button>
                        </div>
                    </div>
                </template>
                
                <!-- Cart Empty State -->
                <div x-show="cart.length === 0" class="text-center py-20 text-zinc-400">
                    <span class="text-2xl">🛒</span>
                    <p class="text-xs mt-2 font-medium">Keranjang belanja kosong.</p>
                </div>
            </div>

            <!-- Cart Footer Summary & Checkout -->
            <div class="p-4 border-t border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/50 shrink-0">
                <!-- Customer CRM Selector -->
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="text-[10px] font-bold text-zinc-400 uppercase tracking-wide block mb-1">Pelanggan (CRM)</label>
                        <select x-model="customerId" class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-1.5 focus:outline-none focus:ring-1 focus:ring-black">
                            <option value="">Walk-in / Umum</option>
                            <template x-for="cust in customers" :key="cust.id">
                                <option :value="cust.id" x-text="cust.name + ' (' + cust.phone + ')'"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-zinc-400 uppercase tracking-wide block mb-1">Diskon (Rupiah)</label>
                        <input type="number" x-model.number="discountAmount" min="0" placeholder="e.g. 5000"
                               class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-1.5 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    </div>
                </div>

                <!-- Price totals -->
                <div class="space-y-1.5 border-b border-zinc-200 dark:border-zinc-800 pb-3 mb-4 text-xs font-semibold">
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Subtotal</span>
                        <span x-text="formatRupiah(cartSubtotal())"></span>
                    </div>
                    <div class="flex justify-between text-red-500" x-show="discountAmount > 0">
                        <span class="text-zinc-500">Diskon</span>
                        <span x-text="'- ' + formatRupiah(discountAmount)"></span>
                    </div>
                    <div class="flex justify-between text-sm font-bold pt-1.5 text-zinc-800 dark:text-zinc-100">
                        <span>Grand Total</span>
                        <span x-text="formatRupiah(cartGrandTotal())"></span>
                    </div>
                </div>

                <!-- Pay Button -->
                <button @click="openPaymentModal()" 
                        :disabled="cart.length === 0"
                        class="w-full bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-3 rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    Proses Pembayaran
                </button>
            </div>

        </div>

        <!-- MODAL PEMBAYARAN -->
        <div x-show="showPayModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs flex items-center justify-center z-50 p-4" x-cloak>
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg max-w-md w-full p-6" @click.outside="showPayModal = false">
                <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
                    <h3 class="font-bold text-sm uppercase tracking-wider text-zinc-800 dark:text-zinc-100">Penyelesaian Pembayaran</h3>
                    <button @click="showPayModal = false" class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 font-black text-lg">×</button>
                </div>

                <!-- Total bill summary -->
                <div class="bg-zinc-50 dark:bg-zinc-950 p-4 rounded-md text-center mb-6 border border-zinc-100 dark:border-zinc-850">
                    <span class="text-xs text-zinc-500 block font-semibold uppercase tracking-wide">Total Tagihan</span>
                    <h2 class="text-2xl font-black mt-1 text-zinc-900 dark:text-white" x-text="formatRupiah(cartGrandTotal())"></h2>
                </div>

                <!-- Form fields -->
                <div class="space-y-4 text-xs font-semibold">
                    <!-- Payment method selection -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Metode Pembayaran</label>
                        <select x-model="paymentMethod" class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 focus:outline-none focus:ring-1 focus:ring-black">
                            <option value="cash">💵 Tunai / Cash</option>
                            <option value="transfer">🏦 Transfer Bank</option>
                            <option value="qris">📱 QRIS Digital</option>
                        </select>
                    </div>

                    <!-- Cash received -->
                    <div x-show="paymentMethod === 'cash'">
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Uang Diterima (Cash)</label>
                        <input type="number" x-model="paidAmount" @input="calculateChange()"
                               class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        <!-- Fast cash suggestions -->
                        <div class="flex gap-2 mt-2 flex-wrap">
                            <button @click="quickPay(cartGrandTotal())" class="bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 px-2 py-1 rounded font-bold">Uang Pas</button>
                            <button @click="quickPay(50000)" class="bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 px-2 py-1 rounded font-bold">50k</button>
                            <button @click="quickPay(100000)" class="bg-zinc-100 dark:bg-zinc-800 hover:bg-zinc-200 dark:hover:bg-zinc-700 px-2 py-1 rounded font-bold">100k</button>
                        </div>
                    </div>

                    <!-- Change calculation -->
                    <div x-show="paymentMethod === 'cash'" class="flex justify-between items-center bg-zinc-50 dark:bg-zinc-950/50 p-3 rounded-md border border-zinc-100 dark:border-zinc-850">
                        <span class="text-zinc-500">Uang Kembalian</span>
                        <span :class="changeAmount < 0 ? 'text-red-500' : 'text-zinc-800 dark:text-white'" class="font-bold text-sm" x-text="formatRupiah(changeAmount)"></span>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Catatan Struk (Opsional)</label>
                        <textarea x-model="notes" rows="2" placeholder="Keterangan tambahan..."
                                  class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2 px-3 focus:outline-none focus:ring-1 focus:ring-black"></textarea>
                    </div>
                </div>

                <!-- Submit checkout -->
                <div class="mt-6 flex gap-3">
                    <button @click="showPayModal = false" class="w-1/2 border border-zinc-300 dark:border-zinc-700 rounded-md py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-600 dark:text-zinc-400 hover:bg-zinc-50">Batal</button>
                    <button @click="submitCheckout()" 
                            :disabled="isSubmitting || (paymentMethod === 'cash' && changeAmount < 0)"
                            class="w-1/2 bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-2.5 rounded-md transition-colors disabled:opacity-50">
                        <span x-text="isSubmitting ? 'Memproses...' : 'Selesai'"></span>
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- Alpine.js POS state coordinator -->
    <script>
        function posTerminal() {
            return {
                products: {!! json_encode($products) !!},
                customers: {!! json_encode($customers) !!},
                categories: [],
                searchQuery: '',
                barcodeQuery: '',
                activeCategory: 'all',
                cart: [],
                customerId: '',
                paymentMethod: 'cash',
                paidAmount: 0,
                changeAmount: 0,
                discountAmount: 0,
                notes: '',
                showPayModal: false,
                isSubmitting: false,

                init() {
                    // Extract unique categories from product objects
                    const uniqueCats = {};
                    this.products.forEach(p => {
                        if (p.category) {
                            uniqueCats[p.category.id] = p.category;
                        }
                    });
                    this.categories = Object.values(uniqueCats);

                    // Auto focus barcode input when document is clicked or keys are pressed
                    document.addEventListener('keydown', (e) => {
                        const active = document.activeElement;
                        if (active && (active.tagName === 'INPUT' || active.tagName === 'SELECT' || active.tagName === 'TEXTAREA')) {
                            return;
                        }
                        const barcodeInput = document.getElementById('barcodeInput');
                        if (barcodeInput) {
                            barcodeInput.focus();
                        }
                    });
                },

                filteredProducts() {
                    return this.products.filter(p => {
                        const matchSearch = p.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                                            (p.sku && p.sku.toLowerCase().includes(this.searchQuery.toLowerCase()));
                        
                        const matchCat = this.activeCategory === 'all' || p.category_id === parseInt(this.activeCategory);

                        return matchSearch && matchCat;
                    });
                },

                scanBarcode() {
                    const query = this.barcodeQuery.trim().toLowerCase();
                    if (!query) return;

                    const product = this.products.find(p => {
                        return (p.barcode && p.barcode.toLowerCase() === query) || 
                               (p.sku && p.sku.toLowerCase() === query);
                    });

                    if (product) {
                        this.addToCart(product);
                        this.barcodeQuery = '';
                    } else {
                        alert('Produk dengan barcode/SKU "' + this.barcodeQuery + '" tidak ditemukan.');
                    }
                },

                addToCart(product) {
                    // Check if stock is 0
                    if (product.total_stock <= 0) {
                        alert('Stok produk habis!');
                        return;
                    }

                    const index = this.cart.findIndex(item => item.id === product.id);
                    if (index !== -1) {
                        // Check if qty exceeds available stock
                        if (this.cart[index].qty >= product.total_stock) {
                            alert('Batas stok maksimal produk di keranjang tercapai.');
                            return;
                        }
                        this.cart[index].qty += 1;
                    } else {
                        this.cart.push({
                            id: product.id,
                            name: product.name,
                            selling_price: parseFloat(product.selling_price),
                            qty: 1,
                            max_stock: parseFloat(product.total_stock)
                        });
                    }
                },

                increaseQty(index) {
                    const item = this.cart[index];
                    if (item.qty >= item.max_stock) {
                        alert('Batas stok maksimal produk tercapai.');
                        return;
                    }
                    item.qty += 1;
                },

                decreaseQty(index) {
                    if (this.cart[index].qty > 1) {
                        this.cart[index].qty -= 1;
                    } else {
                        this.removeFromCart(index);
                    }
                },

                removeFromCart(index) {
                    this.cart.splice(index, 1);
                },

                cartTotalItems() {
                    return this.cart.reduce((sum, item) => sum + item.qty, 0);
                },

                cartSubtotal() {
                    return this.cart.reduce((sum, item) => sum + (item.selling_price * item.qty), 0);
                },

                cartGrandTotal() {
                    return Math.max(0, this.cartSubtotal() - (parseFloat(this.discountAmount) || 0));
                },

                openPaymentModal() {
                    this.paidAmount = this.cartGrandTotal();
                    this.changeAmount = 0;
                    this.showPayModal = true;
                },

                quickPay(amount) {
                    this.paidAmount = amount;
                    this.calculateChange();
                },

                calculateChange() {
                    this.changeAmount = parseFloat(this.paidAmount) - this.cartGrandTotal();
                },

                formatRupiah(number) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(number);
                },

                submitCheckout() {
                    this.isSubmitting = true;
                    
                    const payload = {
                        items: this.cart.map(item => ({
                            product_id: item.id,
                            quantity: item.qty
                        })),
                        customer_id: this.customerId ? parseInt(this.customerId) : null,
                        payment_method: this.paymentMethod,
                        paid_amount: parseFloat(this.paidAmount),
                        discount_amount: parseFloat(this.discountAmount) || 0,
                        notes: this.notes
                    };

                    fetch('{{ route("tenant.pos.store", ["tenant" => request()->route("tenant")]) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            // Redirect to thermal receipt
                            window.location.href = data.redirect_url;
                        } else {
                            alert('Gagal: ' + data.message);
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert('Terjadi kesalahan koneksi server.');
                    })
                    .finally(() => {
                        this.isSubmitting = false;
                    });
                }
            };
        }
    </script>
</x-app-layout>
