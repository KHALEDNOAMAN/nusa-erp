<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masa Uji Coba Berakhir | NusaERP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 p-8 text-center shadow-lg animate-fade-in">
        <!-- Hourglass Icon -->
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-amber-50 text-amber-500 mb-6">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-slate-900 mb-2">Masa Uji Coba Berakhir</h1>
        <p class="text-sm text-slate-500 mb-6 leading-relaxed">
            Terima kasih telah mencoba NusaERP! Masa uji coba gratis untuk <strong>{{ $tenant->name }}</strong> telah selesai. Tingkatkan ke paket Premium sekarang untuk melanjutkan operasional bisnis Anda.
        </p>

        <div class="space-y-3">
            @if(auth()->check() && auth()->user()->hasRole('owner'))
                <a href="#" class="btn btn-primary w-full justify-center">
                    Pilih Paket Langganan
                </a>
            @else
                <p class="text-xs text-slate-400 mb-4 bg-slate-50 p-3 rounded-lg">
                    Hubungi Pemilik Usaha (Owner) Anda untuk memperpanjang langganan.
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
