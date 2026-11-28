<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login Sistem Pelaporan Kelompok Binaan">
    <title>Masuk Portal — SIPROHUTA</title>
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
                <h2 class="text-3xl font-extrabold text-[#1A3636] font-outfit mb-2 tracking-tight">Selamat Datang!</h2>
                <p class="text-sm text-gray-500 mb-8 leading-relaxed">Silakan masukkan email dan password yang terdaftar</p>

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-2xl shadow-sm text-xs font-semibold flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Email</label>
                        <div class="relative">
                            <input type="email" name="email" id="email" required
                                   placeholder="admin@pelaporan.com"
                                   class="w-full pl-11 pr-4 py-3.5 bg-gray-50/50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] focus:bg-white outline-none transition-all placeholder:text-gray-300 text-sm text-gray-800"
                                   value="{{ old('email') }}">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Password</label>
                            <a href="/forgot-password" class="text-xs font-bold text-[#4F6F52] hover:text-[#1A3636] transition-colors">Lupa Password?</a>
                        </div>
                        <div class="relative">
                            <input type="password" name="password" id="password" required
                                   placeholder="••••••••"
                                   class="w-full pl-11 pr-11 py-3.5 bg-gray-50/50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] focus:bg-white outline-none transition-all placeholder:text-gray-300 text-sm text-gray-800">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <button type="button" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-[#4F6F52] transition-colors" onclick="togglePassword()">
                                <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 py-1">
                        <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded text-[#4F6F52] focus:ring-[#4F6F52] border-gray-300 cursor-pointer">
                        <label for="remember" class="text-sm text-gray-500 select-none cursor-pointer">Ingat saya</label>
                    </div>

                    <button type="submit" class="w-full py-3.5 bg-[#60936F] hover:bg-[#4F6F52] text-white font-bold rounded-2xl shadow-lg shadow-[#60936F]/10 hover:shadow-[#4F6F52]/20 transition-all flex items-center justify-center gap-2 group text-sm font-outfit">
                        <span>Masuk Sekarang</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l4-4m0 0l-4-4m4 4H3m13 4h1a2 2 0 002-2V7a2 2 0 00-2-2h-1" />
                        </svg>
                    </button>
                </form>
            </div>

            <div class="mt-10">
                <p class="text-center text-sm text-gray-500">
                    Belum punya akun? <a href="/register" class="font-bold text-[#4F6F52] hover:text-[#1A3636] hover:underline transition-colors">Daftar di sini</a>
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
            
            <!-- Floating Decorative Stars -->
            <div class="relative z-10 self-end">
                <!-- Top Right Accent or spacer -->
            </div>

            <!-- Central Content -->
            <div class="relative z-10 text-center my-auto px-4">
                <h2 class="font-serif-elegant text-5xl lg:text-6xl font-semibold tracking-wide text-[#E8DFCA] mb-6 drop-shadow-sm">SIPROHUTA</h2>
                <p class="text-white/90 text-sm max-w-sm mx-auto leading-relaxed font-light font-outfit">
                    Pelaporan hasil produksi kelompok binaan pada UPTD KPHL Bukit Barisan Unit V
                </p>
            </div>

            <!-- Bottom decorative spacer -->
            <div class="relative z-10 flex justify-end">
            </div>
        </div>

    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
            } else {
                input.type = 'password';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
            }
        }
    </script>

    @if (session('success'))
    <!-- Registration Success Modal Overlay -->
    <div id="success-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-sm transition-opacity duration-300">
        <!-- Modal Card -->
        <div class="bg-white w-full max-w-md rounded-[2.5rem] p-8 shadow-2xl text-center transform scale-95 opacity-0 transition-all duration-300 ease-out" id="modal-card">
            <!-- Success Icon Group -->
            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-50 mb-6 relative">
                <div class="absolute inset-0 rounded-full bg-green-100/50 animate-ping duration-1000"></div>
                <svg class="h-10 w-10 text-green-600 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <!-- Text Contents -->
            <h3 class="text-2xl font-black text-[#1A3636] font-outfit mb-3 tracking-tight">Registrasi Berhasil!</h3>
            <p class="text-sm text-gray-500 mb-8 leading-relaxed">
                Akun kelompok binaan Anda telah berhasil didaftarkan. Silakan masuk menggunakan email dan password yang baru saja Anda daftarkan.
            </p>

            <!-- Action Button -->
            <button onclick="closeSuccessModal()" class="w-full py-3.5 bg-[#60936F] hover:bg-[#4F6F52] text-white font-bold rounded-2xl shadow-lg shadow-[#60936F]/10 hover:shadow-[#4F6F52]/20 transition-all text-sm font-outfit">
                Saya Mengerti, Masuk
            </button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('success-modal');
            const card = document.getElementById('modal-card');
            
            // Trigger slide/fade in animation
            setTimeout(() => {
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            }, 50);
        });

        function closeSuccessModal() {
            const modal = document.getElementById('success-modal');
            const card = document.getElementById('modal-card');
            
            // Trigger slide/fade out animation
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.remove();
            }, 300);
        }
    </script>
    @endif
</body>
</html>
