@php
    $user = Auth::user();
    $initials = $user ? strtoupper(substr($user->nama, 0, 2)) : 'PP';
@endphp

<aside class="w-64 bg-[#1A3636] text-white flex flex-col justify-between shadow-2xl z-50 sticky top-0 h-screen">
    <div class="overflow-y-auto overflow-x-hidden flex-1">
        <!-- Logo Header -->
        <div class="p-6 mb-2 border-b border-white/5">
            <div class="flex items-center gap-3">
                <!-- Logo Sumbar -->
                <img src="{{ asset('images/logo-sumbar.png') }}" alt="Logo Sumatera Barat" class="h-10 w-auto drop-shadow-sm object-contain">
                
                <!-- Vertical Divider -->
                <div class="h-6 w-[1px] bg-white/20"></div>

                <!-- Text Branding -->
                <div>
                    <h1 class="text-xl font-bold tracking-wider text-[#D6BD98]">SIPROHUTA</h1>
                    <p class="text-[9px] text-white/50 uppercase tracking-widest block -mt-1">Penyuluh Pendamping</p>
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="px-4 space-y-1">
            <!-- Dashboard -->
            <a href="{{ route('penyuluh.dashboard') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('penyuluh.dashboard') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>
                </svg>
                <span class="text-sm font-medium">Dashboard</span>
            </a>

            <!-- Verifikasi Laporan -->
            <a href="{{ route('penyuluh.verifikasi') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('penyuluh.verifikasi') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span class="text-sm font-medium">Verifikasi Laporan</span>
            </a>

            <!-- Riwayat Laporan -->
            <a href="{{ route('penyuluh.riwayat') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('penyuluh.riwayat*') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm font-medium">Riwayat Laporan</span>
            </a>
        </nav>
    </div>

    <!-- Bottom User Profile & Logout -->
    <div class="p-4 border-t border-white/5 bg-[#1A3636]">
        @if($user)
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-2 bg-white/5 hover:bg-white/10 rounded-lg mb-3 border border-white/5 transition-all duration-200 group cursor-pointer">
                <!-- Avatar Initials / Profile Picture -->
                <div class="w-8 h-8 rounded-lg overflow-hidden bg-gradient-to-br from-[#4F6F52] to-[#1A3636] flex items-center justify-center border border-[#D6BD98]/30 shadow-sm shrink-0">
                    @if(optional($user->penyuluh)->foto_profil)
                        <img src="{{ asset('storage/' . $user->penyuluh->foto_profil) }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-[10px] font-black text-[#D6BD98] tracking-wider">{{ $initials }}</span>
                    @endif
                </div>
                <!-- Profile Details -->
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-white truncate group-hover:text-[#D6BD98] transition-colors" title="{{ $user->nama }}">{{ $user->nama }}</p>
                    <span class="inline-flex mt-0.5 px-1.5 py-0.2 bg-[#4F6F52]/20 text-[#D6BD98] text-[8px] font-black uppercase rounded tracking-wider border border-[#4F6F52]/30">
                        {{ $user->role->role_name }}
                    </span>
                </div>
                <!-- Edit Chevron -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white/30 group-hover:text-white transition-colors shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @endif
        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" 
                    class="flex items-center justify-center w-full gap-2 px-4 py-3 text-sm font-medium text-white/60 hover:text-white hover:bg-white/5 rounded-lg transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                Keluar
            </button>
        </form>
    </div>
</aside>