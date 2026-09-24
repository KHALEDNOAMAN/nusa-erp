<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NusaERP — Software ERP & CRM Terintegrasi untuk Bisnis Modern</title>

    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- CSS Framework (Tailwind via Vite or CDN fallback) -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Inter', 'sans-serif'],
                            outfit: ['Outfit', 'sans-serif'],
                        },
                        colors: {
                            brand: {
                                50: '#f0f7ff',
                                100: '#e0effe',
                                200: '#bae2fd',
                                300: '#7cc8fc',
                                400: '#38abf8',
                                500: '#0c8ce9',
                                600: '#0270c9',
                                700: '#0359a3',
                                800: '#074c87',
                                900: '#0c4070',
                            }
                        }
                    }
                }
            }
        </script>
    @endif

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #1e293b;
        }
        .font-outfit {
            font-family: 'Outfit', sans-serif;
        }
        .hero-gradient {
            background: radial-gradient(100% 100% at 50% 0%, rgba(240, 247, 255, 0.5) 0%, rgba(255, 255, 255, 0) 100%);
        }
    </style>
</head>
<body class="antialiased">

    <!-- Navbar / Header -->
    <header class="w-full bg-white border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-12">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" class="w-12 h-12 object-contain" alt="NusaERP Logo">
                    <div class="flex flex-col">
                        <span class="font-outfit font-black text-xl tracking-wide leading-none"><span class="text-[#0270c9]">Nusa</span><span class="text-[#10b981]">ERP</span></span>
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Mekari Partner</span>
                    </div>
                </a>

                <!-- Navigation -->
                <nav class="hidden lg:flex items-center gap-8 text-sm font-semibold text-slate-600">
                    <a href="#features" class="hover:text-brand-500 transition-colors">Fitur</a>
                    <a href="#solutions" class="hover:text-brand-500 transition-colors">Solusi Bisnis</a>
                    <a href="#pricing" class="hover:text-brand-500 transition-colors">Harga</a>
                </nav>
            </div>

            <!-- Auth Actions -->
            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs uppercase tracking-wider py-2.5 px-6 rounded-md transition-all shadow-sm">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-600 hover:text-brand-500 text-sm font-semibold transition-colors">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs uppercase tracking-wider py-2.5 px-6 rounded-md transition-all shadow-sm">
                                Coba Gratis
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <!-- Hero Section (Corporate / Salesforce Style) -->
    <section class="hero-gradient pt-16 pb-24 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left Info -->
            <div class="lg:col-span-6 space-y-6 text-left">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-50 text-brand-600 border border-brand-100 text-xs font-bold uppercase tracking-wider">
                    Omnichannel ERP &amp; CRM Platform
                </span>
                
                <h1 class="font-outfit text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 leading-tight">
                    Tingkatkan <span class="text-brand-500">Efisiensi Operasional</span> &amp; Penjualan Bisnis Anda
                </h1>
                
                <p class="text-slate-650 text-base md:text-lg leading-relaxed">
                    Satu sistem ERP terintegrasi untuk mengelola seluruh aspek bisnis Anda. Otomatiskan CRM, kasir POS, mutasi gudang &amp; stok opname, laporan laba rugi keuangan, hingga penggajian karyawan secara real-time.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 pt-2">
                    <a href="{{ route('register') }}" class="bg-brand-500 hover:bg-brand-600 text-white font-extrabold text-sm uppercase tracking-wider py-4 px-8 rounded-md transition-all text-center shadow-md shadow-brand-500/10">
                        Mulai Uji Coba Gratis
                    </a>
                    <a href="#features" class="border border-slate-200 hover:border-slate-300 text-slate-700 bg-white font-extrabold text-sm uppercase tracking-wider py-4 px-8 rounded-md transition-all text-center">
                        Konsultasi Dengan Sales
                    </a>
                </div>

                <!-- Trusted Badge -->
                <div class="pt-8 border-t border-slate-100">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Telah dipercaya oleh ribuan bisnis di Indonesia</p>
                    <div class="flex items-center gap-8 opacity-60">
                        <span class="font-bold text-slate-500 font-outfit text-sm">Toko Kopi Nusa</span>
                        <span class="font-bold text-slate-500 font-outfit text-sm">Global Logistics</span>
                        <span class="font-bold text-slate-500 font-outfit text-sm">Karya Pratama Mandiri</span>
                    </div>
                </div>
            </div>

            <!-- Right Visual (Realistic Dashboard Mockup Screen) -->
            <div class="lg:col-span-6 relative">
                <div class="bg-slate-100 p-3 rounded-2xl border border-slate-200 shadow-xl shadow-slate-200/50">
                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                        <!-- Browser Header -->
                        <div class="bg-slate-50 border-b border-slate-200 px-4 py-3 flex items-center gap-2">
                            <div class="flex gap-1.5">
                                <span class="w-3 h-3 rounded-full bg-rose-400"></span>
                                <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                                <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                            </div>
                            <div class="bg-slate-200/60 rounded px-3 py-1 text-[10px] text-slate-500 font-mono w-2/3 mx-auto text-center truncate">
                                app.nusaerp.com/t/toko-kopi/dashboard
                            </div>
                        </div>
                        
                        <!-- Dashboard UI Preview Mockup -->
                        <div class="p-6 space-y-4">
                            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                                <div>
                                    <div class="text-[10px] text-slate-400 font-bold uppercase">Overview Bisnis</div>
                                    <div class="text-lg font-black text-slate-800">Toko Kopi Nusa</div>
                                </div>
                                <span class="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-full">Active</span>
                            </div>
                            <div class="grid grid-cols-3 gap-3">
                                <div class="bg-slate-50 p-4 border border-slate-200/60 rounded-lg">
                                    <div class="text-[9px] text-slate-400 font-bold uppercase">Total Penjualan</div>
                                    <div class="text-sm font-extrabold text-slate-800 mt-1">Rp 40.000.000</div>
                                </div>
                                <div class="bg-slate-50 p-4 border border-slate-200/60 rounded-lg">
                                    <div class="text-[9px] text-slate-400 font-bold uppercase">Total Transaksi</div>
                                    <div class="text-sm font-extrabold text-slate-800 mt-1">1.250</div>
                                </div>
                                <div class="bg-slate-50 p-4 border border-slate-200/60 rounded-lg">
                                    <div class="text-[9px] text-slate-400 font-bold uppercase">Piutang Aktif</div>
                                    <div class="text-sm font-extrabold text-red-650 mt-1">Rp 2.450.000</div>
                                </div>
                            </div>
                            <div class="border border-slate-200/60 rounded-lg overflow-hidden">
                                <div class="bg-slate-50 border-b border-slate-200/60 px-4 py-2 text-[9px] font-black uppercase text-slate-400">Arus Kas Terkini</div>
                                <div class="p-4 space-y-2">
                                    <div class="flex justify-between text-xs"><span class="text-slate-500">Faktur SO-2026-0001 (Lunas)</span><span class="font-bold text-emerald-600">+ Rp 40.000</span></div>
                                    <div class="flex justify-between text-xs"><span class="text-slate-500">Mutasi Stok Opname (Defisit)</span><span class="font-bold text-red-500">- 2 pcs</span></div>
                                    <div class="flex justify-between text-xs"><span class="text-slate-500">Payroll Periode Juli 2026</span><span class="font-bold text-red-500">- Rp 10.000.000</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Features Section (Clean Corporate Grid) -->
    <section id="features" class="max-w-7xl mx-auto px-6 py-24">
        <div class="text-center max-w-3xl mx-auto mb-20">
            <span class="text-xs font-bold uppercase tracking-widest text-brand-500">Solusi Lengkap Bisnis</span>
            <h2 class="font-outfit text-3xl md:text-4xl font-extrabold text-slate-900 mt-2">Satu Sistem Untuk Seluruh Operasional</h2>
            <p class="text-slate-500 mt-4">Kelola semua aktivitas bisnis dalam satu dashboard tanpa perlu berganti-ganti aplikasi.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-slate-50 p-8 rounded-xl border border-slate-200/60 hover:bg-white hover:border-brand-500/30 hover:shadow-lg transition-all duration-200">
                <div class="w-12 h-12 bg-brand-100 rounded-lg flex items-center justify-center text-brand-600 mb-6 text-xl">
                    
                </div>
                <h3 class="font-outfit text-lg font-bold text-slate-900 mb-3">POS &amp; Manajemen Kasir</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Sistem Kasir POS premium yang terintegrasi penuh. Cetak invoice struk thermal, catat diskon, PPN, dan rekam piutang pembayaran secara instan.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-slate-50 p-8 rounded-xl border border-slate-200/60 hover:bg-white hover:border-brand-500/30 hover:shadow-lg transition-all duration-200">
                <div class="w-12 h-12 bg-brand-100 rounded-lg flex items-center justify-center text-brand-600 mb-6 text-xl">
                    
                </div>
                <h3 class="font-outfit text-lg font-bold text-slate-900 mb-3">Inventori &amp; Multi Gudang</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Lacak kuantiti produk di berbagai gudang, mutasi stok, serta permudah pencatatan berkala melalui fitur Stock Opname dengan penyesuaian otomatis.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-slate-50 p-8 rounded-xl border border-slate-200/60 hover:bg-white hover:border-brand-500/30 hover:shadow-lg transition-all duration-200">
                <div class="w-12 h-12 bg-brand-100 rounded-lg flex items-center justify-center text-brand-600 mb-6 text-xl">
                    
                </div>
                <h3 class="font-outfit text-lg font-bold text-slate-900 mb-3">Keuangan &amp; Akuntansi</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Arus kas dan keuangan otomatis tercatat di Ledger utama. Dapatkan laporan laba-rugi serta neraca keuangan yang akurat setiap saat.
                </p>
            </div>

            <!-- Feature 4 -->
            <div class="bg-slate-50 p-8 rounded-xl border border-slate-200/60 hover:bg-white hover:border-brand-500/30 hover:shadow-lg transition-all duration-200">
                <div class="w-12 h-12 bg-brand-100 rounded-lg flex items-center justify-center text-brand-600 mb-6 text-xl">
                    
                </div>
                <h3 class="font-outfit text-lg font-bold text-slate-900 mb-3">Retur Pembelian &amp; Penjualan</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Kembalikan produk rusak ke supplier atau kelola pengembalian barang dari konsumen. Sistem otomatis mengembalikan stok &amp; memutasi kas refund.
                </p>
            </div>

            <!-- Feature 5 -->
            <div class="bg-slate-50 p-8 rounded-xl border border-slate-200/60 hover:bg-white hover:border-brand-500/30 hover:shadow-lg transition-all duration-200">
                <div class="w-12 h-12 bg-brand-100 rounded-lg flex items-center justify-center text-brand-600 mb-6 text-xl">
                    
                </div>
                <h3 class="font-outfit text-lg font-bold text-slate-900 mb-3">HRD &amp; Payroll (Penggajian)</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Proses slip gaji karyawan, atur tunjangan, bonus, dan potongan BPJS/Pajak secara bulk. Sistem otomatis menjurnal pengeluaran penggajian.
                </p>
            </div>

            <!-- Feature 6 -->
            <div class="bg-slate-50 p-8 rounded-xl border border-slate-200/60 hover:bg-white hover:border-brand-500/30 hover:shadow-lg transition-all duration-200">
                <div class="w-12 h-12 bg-brand-100 rounded-lg flex items-center justify-center text-brand-600 mb-6 text-xl">
                    
                </div>
                <h3 class="font-outfit text-lg font-bold text-slate-900 mb-3">CRM &amp; Manajemen Supplier</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Hubungkan data pelanggan dengan tim sales, kelola pipeline prospek, serta pantau performa supplier bahan baku untuk keandalan rantai pasok.
                </p>
            </div>
        </div>
    </section>

    <!-- Pricing Section (Corporate White Cards) -->
    <section id="pricing" class="max-w-7xl mx-auto px-6 py-24 border-t border-slate-100">
        <div class="text-center max-w-3xl mx-auto mb-20">
            <span class="text-xs font-bold uppercase tracking-widest text-brand-500">Harga Paket Layanan</span>
            <h2 class="font-outfit text-3xl md:text-4xl font-extrabold text-slate-900 mt-2">Investasi Sesuai Skala Bisnis Anda</h2>
            <p class="text-slate-500 mt-4">Pilihan paket fleksibel tanpa biaya tersembunyi. Mulai uji coba gratis 30 hari.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
            <!-- Plan 1 -->
            <div class="bg-white p-8 rounded-xl border border-slate-200 flex flex-col justify-between hover:shadow-md transition-shadow">
                <div>
                    <h3 class="font-outfit text-xl font-bold text-slate-900">Starter</h3>
                    <p class="text-xs text-slate-400 mt-1">Sempurna untuk Usaha Kecil / Toko Retail</p>
                    <div class="my-6">
                        <span class="text-3xl font-black text-slate-900">Rp 299.000</span>
                        <span class="text-xs text-slate-400">/ bulan</span>
                    </div>
                    <ul class="space-y-3.5 text-xs text-slate-600 border-t border-slate-100 pt-6">
                        <li class="flex items-center gap-2">✓ 1 Gudang Default</li>
                        <li class="flex items-center gap-2">✓ Modul Kasir POS Premium</li>
                        <li class="flex items-center gap-2">✓ Manajemen Produk &amp; Stok</li>
                        <li class="flex items-center gap-2">✓ CRM Pelanggan Dasar</li>
                        <li class="flex items-center gap-2 text-slate-300">✗ Modul HRD &amp; Payroll</li>
                    </ul>
                </div>
                <a href="{{ route('register') }}" class="block text-center border border-slate-200 hover:border-brand-500 hover:text-brand-500 font-bold text-xs uppercase tracking-wider py-3.5 px-6 rounded-md mt-8 transition-colors">
                    Coba Sekarang
                </a>
            </div>

            <!-- Plan 2 -->
            <div class="bg-white p-8 rounded-xl border-2 border-brand-500 flex flex-col justify-between relative shadow-xl shadow-brand-500/5">
                <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-brand-500 text-white text-[9px] font-black uppercase tracking-wider px-3.5 py-1 rounded-full">
                    Pilihan Utama Bisnis
                </span>
                <div>
                    <h3 class="font-outfit text-xl font-bold text-slate-900">Professional</h3>
                    <p class="text-xs text-brand-600 font-semibold mt-1">Ideal untuk Perusahaan Berkembang</p>
                    <div class="my-6">
                        <span class="text-4xl font-black text-slate-900">Rp 599.000</span>
                        <span class="text-xs text-slate-400">/ bulan</span>
                    </div>
                    <ul class="space-y-3.5 text-xs text-slate-600 border-t border-slate-100 pt-6">
                        <li class="flex items-center gap-2 font-bold text-slate-800">✓ Gudang &amp; Cabang Tanpa Batas</li>
                        <li class="flex items-center gap-2">✓ Modul POS Premium, Sales &amp; Purchase</li>
                        <li class="flex items-center gap-2">✓ Stock Opname &amp; Mutasi Real-time</li>
                        <li class="flex items-center gap-2">✓ Pencatatan Keuangan Ledger Otomatis</li>
                        <li class="flex items-center gap-2">✓ HRD, Payroll &amp; Slip Gaji Digital</li>
                        <li class="flex items-center gap-2">✓ Kontrol Hak Akses Multi-User</li>
                    </ul>
                </div>
                <a href="{{ route('register') }}" class="block text-center bg-brand-500 hover:bg-brand-600 text-white font-extrabold text-xs uppercase tracking-wider py-3.5 px-6 rounded-md mt-8 transition-all shadow-sm">
                    Mulai Uji Coba Gratis
                </a>
            </div>

            <!-- Plan 3 -->
            <div class="bg-white p-8 rounded-xl border border-slate-200 flex flex-col justify-between hover:shadow-md transition-shadow">
                <div>
                    <h3 class="font-outfit text-xl font-bold text-slate-900">Enterprise</h3>
                    <p class="text-xs text-slate-400 mt-1">Kustomisasi Skala Perusahaan Besar</p>
                    <div class="my-6">
                        <span class="text-3xl font-black text-slate-900">Rp 1.200.000</span>
                        <span class="text-xs text-slate-400">/ bulan</span>
                    </div>
                    <ul class="space-y-3.5 text-xs text-slate-600 border-t border-slate-100 pt-6">
                        <li class="flex items-center gap-2">✓ Semua Fitur Professional</li>
                        <li class="flex items-center gap-2">✓ API Terbuka &amp; Integrasi Kustom</li>
                        <li class="flex items-center gap-2">✓ Dedicated Server &amp; SLA 99.9%</li>
                        <li class="flex items-center gap-2">✓ Dukungan Akun Spesialis 24/7</li>
                        <li class="flex items-center gap-2">✓ Layanan On-premise / Private Cloud</li>
                    </ul>
                </div>
                <a href="{{ route('register') }}" class="block text-center border border-slate-200 hover:border-brand-500 hover:text-brand-500 font-bold text-xs uppercase tracking-wider py-3.5 px-6 rounded-md mt-8 transition-colors">
                    Hubungi Sales
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-16 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" class="w-10 h-10 object-contain" alt="NusaERP Logo">
                    <span class="font-outfit font-black text-lg tracking-wider"><span class="text-[#0270c9]">Nusa</span><span class="text-[#10b981]">ERP</span></span>
                </div>
                <p class="text-xs leading-relaxed">Software ERP &amp; CRM SaaS terlengkap untuk akselerasi pertumbuhan bisnis Anda di Indonesia.</p>
            </div>
            <div>
                <h4 class="font-bold text-white text-xs uppercase tracking-wider mb-4">Fitur</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#features" class="hover:text-white transition-colors">Kasir POS</a></li>
                    <li><a href="#features" class="hover:text-white transition-colors">Stok Gudang</a></li>
                    <li><a href="#features" class="hover:text-white transition-colors">Akuntansi</a></li>
                    <li><a href="#features" class="hover:text-white transition-colors">HRD &amp; Payroll</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-white text-xs uppercase tracking-wider mb-4">Solusi</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#" class="hover:text-white transition-colors">Distribusi &amp; Logistik</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Retail &amp; Dagang</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Manufaktur</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">F&amp;B / Restoran</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-white text-xs uppercase tracking-wider mb-4">Hubungi Kami</h4>
                <p class="text-xs">Email: support@nusaerp.com</p>
                <p class="text-xs mt-1">Telepon: (021) 500-244</p>
                <p class="text-xs mt-1">Jakarta, Indonesia</p>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 mt-12 pt-8 border-t border-slate-800 flex flex-col md:flex-row justify-between items-center gap-4 text-xs">
            <p>&copy; {{ date('Y') }} NusaERP. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-white transition-colors">Syarat &amp; Ketentuan</a>
                <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
            </div>
        </div>
    </footer>

</body>
</html>
