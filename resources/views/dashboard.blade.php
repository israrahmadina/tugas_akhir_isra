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
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">

    @php
    $cards = [
        ['label'=>'Total Kelompok',   'value'=>$kelompokCount,  'color'=>'bg-emerald-50 text-emerald-700', 'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>'],
        ['label'=>'Produk',           'value'=>$produkCount,    'color'=>'bg-amber-50 text-amber-700',   'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>'],
        ['label'=>'Total Laporan',    'value'=>$laporanCount,   'color'=>'bg-blue-50 text-blue-700',     'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
        ['label'=>'Laporan Valid',    'value'=>$laporanValid,   'color'=>'bg-green-50 text-green-700',   'icon'=>'<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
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
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">

    <!-- Grafik Chart.js -->
    <div class="xl:col-span-2 bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 flex flex-col justify-between">
        <!-- Header with Dynamic Filters -->
        <div class="flex flex-col gap-4 mb-6 border-b border-gray-50 pb-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="text-sm font-black text-gray-800 uppercase tracking-widest" id="chartMainTitle">Grafik Analisis Produksi</h3>
                    <p class="text-[10px] text-gray-400 mt-0.5" id="chartSubTitle">Visualisasi data produksi, jumlah stup, dan tingkat kunjungan wisatawan kelompok usaha binaan yang terverifikasi</p>
                </div>
            </div>
            
            <div class="flex flex-wrap items-center gap-3">
                <!-- Period Selector (Tahun) -->
                <div class="flex items-center gap-1.5 bg-gray-50 border border-gray-100 rounded-xl px-3 py-1.5 shadow-sm">
                    <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Tahun :</span>
                    <select id="filterTahun" onchange="onFilterPeriodChange()" class="bg-transparent text-xs font-extrabold text-gray-700 outline-none cursor-pointer pr-1">
                        @foreach($availableYears as $yr)
                            <option value="{{ $yr }}" {{ $yr == 2026 ? 'selected' : '' }}>{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Period Selector (Bulan) -->
                <div class="flex items-center gap-1.5 bg-gray-50 border border-gray-100 rounded-xl px-3 py-1.5 shadow-sm">
                    <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Bulan :</span>
                    <select id="filterBulan" onchange="onFilterPeriodChange()" class="bg-transparent text-xs font-extrabold text-gray-700 outline-none cursor-pointer pr-1">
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
        </div>

        <!-- Chart Canvas Container -->
        <div class="relative bg-gray-50/50 p-4 rounded-3xl border border-gray-100/50" style="min-height: 380px;">
            <canvas id="kphlVerticalChart"></canvas>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
        <h4 class="font-bold text-base text-[#1A3636] mb-5">Aktivitas Terbaru</h4>

        <div class="space-y-4">
            @forelse($aktivitasTerbaru as $lap)
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#4F6F52]/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#4F6F52]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-gray-700 truncate">{{ $lap->kelompokUsaha->nama_usaha ?? '-' }}</p>
                    <p class="text-[10px] text-gray-400 mt-0.5">
                        Laporan {{ $lap->kelompokUsaha->subProduk->nama_sub_produk ?? 'produk' }}
                        · {{ \Carbon\Carbon::parse($lap->created_at)->diffForHumans() }}
                    </p>
                    @php
                        $allValid = $lap->status_verifikasi_penyuluh === 'diverifikasi'
                                 && $lap->status_validasi_seksi === 'divalidasi';
                        $anyReject = str_contains($lap->status_verifikasi_penyuluh ?? '', 'ditolak')
                                  || str_contains($lap->status_validasi_seksi ?? '', 'ditolak');
                    @endphp
                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wide
                        {{ $allValid ? 'bg-green-100 text-green-600' : ($anyReject ? 'bg-red-100 text-red-500' : 'bg-yellow-100 text-yellow-600') }}">
                        {{ $allValid ? 'Valid' : ($anyReject ? 'Ditolak' : 'Proses') }}
                    </span>
                </div>
            </div>
            @empty
            <p class="text-xs text-gray-400 text-center py-8">Belum ada aktivitas laporan.</p>
            @endforelse
        </div>
    </div>

</div>

<!-- ═══════════════ TABEL MONITORING ═══════════════ -->
<div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex justify-between items-center">
        <div>
            <h4 class="font-bold text-base text-[#1A3636]">Monitoring Kelompok Usaha</h4>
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
                    <td colspan="7" class="py-16 text-center text-gray-400 border border-gray-200/60 font-medium">Belum ada data kelompok usaha.</td>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ── Raw Data ──────────────────────────────────────────────
    const allReports = @json($allValidReports);
    const registeredProducts = @json($registeredProducts);
    let myChart = null;

    // Elements
    const filterTahun = document.getElementById('filterTahun');
    const filterBulan = document.getElementById('filterBulan');
    const chartMainTitle = document.getElementById('chartMainTitle');
    const chartSubTitle = document.getElementById('chartSubTitle');
    const canvas = document.getElementById('kphlVerticalChart');

    // ── Update and render the chart ───────────────────────────
    function updateChart() {
        const year = filterTahun.value;
        const month = filterBulan.value;

        // Filter reports by selected year and month
        let filteredReports = allReports.filter(r => r.tahun == year);
        if (month !== 'all') {
            filteredReports = filteredReports.filter(r => r.bulan == month);
        }

        // Labels are the names of all registered products
        const chartLabels = registeredProducts.map(p => p.nama_produk);
        
        // Compute values for each registered product
        const chartData = registeredProducts.map(p => {
            const prodReports = filteredReports.filter(r => r.produk_id === p.produk_id);
            if (prodReports.length === 0) return 0;

            if (p.menggunakan_pengunjung) {
                return prodReports.reduce((sum, r) => sum + (r.jumlah_wni ?? 0) + (r.jumlah_wna ?? 0), 0);
            } else if (p.menggunakan_stup) {
                return prodReports.reduce((sum, r) => sum + (r.jumlah_stup ?? 0), 0);
            } else {
                return prodReports.reduce((sum, r) => sum + (r.jumlah_produksi ?? 0), 0);
            }
        });

        // Determine colors for each bar
        const colors = ['#185FA5', '#3B6D11', '#97C459', '#E3A008', '#7E3AF2', '#E02424', '#0694A2'];
        const barColors = registeredProducts.map((p, idx) => colors[idx % colors.length] + 'D9'); // with 85% opacity
        const borderColors = registeredProducts.map((p, idx) => colors[idx % colors.length]);

        chartMainTitle.innerText = 'Grafik Realisasi Produksi KUPS';
        chartSubTitle.innerText = 'Total realisasi volume produksi/stup/wisatawan untuk semua produk terdaftar yang telah divalidasi oleh seksi';
        const yAxisLabel = 'Total Volume / Jumlah';

        const datasets = [{
            label: 'Total Realisasi',
            data: chartData,
            backgroundColor: barColors,
            borderColor: borderColors,
            borderWidth: 1,
            borderRadius: 8,
            maxBarThickness: 45
        }];

        // Destroy previous chart instance if exists
        if (myChart) {
            myChart.destroy();
        }

        // Draw new chart
        const ctx = canvas.getContext('2d');
        myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 600, easing: 'easeOutQuart' },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(17,24,39,0.95)',
                        titleColor: '#f9fafb',
                        bodyColor: '#e5e7eb',
                        titleFont: { size: 11, weight: 'bold' },
                        bodyFont: { size: 11 },
                        padding: { x: 12, y: 8 },
                        cornerRadius: 10,
                        callbacks: {
                            label: function(context) {
                                const prodName = context.label;
                                const prod = registeredProducts.find(p => p.nama_produk === prodName);
                                if (!prod) return context.formattedValue;

                                const prodReports = filteredReports.filter(r => r.produk_id === prod.produk_id);
                                if (prodReports.length === 0) {
                                    return 'Belum ada data';
                                }

                                if (prod.menggunakan_pengunjung) {
                                    let wni = 0;
                                    let wna = 0;
                                    prodReports.forEach(r => {
                                        wni += r.jumlah_wni ?? 0;
                                        wna += r.jumlah_wna ?? 0;
                                    });
                                    return [
                                        `Total Wisatawan: ${(wni + wna).toLocaleString('id-ID')} Orang`,
                                        ` - WNI: ${wni.toLocaleString('id-ID')} Orang`,
                                        ` - WNA: ${wna.toLocaleString('id-ID')} Orang`
                                    ];
                                } else if (prod.menggunakan_stup) {
                                    let stup = 0;
                                    prodReports.forEach(r => {
                                        stup += r.jumlah_stup ?? 0;
                                    });
                                    return `Total Stup: ${stup.toLocaleString('id-ID')} Unit`;
                                } else {
                                    const breakdown = {};
                                    prodReports.forEach(r => {
                                        const spName = r.nama_produk_singkat ? r.nama_produk_singkat.trim() : '';
                                        const sat = r.satuan || 'kg';
                                        const label = spName ? `${spName} (${sat})` : `(${sat})`;
                                        if (!breakdown[label]) breakdown[label] = 0;
                                        breakdown[label] += r.jumlah_produksi ?? 0;
                                    });

                                    const lines = [];
                                    const keys = Object.keys(breakdown);
                                    if (keys.length === 1 && keys[0].startsWith('(')) {
                                        const sat = keys[0].replace('(', '').replace(')', '');
                                        lines.push(`Total: ${context.raw.toLocaleString('id-ID')} ${sat}`);
                                    } else {
                                        lines.push(`Total: ${context.raw.toLocaleString('id-ID')}`);
                                        keys.forEach(key => {
                                            lines.push(` - ${key}: ${breakdown[key].toLocaleString('id-ID')}`);
                                        });
                                    }
                                    return lines;
                                }
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { 
                            color: '#4B5563', 
                            font: { size: 10, weight: '600' }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.04)' },
                        border: { display: false },
                        ticks: {
                            color: '#9CA3AF',
                            font: { size: 10 },
                            callback: function(value) {
                                if (Number.isInteger(value)) {
                                    return value.toLocaleString('id-ID');
                                }
                                return '';
                            }
                        },
                        title: {
                            display: true,
                            text: yAxisLabel,
                            color: '#9CA3AF',
                            font: { size: 10, weight: 'bold' }
                        }
                    }
                }
            }
        });
    }

    // ── Event Handlers ────────────────────────────────────────
    window.onFilterPeriodChange = function() {
        updateChart();
    };

    // ── Initial Setup ─────────────────────────────────────────
    updateChart();
});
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