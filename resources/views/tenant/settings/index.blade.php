<x-app-layout>
    <div class="space-y-6" x-data="settingsTerminal()">
        
        <!-- Toast Notification (AJAX live) -->
        <div x-show="toast.show" x-transition.opacity
             :class="toast.type === 'error' ? 'bg-red-900 border-red-800' : 'bg-zinc-900 border-zinc-700'"
             class="fixed top-4 right-4 z-[100] border text-white px-5 py-3 rounded-lg shadow-xl text-xs font-bold uppercase tracking-wider flex items-center gap-3 max-w-sm"
             x-cloak>
            <span x-text="toast.type === 'error' ? '⚠️' : '🎉'"></span>
            <span x-text="toast.message"></span>
            <button @click="toast.show = false" class="ml-auto font-black text-lg hover:opacity-70">×</button>
        </div>

        <!-- Info Toko -->
        <div class="max-w-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-8 space-y-6">
            <div>
                <h2 class="text-sm font-black uppercase tracking-wider text-zinc-900 dark:text-zinc-100">Pengaturan Toko / Tenant</h2>
                <p class="text-xs text-zinc-400 mt-1">Konfigurasikan informasi dasar bisnis dan profil operasional toko Anda.</p>
            </div>

            <form @submit.prevent="saveSettings($el)" class="space-y-4 text-xs font-semibold">
                @csrf

                <!-- Nama Toko -->
                <div>
                    <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Nama Toko / Bisnis</label>
                    <input type="text" name="name" x-model="tenant.name" required
                           class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2.5 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                </div>

                <!-- Kontak -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">No. Telepon Bisnis</label>
                        <input type="text" name="phone" x-model="tenant.phone" placeholder="08xx-xxxx-xxxx"
                               class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2.5 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    </div>
                    <div>
                        <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Email Bisnis</label>
                        <input type="email" name="email" x-model="tenant.email" placeholder="toko@domain.com"
                               class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2.5 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                    </div>
                </div>

                <!-- Alamat Bisnis -->
                <div>
                    <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Alamat Kantor / Toko Fisik</label>
                    <textarea name="address" rows="4" x-model="tenant.address" placeholder="Tuliskan alamat lengkap toko..."
                              class="w-full text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2.5 px-3 focus:outline-none focus:ring-1 focus:ring-black"></textarea>
                </div>

                <!-- Domain Info (Read Only) -->
                <div>
                    <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Domain Slug (Unik)</label>
                    <input type="text" :value="'http://127.0.0.1:8000/t/' + tenant.slug" readonly disabled
                           class="w-full text-xs bg-zinc-50 dark:bg-zinc-850 border border-zinc-200 dark:border-zinc-800 text-zinc-450 rounded-md py-2.5 px-3 select-none cursor-not-allowed">
                </div>

                <!-- Error Message -->
                <div x-show="formError" class="text-red-500 text-[10px] font-bold" x-text="formError" x-cloak></div>

                <!-- Submit Button -->
                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800 flex justify-end">
                    <button type="submit" :disabled="loading"
                            class="bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-900 font-bold text-xs uppercase tracking-widest py-3 px-6 rounded-md transition-colors disabled:opacity-60">
                        <span x-show="!loading">Simpan Pengaturan</span>
                        <span x-show="loading">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Tax / PPN Settings -->
        <div class="max-w-2xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-8 space-y-6">
            <div>
                <h2 class="text-sm font-black uppercase tracking-wider text-zinc-900 dark:text-zinc-100">Pengaturan Pajak (PPN)</h2>
                <p class="text-xs text-zinc-400 mt-1">Aktifkan PPN dan atur tarif default yang akan otomatis diterapkan ke semua transaksi baru.</p>
            </div>

            <form @submit.prevent="saveTaxSettings($el)" class="space-y-4 text-xs font-semibold">
                @csrf

                <!-- PPN Toggle -->
                <div class="flex items-center justify-between py-3 border border-zinc-200 dark:border-zinc-800 rounded-lg px-4">
                    <div>
                        <p class="text-xs font-bold text-zinc-800 dark:text-zinc-100">Aktifkan PPN / Pajak Transaksi</p>
                        <p class="text-[10px] text-zinc-400 mt-0.5">PPN akan dihitung otomatis di setiap faktur penjualan</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="tax_enabled" x-model="taxEnabled" value="1" class="sr-only peer">
                        <div class="w-11 h-6 bg-zinc-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>

                <!-- Tarif PPN -->
                <div x-show="taxEnabled">
                    <label class="text-[10px] uppercase text-zinc-400 font-bold block mb-1">Tarif PPN (%)</label>
                    <div class="flex items-center gap-3">
                        <input type="number" name="tax_rate" x-model="taxRate" min="0" max="100" step="0.5"
                               class="w-32 text-xs bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md py-2.5 px-3 focus:outline-none focus:ring-1 focus:ring-black">
                        <span class="text-xs text-zinc-500 font-semibold">% — Tarif standar Indonesia: 11%</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800 flex justify-end">
                    <button type="submit" :disabled="loading"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs uppercase tracking-widest py-3 px-6 rounded-md transition-colors disabled:opacity-60">
                        <span x-show="!loading">Simpan Pengaturan Pajak</span>
                        <span x-show="loading">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>

    </div>

    <script>
        function settingsTerminal() {
            return {
                tenant: {!! json_encode($tenant) !!},
                taxEnabled: {{ $taxEnabled === '1' ? 'true' : 'false' }},
                taxRate: '{{ $taxRate }}',
                loading: false,
                formError: '',
                toast: { show: false, message: '', type: 'success' },

                showToast(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    setTimeout(() => this.toast.show = false, 3500);
                },

                async saveSettings(formEl) {
                    this.loading = true;
                    this.formError = '';
                    try {
                        const response = await fetch('{{ route("tenant.settings.update", ["tenant" => request()->route("tenant")]) }}', {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: new FormData(formEl)
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.tenant = data.tenant;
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

                async saveTaxSettings(formEl) {
                    this.loading = true;
                    try {
                        const formData = new FormData(formEl);
                        // Ensure tax_enabled is properly sent even when unchecked
                        if (!this.taxEnabled) {
                            formData.set('tax_enabled', '0');
                        }
                        const response = await fetch('{{ route("tenant.settings.update", ["tenant" => request()->route("tenant")]) }}', {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                            body: formData
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.showToast('Pengaturan pajak berhasil disimpan!');
                        } else {
                            this.showToast(data.message || 'Gagal menyimpan.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Koneksi gagal. Silakan coba lagi.', 'error');
                    } finally {
                        this.loading = false;
                    }
                }
            };
        }
    </script>
</x-app-layout>

