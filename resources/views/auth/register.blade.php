<x-guest-layout>
    <!-- Form Header -->
    <div class="mb-8">
        <h2 class="text-2xl font-outfit font-black text-slate-900 leading-tight">
            Daftarkan Bisnis Anda
        </h2>
        <p class="text-xs text-slate-500 mt-1.5">
            Mulai uji coba gratis NusaERP selama 14 hari tanpa biaya komitmen.
        </p>
    </div>

    <!-- Registration Form -->
    <form method="POST" action="{{ route('register') }}" x-data="{
        companyName: '{{ old('company_name', '') }}',
        companySlug: '{{ old('company_slug', '') }}',
        init() {
            if (!this.companySlug && this.companyName) {
                this.generateSlug();
            }
        },
        generateSlug() {
            this.companySlug = this.companyName
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }
    }" class="space-y-4 text-xs font-semibold">
        @csrf

        <!-- Company Name -->
        <div>
            <label for="company_name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                Nama Perusahaan / Toko
            </label>
            <input id="company_name" 
                   type="text" 
                   name="company_name" 
                   x-model="companyName" 
                   @input="generateSlug" 
                   required 
                   autofocus 
                   autocomplete="organization" 
                   placeholder="Contoh: PT Maju Jaya atau Toko Kopi Kita" 
                   class="w-full text-xs font-medium bg-white border border-slate-300 rounded-md py-2.5 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-sm transition-all" />
            <x-input-error :messages="$errors->get('company_name')" class="mt-1.5" />
        </div>

        <!-- Company Slug -->
        <div>
            <label for="company_slug" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                Slug URL Subdomain Perusahaan
            </label>
            <div class="relative flex items-stretch shadow-sm rounded-md overflow-hidden">
                <span class="inline-flex items-center px-3 border border-r-0 border-slate-350 bg-slate-50 text-slate-500 text-xs font-bold select-none">
                    nusaerp.id/t/
                </span>
                <input id="company_slug" 
                       type="text" 
                       name="company_slug" 
                       x-model="companySlug" 
                       required 
                       autocomplete="off" 
                       placeholder="maju-jaya" 
                       class="w-full text-xs font-medium bg-white border border-slate-300 rounded-r-md py-2.5 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
            </div>
            <p class="text-[10px] text-slate-400 font-bold mt-1.5" x-show="companySlug">
                Alamat aplikasi Anda: <span class="font-bold text-blue-600" x-text="'https://nusaerp.id/t/' + companySlug"></span>
            </p>
            <x-input-error :messages="$errors->get('company_slug')" class="mt-1.5" />
        </div>

        <!-- Owner Name -->
        <div>
            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                Nama Pemilik (Owner)
            </label>
            <input id="name" 
                   type="text" 
                   name="name" 
                   value="{{ old('name') }}" 
                   required 
                   autocomplete="name" 
                   placeholder="Contoh: Budi Santoso" 
                   class="w-full text-xs font-medium bg-white border border-slate-300 rounded-md py-2.5 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-sm transition-all" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                Email Bisnis
            </label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   autocomplete="username" 
                   placeholder="Contoh: owner@majujaya.com" 
                   class="w-full text-xs font-medium bg-white border border-slate-300 rounded-md py-2.5 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-sm transition-all" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                    Password
                </label>
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       autocomplete="new-password" 
                       placeholder="Min. 8 karakter" 
                       class="w-full text-xs font-medium bg-white border border-slate-300 rounded-md py-2.5 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-sm transition-all" />
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                    Konfirmasi
                </label>
                <input id="password_confirmation" 
                       type="password" 
                       name="password_confirmation" 
                       required 
                       autocomplete="new-password" 
                       placeholder="Ulangi password" 
                       class="w-full text-xs font-medium bg-white border border-slate-300 rounded-md py-2.5 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-sm transition-all" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="pt-4">
            <button type="submit" 
                    class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-widest py-3 px-4 rounded-md shadow-sm transition-colors hover:shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900 flex items-center justify-center gap-2">
                <span>Daftarkan Bisnis Saya</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </form>
</x-guest-layout>
