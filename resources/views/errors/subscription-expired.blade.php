<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Langganan Kedaluwarsa | NusaERP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 p-8 text-center shadow-lg animate-fade-in">
        <!-- Credit Card Warning Icon -->
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-orange-50 text-orange-500 mb-6">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-slate-900 mb-2">Langganan Kedaluwarsa</h1>
        <p class="text-sm text-slate-500 mb-6 leading-relaxed">
            Masa aktif paket langganan NusaERP untuk <strong>{{ $tenant->name }}</strong> telah habis. Lakukan pembayaran perpanjangan sekarang agar operasional kasir, inventaris, dan keuangan toko Anda tidak terganggu.
        </p>

        <div class="space-y-3">
            @if(auth()->check() && auth()->user()->hasRole('owner'))
                <a href="#" class="btn btn-primary w-full justify-center">
                    Perbarui Langganan
                </a>
            @else
                <p class="text-xs text-slate-400 mb-4 bg-slate-50 p-3 rounded-lg">
                    Hubungi Pemilik Usaha (Owner) Anda untuk melakukan perpanjangan paket.
                </p>
            @endif

            <form method="POST" action="{{ route('tenant.logout', ['tenant' => $tenant->slug]) }}">
                @csrf
                <button type="submit" class="btn btn-outline w-full justify-center">
                    Keluar dari Akun
                </button>
            </form>
        </div>
    </div>
</body>
</html>
