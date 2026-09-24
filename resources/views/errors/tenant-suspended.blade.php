<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Ditangguhkan | NusaERP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200 p-8 text-center shadow-lg animate-fade-in">
        <!-- Shield Warning Icon -->
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-50 text-red-500 mb-6">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0-6V9m0-6H6.33a2 2 0 00-2 2v10a2 2 0 002 2h11.34a2 2 0 002-2V5a2 2 0 00-2-2H12z"></path>
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-slate-900 mb-2">Akses Ditangguhkan</h1>
        <p class="text-sm text-slate-500 mb-6 leading-relaxed">
            Akun NusaERP perusahaan <strong>{{ $tenant->name }}</strong> ditangguhkan sementara. Hubungi Administrator sistem atau email kami di <a href="mailto:support@nusaerp.id" class="text-blue-600 font-semibold hover:underline">support@nusaerp.id</a> untuk info selengkapnya.
        </p>

        <div class="space-y-3">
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
