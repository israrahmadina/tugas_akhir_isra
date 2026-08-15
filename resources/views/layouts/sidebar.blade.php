@php
    $user = Auth::user();
    $initials = $user ? strtoupper(substr($user->nama, 0, 2)) : 'AD';
@endphp

<aside class="w-64 bg-[#1A3636] text-white flex flex-col justify-between shadow-2xl z-50 sticky top-0 h-screen">
    <div class="overflow-y-auto overflow-x-hidden">
        <!-- Logo -->
        <div class="p-6 mb-2 border-b border-white/5">
            <div class="flex items-center gap-3">
                <!-- Logo Sumbar -->
                <img src="{{ asset('images/logo-sumbar.png') }}" alt="Logo Sumatera Barat" class="h-10 w-auto drop-shadow-sm object-contain">
                
                <!-- Vertical Divider -->
                <div class="h-6 w-[1px] bg-white/20"></div>
 
                <!-- Text Branding -->
                <div>
                    <h1 class="text-xl font-bold tracking-wider text-[#D6BD98]">SIPROHUTA</h1>
                    <p class="text-[9px] text-white/50 uppercase tracking-widest block -mt-1">Dashboard Panel</p>
                </div>
            </div>
        </div>

        <nav class="px-4 space-y-1">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->is('dashboard') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                <span class="text-sm font-medium">Dashboard</span>
            </a>
            <!-- KELOLA PRODUK (Admin Only) & PELAPORAN (Non-Admin Only) -->
            @if(Auth::user()->role->role_name === 'Admin')
                <!-- Kelola Produk (judul section, statis) -->
                <div class="pt-4">
                    <div class="flex items-center gap-3 px-4 py-2 text-white/50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span class="text-[11px] font-bold uppercase tracking-widest">Kelola Produk</span>
                    </div>

                    <!-- Kategori Produk -->
                    <a href="{{ route('kategori-produk.index') }}" 
                       class="flex items-center gap-3 pl-11 pr-4 py-2.5 rounded-lg transition-all duration-200 {{ request()->is('admin/kategori-produk*') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                        <span class="text-sm font-medium tracking-wide">Kategori Produk</span>
                    </a>

                    <!-- Daftar Produk -->
                    <a href="{{ route('produk.index') }}" 
                       class="flex items-center gap-3 pl-11 pr-4 py-2.5 rounded-lg transition-all duration-200 {{ request()->is('admin/produk*') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                        <span class="text-sm font-medium tracking-wide">Daftar Produk</span>
                    </a>
                </div>
            @elseif(Auth::user()->role->role_name === 'Seksi')
                <a href="{{ route('seksi.jadwal.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->is('seksi/jadwal*') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/>
                    </svg>
                    <span class="text-sm font-medium tracking-wide">Jadwal Pelaporan</span>
                </a>
            @else
                <a href="{{ route('pelaporan.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 {{ request()->is('pelaporan*') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6h13M9 17l-4-4m4 4l-4 4"/>
                    </svg>
                    <span class="text-sm font-medium tracking-wide">Pelaporan</span>
                </a>
            @endif

            <!-- User Management Group (Admin only) -->
            @if(Auth::user()->role->role_name === 'Admin')
                <!-- Manajemen User (judul section, statis) -->
                <div class="pt-4">
                    <div class="flex items-center gap-3 px-4 py-2 text-white/50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m5-1.13a4 4 0 100-8 4 4 0 000 8zm6 3.13a4 4 0 010 7.74"/>
                        </svg>
                        <span class="text-[11px] font-bold uppercase tracking-widest">Manajemen User</span>
                    </div>

                    <!-- KPHL -->
                    <a href="{{ route('kphl.index') }}" 
                       class="flex items-center gap-3 pl-11 pr-4 py-2.5 rounded-lg transition-all duration-200 {{ request()->is('admin/kphl*') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                        <span class="text-sm font-medium tracking-wide">KPHL</span>
                    </a>

                    <!-- Penyuluh -->
                    <a href="{{ route('penyuluh.index') }}" 
                       class="flex items-center gap-3 pl-11 pr-4 py-2.5 rounded-lg transition-all duration-200 {{ request()->is('admin/penyuluh*') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                        <span class="text-sm font-medium tracking-wide">Penyuluh</span>
                    </a>

                    <!-- Lembaga -->
                    <a href="{{ route('lembaga.index') }}" 
                       class="flex items-center gap-3 pl-11 pr-4 py-2.5 rounded-lg transition-all duration-200 {{ request()->is('admin/lembaga*') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                        <span class="text-sm font-medium tracking-wide">Kelompok Perhutanan Sosial</span>
                    </a>

                    <!-- Kelompok Usaha -->
                    <a href="{{ route('kelompok.index') }}" 
                       class="flex items-center gap-3 pl-11 pr-4 py-2.5 rounded-lg transition-all duration-200 {{ request()->is('admin/kelompok*') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                        <span class="text-sm font-medium tracking-wide">KUPS/KTH</span>
                    </a>

                    <!-- Seksi -->
                    <a href="{{ route('seksi.index') }}" 
                       class="flex items-center gap-3 pl-11 pr-4 py-2.5 rounded-lg transition-all duration-200 {{ request()->is('admin/seksi*') ? 'bg-[#4F6F52] text-white shadow-lg' : 'hover:bg-white/5 text-white/70 hover:text-white' }}">
                        <span class="text-sm font-medium tracking-wide">Seksi</span>
                    </a>
                </div>
            @endif
        </nav>
    </div>

    <!-- Bottom User Profile & Logout -->
    <div class="p-4 border-t border-white/5 bg-[#1A3636]">
        @if($user)
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-2 bg-white/5 hover:bg-white/10 rounded-lg mb-3 border border-white/5 transition-all duration-200 group cursor-pointer">
                <div class="w-8 h-8 rounded-lg overflow-hidden bg-gradient-to-br from-[#4F6F52] to-[#1A3636] flex items-center justify-center border border-[#D6BD98]/30 shadow-sm shrink-0">
                    @if($user->foto_profile)
                        <img src="{{ asset('storage/' . $user->foto_profile) }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-[10px] font-black text-[#D6BD98] tracking-wider">{{ $initials }}</span>
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-white truncate group-hover:text-[#D6BD98] transition-colors" title="{{ $user->nama }}">{{ $user->nama }}</p>
                    <span class="inline-flex mt-0.5 px-1.5 py-0.5 bg-[#4F6F52]/20 text-[#D6BD98] text-[8px] font-black uppercase rounded tracking-wider border border-[#4F6F52]/30">
                        {{ $user->role->role_name }}
                    </span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white/30 group-hover:text-white transition-colors shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @endif

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" 
                    class="flex items-center justify-center w-full gap-2 px-4 py-3 text-sm font-medium tracking-wide text-white/60 hover:text-white hover:bg-white/5 rounded-lg transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                Keluar
            </button>
        </form>
    </div>
</aside>

@push('scripts')
@endpush