<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Form Header -->
    <div class="mb-8">
        @if(isset($currentTenant))
            <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded border border-green-200 mb-2">
                Tenant Aktif
            </span>
            <h2 class="text-2xl font-outfit font-black text-slate-900 leading-tight">
                Masuk ke {{ $currentTenant->name }}
            </h2>
            <p class="text-xs text-slate-500 mt-1.5">
                Gunakan akun NusaERP Anda untuk mengakses dashboard tenant ini.
            </p>
        @else
            <h2 class="text-2xl font-outfit font-black text-slate-900 leading-tight">
                Selamat Datang Kembali
            </h2>
            <p class="text-xs text-slate-500 mt-1.5">
                Silakan masukkan email dan password untuk mengakses dashboard NusaERP.
            </p>
        @endif
    </div>

    <!-- Login Form -->
    <form method="POST" action="{{ isset($currentTenant) ? route('tenant.login.post', ['tenant' => $currentTenant->slug]) : route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                Alamat Email
            </label>
            <input id="email" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   autofocus 
                   autocomplete="username" 
                   placeholder="contoh: nama@perusahaan.com"
                   class="w-full text-xs font-medium bg-white border border-slate-300 rounded-md py-2.5 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-sm transition-all" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                    Kata Sandi (Password)
                </label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-blue-600 hover:text-blue-700" href="{{ route('password.request') }}">
                        Lupa sandi?
                    </a>
                @endif
            </div>
            <input id="password" 
                   type="password" 
                   name="password" 
                   required 
                   autocomplete="current-password" 
                   placeholder="••••••••"
                   class="w-full text-xs font-medium bg-white border border-slate-300 rounded-md py-2.5 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 shadow-sm transition-all" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                <input id="remember_me" 
                       type="checkbox" 
                       name="remember" 
                       class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-2 focus:ring-blue-500/20 focus:ring-offset-0 focus:ring-blue-500" />
                <span class="ms-2 text-xs font-semibold text-slate-650">Ingat saya di perangkat ini</span>
            </label>
        </div>

        <!-- Action Buttons -->
        <div class="pt-2">
            <button type="submit" 
                    class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-widest py-3 px-4 rounded-md shadow-sm transition-colors hover:shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900 flex items-center justify-center gap-2">
                <span>Masuk ke Dashboard</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
        </div>
    </form>
</x-guest-layout>
