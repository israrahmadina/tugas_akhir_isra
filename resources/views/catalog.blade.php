<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SIPROHUTA — Katalog Produk Kehutanan</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Vite / Fallback compilation) -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <!-- Standard TailwindCDN Fallback for immediate rendering in development -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Plus Jakarta Sans', 'sans-serif'],
                            outfit: ['Outfit', 'sans-serif'],
                        },
                        colors: {
                            forest: {
                                50: '#F5F7F6',
                                100: '#E6EBE9',
                                200: '#CCD8D4',
                                300: '#A3B8B2',
                                400: '#739288',
                                500: '#4F6F52', // Main green
                                600: '#3D563F',
                                700: '#2E4130',
                                800: '#1A3636', // Dark green
                                900: '#122525',
                            }
                        }
                    }
                }
            }
        </script>
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(180deg, #E8EFEB 0%, #DEE8E2 30%, #E6EBE9 60%, #F0F3F1 100%);
            min-height: 100vh;
        }
        h1, h2, h3, h4, h5, h6, .font-outfit {
            font-family: 'Outfit', sans-serif;
        }
        .font-serif-elegant {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .glassmorphism {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .hero-gradient {
            background: linear-gradient(135deg, #1A3636 0%, #2E4130 40%, #4F6F52 80%, #60936F 100%);
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #F1F5F9;
            border-radius: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }

        /* Forest color overrides */
        .bg-forest-50 { background-color: #F5F7F6 !important; }
        .bg-forest-100 { background-color: #E6EBE9 !important; }
        .bg-forest-500 { background-color: #4F6F52 !important; }
        .bg-forest-600 { background-color: #3D563F !important; }
        .bg-forest-700 { background-color: #2E4130 !important; }
        .bg-forest-800 { background-color: #1A3636 !important; }
        .bg-forest-900 { background-color: #122525 !important; }
        
        .hover\:bg-forest-900:hover { background-color: #122525 !important; }
        .hover\:bg-forest-800:hover { background-color: #1A3636 !important; }

        .text-forest-500 { color: #4F6F52 !important; }
        .text-forest-600 { color: #3D563F !important; }
        .text-forest-750 { color: #234B38 !important; }
        .text-forest-800 { color: #1A3636 !important; }
        
        .border-forest-100\/60 { border-color: rgba(230, 235, 233, 0.6) !important; }
        .shadow-forest-800\/10 { box-shadow: 0 4px 6px -1px rgba(26, 54, 54, 0.1), 0 2px 4px -1px rgba(26, 54, 54, 0.06) !important; }
        .shadow-forest-800\/15 { box-shadow: 0 10px 15px -3px rgba(26, 54, 54, 0.15), 0 4px 6px -2px rgba(26, 54, 54, 0.05) !important; }
        
        .from-forest-800 { --tw-gradient-from: #1A3636 !important; --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to, rgba(26, 54, 54, 0)) !important; }
        .to-forest-600 { --tw-gradient-to: #3D563F !important; }

        /* Card uniformity */
        .catalog-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .catalog-card .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .catalog-card .card-body .card-content {
            flex: 1;
        }

        /* Leaf decoration animation */
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(3deg); }
        }
        .float-anim { animation: float 4s ease-in-out infinite; }
        .float-anim-delay { animation: float 5s ease-in-out 1s infinite; }

        /* Fade-in */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }

        /* Custom active styling */
        .tab-link-active {
            color: #4F6F52 !important;
            border-bottom-color: #4F6F52 !important;
            font-weight: 800 !important;
        }
    </style>
</head>
<body class="antialiased min-h-screen text-slate-800 flex flex-col pb-12">

    <!-- FULL-WIDTH NAVBAR -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-lg border-b border-slate-200/60 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
            <!-- Brand / Logo -->
            <a href="#beranda" class="flex items-center gap-2.5 group">
                <!-- Logo Sumbar -->
                <img src="{{ asset('images/logo-sumbar.png') }}" alt="Logo Sumatera Barat" class="h-10 w-auto md:h-11 drop-shadow-sm object-contain group-hover:scale-105 transition-transform duration-300">
                
                <!-- Vertical Divider -->
                <div class="h-7 w-[1px] bg-slate-300"></div>

                <!-- SIPROHUTA Branding -->
                <div>
                    <img src="{{ asset('images/siprohuta.png') }}" alt="Logo SIPROHUTA" class="h-5 md:h-5.5 w-auto object-contain">
                    <span class="text-[6.5px] font-extrabold text-slate-400 uppercase tracking-wider block mt-0.5 leading-none">Sistem Informasi Pelaporan Produksi Hasil Hutan</span>
                </div>
            </a>

            <!-- Navigation Links (Desktop) -->
            <nav class="hidden lg:flex items-center gap-8">
                <a href="#beranda" class="text-sm font-bold text-slate-500 hover:text-forest-800 transition-colors py-1 border-b-2 border-transparent hover:border-forest-500">Beranda</a>
                <a href="#katalog" class="text-sm font-bold text-slate-500 hover:text-forest-800 transition-colors py-1 border-b-2 border-transparent hover:border-forest-500">Katalog Produk</a>
                <a href="#produksi" class="text-sm font-bold text-slate-500 hover:text-forest-800 transition-colors py-1 border-b-2 border-transparent hover:border-forest-500">Produksi Kelompok Binaan</a>
                <a href="#tentang" class="text-sm font-bold text-slate-500 hover:text-forest-800 transition-colors py-1 border-b-2 border-transparent hover:border-forest-500">Tentang Kami</a>
            </nav>

            <!-- Auth/Dashboard Button (Desktop) -->
            <div class="hidden lg:flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-forest-800 text-white hover:bg-forest-900 text-sm font-bold rounded-2xl transition-all duration-300 shadow-md shadow-forest-800/10 hover:shadow-lg">
                        <span>Dashboard</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h6v6"/><path d="M24 8 14 18l-4-4-8 8"/></svg>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-rose-50 text-rose-700 hover:bg-rose-100 hover:text-rose-800 text-sm font-bold rounded-2xl transition-all duration-300 border border-rose-100">
                            <span>Keluar</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" x2="12"/></svg>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 border border-forest-500 text-forest-750 hover:bg-forest-50/50 text-sm font-bold rounded-2xl transition-all duration-300">
                        <span>Masuk</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    </a>
                    <a href="/register" class="inline-flex items-center gap-2 px-5 py-2.5 bg-forest-800 hover:bg-forest-900 text-white text-sm font-bold rounded-2xl transition-all duration-300 shadow-md shadow-forest-800/10 hover:shadow-lg">
                        <span>Daftar</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                    </a>
                @endauth
            </div>

            <!-- Hamburger Button (Mobile) -->
            <button id="mobileMenuBtn" class="lg:hidden p-2 rounded-xl text-slate-500 hover:text-forest-800 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-forest-500 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16m-7 6h7"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Navigation Menu Dropdown -->
        <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-100 bg-white/95 backdrop-blur-lg px-4 py-4 space-y-3 shadow-inner">
            <a href="#beranda" class="block py-2.5 px-4 text-sm font-bold text-slate-600 hover:text-forest-800 hover:bg-slate-50 rounded-xl transition-all">Beranda</a>
            <a href="#katalog" class="block py-2.5 px-4 text-sm font-bold text-slate-600 hover:text-forest-800 hover:bg-slate-50 rounded-xl transition-all">Katalog Produk</a>
            <a href="#produksi" class="block py-2.5 px-4 text-sm font-bold text-slate-600 hover:text-forest-800 hover:bg-slate-50 rounded-xl transition-all">Produksi Kelompok Binaan</a>
            <a href="#tentang" class="block py-2.5 px-4 text-sm font-bold text-slate-600 hover:text-forest-800 hover:bg-slate-50 rounded-xl transition-all">Tentang Kami</a>
            
            <div class="pt-4 border-t border-slate-100 flex flex-col gap-2">
                @auth
                    <a href="{{ url('/dashboard') }}" class="w-full justify-center inline-flex items-center gap-2 px-5 py-2.5 bg-forest-800 text-white hover:bg-forest-900 text-sm font-bold rounded-2xl transition-all">
                        <span>Dashboard</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 8h6v6"/><path d="M24 8 14 18l-4-4-8 8"/></svg>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="w-full inline">
                        @csrf
                        <button type="submit" class="w-full justify-center inline-flex items-center gap-2 px-5 py-2.5 bg-rose-50 text-rose-700 hover:bg-rose-100 text-sm font-bold rounded-2xl transition-all border border-rose-100">
                            <span>Keluar</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" x2="12"/></svg>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="w-full justify-center inline-flex items-center gap-2 px-5 py-2.5 border border-forest-500 text-forest-750 hover:bg-forest-50/50 text-sm font-bold rounded-2xl transition-all">
                        <span>Masuk</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    </a>
                    <a href="/register" class="w-full justify-center inline-flex items-center gap-2 px-5 py-2.5 bg-forest-800 hover:bg-forest-900 text-white text-sm font-bold rounded-2xl transition-all">
                        <span>Daftar</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- HERO LANDING PAGE SECTION -->
    <section id="beranda" class="relative min-h-[85vh] flex items-center overflow-hidden">
        <!-- Full-width Forest Background Image -->
        <img src="{{ asset('images/forest-bg.png') }}" alt="Hutan Indonesia" class="absolute inset-0 w-full h-full object-cover">
        <!-- Dark Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#1A3636]/90 via-[#1A3636]/75 to-[#2E4130]/50"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#1A3636]/60 via-transparent to-transparent"></div>

        <!-- Floating leaf decorations for premium feel -->
        <div class="absolute top-1/4 right-1/4 text-emerald-400/20 pointer-events-none float-anim hidden lg:block">
            <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66l.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
        </div>
        <div class="absolute bottom-1/4 left-1/12 text-lime-400/10 pointer-events-none float-anim-delay hidden lg:block">
            <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66l.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 md:px-8 w-full py-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left: Text Content -->
                <div class="text-white fade-in-up">
                    <!-- SIPROHUTA Logo -->
                    <div class="flex items-center gap-3 mb-8">
                        <img src="{{ asset('images/siprohuta.png') }}" alt="SIPROHUTA" class="h-10 md:h-14 w-auto object-contain drop-shadow-lg">
                    </div>
                    
                    <p class="text-sm md:text-base font-extrabold text-[#E8DFCA] uppercase tracking-[0.2em] mb-4">Sistem Informasi Pelaporan Produksi Hasil Hutan</p>
                    
                    <h1 class="font-serif-elegant text-5xl md:text-7xl font-bold tracking-wide leading-tight mb-6 drop-shadow-sm">
                        Katalog Produk<br>Kehutanan
                    </h1>
                    
                    <p class="text-lg md:text-xl text-slate-200/90 leading-relaxed font-semibold mb-10 max-w-2xl">
                        Jelajahi produk-produk unggulan dari kelompok tani hutan dan perhutanan sosial binaan KPHL. Semua data produksi terverifikasi secara transparan.
                    </p>
                </div>

                <!-- Right: Stats Cards -->
                <div class="flex flex-col gap-5 lg:pl-8 fade-in-up" style="animation-delay: 0.2s;">
                    <!-- Stat Card 1: Total Kelompok Usaha -->
                    <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-[2rem] p-6 flex items-center gap-5 shadow-lg shadow-black/10 hover:bg-white/15 transition-all">
                        <div class="w-16 h-16 bg-emerald-500/20 rounded-2xl flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-emerald-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <div>
                            <span class="text-xs font-black uppercase tracking-widest text-slate-300/80 block">Total Kelompok Usaha</span>
                            <span class="font-outfit font-extrabold text-4xl text-white block mt-1">{{ $totalKelompok }}</span>
                            <span class="text-sm font-bold text-slate-350 mt-1 block">Kelompok binaan terdaftar</span>
                        </div>
                    </div>

                    <!-- Stat Card 2: Total Produk -->
                    <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-[2rem] p-6 flex items-center gap-5 shadow-lg shadow-black/10 hover:bg-white/15 transition-all">
                        <div class="w-16 h-16 bg-amber-500/20 rounded-2xl flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                        </div>
                        <div>
                            <span class="text-xs font-black uppercase tracking-widest text-slate-300/80 block">Total Produk</span>
                            <span class="font-outfit font-extrabold text-4xl text-white block mt-1">{{ $totalProduk }}</span>
                            <span class="text-sm font-bold text-slate-350 mt-1 block">Jenis produk kehutanan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- SEARCH & FILTER SECTION -->
    <main id="katalog" class="max-w-7xl mx-auto px-4 md:px-8 w-full flex-1 pt-10">
        
        <div class="bg-gradient-to-br from-[#EAEFEF] to-white rounded-[2rem] border border-slate-200/80 shadow-md p-6 mb-10">
            <!-- Search & Dropdowns Row -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search Box -->
                <div class="relative">
                    <input type="text" id="searchInput" oninput="filterCatalog()" placeholder="Cari kelompok usaha, nama produk..." class="w-full pl-12 pr-4 py-4 bg-white border border-slate-300 rounded-2xl focus:outline-none focus:ring-4 focus:ring-forest-500/15 focus:border-forest-500 transition-all font-semibold text-base shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>

                <!-- Kategori Filter (dropdown) -->
                <div>
                    <select id="kategoriFilter" onchange="filterCatalog()" class="w-full px-4 py-4 bg-white border border-slate-300 rounded-2xl focus:outline-none focus:ring-4 focus:ring-forest-500/15 focus:border-forest-500 transition-all font-bold text-base text-slate-650 cursor-pointer shadow-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}">{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Nama Produk Filter (dropdown) -->
                <div>
                    <select id="produkFilter" onchange="filterCatalog()" class="w-full px-4 py-4 bg-white border border-slate-300 rounded-2xl focus:outline-none focus:ring-4 focus:ring-forest-500/15 focus:border-forest-500 transition-all font-bold text-base text-slate-650 cursor-pointer shadow-sm">
                        <option value="">Semua Produk</option>
                        @foreach($produkNames as $produk)
                            <option value="{{ strtolower($produk) }}">{{ $produk }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- CATALOG GRID -->
        <div id="catalogGrid" class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($kelompokUsahaList as $kelompok)
                <!-- Card Item -->
                <div class="catalog-card bg-white rounded-[2.5rem] border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden group relative"
                     data-name="{{ strtolower($kelompok->nama_usaha) }} {{ strtolower(implode(' ', $kelompok->daftar_produk)) }}"
                     data-binaan="{{ $kelompok->jenis_kelompok_binaan }}"
                     data-skema="{{ $kelompok->skema ?? '' }}"
                     data-category="|{{ implode('|', $kelompok->daftar_kategori) }}|">
                    
                    <!-- Product Image -->
                    <div class="h-52 bg-slate-50 border-b border-slate-100 overflow-hidden relative shrink-0">
                        @if($kelompok->foto_cover)
                            <img src="{{ asset('storage/' . $kelompok->foto_cover) }}" alt="Foto {{ $kelompok->nama_usaha }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-tr from-forest-800 via-forest-600 to-emerald-500 flex items-center justify-center text-white relative">
                                <div class="absolute inset-0 bg-black/5"></div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span class="font-outfit font-black text-2xl tracking-tighter absolute bottom-6 left-6 text-white/40 uppercase italic">
                                    {{ substr($kelompok->nama_usaha, 0, 3) }}
                                </span>
                            </div>
                        @endif
                        
                        <!-- Badges overlays -->
                        <div class="absolute top-4 left-4 flex flex-col gap-2">
                            <!-- Binaan Tag -->
                            @if($kelompok->jenis_kelompok_binaan === 'KTH (Kelompok Tani Hutan)')
                                <span class="px-3 py-1 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-[9px] font-black rounded-full uppercase tracking-wider shadow-md">KTH</span>
                            @else
                                <span class="px-3 py-1 bg-gradient-to-r from-teal-500 to-emerald-500 text-white text-[9px] font-black rounded-full uppercase tracking-wider shadow-md">KPS</span>
                            @endif

                            <!-- Skema -->
                            @if($kelompok->skema)
                                <span class="px-3 py-1 bg-gradient-to-r from-forest-800 to-forest-700 text-white text-[9px] font-black rounded-full uppercase tracking-wider shadow-md">{{ substr($kelompok->skema, 0, 3) }}</span>
                            @endif
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body p-6">
                        <div class="card-content">
                            <!-- Category label -->
                            <span class="text-[9px] font-black text-forest-500 uppercase tracking-widest block mb-1">
                                {{ implode(' / ', $kelompok->daftar_kategori) ?: 'Umum' }}
                            </span>

                            <!-- Usaha Title -->
                            <h3 class="font-outfit font-extrabold text-lg text-slate-800 tracking-tight leading-snug group-hover:text-forest-800 transition-colors line-clamp-1 mb-1">
                                {{ $kelompok->nama_usaha }}
                            </h3>

                            <!-- Product Name info -->
                            <p class="text-xs font-bold text-slate-500 mb-2">
                                Komoditas: <span class="text-slate-700">{{ implode(', ', $kelompok->daftar_produk) ?: '-' }}</span>
                            </p>

                            <!-- Deskripsi -->
                            @if($kelompok->deskripsi)
                                <p class="text-[11px] text-slate-500 leading-relaxed mb-4 line-clamp-2 italic">{{ $kelompok->deskripsi }}</p>
                            @endif

                            <!-- Contact Person -->
                            <div class="bg-gradient-to-br from-forest-50 to-emerald-50/50 border border-forest-100/60 p-4 rounded-2xl mb-4 shadow-sm">
                                <span class="text-[9px] font-bold text-forest-700 uppercase tracking-widest block mb-1.5">📞 Contact Person</span>
                                @if($kelompok->user && $kelompok->user->contact_person)
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center shrink-0">
                                            {{-- WhatsApp icon --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.123.556 4.115 1.524 5.84L.057 23.882l6.221-1.438A11.946 11.946 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.893 0-3.666-.523-5.181-1.432l-.371-.22-3.693.853.88-3.596-.24-.385A9.944 9.944 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            @php
                                                $wa = $kelompok->user->contact_person;
                                                $waFormatted = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $wa));
                                            @endphp
                                            <a href="https://wa.me/{{ $waFormatted }}" target="_blank" rel="noopener noreferrer"
                                               class="font-outfit font-bold text-sm text-emerald-700 hover:text-emerald-900 underline underline-offset-2 block transition-colors">
                                                {{ $wa }}
                                            </a>
                                            <span class="text-[9px] font-semibold text-slate-400">{{ $kelompok->user->nama ?? 'Penanggung Jawab' }}</span>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-xs font-semibold text-slate-400 italic">Belum tersedia</span>
                                @endif
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <!-- Location mini -->
                            <div class="flex items-center gap-1.5 text-slate-400 min-w-0 flex-1 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span class="text-[10px] font-bold truncate">
                                    @php
                                        $addr = json_decode($kelompok->alamat_lengkap);
                                        $loc = $addr ? ($addr->desa->nama ?? $addr->kecamatan->nama ?? 'Lokasi') : $kelompok->alamat_lengkap;
                                    @endphp
                                    {{ $loc }}
                                </span>
                            </div>

                            <!-- Action button -->
                            <button onclick="openDetailModal({{ json_encode([
                                'id' => $kelompok->kelompok_id,
                                'nama_usaha' => $kelompok->nama_usaha,
                                'binaan' => $kelompok->jenis_kelompok_binaan,
                                'skema' => $kelompok->skema ?? '-',
                                'produk' => implode(', ', $kelompok->daftar_produk) ?: '-',
                                'kategori' => implode(' / ', $kelompok->daftar_kategori) ?: 'Umum',
                                'deskripsi' => $kelompok->deskripsi ?? 'Belum ada deskripsi usaha.',
                                'legalitas' => $kelompok->legalitas_perizinan ?? '-',
                                'alamat' => $kelompok->formatted_alamat,
                                'penyuluh' => $kelompok->penyuluh?->user?->nama ?? '-',
                                'penyuluh_nip' => $kelompok->penyuluh?->nip_penyuluh ?? '-',
                                'total_produksi' => number_format($kelompok->total_produksi) . ' ' . strtoupper($kelompok->satuan),
                                'contact_person' => $kelompok->user->contact_person ?? null,
                                'contact_nama' => $kelompok->user->nama ?? null,
                                'foto' => $kelompok->foto_cover ? asset('storage/' . $kelompok->foto_cover) : null,
                                'sub_produks' => $kelompok->subProduks->map(function ($sp) {
                                    return [
                                        'nama' => $sp->nama_sub_produk ?: ($sp->produk->nama_produk ?? ''),
                                        'foto' => $sp->pivot->foto_produk ? asset('storage/' . $sp->pivot->foto_produk) : null
                                    ];
                                }),
                                'laporans' => $kelompok->laporans->map(function ($l) {
                                    return [
                                        'periode' => $l->jadwal ? \Carbon\Carbon::parse($l->jadwal->tanggal_mulai)->translatedFormat('F Y') : \Carbon\Carbon::parse($l->created_at)->translatedFormat('F Y'),
                                        'jumlah' => number_format($l->jumlah_produksi) . ' ' . ($l->subProduk?->satuan ?? ''),
                                        'stup' => $l->jumlah_stup ? number_format($l->jumlah_stup) : '-',
                                    ];
                                })
                            ]) }})" class="px-4 py-2 bg-white hover:bg-gradient-to-r hover:from-forest-800 hover:to-forest-600 hover:text-white border border-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-all duration-300 shadow-sm hover:shadow-md hover:shadow-forest-800/10">
                                Detail KUPS
                            </button>
                        </div>
                    </div>

                </div>
            @empty
                <!-- Empty State -->
                <div class="col-span-full py-20 text-center bg-white border border-slate-100 rounded-[2.5rem] p-8">
                    <div class="w-20 h-20 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100/50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 12h-15m0 0l3-3m-3 3l3 3m12-3h-12" /></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Tidak ada Kelompok Usaha</h3>
                    <p class="text-sm text-slate-500 max-w-sm mx-auto mt-1">Belum ada kelompok usaha binaan kehutanan yang ditambahkan ke dalam database.</p>
                </div>
            @endforelse
    </main>

    <!-- PRODUKSI KELOMPOK BINAAN SECTION -->
    <section id="produksi" class="max-w-7xl mx-auto px-4 md:px-8 w-full py-6 mt-4 scroll-mt-20">
        <!-- Main Section Container with Rich Forest Gradient Background -->
        <div class="relative bg-gradient-to-b from-forest-50/90 via-emerald-50/50 to-teal-50/80 rounded-[2.5rem] p-5 sm:p-8 border border-forest-100 shadow-xl overflow-hidden">
            
            <!-- Ambient Floating Decorative Glows -->
            <div class="absolute -top-12 -right-12 w-80 h-80 bg-emerald-400/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-12 -left-12 w-80 h-80 bg-teal-500/20 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Grid Layout (Left 8 cols for Chart, Right 4 cols for Side Panel) -->
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                
                <!-- Left: Chart Box (lg:col-span-8) -->
                <div class="lg:col-span-8 bg-white/95 backdrop-blur-md rounded-[2rem] border border-slate-200/90 shadow-lg hover:shadow-xl p-5 sm:p-6 flex flex-col justify-between transition-all relative overflow-hidden">
                    <!-- Top Gradient Stripe -->
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-forest-800 via-forest-500 to-emerald-400"></div>

                    <!-- Chart Header: Title & Dropdown Filters -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pt-1">
                        <div>
                            <h3 class="font-outfit font-extrabold text-lg md:text-xl text-slate-800 tracking-tight">
                                Produk &amp; Akumulasi Hasil Produksi
                            </h3>
                            <p class="text-xs text-slate-500 font-medium">
                                Grafik akumulasi hasil produksi dan target dari seluruh kelompok binaan.
                            </p>
                        </div>

                        <!-- Filter Dropdowns (Tahun & Bulan) -->
                        <div class="flex items-center gap-2 shrink-0">
                            <select id="chartFilterTahun" onchange="onPublicChartPeriodChange()" class="px-3 py-1.5 bg-slate-50 hover:bg-forest-50/50 border border-slate-200 focus:border-forest-500 rounded-xl focus:outline-none focus:ring-2 focus:ring-forest-500/15 font-bold text-xs text-slate-700 cursor-pointer shadow-sm transition-all">
                                @foreach($availableYears as $yr)
                                    <option value="{{ $yr }}">Tahun {{ $yr }}</option>
                                @endforeach
                            </select>
                            
                            <select id="chartFilterBulan" onchange="onPublicChartPeriodChange()" class="px-3 py-1.5 bg-slate-50 hover:bg-forest-50/50 border border-slate-200 focus:border-forest-500 rounded-xl focus:outline-none focus:ring-2 focus:ring-forest-500/15 font-bold text-xs text-slate-700 cursor-pointer shadow-sm transition-all">
                                <option value="all" selected>Semua Bulan</option>
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Maret</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Juni</option>
                                <option value="7">Juli</option>
                                <option value="8">Agustus</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                        </div>
                    </div>

                    <!-- Legend & Subtitle Row -->
                    <div class="flex flex-wrap items-center justify-between gap-3 text-xs font-bold text-slate-600 mb-4 bg-gradient-to-r from-forest-50/80 via-emerald-50/50 to-slate-50 p-3 rounded-xl border border-forest-100/80 shadow-sm">
                        <div class="flex items-center gap-5">
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded bg-[#1A3636] inline-block shadow-sm"></span>
                                <span class="text-slate-800 text-[11px]">Total Produksi Tervalidasi</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded bg-[#D9E2EC] border border-slate-300 inline-block shadow-sm"></span>
                                <span class="text-slate-800 text-[11px]">% Produksi Terrealisasi</span>
                            </div>
                        </div>
                        <span class="text-[10px] text-slate-500 font-semibold italic">
                            (Untuk produk tanpa target, hanya total produksi ditampilkan)
                        </span>
                    </div>
                    
                    <!-- Chart canvas container -->
                    <div class="relative bg-white p-2 rounded-xl flex-1 h-[260px] min-h-[260px] border border-slate-100">
                        <canvas id="publicVerticalChart"></canvas>
                    </div>
                </div>

                <!-- Right: Detail Komoditas / Rincian Produksi Box (lg:col-span-4) -->
                <div class="lg:col-span-4 bg-white/95 backdrop-blur-md rounded-[2rem] border border-slate-200/90 shadow-lg hover:shadow-xl p-5 sm:p-6 flex flex-col justify-between transition-all relative overflow-hidden">
                    <!-- Top Gradient Stripe -->
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-teal-700 via-forest-500 to-emerald-400"></div>

                    <!-- Header -->
                    <div class="pt-1">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[9px] font-black tracking-widest text-forest-750 uppercase">
                                DETAIL KOMODITAS
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-gradient-to-r from-forest-800 to-forest-750 text-white rounded-full text-[10px] font-extrabold shadow-sm border border-white/20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-emerald-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5"/>
                                </svg>
                                Klik Grafik
                            </span>
                        </div>
                        <h3 id="sidePanelTitle" class="font-outfit font-extrabold text-lg text-slate-800 tracking-tight">
                            Rincian Produksi
                        </h3>
                    </div>

                    <!-- Content Body Container (Dynamic JS content insertion) -->
                    <div id="sidePanelBody" class="flex-1 my-4 flex flex-col justify-center">
                        <!-- Default state (No product clicked yet) -->
                        <div class="py-6 text-center flex flex-col items-center justify-center">
                            <div class="w-14 h-14 bg-gradient-to-br from-emerald-100 via-forest-50 to-teal-100 text-forest-800 rounded-2xl flex items-center justify-center mb-3 border border-forest-200/60 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-forest-750" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
                                </svg>
                            </div>
                            <h4 class="font-outfit font-extrabold text-slate-800 text-sm">Pilih Komoditas pada Grafik</h4>
                            <p class="text-xs text-slate-500 font-medium max-w-xs mt-1 leading-relaxed">
                                Klik salah satu batang diagram komoditas di samping untuk melihat rincian per kelompok binaan.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- TENTANG KAMI SECTION -->
    <section id="tentang" class="bg-forest-900 text-white py-16 mt-24">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="text-white">
                    <span class="inline-flex items-center gap-2 px-3 py-1 bg-white/15 rounded-full text-[10px] font-black uppercase tracking-widest mb-4 border border-white/20">
                        🌲 Tentang Program
                    </span>
                    <h2 class="font-serif-elegant font-bold text-3xl md:text-4xl tracking-wide mb-6">
                        Pemberdayaan KPS &amp;<br>Kelompok Tani Kehutanan
                    </h2>
                    <p class="text-emerald-50/90 leading-relaxed font-medium mb-6">
                        Kelompok  Perhutanan Sosial (KPS) dan Kelompok Tani Hutan (KTH) merupakan pilar utama dalam menjaga kelestarian hutan sekaligus meningkatkan kesejahteraan ekonomi masyarakat sekitar hutan lindung. Melalui pendampingan intensif dari Kesatuan Pengelolaan Hutan Lindung (KPHL), program ini memfasilitasi kelompok binaan dalam pemanfaatan Hasil Hutan Bukan Kayu (HHBK) secara berkelanjutan.
                    </p>
                    <p class="text-emerald-50/90 leading-relaxed font-medium">
                        Katalog KUPS ini berfungsi sebagai platform transparansi publik untuk memantau hasil produksi riil secara langsung. Selain itu, katalog ini dirancang sebagai sarana promosi digital untuk mengenalkan komoditas unggulan kehutanan—seperti madu lebah alami, benang sutera berkualitas tinggi, kemiri, jengkol, dan produk agroforestri lainnya—kepada masyarakat umum guna memperluas akses pasar tanpa hambatan perantara.
                    </p>
                </div>
                
                <div class="bg-white/10 border border-white/20 p-8 rounded-[2rem] relative overflow-hidden backdrop-blur-sm shadow-xl">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-300/15 rounded-full -mr-8 -mt-8"></div>
                    <div class="absolute bottom-0 left-0 w-16 h-16 bg-lime-300/10 rounded-full -ml-4 -mb-4"></div>
                    
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-emerald-400/20 rounded-xl flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <h3 class="font-outfit font-bold text-xl text-white">Informasi Kontak & Layanan</h3>
                    </div>
                    
                    <ul class="space-y-5">
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-emerald-400/15 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <span class="text-sm text-emerald-50/80 leading-relaxed">
                               Jl. Raya Padang-Indarung Km 8, Kota Padang, Sumatera Barat.
                            </span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-emerald-400/15 rounded-lg flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <span class="text-sm text-emerald-50/80">support.kphl@sumbar.go.id</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-emerald-400/15 rounded-lg flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66l.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8z"/></svg>
                            </div>
                            <span class="text-sm text-emerald-50/80">Dinas Kehutanan Provinsi Sumatera Barat</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="text-center text-xs text-slate-400 font-bold tracking-wide mt-12 py-6">
        <p>&copy; {{ date('Y') }} KPHL - Isra Rahma Dina. All rights reserved.</p>
    </footer>

    <!-- ══════════════════════════ DETAILS MODAL ══════════════════════════ -->
    <div id="detailModalOverlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-[4px] z-[100] hidden items-center justify-center p-4 overflow-y-auto">
        
        <!-- Modal Card -->
        <div id="detailModal" class="bg-white w-full max-w-4xl rounded-[2.5rem] shadow-2xl overflow-hidden transform scale-95 opacity-0 transition-all duration-300 flex flex-col md:flex-row max-h-[90vh]">
            
            <!-- Left Side: Large Photo & Quick tags -->
            <div class="w-full md:w-5/12 bg-slate-50 border-r border-slate-100 flex flex-col relative">
                <!-- Close btn for mobile -->
                <button onclick="closeDetailModal()" class="absolute top-4 right-4 md:hidden z-10 w-9 h-9 bg-white text-slate-500 rounded-full flex items-center justify-center shadow-lg border border-slate-200/50 hover:bg-slate-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <div class="h-64 md:h-full relative overflow-hidden flex-1">
                    <img id="m-foto" src="" alt="Foto Produk" class="w-full h-full object-cover">
                    <!-- Gradient overlay on photo -->
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/65 via-transparent to-transparent"></div>
                    
                    <!-- Left Corner absolute tags on image -->
                    <div class="absolute bottom-6 left-6 text-white">
                        <span id="m-kategori" class="text-[9px] font-black text-emerald-400 uppercase tracking-widest block mb-1">Kategori</span>
                        <h4 id="m-usaha" class="font-outfit font-extrabold text-2xl tracking-tight leading-tight">Nama Kelompok Usaha</h4>
                    </div>
                </div>
            </div>

            <!-- Right Side: Extensive details tabs -->
            <div class="w-full md:w-7/12 p-8 flex flex-col justify-between overflow-y-auto custom-scrollbar">
                <!-- Close Button (Desktop) -->
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <span id="m-binaan" class="px-3 py-1 bg-forest-800 text-white text-[9px] font-black rounded-full uppercase tracking-wider">KTH</span>
                        <span id="m-skema" class="ml-2 px-3 py-1 bg-slate-100 text-slate-600 text-[9px] font-black rounded-full uppercase tracking-wider border border-slate-200/50">Skema</span>
                    </div>
                    <button onclick="closeDetailModal()" class="hidden md:flex w-9 h-9 bg-slate-50 text-slate-500 rounded-full items-center justify-center border border-slate-200/50 hover:bg-slate-100 hover:text-slate-800 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-6">
                    <!-- Deskripsi Usaha -->
                    <div>
                        <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1.5">Deskripsi Kelompok</span>
                        <p id="m-deskripsi" class="text-xs text-slate-600 leading-relaxed font-semibold italic bg-slate-50 border border-slate-100 p-4 rounded-2xl">
                            Deskripsi kelompok usaha
                        </p>
                    </div>

                    <!-- Details Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 pt-4 border-t border-slate-50">
                        <div>
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">Komoditas Utama</span>
                            <div id="m-produk-container" class="flex flex-wrap gap-1.5 mt-0.5">
                                <!-- Clickable badges will be injected here -->
                            </div>
                        </div>
                        <div>
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">Legalitas Perizinan / SK</span>
                            <span id="m-legalitas" class="text-xs font-bold text-slate-800 block mt-0.5">SK.123/KPHL/2026</span>
                        </div>
                        <div>
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">Penyuluh Pendamping</span>
                            <span id="m-penyuluh" class="text-xs font-bold text-slate-800 block mt-0.5">Nama Penyuluh</span>
                            <span id="m-penyuluh-nip" class="text-[9px] font-semibold text-slate-400 block -mt-0.5">NIP</span>
                        </div>
                        <div>
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">📞 Contact Person</span>
                            <a id="m-contact-person" href="#" target="_blank" rel="noopener noreferrer"
                               class="text-xs font-black text-emerald-700 hover:text-emerald-900 underline underline-offset-2 block mt-0.5 transition-colors">-</a>
                            <span id="m-contact-nama" class="text-[9px] font-semibold text-slate-400 block">Penanggung Jawab</span>
                        </div>
                        <div class="sm:col-span-2">
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">Alamat Lengkap</span>
                            <span id="m-alamat" class="text-xs font-bold text-slate-600 block mt-0.5 leading-relaxed">Alamat</span>
                        </div>
                    </div>

                </div>

                <div class="pt-6 mt-6 border-t border-slate-50">
                    <button onclick="closeDetailModal()" class="w-full py-3 bg-forest-800 hover:bg-forest-900 text-white font-bold rounded-2xl transition-all duration-300">
                        Tutup Detail
                    </button>
                </div>
            </div>

        </div>

    </div>

    <!-- SCRIPTS FOR INTERACTIVE FILTERING & MODAL -->
    <script>
        // ── Tab/Multi-Page Navigation Router ──────────────────────
        function showTab(tabId) {
            const tabs = ['beranda', 'katalog', 'produksi', 'tentang'];
            if (!tabs.includes(tabId)) {
                tabId = 'beranda';
            }

            // Hide all tabs
            tabs.forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.classList.add('hidden');
                }
            });

            // Show active tab
            const activeEl = document.getElementById(tabId);
            if (activeEl) {
                activeEl.classList.remove('hidden');
            }

            // Update desktop navbar active states
            const desktopLinks = document.querySelectorAll('nav a');
            desktopLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (href === '#' + tabId) {
                    link.className = "text-sm font-black text-forest-800 border-b-2 border-forest-500 pb-1";
                } else {
                    link.className = "text-sm font-bold text-slate-500 hover:text-forest-800 transition-colors py-1 border-b-2 border-transparent hover:border-forest-500";
                }
            });

            // Update mobile navbar active states
            const mobileLinks = document.querySelectorAll('#mobileMenu a');
            mobileLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (href === '#' + tabId) {
                    link.className = "block py-2.5 px-4 text-sm font-black text-forest-800 bg-forest-50 rounded-xl transition-all";
                } else {
                    link.className = "block py-2.5 px-4 text-sm font-bold text-slate-600 hover:text-forest-800 hover:bg-slate-50 rounded-xl transition-all";
                }
            });

            // Hide mobile menu dropdown on tab switch
            const mobileMenu = document.getElementById('mobileMenu');
            if (mobileMenu) {
                mobileMenu.classList.add('hidden');
            }
            
            // Scroll window to top
            window.scrollTo(0, 0);
        }

        // Listen for hash change
        window.addEventListener('hashchange', () => {
            const hash = window.location.hash.replace('#', '') || 'beranda';
            showTab(hash);
        });

        // Trigger on load
        showTab(window.location.hash.replace('#', '') || 'beranda');

        // ── Real-time Search & Multi-Filters logic ──────────────────
        function filterCatalog() {
            const searchQuery = document.getElementById('searchInput').value.toLowerCase().trim();
            const kategoriQuery = document.getElementById('kategoriFilter').value;
            const produkQuery = document.getElementById('produkFilter').value;
            
            let matchCount = 0;

            document.querySelectorAll('.catalog-card').forEach(card => {
                const name = card.getAttribute('data-name');
                const category = card.getAttribute('data-category');

                const matchesSearch = !searchQuery || name.includes(searchQuery);
                const matchesKategori = !kategoriQuery || category.includes('|' + kategoriQuery + '|');
                const matchesProduk = !produkQuery || name.includes(produkQuery);

                if (matchesSearch && matchesKategori && matchesProduk) {
                    card.classList.remove('hidden');
                    matchCount++;
                } else {
                    card.classList.add('hidden');
                }
            });
            
            // Handle display of Empty State if all filtered out
            const gridEl = document.getElementById('catalogGrid');
            const emptyEl = document.getElementById('emptyFilterState');
            
            if (matchCount === 0) {
                if (!emptyEl) {
                    const emptyHtml = `
                        <div id="emptyFilterState" class="col-span-full py-16 text-center bg-white border border-slate-100 rounded-[2.5rem] p-8 fade-in">
                            <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </div>
                            <h3 class="text-base font-bold text-slate-800">Tidak ada hasil cocok</h3>
                            <p class="text-xs text-slate-400 mt-1">Coba sesuaikan pencarian atau filter yang Anda pilih.</p>
                        </div>`;
                    gridEl.insertAdjacentHTML('beforeend', emptyHtml);
                }
            } else {
                if (emptyEl) emptyEl.remove();
            }
        }

        // ── Details Modal Open/Close helpers ───────────────────────
        function openDetailModal(data) {
            const overlay = document.getElementById('detailModalOverlay');
            const modal = document.getElementById('detailModal');
            
            // Populate basic data
            document.getElementById('m-usaha').innerText = data.nama_usaha;
            document.getElementById('m-kategori').innerText = data.kategori;
            document.getElementById('m-binaan').innerText = data.binaan === 'KTH (Kelompok Tani Hutan)' ? 'KTH' : 'KPS';
            document.getElementById('m-skema').innerText = data.skema ? data.skema : '-';
            document.getElementById('m-deskripsi').innerText = data.deskripsi;
            // Populate sub_produks badges
            const subProdContainer = document.getElementById('m-produk-container');
            subProdContainer.innerHTML = '';
            
            if (data.sub_produks && data.sub_produks.length > 0) {
                data.sub_produks.forEach(sp => {
                    const badge = document.createElement('button');
                    badge.type = 'button';
                    badge.className = 'inline-flex items-center gap-1.5 px-2 py-1 rounded-lg text-[10px] font-semibold bg-forest-500/10 text-forest-800 hover:bg-forest-500/25 transition-all border border-transparent focus:border-forest-500 focus:outline-none';
                    
                    const name = sp.nama;
                    const photoUrl = sp.foto ? sp.foto : `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=4F6F52&color=fff`;
                    
                    badge.innerHTML = `
                        <img class="w-4 h-4 rounded object-cover" src="${photoUrl}">
                        <span>${name}</span>
                    `;
                    
                    badge.onclick = () => {
                        document.getElementById('m-foto').src = photoUrl;
                    };
                    
                    subProdContainer.appendChild(badge);
                });
            } else {
                subProdContainer.innerHTML = '<span class="text-xs text-gray-400 font-medium">-</span>';
            }

            document.getElementById('m-legalitas').innerText = data.legalitas;
            document.getElementById('m-penyuluh').innerText = data.penyuluh;
            document.getElementById('m-penyuluh-nip').innerText = 'NIP. ' + data.penyuluh_nip;

            // Contact Person → WhatsApp link
            const cpEl = document.getElementById('m-contact-person');
            const cpNama = document.getElementById('m-contact-nama');
            if (data.contact_person) {
                const waNumber = data.contact_person.replace(/[^0-9]/g, '').replace(/^0/, '62');
                cpEl.innerText = data.contact_person;
                cpEl.href = `https://wa.me/${waNumber}`;
                cpEl.title = 'Chat via WhatsApp';
            } else {
                cpEl.innerText = 'Belum tersedia';
                cpEl.href = '#';
            }
            cpNama.innerText = data.contact_nama || 'Penanggung Jawab';

            document.getElementById('m-alamat').innerText = data.alamat;

            // Product Photo preview (show first product photo by default if available)
            const fotoEl = document.getElementById('m-foto');
            const firstSubFoto = data.sub_produks?.[0]?.foto;
            if (firstSubFoto) {
                fotoEl.src = firstSubFoto;
            } else if (data.foto) {
                fotoEl.src = data.foto;
            } else {
                // If null, draw dynamic pattern / placeholder on the modal
                fotoEl.src = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="300" height="300" viewBox="0 0 100 100"><rect width="100" height="100" fill="%232E4130"/><path d="M0 100 L50 20 L100 100 Z" fill="%231A3636" opacity="0.4"/><circle cx="50" cy="50" r="10" fill="%23fff" opacity="0.1"/></svg>';
            }

            // Trigger animations
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            
            setTimeout(() => {
                overlay.classList.add('bg-slate-900/60');
                modal.classList.remove('scale-95', 'opacity-0');
                modal.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeDetailModal() {
            const overlay = document.getElementById('detailModalOverlay');
            const modal = document.getElementById('detailModal');
            
            modal.classList.remove('scale-100', 'opacity-100');
            modal.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                overlay.classList.remove('flex');
                overlay.classList.add('hidden');
            }, 300);
        }

        // Close on backdrop click
        document.getElementById('detailModalOverlay').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDetailModal();
            }
        });

        // ── Mobile Hamburger Menu ──────────────────────────────
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

    <!-- Public Chart Renderer Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const allReports = @json($allValidReports);
            const registeredProducts = @json($registeredProducts);
            const kelompokDataList = @json($kelompokDataList);

            let myChart = null;
            let currentFilteredReports = [];

            const filterTahun = document.getElementById('chartFilterTahun');
            const filterBulan = document.getElementById('chartFilterBulan');
            const canvas = document.getElementById('publicVerticalChart');

            // Default to current year and month
            const today = new Date();
            const currentYear = today.getFullYear();
            const currentMonth = today.getMonth();
            
            let defaultYear = currentYear;
            let defaultMonth = currentMonth;
            if (currentMonth === 0) {
                defaultYear = currentYear - 1;
                defaultMonth = 12;
            }

            if (filterTahun && Array.from(filterTahun.options).some(opt => opt.value == defaultYear)) {
                filterTahun.value = defaultYear;
            } else if (filterTahun && filterTahun.options.length > 0) {
                filterTahun.value = filterTahun.options[0].value;
            }
            if (filterBulan) {
                filterBulan.value = defaultMonth.toString();
            }

            // Custom Chart.js Plugin for Top Bar Badges (Production & Target %)
            const barBadgesPlugin = {
                id: 'barBadgesPlugin',
                afterDatasetsDraw(chart) {
                    const { ctx } = chart;
                    chart.data.datasets.forEach((dataset, datasetIndex) => {
                        const meta = chart.getDatasetMeta(datasetIndex);
                        meta.data.forEach((bar, index) => {
                            const val = dataset.data[index];
                            const rawData = dataset.rawMeta ? dataset.rawMeta[index] : null;
                            if (!rawData || val <= 0) return;

                            const { x, y } = bar;
                            ctx.save();

                            // 1. Value Badge (Dark Green Pill e.g. "23 M3")
                            const valText = `${rawData.formattedVal} ${rawData.satuan}`.toUpperCase();
                            ctx.font = '800 10px "Plus Jakarta Sans", sans-serif';
                            const textWidth = ctx.measureText(valText).width;
                            const pillWidth = textWidth + 14;
                            const pillHeight = 20;

                            let pillY = y - pillHeight - 4;
                            if (pillY < 25) pillY = y + 6;

                            ctx.fillStyle = '#1A3636';
                            ctx.beginPath();
                            if (ctx.roundRect) {
                                ctx.roundRect(x - pillWidth / 2, pillY, pillWidth, pillHeight, 6);
                            } else {
                                ctx.rect(x - pillWidth / 2, pillY, pillWidth, pillHeight);
                            }
                            ctx.fill();

                            ctx.fillStyle = '#FFFFFF';
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';
                            ctx.fillText(valText, x, pillY + pillHeight / 2);

                            // 2. Target % Badge (Light Grayish-Blue Pill e.g. "95.8% TARGET")
                            if (rawData.targetPct > 0) {
                                const targetText = `${rawData.targetPct}% TARGET`;
                                ctx.font = '800 9px "Plus Jakarta Sans", sans-serif';
                                const tTextWidth = ctx.measureText(targetText).width;
                                const tPillWidth = tTextWidth + 12;
                                const tPillHeight = 18;
                                const tPillY = pillY - tPillHeight - 4;

                                ctx.fillStyle = '#D9E2EC';
                                ctx.beginPath();
                                if (ctx.roundRect) {
                                    ctx.roundRect(x - tPillWidth / 2, tPillY, tPillWidth, tPillHeight, 5);
                                } else {
                                    ctx.rect(x - tPillWidth / 2, tPillY, tPillWidth, tPillHeight);
                                }
                                ctx.fill();

                                ctx.fillStyle = '#1A3636';
                                ctx.textAlign = 'center';
                                ctx.textBaseline = 'middle';
                                ctx.fillText(targetText, x, tPillY + tPillHeight / 2);
                            }

                            ctx.restore();
                        });
                    });
                }
            };

            function updatePublicChart() {
                if (!canvas) return;
                const year = filterTahun ? filterTahun.value : currentYear;
                const month = filterBulan ? filterBulan.value : 'all';

                // Filter reports by selected year and month
                currentFilteredReports = allReports.filter(r => r.tahun == year);
                if (month !== 'all') {
                    currentFilteredReports = currentFilteredReports.filter(r => r.bulan == month);
                }

                // Compute product labels and metadata
                const chartLabels = [];
                const chartData = [];
                const rawMeta = [];

                registeredProducts.forEach(p => {
                    const prodReports = currentFilteredReports.filter(r => r.produk_id === p.produk_id);
                    
                    // Get unit from reports or subproduks fallback
                    let satuan = 'Unit';
                    if (prodReports.length > 0 && prodReports[0].satuan) {
                        satuan = prodReports[0].satuan;
                    } else if (p.sub_produks && p.sub_produks.length > 0 && p.sub_produks[0].satuan) {
                        satuan = p.sub_produks[0].satuan;
                    } else if (p.menggunakan_stup) {
                        satuan = 'Stup';
                    } else if (p.menggunakan_pengunjung) {
                        satuan = 'Orang';
                    }

                    // Format label: lowercased name + (unit)
                    const labelStr = `${p.nama_produk.toLowerCase()} (${satuan.toUpperCase()})`;
                    chartLabels.push(labelStr);

                    let totalVal = 0;
                    let totalTarget = 0;

                    if (prodReports.length > 0) {
                        if (p.menggunakan_pengunjung) {
                            totalVal = prodReports.reduce((sum, r) => sum + (r.jumlah_wni ?? 0) + (r.jumlah_wna ?? 0), 0);
                        } else if (p.menggunakan_stup) {
                            totalVal = prodReports.reduce((sum, r) => sum + (r.jumlah_stup ?? 0), 0);
                        } else {
                            totalVal = prodReports.reduce((sum, r) => sum + (r.jumlah_produksi ?? 0), 0);
                        }

                        totalTarget = prodReports.reduce((sum, r) => sum + (r.target_laporan ?? 0), 0);
                    }

                    let targetPct = 0;
                    if (totalTarget > 0 && totalVal > 0) {
                        targetPct = Math.round((totalVal / totalTarget) * 1000) / 10;
                    }

                    chartData.push(totalVal);
                    rawMeta.push({
                        produk: p,
                        totalVal: totalVal,
                        formattedVal: totalVal.toLocaleString('id-ID'),
                        totalTarget: totalTarget,
                        targetPct: targetPct,
                        satuan: satuan
                    });
                });

                const datasets = [{
                    label: 'Total Realisasi',
                    data: chartData,
                    rawMeta: rawMeta,
                    backgroundColor: '#1A3636',
                    borderColor: '#1A3636',
                    borderWidth: 1,
                    borderRadius: 8,
                    maxBarThickness: 50
                }];

                // Destroy old instance
                if (myChart) {
                    myChart.destroy();
                }

                const ctx = canvas.getContext('2d');
                myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: chartLabels,
                        datasets: datasets
                    },
                    plugins: [barBadgesPlugin],
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: {
                            padding: { top: 40 }
                        },
                        animation: { duration: 500, easing: 'easeOutQuart' },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(26, 54, 54, 0.95)',
                                titleColor: '#ffffff',
                                bodyColor: '#e2e8f0',
                                titleFont: { size: 13, weight: 'bold', family: 'Plus Jakarta Sans' },
                                bodyFont: { size: 12, family: 'Plus Jakarta Sans' },
                                padding: { x: 12, y: 10 },
                                cornerRadius: 12,
                                callbacks: {
                                    label: function(context) {
                                        const meta = context.dataset.rawMeta[context.dataIndex];
                                        if (!meta || meta.totalVal === 0) return 'Belum ada data produksi';
                                        
                                        const lines = [`Total Realisasi: ${meta.formattedVal} ${meta.satuan}`];
                                        if (meta.totalTarget > 0) {
                                            lines.push(`Total Target: ${meta.totalTarget.toLocaleString('id-ID')} ${meta.satuan}`);
                                            lines.push(`Terrealisasi: ${meta.targetPct}%`);
                                        }
                                        return lines;
                                    }
                                }
                            }
                        },
                        onClick: (event, elements) => {
                            if (elements && elements.length > 0) {
                                const index = elements[0].index;
                                const meta = rawMeta[index];
                                showProductDetailSidePanel(meta);
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                border: { display: true, color: '#CBD5E1' },
                                ticks: { 
                                    color: '#1E293B', 
                                    font: { size: 11, weight: '700', family: 'Plus Jakarta Sans' }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(226, 232, 240, 0.6)' },
                                border: { display: false },
                                ticks: {
                                    color: '#64748B',
                                    font: { size: 11, family: 'Plus Jakarta Sans' },
                                    callback: function(value) {
                                        return Number.isInteger(value) ? value.toLocaleString('id-ID') : '';
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'JUMLAH PRODUKSI (ABSOLUTE)',
                                    color: '#64748B',
                                    font: { size: 10, weight: '800', family: 'Plus Jakarta Sans' }
                                }
                            }
                        }
                    }
                });

                // Reset side panel when period changes
                resetProductDetailSidePanel();
            }

            // Function to update the right side detail panel when a product bar is clicked
            window.showProductDetailSidePanel = function(meta) {
                const titleEl = document.getElementById('sidePanelTitle');
                const bodyEl = document.getElementById('sidePanelBody');

                if (!meta || !titleEl || !bodyEl) return;

                const prod = meta.produk;
                titleEl.innerHTML = `Rincian Produksi: <span class="text-forest-750 font-serif-elegant">${prod.nama_produk}</span>`;

                // Filter reports for this product
                const prodReports = currentFilteredReports.filter(r => r.produk_id === prod.produk_id);

                if (prodReports.length === 0) {
                    bodyEl.innerHTML = `
                        <div class="py-8 text-center flex flex-col items-center justify-center fade-in">
                            <div class="w-14 h-14 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                            </div>
                            <h4 class="font-outfit font-bold text-slate-800 text-sm">Belum Ada Realisasi</h4>
                            <p class="text-xs text-slate-400 font-medium mt-1">Belum ada laporan produksi terverifikasi untuk komoditas ini pada periode yang dipilih.</p>
                            <button onclick="resetProductDetailSidePanel()" class="mt-4 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all">
                                ← Kembali
                            </button>
                        </div>`;
                    return;
                }

                // Group reports by kelompok_id
                const groupsMap = {};
                prodReports.forEach(r => {
                    const kid = r.kelompok_id;
                    if (!groupsMap[kid]) {
                        groupsMap[kid] = {
                            kelompok_id: kid,
                            nama_usaha: r.nama_usaha,
                            binaan: r.jenis_kelompok_binaan === 'KTH (Kelompok Tani Hutan)' ? 'KTH' : (r.jenis_kelompok_binaan || 'KTH'),
                            totalProd: 0,
                            targetVal: 0,
                            satuan: meta.satuan
                        };
                    }

                    if (prod.menggunakan_pengunjung) {
                        groupsMap[kid].totalProd += (r.jumlah_wni ?? 0) + (r.jumlah_wna ?? 0);
                    } else if (prod.menggunakan_stup) {
                        groupsMap[kid].totalProd += (r.jumlah_stup ?? 0);
                    } else {
                        groupsMap[kid].totalProd += (r.jumlah_produksi ?? 0);
                    }

                    groupsMap[kid].targetVal += (r.target_laporan ?? 0);
                });

                const groupList = Object.values(groupsMap).sort((a, b) => b.totalProd - a.totalProd);
                const grandTotal = meta.totalVal > 0 ? meta.totalVal : 1;

                let htmlContent = `
                    <div class="space-y-4 fade-in">
                        <!-- Summary Header Box -->
                        <div class="bg-gradient-to-r from-forest-800 via-forest-750 to-[#122525] text-white border border-forest-600/30 rounded-2xl p-4 flex items-center justify-between shadow-md">
                            <div>
                                <span class="text-[10px] font-bold text-emerald-200 uppercase tracking-wider block">Total Terkumpul (${meta.satuan})</span>
                                <span class="font-outfit font-extrabold text-xl text-white block mt-0.5">${meta.formattedVal} ${meta.satuan}</span>
                            </div>
                            <span class="px-3 py-1 bg-white/15 text-white text-xs font-black rounded-xl border border-white/20 backdrop-blur-sm shadow-sm">
                                ${groupList.length} Kelompok Binaan
                            </span>
                        </div>

                        <!-- Kelompok Usaha List -->
                        <div class="space-y-3 max-h-[300px] overflow-y-auto custom-scrollbar pr-1">
                `;

                groupList.forEach(g => {
                    const pctShare = Math.min(100, Math.round((g.totalProd / grandTotal) * 100));
                    htmlContent += `
                        <div class="bg-white hover:bg-forest-50/50 border border-slate-200/90 hover:border-forest-500/40 rounded-2xl p-3.5 transition-all shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <span class="px-2 py-0.5 text-[9px] font-black bg-[#1A3636] text-white rounded-md uppercase tracking-wider">${g.binaan}</span>
                                        <h4 class="font-outfit font-extrabold text-sm text-slate-800 leading-tight">${g.nama_usaha}</h4>
                                    </div>
                                    <p class="text-xs text-slate-500 font-semibold">
                                        Hasil Produksi: <span class="font-black text-forest-800">${g.totalProd.toLocaleString('id-ID')} ${g.satuan}</span>
                                    </p>
                                </div>
                                <button onclick="openDetailModalByKelompokId('${g.kelompok_id}')" class="px-3.5 py-1.5 bg-forest-50 hover:bg-forest-800 text-forest-800 hover:text-white border border-forest-200/80 text-[11px] font-bold rounded-xl transition-all shadow-sm shrink-0">
                                    Detail KUPS
                                </button>
                            </div>
                            
                            <!-- Progress Bar Contribution -->
                            <div class="mt-2.5 flex items-center gap-2">
                                <div class="flex-1 bg-slate-100 h-2.5 rounded-full overflow-hidden border border-slate-200/50">
                                    <div class="bg-gradient-to-r from-forest-600 to-emerald-400 h-full rounded-full transition-all duration-500" style="width: ${pctShare}%"></div>
                                </div>
                                <span class="text-[10px] font-bold text-forest-800 shrink-0">${pctShare}%</span>
                            </div>
                        </div>
                    `;
                });

                htmlContent += `
                        </div>

                        <!-- Reset / Back button -->
                        <button onclick="resetProductDetailSidePanel()" class="w-full mt-2 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all flex items-center justify-center gap-2 border border-slate-200/70">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Lihat Semua Komoditas
                        </button>
                    </div>
                `;

                bodyEl.innerHTML = htmlContent;
            };

            window.resetProductDetailSidePanel = function() {
                const titleEl = document.getElementById('sidePanelTitle');
                const bodyEl = document.getElementById('sidePanelBody');

                if (titleEl) {
                    titleEl.innerText = 'Rincian Produksi';
                }
                if (bodyEl) {
                    bodyEl.innerHTML = `
                        <div class="py-12 text-center flex flex-col items-center justify-center fade-in">
                            <div class="w-20 h-20 bg-gradient-to-br from-emerald-100 via-forest-50 to-teal-100 text-forest-800 rounded-3xl flex items-center justify-center mb-4 border border-forest-200/60 shadow-md shadow-forest-500/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9 text-forest-750" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
                                </svg>
                            </div>
                            <h4 class="font-outfit font-extrabold text-slate-800 text-base">Pilih Komoditas pada Grafik</h4>
                            <p class="text-xs text-slate-500 font-medium max-w-xs mt-2 leading-relaxed">
                                Klik salah satu batang diagram komoditas di samping untuk melihat rincian per kelompok binaan.
                            </p>
                        </div>
                    `;
                }
            };

            window.openDetailModalByKelompokId = function(kelompokId) {
                const kData = kelompokDataList.find(k => k.id == kelompokId);
                if (kData) {
                    openDetailModal(kData);
                }
            };

            window.onPublicChartPeriodChange = function() {
                updatePublicChart();
            };

            // Initial render
            updatePublicChart();
        });
    </script>
</body>
</html>
