<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Verifikasi OTP Sistem Pelaporan Kelompok Binaan">
    <title>Verifikasi OTP — SIPROHUTA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
        .font-outfit {
            font-family: 'Outfit', sans-serif;
        }
        .font-serif-elegant {
            font-family: 'Playfair Display', Georgia, serif;
        }
    </style>
</head>
<body class="bg-[#F4F6F6] min-h-screen flex items-center justify-center p-4 md:p-6 lg:p-8">
    <div class="w-full max-w-[1100px] bg-white rounded-[2.5rem] shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2 min-h-[680px] border border-gray-100">
        
        <!-- Left: Form Section -->
        <div class="p-8 md:p-12 lg:p-16 flex flex-col justify-between bg-white">
            <div>
                <!-- Brand Header Logo -->
                <div class="flex items-center gap-3 mb-10">
                    <img src="{{ asset('images/logo-sumbar.png') }}" alt="Logo Sumatera Barat" class="h-12 w-auto object-contain">
                    <div class="h-8 w-[1.5px] bg-gray-200"></div>
                    <div class="flex flex-col">
                        <img src="{{ asset('images/siprohuta.png') }}" alt="Logo SIPROHUTA" class="h-7 w-auto object-contain self-start">
                        <span class="text-[7.5px] font-bold text-gray-400 uppercase tracking-wider block mt-1.5 leading-none">Sistem Informasi Pelaporan Produksi Hasil Hutan</span>
                    </div>
                </div>

                <!-- Form Heading -->
                <h2 class="text-3xl font-extrabold text-[#1A3636] font-outfit mb-2 tracking-tight">Verifikasi OTP</h2>
                <p class="text-sm text-gray-500 mb-8 leading-relaxed">Kode OTP 6-digit telah dikirim ke email Anda <strong>{{ substr(session('otp_email'), 0, 3) . '***' . substr(session('otp_email'), strpos(session('otp_email'), '@')) }}</strong>. Silakan masukkan kode tersebut di bawah ini.</p>

                <!-- Error & Success Messages -->
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-2xl shadow-sm text-xs font-semibold flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @if (session('success'))
                    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded-2xl shadow-sm text-xs font-semibold flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- OTP Form -->
                <form method="POST" action="{{ route('forgot.otp.post') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="otp" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Kode OTP 6 Digit</label>
                        <div class="relative">
                            <input type="text" name="otp" id="otp" required maxlength="6"
                                   placeholder="Contoh: 123456" autocomplete="one-time-code"
                                   class="w-full pl-11 pr-4 py-3.5 bg-gray-50/50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] focus:bg-white outline-none tracking-[4px] font-bold text-center transition-all placeholder:text-gray-300 text-lg text-gray-800">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3.5 bg-[#60936F] hover:bg-[#4F6F52] text-white font-bold rounded-2xl shadow-lg shadow-[#60936F]/10 hover:shadow-[#4F6F52]/20 transition-all flex items-center justify-center gap-2 group text-sm font-outfit">
                        <span>Verifikasi OTP</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </button>
                </form>
            </div>

            <div class="mt-10">
                <p class="text-center text-sm text-gray-500">
                    Salah email? <a href="/forgot-password" class="font-bold text-[#4F6F52] hover:text-[#1A3636] hover:underline transition-colors">Ubah Email</a>
                </p>
                <div class="mt-6 pt-6 border-t border-gray-100 text-center text-xs text-gray-400">
                    © 2026 KPHL - Isra Rahma Dina. All rights reserved.
                </div>
            </div>
        </div>

        <!-- Right: Image Section -->
        <div class="hidden md:flex relative bg-[#1A3636] flex-col justify-between p-12 lg:p-16 overflow-hidden">
            <!-- Background Image -->
            <img src="{{ asset('images/forest-bg.png') }}" alt="Hutan Indonesia" class="absolute inset-0 w-full h-full object-cover opacity-60">
            <!-- Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-[#1A3636]/60 via-[#1A3636]/80 to-[#2E4130]/90 mix-blend-multiply"></div>
            
            <div class="relative z-10 self-end"></div>

            <!-- Central Content -->
            <div class="relative z-10 text-center my-auto px-4">
                <h2 class="font-serif-elegant text-5xl lg:text-6xl font-semibold tracking-wide text-[#E8DFCA] mb-6 drop-shadow-sm">SIPROHUTA</h2>
                <p class="text-white/90 text-sm max-w-sm mx-auto leading-relaxed font-light font-outfit">
                    Periksa folder masuk atau spam email Anda. Kode ini kedaluwarsa dalam 15 menit.
                </p>
            </div>

            <div class="relative z-10 flex justify-end"></div>
        </div>

    </div>
</body>
</html>
