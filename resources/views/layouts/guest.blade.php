<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Google Fonts: Inter & Outfit -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;950&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
            .font-outfit {
                font-family: 'Outfit', sans-serif;
            }
        </style>
    </head>
    <body class="font-sans text-slate-900 antialiased min-h-screen bg-slate-50">
        <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
            <!-- Left Side: Login / Register Form -->
            <div class="lg:col-span-5 flex flex-col justify-between bg-white px-6 py-12 sm:px-12 lg:px-16 relative z-10 shadow-xl lg:shadow-none">
                <!-- Header / Logo -->
                <div class="flex items-center justify-between mb-8">
                    <a href="/" class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" class="w-10 h-10 object-contain" alt="NusaERP Logo">
                        <div class="flex flex-col">
                            <span class="font-outfit font-black text-lg tracking-wide leading-none">
                                <span class="text-slate-900">Nusa</span><span class="text-[#10b981]">ERP</span>
                            </span>
                            <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">SaaS Multitenant</span>
                        </div>
                    </a>

                    @if(request()->routeIs('login'))
                        <span class="text-xs text-slate-500">
                            Belum punya akun? 
                            <a href="{{ route('register') }}" class="font-bold text-slate-900 hover:text-black hover:underline">Daftar</a>
                        </span>
                    @elseif(request()->routeIs('register'))
                        <span class="text-xs text-slate-500">
                            Sudah punya akun? 
                            <a href="{{ route('login') }}" class="font-bold text-slate-900 hover:text-black hover:underline">Masuk</a>
                        </span>
                    @endif
                </div>

                <!-- Main Slot Form Container -->
                <div class="my-auto max-w-md w-full mx-auto">
                    {{ $slot }}
                </div>

                <!-- Footer -->
                <div class="text-center mt-12 pt-6 border-t border-slate-100 text-xs text-slate-400">
                    <p>© {{ date('Y') }} NusaERP. Seluruh hak cipta dilindungi.</p>
                </div>
            </div>

            <!-- Right Side: Clean Corporate Value Showcase (Non-AI, Minimalist Premium Style) -->
            <div class="hidden lg:flex lg:col-span-7 bg-[#111] text-white flex-col justify-between p-16 relative overflow-hidden select-none">
                <!-- Background clean geometric vectors (pure CSS, monochromatic layout) -->
                <div class="absolute inset-0 bg-gradient-to-br from-[#1c1c1e] via-[#121212] to-[#0a0a0a] z-0"></div>
                <div class="absolute -top-32 -right-32 w-[600px] h-[600px] rounded-full bg-white/5 blur-3xl z-0"></div>
                <div class="absolute -bottom-32 -left-32 w-[500px] h-[500px] rounded-full bg-slate-400/5 blur-3xl z-0"></div>

                <!-- Content Wrapper -->
                <div class="relative z-10 my-auto max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 bg-white/10 border border-white/20 text-slate-350 font-bold uppercase tracking-widest text-[10px] px-3.5 py-1.5 rounded-full mb-6">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 animate-pulse"></span>
                        Solusi Bisnis Standar Internasional
                    </span>

                    <h1 class="text-3xl lg:text-4xl font-outfit font-black tracking-tight leading-tight text-white mb-4">
                        Satu Platform untuk Seluruh Kebutuhan Operasional Bisnis Anda.
                    </h1>
                    <p class="text-slate-400 text-sm leading-relaxed mb-10">
                        NusaERP dirancang untuk membantu pemilik usaha dan korporasi dalam mengotomatisasi sistem kasir POS, memantau persediaan stok multi-gudang secara real-time, menyederhanakan laporan keuangan dengan perhitungan PPN otomatis, dan mengelola penggajian karyawan dalam satu dashboard terintegrasi.
                    </p>

                    <!-- Feature Grid Cards (Sleek, Clean, Modern UI Style) -->
                    <div class="grid grid-cols-2 gap-6">
                        <!-- POS Card -->
                        <div class="bg-white/5 border border-white/10 rounded-xl p-5 hover:bg-white/[0.08] transition duration-200">
                            <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-white mb-4 font-bold text-lg">
                                🛒
                            </div>
                            <h3 class="font-outfit font-bold text-sm text-white mb-1.5">Point of Sales (POS)</h3>
                            <p class="text-xs text-slate-450 leading-normal">
                                Checkout kasir cepat, pencetakan struk transaksi, dan manajemen diskon fleksibel.
                            </p>
                        </div>

                        <!-- Inventory Card -->
                        <div class="bg-white/5 border border-white/10 rounded-xl p-5 hover:bg-white/[0.08] transition duration-200">
                            <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-white mb-4 font-bold text-lg">
                                📦
                            </div>
                            <h3 class="font-outfit font-bold text-sm text-white mb-1.5">Manajemen Stok</h3>
                            <p class="text-xs text-slate-450 leading-normal">
                                Lacak mutasi antar gudang, penyesuaian stok opname, dan alert stok minimum.
                            </p>
                        </div>

                        <!-- Finance Card -->
                        <div class="bg-white/5 border border-white/10 rounded-xl p-5 hover:bg-white/[0.08] transition duration-200">
                            <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-white mb-4 font-bold text-lg">
                                💰
                            </div>
                            <h3 class="font-outfit font-bold text-sm text-white mb-1.5">Keuangan & Pajak</h3>
                            <p class="text-xs text-slate-450 leading-normal">
                                Arus kas riil, kategori pos biaya, serta integrasi engine PPN di setiap faktur.
                            </p>
                        </div>

                        <!-- HR Card -->
                        <div class="bg-white/5 border border-white/10 rounded-xl p-5 hover:bg-white/[0.08] transition duration-200">
                            <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-white mb-4 font-bold text-lg">
                                👥
                            </div>
                            <h3 class="font-outfit font-bold text-sm text-white mb-1.5">HRM & Slip Gaji</h3>
                            <p class="text-xs text-slate-450 leading-normal">
                                Pendataan karyawan, pencatatan absensi, dan otomatisasi kalkulasi payroll terpadu.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Bottom stats/badges showing corporate trust -->
                <div class="relative z-10 flex items-center justify-between border-t border-white/10 pt-8 mt-12 text-xs text-slate-400 font-semibold">
                    <div class="flex items-center gap-2">
                        <span class="text-white font-bold">100% Data Aman</span>
                        <span class="text-slate-650">|</span>
                        <span>Enkripsi SSL 256-Bit</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-slate-400 animate-pulse"></span>
                        <span class="text-slate-350">Semua Layanan Berjalan Normal</span>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
