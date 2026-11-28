@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('hide_topbar', true)

@section('content')

@php
    $user = auth()->user();
    $notifikasis = $user->notifikasis()->latest()->limit(10)->get();
    $unreadCount = $notifikasis->where('is_read', false)->count();
@endphp

{{-- HEADER --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-6 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
    <div>
        <h2 class="text-2xl font-bold text-[#1A3636]">Dashboard Admin</h2>
        <p class="text-xs text-gray-500 mt-1 font-medium">Selamat datang kembali, <span class="font-bold text-[#4F6F52]">{{ $user->nama }}</span></p>
    </div>

    <!-- RIGHT: NOTIFICATIONS & PROFILE -->
    <div class="flex items-center gap-6">
        
        <!-- NOTIFICATIONS DROPDOWN -->
        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
            
            <!-- Bell Button -->
            <button @click="open = !open" class="relative p-2 rounded-2xl hover:bg-gray-50 transition-all duration-200 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-500 group-hover:text-[#4F6F52] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                
                @if($unreadCount > 0)
                    <span class="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[9px] font-black min-w-[18px] h-[18px] flex items-center justify-center rounded-full border-2 border-white leading-none px-1 animate-pulse">
                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                    </span>
                @endif
            </button>

            <!-- Dropdown Panel -->
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-[-8px]"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-[-8px]"
                 x-cloak
                 class="absolute right-0 top-[calc(100%+12px)] w-96 bg-white rounded-[2rem] shadow-2xl shadow-black/10 border border-gray-100 overflow-hidden z-50">
                
                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-5 border-b border-gray-50">
                    <div>
                        <h3 class="text-sm font-black text-[#1A3636] uppercase tracking-wider">Notifikasi</h3>
                        <p id="unread-notif-count" class="text-[10px] text-gray-400 font-bold mt-0.5">
                            @if($unreadCount > 0)
                                {{ $unreadCount }} belum dibaca
                            @else
                                Semua sudah dibaca
                            @endif
                        </p>
                    </div>
                    @if($unreadCount > 0)
                        <form action="{{ route('notifikasi.read-all') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-[10px] font-black text-[#4F6F52] hover:text-[#1A3636] uppercase tracking-widest transition-colors">
                                Tandai Semua Dibaca
                            </button>
                        </form>
                    @endif
                </div>

                <!-- Notifications List -->
                <div class="max-h-80 overflow-y-auto divide-y divide-gray-50">
                    @forelse($notifikasis as $notif)
                        <div class="flex gap-4 px-6 py-4 hover:bg-gray-50/70 transition-all duration-200 cursor-pointer notif-item {{ $notif->is_read ? 'opacity-60' : '' }}"
                             data-id="{{ $notif->notifikasi_id }}"
                             onclick="markAsRead('{{ $notif->notifikasi_id }}', this)">
                            
                            <!-- Icon -->
                            <div class="flex-shrink-0 mt-0.5">
                                <div class="w-8 h-8 rounded-xl {{ $notif->is_read ? 'bg-gray-100' : 'bg-[#4F6F52]/10' }} flex items-center justify-center">
                                    @if($notif->is_read)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m22 10-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 10"/><path d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6Z"/></svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#4F6F52]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    @endif
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-{{ $notif->is_read ? 'medium' : 'bold' }} text-gray-700 leading-relaxed">
                                    {{ $notif->pesan }}
                                </p>
                                <p class="text-[10px] text-gray-400 font-bold mt-1 uppercase tracking-wider">
                                    {{ $notif->created_at ? $notif->created_at->diffForHumans() : '-' }}
                                </p>
                            </div>

                            <!-- Unread dot -->
                            @if(!$notif->is_read)
                                <div class="flex-shrink-0 mt-1.5">
                                    <div class="w-2 h-2 rounded-full bg-[#4F6F52]"></div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-12 gap-3">
                            <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                            </div>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Tidak ada notifikasi</p>
                        </div>
                    @endforelse
                </div>

                <!-- Footer -->
                @if($notifikasis->isNotEmpty())
                    <div class="px-6 py-4 border-t border-gray-50 bg-gray-50/30">
                        <p class="text-center text-[10px] text-gray-400 font-bold uppercase tracking-widest">Menampilkan 10 notifikasi terbaru</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- PROFILE -->
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 pl-6 border-l border-gray-100 group hover:opacity-80 transition-opacity">
            <div class="text-right">
                <p class="text-sm font-bold text-gray-800 group-hover:text-[#4F6F52] transition-colors">{{ $user->nama }}</p>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">
                    {{ $user->role->role_name }}
                </p>
            </div>

            @if($user->foto_profile)
                <img src="{{ asset('storage/' . $user->foto_profile) }}"
                     class="w-10 h-10 rounded-full object-cover border-2 border-[#4F6F52]/30 shadow-sm group-hover:border-[#4F6F52] transition-all">
            @else
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#4F6F52] to-[#1A3636] text-white flex items-center justify-center font-bold text-sm shadow-sm group-hover:shadow-md transition-all">
                    {{ strtoupper(substr($user->nama, 0, 1)) }}
                </div>
            @endif
        </a>

    </div>
</div>

<!-- ═══════════════ STAT CARDS ═══════════════ -->
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4 mb-8">

    @php
    $cards = [
        ['label'=>'Total Kelompok',   'value'=>$kelompokCount,  'color'=>'bg-emerald-50 text-emerald-700', 'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>'],
        ['label'=>'Produk',           'value'=>$produkCount,    'color'=>'bg-amber-50 text-amber-700',   'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>'],
        ['label'=>'Total Laporan',    'value'=>$laporanCount,   'color'=>'bg-blue-50 text-blue-700',     'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
        ['label'=>'Penyuluh',         'value'=>$penyuluhCount,  'color'=>'bg-teal-50 text-teal-700',     'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>'],
        ['label'=>'Total Pengguna',   'value'=>$userCount,      'color'=>'bg-purple-50 text-purple-700', 'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
    ];
    @endphp

    @foreach($cards as $card)
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between gap-3">
        <div>
            <p class="text-xs text-gray-500 leading-tight">{{ $card['label'] }}</p>
            <h3 class="text-3xl font-black text-[#1A3636] mt-1">{{ $card['value'] }}</h3>
        </div>
        <div class="w-11 h-11 rounded-xl {{ $card['color'] }} flex items-center justify-center flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                {!! $card['icon'] !!}
            </svg>
        </div>
    </div>
    @endforeach

</div>

<!-- ═══════════════ GRAFIK + AKTIVITAS ═══════════════ -->
{{-- GRAFIK PRODUKSI & DETAIL KOMODITAS --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">

    <!-- PRODUK KELOMPOK (GRAFIK) -->
    <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col justify-between">

        <div class="flex flex-wrap justify-between items-center gap-4 mb-4">
            <div>
                <h2 class="text-lg font-bold text-[#1A3636]">
                    Produk & Akumulasi Hasil Produksi
                </h2>
                <p class="text-xs text-gray-400 mt-0.5">
                    Grafik akumulasi hasil produksi dan target dari seluruh kelompok binaan.
                </p>
            </div>
            
            <!-- FILTER DUA ARAH (TAHUN & BULAN) KHUSUS BAGIAN GRAFIK -->
            <form method="GET" action="{{ url('/dashboard') }}" class="flex items-center gap-2">
                <!-- Filter Tahun -->
                <select name="chart_year" onchange="this.form.submit()" class="text-xs font-bold text-gray-700 bg-gray-50 border border-gray-200 rounded-xl px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-[#4F6F52]/20 cursor-pointer shadow-sm">
                    @foreach($availableYears as $year)
                        <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>Tahun {{ $year }}</option>
                    @endforeach
                    <option value="all" {{ $selectedYear == 'all' ? 'selected' : '' }}>Semua Tahun</option>
                </select>

                <!-- Filter Bulan -->
                <select name="chart_month" onchange="this.form.submit()" class="text-xs font-bold text-gray-700 bg-gray-50 border border-gray-200 rounded-xl px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-[#4F6F52]/20 cursor-pointer shadow-sm">
                    <option value="all" {{ $selectedMonth == 'all' ? 'selected' : '' }}>Semua Bulan</option>
                    @foreach([
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ] as $mNum => $mName)
                        <option value="{{ $mNum }}" {{ $selectedMonth == $mNum ? 'selected' : '' }}>{{ $mName }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <!-- Legend Info -->
        <div class="flex items-center gap-4 text-xs font-semibold text-gray-600 mb-6 bg-gray-50/70 p-3 rounded-xl border border-gray-100/80">
            <div class="flex items-center gap-2">
                <span class="w-4 h-4 rounded bg-gradient-to-t from-[#1F3D2B] to-[#4F6F52] inline-block shadow-sm"></span>
                <span class="text-gray-700 font-bold">Total Produksi Tervalidasi</span>
            </div>
        </div>

        <!-- Custom Chart Representation with Y-Axis -->
        @php
            $laporanPerProdukValid = collect($laporanPerProduk)->filter(fn($p) => (float)$p->total_produksi > 0);
            $maxValData = (float)$maxJumlah;
            if ($maxValData <= 0) {
                $ceilMax = 40;
            } else {
                $magnitude = pow(10, floor(log10($maxValData)));
                $normalized = $maxValData / $magnitude;
                if ($normalized <= 1.5) {
                    $ceilMax = 1.5 * $magnitude;
                } elseif ($normalized <= 2) {
                    $ceilMax = 2 * $magnitude;
                } elseif ($normalized <= 5) {
                    $ceilMax = 5 * $magnitude;
                } else {
                    $ceilMax = 10 * $magnitude;
                }
            }
            $step = $ceilMax / 4;
        @endphp
        <div class="flex items-stretch -ml-6">
            <!-- Y-Axis Title & Labels -->
            <div class="flex items-center shrink-0">
                <div class="w-6 flex items-center justify-center">
                    <span class="text-[9px] font-extrabold text-gray-500 uppercase tracking-widest -rotate-90 whitespace-nowrap origin-center">JUMLAH PRODUKSI</span>
                </div>
                <div class="flex flex-col justify-between text-[11px] font-bold text-gray-500 h-80 py-0 text-right pr-1.5 min-w-[28px]">
                    <span>{{ number_format($ceilMax, 0, ',', '.') }}</span>
                    <span>{{ number_format($step * 3, 0, ',', '.') }}</span>
                    <span>{{ number_format($step * 2, 0, ',', '.') }}</span>
                    <span>{{ number_format($step * 1, 0, ',', '.') }}</span>
                    <span>0</span>
                </div>
            </div>

            <!-- Chart Wrapper -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Main Chart Area -->
                <div class="relative h-80 border-b-2 border-l-2 border-gray-400 overflow-hidden rounded-bl-sm">
                    <!-- Gridlines -->
                    <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                        <div class="border-t border-gray-200/80 w-full h-0"></div>
                        <div class="border-t border-gray-100 w-full h-0"></div>
                        <div class="border-t border-gray-100 w-full h-0"></div>
                        <div class="border-t border-gray-100 w-full h-0"></div>
                        <div class="border-t-2 border-gray-400 w-full h-0"></div>
                    </div>
                    
                    <!-- Bars Container -->
                    <div class="relative z-10 h-full flex items-end justify-start gap-8 pl-2 pr-4">
                        @forelse($laporanPerProdukValid as $prodStat)
                            @php
                                $prodVal = (float)$prodStat->total_produksi;
                                $prodH = $ceilMax > 0 ? min(100, ($prodVal / $ceilMax) * 100) : 0;
                                $satuanLabel = strtoupper($prodStat->satuan ?? 'SATUAN');
                            @endphp

                            <!-- Bar Group Item (Single Production Bar) -->
                            <div class="flex flex-col items-center group/bar cursor-pointer select-none shrink-0 w-12"
                                 onclick="showRincianKomoditas({{ json_encode($prodStat) }})"
                                 title="Klik untuk melihat rincian {{ $prodStat->nama_produk }}">
                                
                                <div class="flex items-end h-full w-full justify-center">
                                    <!-- Bar 1: Total Produksi -->
                                    <div class="w-11 bg-gradient-to-t from-[#1F3D2B] via-[#2D5238] to-[#4F6F52] rounded-t-xl transition-all duration-300 group-hover/bar:brightness-110 flex flex-col justify-between items-center py-2 text-white shadow-sm border-t border-x border-[#4F6F52]/40"
                                         style="height: {{ max($prodH, 12) }}%;">
                                        <span class="text-xs font-black drop-shadow-sm">{{ number_format($prodVal, 0, ',', '.') }}</span>
                                        <span class="text-[8px] font-extrabold uppercase opacity-90 tracking-wider leading-none">{{ $satuanLabel }}</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                <span class="text-xs font-bold">Belum ada data laporan tervalidasi pada periode ini</span>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- X-Axis Labels (Aligned exactly under bars) -->
                <div class="flex items-start justify-start gap-8 pl-2 pr-4 pt-2 min-h-[3rem]">
                    @foreach($laporanPerProdukValid as $prodStat)
                        @php
                            $satuanLabel = strtoupper($prodStat->satuan ?? 'SATUAN');
                        @endphp
                        <div class="w-12 text-center shrink-0"
                             onclick="showRincianKomoditas({{ json_encode($prodStat) }})">
                            <span class="text-xs font-black text-[#1A3636] block leading-tight hover:text-[#4F6F52] cursor-pointer transition-colors">
                                {{ strtolower($prodStat->nama_produk) }}
                            </span>
                            <span class="text-[9px] text-gray-400 font-bold uppercase tracking-wider block mt-0.5">
                                ({{ $satuanLabel }})
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    <!-- RINCIAN KOMODITAS SIDEBAR -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4 border-b border-gray-100 pb-3">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-[#4F6F52]">DETAIL PRODUKSI PRODUK</span>
                    <h2 id="sideRincianTitle" class="text-base font-bold text-[#1A3636] mt-0.5">
                        Detail Produksi Produk
                    </h2>
                </div>
                <span id="sideRincianTotalBadge" class="text-xs font-black text-white bg-[#4F6F52] px-2.5 py-1 rounded-xl shadow-sm">
                    Klik Grafik
                </span>
            </div>

            <!-- Empty State / Default Info -->
            <div id="sideRincianEmpty" class="flex flex-col items-center justify-center py-16 text-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-[#4F6F52] flex items-center justify-center border border-emerald-100/60">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-700">Pilih Komoditas pada Grafik</p>
                    <p class="text-[11px] text-gray-400 mt-1 max-w-[200px] leading-relaxed">
                        Klik salah satu batang diagram komoditas di samping untuk melihat rincian per kelompok binaan.
                    </p>
                </div>
            </div>

            <!-- Content Body (Hidden by default until clicked) -->
            <div id="sideRincianContent" class="hidden space-y-4">
                <!-- Total Card -->
                <div class="bg-emerald-50/80 border border-emerald-200/70 rounded-2xl p-4 flex items-center justify-between relative shadow-sm">
                    <div>
                        <p id="sideRincianTotalLabel" class="text-[10px] font-extrabold text-emerald-800 uppercase tracking-wider">TOTAL AKUMULASI PRODUKSI</p>
                        <h4 id="sideRincianTotalText" class="text-2xl font-black text-[#1A3636] mt-0.5">0</h4>
                        <div id="sideRincianStupInfo" class="hidden mt-2 inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 bg-emerald-100/90 border border-emerald-300/80 px-3 py-1.5 rounded-full w-fit">
                            <span>🐝 Total Stup Terdaftar: <span id="sideRincianStupVal" class="font-black">0 Stup</span></span>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-[#4F6F52] text-white flex items-center justify-center shrink-0 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    </div>
                </div>

                <!-- List Kelompok Table Grid -->
                <div class="border border-gray-200 rounded-2xl overflow-hidden shadow-sm max-h-96 overflow-x-auto overflow-y-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead id="sideRincianThead" class="bg-gray-50 border-b border-gray-200 text-[10px] font-black uppercase text-gray-600 tracking-wider">
                            <!-- Dynamic Headers -->
                        </thead>
                        <tbody id="sideRincianBody" class="divide-y divide-gray-200 font-medium text-gray-700">
                            <!-- Dynamic JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>


<!-- ═══════════════ TABEL MONITORING ═══════════════ -->
<div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex justify-between items-center">
        <div>
            <h4 class="font-bold text-base text-[#1A3636]">Monitoring Kelompok Binaan</h4>
            <p class="text-xs text-gray-400 mt-0.5">Status pelaporan terkini per kelompok</p>
        </div>
        <a href="/admin/kelompok" class="text-xs text-[#4F6F52] font-bold hover:underline">Lihat semua →</a>
    </div>

    <div class="p-6 overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse border border-gray-200/80 rounded-2xl overflow-hidden shadow-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-700 font-bold uppercase tracking-wider text-[10px]">
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>No</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Nama Kelompok</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Produk</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Jenis</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">
                        <div class="flex items-center gap-1.5 justify-center">
                            <span>Total Laporan</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Status Laporan Terakhir</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Dibuat</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($monitoringKelompok as $i => $ku)
                @php
                    $lastLap   = $ku->laporans->first();
                    $totalLap  = $ku->laporans->count();
                    if ($lastLap) {
                        $allValid  = $lastLap->status_verifikasi_penyuluh === 'diverifikasi'
                                  && $lastLap->status_validasi_seksi === 'divalidasi';
                        $anyReject = str_contains($lastLap->status_verifikasi_penyuluh ?? '', 'ditolak')
                                  || str_contains($lastLap->status_validasi_seksi ?? '', 'ditolak');
                    }
                @endphp
                <tr class="hover:bg-gray-50/80 transition-all duration-300 group">
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-400 font-medium">{{ str_pad($i+1,2,'0',STR_PAD_LEFT) }}</td>
                    <td class="py-3 px-4 border border-gray-200/60 font-bold text-gray-700 group-hover:text-[#4F6F52] transition-colors">{{ $ku->nama_usaha }}</td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="px-2.5 py-1 rounded-full text-[9px] font-bold uppercase bg-green-50 text-green-600 border border-green-100">
                            {{ $ku->subProduk->nama_sub_produk ?? '-' }}
                        </span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-xs text-gray-500 font-medium">{{ $ku->jenis_kelompok_binaan ?? '-' }}</td>
                    <td class="py-3 px-4 border border-gray-200/60 text-center font-black text-gray-700">{{ $totalLap }}</td>
                    <td class="py-3 px-4 border border-gray-200/60 text-center">
                        @if(!$lastLap)
                            <span class="px-2.5 py-1 rounded-full text-[9px] font-bold bg-gray-50 text-gray-400 border border-gray-100">Belum ada</span>
                        @elseif($allValid)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[9px] font-bold bg-green-50 text-green-600 border border-green-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Valid</span>
                            </span>
                        @elseif($anyReject)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[9px] font-bold bg-red-50 text-red-500 border border-red-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                <span>Ditolak</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[9px] font-bold bg-yellow-50 text-yellow-600 border border-yellow-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                <span>Proses</span>
                            </span>
                        @endif
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-xs text-gray-400 font-medium">
                        {{ \Carbon\Carbon::parse($ku->created_at)->translatedFormat('d M Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-16 text-center text-gray-400 border border-gray-200/60 font-medium">Belum ada data kelompok binaan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Floating Tooltip for Charts -->
<div id="customChartTooltip" class="fixed pointer-events-none bg-slate-900/95 text-white text-[11px] px-3.5 py-2.5 rounded-xl shadow-2xl border border-white/10 z-50 hidden transition-opacity duration-150 backdrop-blur-sm max-w-[280px]">
    <div class="font-extrabold text-[9px] uppercase tracking-wider text-[#A5DD9B] mb-1.5" id="tooltipHeader">Detail</div>
    <div class="text-xs font-semibold leading-relaxed text-gray-200" id="tooltipBody">Content</div>
</div>

@endsection

@push('scripts')
<script>
function showRincianKomoditas(stat) {
    const emptyState = document.getElementById('sideRincianEmpty');
    const contentState = document.getElementById('sideRincianContent');
    const title = document.getElementById('sideRincianTitle');
    const totalBadge = document.getElementById('sideRincianTotalBadge');
    const totalLabel = document.getElementById('sideRincianTotalLabel');
    const totalText = document.getElementById('sideRincianTotalText');
    const thead = document.getElementById('sideRincianThead');
    const tbody = document.getElementById('sideRincianBody');

    if (!emptyState || !contentState) return;

    emptyState.classList.add('hidden');
    contentState.classList.remove('hidden');

    const namaProduk = stat.nama_produk || 'Produk';
    let satuan = stat.satuan || 'Satuan';
    if (satuan.toLowerCase() === 'm3') {
        satuan = 'M³';
    } else {
        satuan = satuan.toUpperCase();
    }
    const totalProd = parseFloat(stat.total_produksi || 0);
    const totalStup = parseFloat(stat.total_stup || 0);
    const totalTarget = parseFloat(stat.total_target || 0);
    const isStup = Boolean(stat.menggunakan_stup || stat.indikator_pelaporan === 'stup');
    const isPengunjung = Boolean(stat.menggunakan_pengunjung || stat.indikator_pelaporan === 'pengunjung');
    const hasTarget = (stat.indikator_pelaporan === 'target') && totalTarget > 0;
    const overallPct = (hasTarget && totalTarget > 0) ? (Math.round((totalProd / totalTarget) * 1000) / 10) : 0;

    // Judul Besar: Detail Produksi Produk [Nama Produk]
    title.innerText = `Detail Produksi ${namaProduk}`;

    if (isStup && totalStup > 0) {
        totalBadge.innerText = `${totalProd.toLocaleString('id-ID')} ${satuan} (${totalStup.toLocaleString('id-ID')} STUP)`;
    } else {
        totalBadge.innerText = `${totalProd.toLocaleString('id-ID')} ${satuan}`;
    }

    if (totalLabel) {
        totalLabel.innerText = `TOTAL AKUMULASI PRODUKSI ${namaProduk.toUpperCase()}`;
    }
    totalText.innerText = `${totalProd.toLocaleString('id-ID')} ${satuan}`;

    let stupInfoEl = document.getElementById('sideRincianStupInfo');
    let stupValEl = document.getElementById('sideRincianStupVal');
    if (isStup && totalStup > 0) {
        if (stupInfoEl) {
            stupInfoEl.classList.remove('hidden');
            if (stupValEl) stupValEl.innerText = `${totalStup.toLocaleString('id-ID')} Stup`;
        }
    } else if (stupInfoEl) {
        stupInfoEl.classList.add('hidden');
    }

    // Render Table Header dynamically based on clicked product
    let headerHtml = '<tr><th class="py-3 px-3 border-r border-gray-200">NAMA KELOMPOK BINAAN</th>';
    headerHtml += `<th class="py-3 px-3 text-center border-r border-gray-200 whitespace-nowrap">PRODUKSI (${satuan})</th>`;
    
    if (hasTarget) {
        headerHtml += `<th class="py-3 px-3 text-center border-r border-gray-200 whitespace-nowrap">TARGET (${satuan})</th>`;
        headerHtml += '<th class="py-3 px-3 text-center border-r border-gray-200 whitespace-nowrap">% REALISASI</th>';
    }
    if (isStup) {
        headerHtml += '<th class="py-3 px-3 text-center border-r border-gray-200 whitespace-nowrap">JUMLAH STUP</th>';
    }
    if (isPengunjung) {
        headerHtml += '<th class="py-3 px-3 text-center border-r border-gray-200 whitespace-nowrap">PENGUNJUNG WNI</th>';
        headerHtml += '<th class="py-3 px-3 text-center border-r border-gray-200 whitespace-nowrap">PENGUNJUNG WNA</th>';
        headerHtml += '<th class="py-3 px-3 text-center whitespace-nowrap">TOTAL PENGUNJUNG</th>';
    }
    headerHtml += '</tr>';
    thead.innerHTML = headerHtml;

    tbody.innerHTML = '';
    const rincianList = stat.rincian_kelompok || [];
    const colSpanCount = 2 + (hasTarget ? 2 : 0) + (isStup ? 1 : 0) + (isPengunjung ? 3 : 0);

    if (rincianList.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="${colSpanCount}" class="py-6 px-3 text-center text-xs text-gray-400 font-medium">
                    Belum ada kelompok yang melaporkan komoditas ini
                </td>
            </tr>
        `;
    } else {
        rincianList.forEach(item => {
            const prodVal = parseFloat(item.total_produksi_kelompok || 0);
            const targetVal = parseFloat(item.total_target_kelompok || totalTarget || 0);
            const stupVal = parseFloat(item.total_stup_kelompok || 0);
            const wniVal = parseFloat(item.total_wni_kelompok || 0);
            const wnaVal = parseFloat(item.total_wna_kelompok || 0);
            const totalPengunjung = parseFloat(item.total_pengunjung_kelompok || (wniVal + wnaVal) || 0);
            const pctVal = (targetVal > 0) ? (Math.round((prodVal / targetVal) * 1000) / 10) : 0;

            const tr = document.createElement('tr');
            tr.className = 'hover:bg-gray-50/80 transition-colors border-b border-gray-200 last:border-b-0 text-xs';

            let rowHtml = `<td class="py-3 px-3 font-semibold text-gray-800 border-r border-gray-200">${item.nama_usaha}</td>`;
            rowHtml += `<td class="py-3 px-3 text-center font-bold text-gray-900 border-r border-gray-200">${prodVal > 0 ? prodVal.toLocaleString('id-ID') : '-'}</td>`;

            if (hasTarget) {
                rowHtml += `<td class="py-3 px-3 text-center font-semibold text-gray-600 border-r border-gray-200">${targetVal > 0 ? targetVal.toLocaleString('id-ID') : '-'}</td>`;
                rowHtml += `<td class="py-3 px-3 text-center font-black text-blue-700 border-r border-gray-200">${targetVal > 0 ? pctVal + '%' : '-'}</td>`;
            }
            if (isStup) {
                rowHtml += `<td class="py-3 px-3 text-center font-bold text-emerald-700 border-r border-gray-200">${stupVal > 0 ? stupVal.toLocaleString('id-ID') : '-'}</td>`;
            }
            if (isPengunjung) {
                rowHtml += `<td class="py-3 px-3 text-center border-r border-gray-200">${wniVal > 0 ? wniVal.toLocaleString('id-ID') : '-'}</td>`;
                rowHtml += `<td class="py-3 px-3 text-center border-r border-gray-200">${wnaVal > 0 ? wnaVal.toLocaleString('id-ID') : '-'}</td>`;
                rowHtml += `<td class="py-3 px-3 text-center font-bold text-gray-900">${totalPengunjung > 0 ? totalPengunjung.toLocaleString('id-ID') : '-'}</td>`;
            }

            tr.innerHTML = rowHtml;
            tbody.appendChild(tr);
        });
    }
}

@if(isset($laporanPerProdukValid) && $laporanPerProdukValid->isNotEmpty())
document.addEventListener('DOMContentLoaded', function() {
    showRincianKomoditas(@json($laporanPerProdukValid->first()));
});
@endif
</script>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
function markAsRead(notifId, el) {
    if (el.dataset.read === 'true') return;
    
    fetch(`/notifikasi/${notifId}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        }
    }).then(res => {
        if (res.ok) {
            el.dataset.read = 'true';
            el.classList.add('opacity-60');
            
            // Update visual - remove green dot
            const dot = el.querySelector('[class*="bg-\\\\[\\\\#4F6F52\\\\]"]');
            if (dot) dot.remove();
            
            // Update badge count
            const badgeEl = document.querySelector('button[class*="relative"] [class*="bg-red-500"]');
            if (badgeEl) {
                const currentText = badgeEl.textContent.trim();
                const current = currentText === '9+' ? 10 : parseInt(currentText) || 0;
                
                if (current <= 1) {
                    badgeEl.remove();
                } else {
                    badgeEl.textContent = (current - 1) > 9 ? '9+' : (current - 1);
                }
            }

            // Update header subtext
            setTimeout(recalculateUnreadCount, 50);
        }
    }).catch(err => console.error('Error marking notification as read:', err));
}

function recalculateUnreadCount() {
    const headerSubText = document.getElementById('unread-notif-count');
    if (headerSubText) {
        const unreadItemsCount = document.querySelectorAll('.notif-item:not([class*="opacity-60"])').length;
        if (unreadItemsCount > 0) {
            headerSubText.textContent = unreadItemsCount + ' belum dibaca';
        } else {
            headerSubText.textContent = 'Semua sudah dibaca';
        }
    }
}

// Initialize Pusher Client Listener
const pusherKey = '{{ env("PUSHER_APP_KEY") }}';
const pusherCluster = '{{ env("PUSHER_APP_CLUSTER") }}';

if (pusherKey) {
    const pusher = new Pusher(pusherKey, {
        cluster: pusherCluster || 'mt1',
        channelAuthorization: {
            endpoint: '/broadcasting/auth',
            headers: {
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
            }
        }
    });

    const channel = pusher.subscribe('private-App.Models.User.{{ auth()->user()->user_id }}');
    channel.bind('notification.sent', function(data) {
        // 1. Prepend to notification list dropdown
        const notifList = document.querySelector('.max-h-80');
        if (notifList) {
            // Remove empty placeholder
            const placeholder = notifList.querySelector('.py-12');
            if (placeholder) placeholder.remove();

            const newNotif = document.createElement('div');
            newNotif.className = 'flex gap-4 px-6 py-4 hover:bg-gray-50/70 transition-all duration-200 cursor-pointer notif-item';
            newNotif.dataset.id = data.notifikasi_id;
            newNotif.onclick = function() { markAsRead(data.notifikasi_id, this); };

            newNotif.innerHTML = `
                <!-- Icon -->
                <div class="flex-shrink-0 mt-0.5">
                    <div class="w-8 h-8 rounded-xl bg-[#4F6F52]/10 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#4F6F52]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                </div>

                <!-- Content -->
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-gray-700 leading-relaxed">
                        ${data.pesan}
                    </p>
                    <p class="text-[10px] text-gray-400 font-bold mt-1 uppercase tracking-wider">
                        ${data.created_at_humans || 'baru saja'}
                    </p>
                </div>

                <!-- Unread dot -->
                <div class="flex-shrink-0 mt-1.5">
                    <div class="w-2 h-2 rounded-full bg-[#4F6F52]"></div>
                </div>
            `;

            notifList.insertBefore(newNotif, notifList.firstChild);

            // Limit elements to 10 items
            while (notifList.children.length > 10) {
                notifList.removeChild(notifList.lastChild);
            }
        }

        // 2. Update Bell Badge count
        const bellBtn = document.querySelector('button[class*="relative"]');
        if (bellBtn) {
            let badge = bellBtn.querySelector('[class*="bg-red-500"]');
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[9px] font-black min-w-[18px] h-[18px] flex items-center justify-center rounded-full border-2 border-white leading-none px-1 animate-pulse';
                bellBtn.appendChild(badge);
                badge.textContent = '1';
            } else {
                const currentText = badge.textContent.trim();
                const current = currentText === '9+' ? 10 : parseInt(currentText) || 0;
                badge.textContent = (current + 1) > 9 ? '9+' : (current + 1);
            }
        }

        // 3. Update Dropdown count text
        recalculateUnreadCount();

        // 4. Show Toast Notification
        showToastNotification(data.pesan);
    });
}

function showToastNotification(message) {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'fixed bottom-5 right-5 z-50 flex flex-col gap-3 max-w-sm w-full pointer-events-none';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = 'bg-white/95 backdrop-blur border border-gray-150 border-l-4 border-l-[#4F6F52] shadow-2xl rounded-2xl p-4 flex gap-3 transform translate-y-10 opacity-0 transition-all duration-500 ease-out pointer-events-auto cursor-pointer';
    toast.innerHTML = `
        <div class="flex-shrink-0">
            <div class="w-8 h-8 rounded-xl bg-[#4F6F52]/10 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#4F6F52]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </div>
        </div>
        <div class="flex-1 min-w-0">
            <h4 class="text-xs font-black text-gray-800 uppercase tracking-wider mb-0.5">Notifikasi Baru</h4>
            <p class="text-xs text-gray-600 leading-relaxed">${message}</p>
        </div>
        <button class="flex-shrink-0 text-gray-400 hover:text-gray-600 transition-colors self-start">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    `;

    toast.querySelector('button').addEventListener('click', (e) => {
        e.stopPropagation();
        removeToast(toast);
    });

    toast.addEventListener('click', () => {
        const bellBtn = document.querySelector('button[class*="relative"]');
        if (bellBtn) {
            bellBtn.click();
        }
        removeToast(toast);
    });

    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('translate-y-10', 'opacity-0');
    });

    setTimeout(() => {
        removeToast(toast);
    }, 5000);

    function removeToast(el) {
        el.classList.add('translate-y-[-10px]', 'opacity-0');
        el.addEventListener('transitionend', () => {
            el.remove();
        });
    }
}
</script>
@endpush