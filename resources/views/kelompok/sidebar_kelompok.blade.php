@php
    $user = auth()->user();
    $initials = $user ? strtoupper(substr($user->nama, 0, 2)) : 'KU';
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
                    <p class="text-[9px] text-white/50 uppercase tracking-widest block -mt-1">Kelompok Binaan</p>
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="px-4 space-y-1">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>
                </svg>
                <span class="text-sm font-medium">Dashboard</span>
            </a>

            <!-- Pelaporan -->
            <a href="{{ route('pelaporan.index') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('pelaporan.index') || request()->is('pelaporan*') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span class="text-sm font-medium">Pelaporan</span>
            </a>

            <!-- Riwayat Pelaporan -->
            <a href="{{ route('kelompok.riwayat') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('kelompok.riwayat*') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span class="text-sm font-medium">Riwayat Laporan</span>
            </a>
        </nav>
    </div>

    <!-- Bottom User Profile & Logout -->
    <div class="p-4 border-t border-white/5 bg-[#1A3636]">
        @if($user)
            <div class="flex items-center gap-3 p-2 bg-white/5 rounded-lg mb-3 border border-white/5">
                <!-- Avatar Initials -->
                <div class="w-8 h-8 rounded-lg overflow-hidden bg-gradient-to-br from-[#4F6F52] to-[#1A3636] flex items-center justify-center border border-[#D6BD98]/30 shadow-sm shrink-0">
                    <span class="text-[10px] font-black text-[#D6BD98] tracking-wider">{{ $initials }}</span>
                </div>
                <!-- Profile Details -->
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-white truncate" title="{{ $user->nama }}">{{ $user->nama }}</p>
                    <span class="inline-flex mt-0.5 px-1.5 py-0.2 bg-[#4F6F52]/20 text-[#D6BD98] text-[8px] font-black uppercase rounded tracking-wider border border-[#4F6F52]/30">
                        {{ $user->role->role_name }}
                    </span>
                    @php
                        $kelompokUsaha = $user->kelompokUsaha;
                        $penyuluhNama = ($kelompokUsaha && $kelompokUsaha->penyuluh && $kelompokUsaha->penyuluh->user) 
                            ? $kelompokUsaha->penyuluh->user->nama 
                            : null;
                    @endphp
                    @if($penyuluhNama)
                        <p class="text-[9px] text-white/50 mt-1 truncate" title="Penyuluh: {{ $penyuluhNama }}">
                            Penyuluh: {{ $penyuluhNama }}
                        </p>
                    @endif
                </div>
            </div>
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
