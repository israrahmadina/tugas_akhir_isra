@extends('layouts.app')

@section('title', 'Pelaporan Saya')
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
        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-[#4F6F52] block mb-0.5">Kelompok Binaan</p>
        <h1 class="text-2xl font-bold text-[#1A3636]">Pelaporan Kelompok Binaan</h1>
        <p class="text-xs text-gray-500 mt-1 font-medium">Kirimkan laporan produksi secara periodik sesuai jadwal yang telah ditentukan.</p>
    </div>

    {{-- RIGHT: NOTIFICATIONS & PROFILE --}}
    <div class="flex items-center gap-6">
        
        {{-- NOTIFICATIONS DROPDOWN --}}
        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
            
            {{-- Bell Button --}}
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

            {{-- Dropdown Panel --}}
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-[-8px]"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-[-8px]"
                 x-cloak
                 class="absolute right-0 top-[calc(100%+12px)] w-96 bg-white rounded-[2rem] shadow-2xl shadow-black/10 border border-gray-100 overflow-hidden z-50">
                
                {{-- Notif Header --}}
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
                            <button type="submit" class="text-[10px] font-black text-[#4F6F52] hover:text-[#1A3636] uppercase tracking-widest transition-colors">Tandai Semua Dibaca</button>
                        </form>
                    @endif
                </div>

                {{-- Notif List --}}
                <div class="max-h-80 overflow-y-auto divide-y divide-gray-50">
                    @forelse($notifikasis as $notif)
                        <div class="flex gap-4 px-6 py-4 hover:bg-gray-50/70 transition-all duration-200 cursor-pointer notif-item {{ $notif->is_read ? 'opacity-60' : '' }}"
                             data-id="{{ $notif->notifikasi_id }}"
                             onclick="markAsRead('{{ $notif->notifikasi_id }}', this)">
                            <div class="flex-shrink-0 mt-0.5">
                                <div class="w-8 h-8 rounded-xl {{ $notif->is_read ? 'bg-gray-100' : 'bg-[#4F6F52]/10' }} flex items-center justify-center">
                                    @if($notif->is_read)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m22 10-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 10"/><path d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6Z"/></svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#4F6F52]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-{{ $notif->is_read ? 'medium' : 'bold' }} text-gray-700 leading-relaxed">{{ $notif->pesan }}</p>
                                <p class="text-[10px] text-gray-400 font-bold mt-1 uppercase tracking-wider">{{ $notif->formatted_waktu }}</p>
                            </div>
                            @if(!$notif->is_read)
                                <div class="flex-shrink-0 mt-1.5"><div class="w-2 h-2 rounded-full bg-[#4F6F52]"></div></div>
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

                @if($notifikasis->isNotEmpty())
                    <div class="px-6 py-4 border-t border-gray-50 bg-gray-50/30">
                        <p class="text-center text-[10px] text-gray-400 font-bold uppercase tracking-widest">Menampilkan 10 notifikasi terbaru</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- PROFILE --}}
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 pl-6 border-l border-gray-100 group hover:opacity-80 transition-opacity">
            <div class="text-right">
                <p class="text-sm font-bold text-gray-800 group-hover:text-[#4F6F52] transition-colors">{{ $user->nama }}</p>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Kelompok Binaan</p>
            </div>
            @if($user->foto_profile)
                <img src="{{ asset('storage/' . $user->foto_profile) }}" class="w-10 h-10 rounded-full object-cover border-2 border-[#4F6F52]/30 shadow-sm group-hover:border-[#4F6F52] transition-all">
            @else
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#4F6F52] to-[#1A3636] text-white flex items-center justify-center font-bold text-sm shadow-sm group-hover:shadow-md transition-all">
                    {{ strtoupper(substr($user->nama, 0, 1)) }}
                </div>
            @endif
        </a>
    </div>
</div>

@if($errors->any())
<div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded-xl shadow-sm animate-in slide-in-from-top duration-300">
    <ul class="list-disc ml-5 text-sm font-bold">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if(session('success'))
<div id="alert-success" class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-8 rounded-xl shadow-sm flex items-center justify-between animate-in slide-in-from-top duration-300">
    <div class="flex items-center gap-3">
        <div class="bg-green-500 text-white p-1 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <span class="text-sm font-bold">{{ session('success') }}</span>
    </div>
    <button onclick="document.getElementById('alert-success').remove()" class="text-green-500 hover:text-green-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
    </button>
</div>
@endif

{{-- Build calendar events data --}}
@php
    $calendarEvents = [];
    $todayStr = now()->toDateString();
    foreach($tugasPelaporan as $idx => $tugas) {
        $jCal = $tugas['jadwal'];
        $sCal = $tugas['status'];
        $isDitolakCal = false;
        if ($tugas['laporan']) {
            $isDitolakCal = $tugas['laporan']->status_verifikasi_penyuluh === 'ditolak' || $tugas['laporan']->status_validasi_seksi === 'ditolak';
        }
        $calColor = '#185FA5';
        if ($isDitolakCal) $calColor = '#DC2626';
        elseif ($sCal === 'Aktif') $calColor = '#4F6F52';
        elseif ($sCal === 'Selesai') $calColor = '#059669';
        elseif ($sCal === 'Terlambat') $calColor = '#D97706';
        elseif ($sCal === 'Terlewat') $calColor = '#DC2626';
        elseif ($todayStr > \Carbon\Carbon::parse($jCal->tanggal_selesai)->toDateString()) $calColor = '#9CA3AF';
        $calendarEvents[] = [
            'id' => $jCal->jadwal_id,
            'title' => $jCal->subjek ?: 'Jadwal Pelaporan',
            'start' => \Carbon\Carbon::parse($jCal->tanggal_mulai)->toDateString(),
            'end' => \Carbon\Carbon::parse($jCal->tanggal_selesai)->addDay()->toDateString(),
            'backgroundColor' => $calColor,
            'borderColor' => $calColor,
            'extendedProps' => ['status' => $isDitolakCal ? 'Ditolak' : $sCal, 'cardIndex' => $idx],
        ];
    }
@endphp

<!-- Main Layout: Tasks + Calendar Side by Side -->
<div class="flex flex-col lg:flex-row gap-6 mb-12">

<!-- LEFT: Task Section -->
<div class="flex-1 min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
            <div class="w-1 h-5 bg-[#4F6F52] rounded-full"></div>
            <h4 class="text-sm font-black text-[#1A3636] uppercase tracking-wider">Tugas Pelaporan Anda</h4>
        </div>
        
        <!-- Search & Sort Row -->
        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <!-- Search bar -->
            <div class="relative w-full sm:w-64">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602Z" />
                    </svg>
                </span>
                <input type="text" id="searchSchedule" placeholder="Cari subjek atau produk..." 
                    class="w-full pl-11 pr-4 py-2 bg-gray-50/50 border border-gray-200 rounded-2xl outline-none focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] text-xs font-bold transition-all text-gray-700">
            </div>
            
            <!-- Sorting -->
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <span class="text-xs font-bold text-gray-500 shrink-0">Urutkan:</span>
                <select id="sortSchedule" class="w-full sm:w-auto px-3 py-2 bg-gray-50/50 border border-gray-200 rounded-2xl text-xs font-bold text-gray-700 outline-none focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] transition-all cursor-pointer">
                    <option value="num-asc">Nomor (Terlama - Terbaru)</option>
                    <option value="num-desc">Nomor (Terbaru - Terlama)</option>
                    <option value="prod-asc">Nama Produk (A - Z)</option>
                    <option value="prod-desc">Nama Produk (Z - A)</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Carousel Navigation --}}
    <div class="flex items-center justify-end gap-2 mb-3">
        <button id="carouselPrev" class="w-8 h-8 flex items-center justify-center rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 transition-all active:scale-95" title="Scroll Kiri">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
        </button>
        <button id="carouselNext" class="w-8 h-8 flex items-center justify-center rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 transition-all active:scale-95" title="Scroll Kanan">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
        </button>
    </div>

    <div id="scheduleGrid" class="flex gap-5 overflow-x-auto pb-4 scroll-smooth" style="scroll-snap-type: x mandatory; -webkit-overflow-scrolling: touch;">
        @forelse($tugasPelaporan as $index => $tugas)
            @php
                $j = $tugas['jadwal'];
                $p = $tugas['produk'];
                $status = $tugas['status'];
                $laporan = $tugas['laporan'];
                $number = $index + 1;
                $pNames = $p->daftar_produk;
                $firstProdName = $pNames[0] ?? '';
                $allProdNames = implode(' ', $pNames);

                // Ditolak state detection
                $isDitolak = $laporan && ($laporan->status_verifikasi_penyuluh === 'ditolak' || $laporan->status_validasi_seksi === 'ditolak');
                $riwayatTerakhir = $laporan ? $laporan->riwayatVerifikasis->sortByDesc('created_at')->first() : null;
                $alasanPenolakan = '';
                if ($laporan) {
                    if ($laporan->status_validasi_seksi === 'ditolak' && $riwayatTerakhir) {
                        $alasanPenolakan = $riwayatTerakhir->catatan_validasi_seksi;
                    } elseif ($laporan->status_verifikasi_penyuluh === 'ditolak' && $riwayatTerakhir) {
                        $alasanPenolakan = $riwayatTerakhir->catatan_verifikasi_penyuluh;
                    }
                }

                // Can edit logic (not verified, not validated, or has been rejected)
                $canEdit = $laporan && (($laporan->status_verifikasi_penyuluh !== 'diverifikasi' && $laporan->status_validasi_seksi !== 'divalidasi') || $isDitolak);
            @endphp
            <div class="schedule-card shrink-0 w-[340px] snap-start bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between overflow-hidden group"
                 data-subjek="{{ strtolower($j->subjek ?? 'jadwal pelaporan') }}"
                 data-products="{{ strtolower($allProdNames) }}"
                 data-number="{{ $number }}"
                 data-name-a-z="{{ strtolower($firstProdName) }}">
                
                <!-- Card Header with status badge or verification status -->
                <div class="p-6 pb-4 border-b border-gray-50 bg-gray-50/20 flex justify-between items-center gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[9px] font-black uppercase tracking-wider rounded-xl border
                            {{ $isDitolak 
                                ? 'bg-rose-50 text-rose-700 border-rose-200/50 animate-pulse'
                                : ($status === 'Selesai' 
                                    ? 'bg-emerald-50 text-emerald-700 border-emerald-200/50' 
                                    : ($status === 'Terlambat'
                                        ? 'bg-amber-50 text-amber-700 border-amber-200/50'
                                        : ($status === 'Aktif' 
                                            ? 'bg-sky-50 text-sky-700 border-sky-200/50 animate-pulse' 
                                            : ($status === 'Terlewat'
                                                ? 'bg-rose-50 text-rose-700 border-rose-200/50 animate-pulse'
                                                : 'bg-gray-50 text-gray-400 border-gray-200/50')))) }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $isDitolak ? 'bg-rose-500' : ($status === 'Selesai' ? 'bg-emerald-500' : ($status === 'Terlambat' ? 'bg-amber-500' : ($status === 'Aktif' ? 'bg-sky-500' : ($status === 'Terlewat' ? 'bg-rose-500' : 'bg-gray-400')))) }}"></span>
                            {{ $isDitolak ? 'Ditolak' : ($status === 'Terlewat' ? 'Terlewat' : $status) }}
                        </span>
                    </div>

                    @if(($status === 'Selesai' || $status === 'Terlambat') && $laporan && !$isDitolak)
                        @php
                            if ($laporan->status_validasi_seksi !== 'pending') {
                                $badgeLabel  = 'Seksi';
                                $badgeStatus = $laporan->status_validasi_seksi;
                                $badgeClass  = $laporan->status_validasi_seksi === 'divalidasi'
                                    ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/50'
                                    : ($laporan->status_validasi_seksi === 'ditolak'
                                        ? 'bg-rose-50 text-rose-700 border border-rose-200/50'
                                        : 'bg-sky-50 text-sky-700 border border-sky-200/50');
                            } elseif ($laporan->status_verifikasi_penyuluh !== 'pending') {
                                $badgeLabel  = 'Penyuluh';
                                $badgeStatus = $laporan->status_verifikasi_penyuluh;
                                $badgeClass  = $laporan->status_verifikasi_penyuluh === 'diverifikasi'
                                    ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/50'
                                    : ($laporan->status_verifikasi_penyuluh === 'ditolak'
                                        ? 'bg-rose-50 text-rose-700 border border-rose-200/50'
                                        : 'bg-sky-50 text-sky-700 border border-sky-200/50');
                            } else {
                                $badgeLabel  = 'Status';
                                $badgeStatus = 'Menunggu';
                                $badgeClass  = 'bg-sky-50 text-sky-700 border border-sky-200/50';
                            }
                        @endphp
                        <div class="flex items-center gap-2">
                            <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">{{ $badgeLabel }}</span>
                            <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider border {{ $badgeClass }}">
                                {{ $badgeStatus }}
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Card Body -->
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div class="mb-4">
                        <!-- Calendar / Month Badge & Index Number -->
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-50 text-slate-600 text-[10px] font-bold rounded-lg border border-slate-200/60">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                Periode: {{ \Carbon\Carbon::parse($j->tanggal_mulai)->translatedFormat('F Y') }}
                            </span>
                            <span class="w-7 h-7 flex items-center justify-center rounded-xl bg-gray-100/80 border border-gray-200 text-gray-700 text-xs font-black shadow-sm">
                                {{ $number }}
                            </span>
                        </div>

                        <!-- Schedule Subject -->
                        <h3 class="text-base font-extrabold text-slate-800 mb-3.5 tracking-tight group-hover:text-[#4F6F52] transition-colors leading-snug">
                            {{ $j->subjek ?? 'Jadwal Pelaporan' }}
                        </h3>

                        <!-- Produk Badges List -->
                        <div class="flex items-start gap-2 mb-4 text-xs font-bold text-slate-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-400 mt-1 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                            </svg>
                            <div class="flex-1">
                                <span class="text-[9px] text-gray-400 uppercase tracking-widest block font-black mb-1">Produk Kelompok</span>
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($pNames as $prodName)
                                        <span class="inline-block px-2.5 py-1 bg-[#4F6F52]/5 text-[#4F6F52] text-[10px] font-black rounded-lg border border-[#4F6F52]/10">{{ $prodName }}</span>
                                    @empty
                                        <span class="inline-block px-2.5 py-1 bg-gray-50 text-gray-400 text-[10px] font-bold rounded-lg border border-200">-</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Date Ranges with High Contrast for Deadline -->
                        <div class="grid grid-cols-2 gap-3 bg-slate-50/50 rounded-2xl p-3.5 border border-slate-100 text-left mb-4">
                            <div>
                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider block">Tanggal Mulai</span>
                                <span class="text-[11px] font-bold text-slate-700 block mt-0.5">{{ date('d M Y', strtotime($j->tanggal_mulai)) }}</span>
                            </div>
                            <div class="border-l border-slate-200/50 pl-3">
                                <span class="text-[9px] font-bold text-rose-500 uppercase tracking-wider block">Batas Waktu</span>
                                <span class="text-[11px] font-bold text-rose-600 block mt-0.5">{{ date('d M Y', strtotime($j->tanggal_selesai)) }}</span>
                            </div>
                        </div>

                        <!-- Warnings & Rentang Waktu Alert Box -->
                        <div class="flex flex-col gap-2">
                            @if ($status === 'Aktif')
                                @php
                                    $today = \Carbon\Carbon::today();
                                    $targetSelesai = \Carbon\Carbon::parse($j->tanggal_selesai)->startOfDay();
                                    $daysLeft = (int) $today->diffInDays($targetSelesai, false);
                                @endphp
                                @if ($daysLeft <= 0)
                                    <div class="px-3 py-2 bg-red-50 text-red-700 border border-red-200/40 rounded-xl text-[10px] font-bold flex items-start gap-2">
                                        <span class="text-xs mt-0.5 shrink-0">⚠️</span>
                                        <span>Batas waktu pelaporan berakhir hari ini!</span>
                                    </div>
                                @elseif ($daysLeft == 1)
                                    <div class="px-3 py-2 bg-amber-50 text-amber-700 border border-amber-200/40 rounded-xl text-[10px] font-bold flex items-start gap-2">
                                        <span class="text-xs mt-0.5 shrink-0">⚠️</span>
                                        <span>Pelaporan berakhir besok. Segera kirimkan laporan Anda.</span>
                                    </div>
                                @elseif ($daysLeft <= 3)
                                    <div class="px-3 py-2 bg-amber-50 text-amber-700 border border-amber-200/40 rounded-xl text-[10px] font-bold flex items-start gap-2 animate-pulse">
                                        <span class="text-xs mt-0.5 shrink-0">⚠️</span>
                                        <span>Pelaporan berakhir dalam {{ $daysLeft }} hari lagi.</span>
                                    </div>
                                @else
                                    <div class="px-3 py-2 bg-[#4F6F52]/5 text-[#4F6F52] border border-[#4F6F52]/10 rounded-xl text-[10px] font-bold flex items-start gap-2">
                                        <span class="text-xs mt-0.5 shrink-0">⏰</span>
                                        <span>Pelaporan sedang berjalan (tersisa {{ $daysLeft }} hari lagi).</span>
                                    </div>
                                @endif
                            @elseif ($status === 'Belum Dimulai')
                                @php
                                    $today = \Carbon\Carbon::today();
                                    $targetMulai = \Carbon\Carbon::parse($j->tanggal_mulai)->startOfDay();
                                    $daysToStart = (int) $today->diffInDays($targetMulai, false);
                                @endphp
                                @if ($daysToStart <= 1)
                                    <div class="px-3 py-2 bg-blue-50 text-blue-700 border border-blue-200/40 rounded-xl text-[10px] font-bold flex items-start gap-2">
                                        <span class="text-xs mt-0.5 shrink-0">📅</span>
                                        <span>Jadwal pelaporan dimulai besok.</span>
                                    </div>
                                @else
                                    <div class="px-3 py-2 bg-blue-50/50 text-blue-600 border border-blue-100 rounded-xl text-[10px] font-bold flex items-start gap-2">
                                        <span class="text-xs mt-0.5 shrink-0">📅</span>
                                        <span>Dimulai dalam {{ $daysToStart }} hari lagi.</span>
                                    </div>
                                @endif
                            @else
                                @if ($isDitolak)
                                    <div class="px-1 py-1 text-rose-600 text-[10px] font-bold flex items-start gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-rose-600 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Laporan Anda ditolak. Silakan baca catatan penolakan di bawah untuk mengetahui alasannya dan lakukan perbaikan.</span>
                                    </div>
                                @elseif ($status === 'Terlewat')
                                    <div class="px-3 py-2 bg-rose-50 text-rose-700 border border-rose-100 rounded-xl text-[10px] font-bold flex items-start gap-2">
                                        <span class="text-xs mt-0.5 shrink-0">⚠️</span>
                                        <span>Batas waktu pelaporan telah habis. Anda belum mengirim laporan, namun tetap dapat mengirimkan laporan susulan.</span>
                                    </div>
                                @elseif ($status === 'Terlambat')
                                    <div class="px-3 py-2 bg-amber-50 text-amber-700 border border-amber-100 rounded-xl text-[10px] font-bold flex items-start gap-2">
                                        <span class="text-xs mt-0.5 shrink-0">⚠️</span>
                                        <span>Laporan telah dikirim (Tercatat Terlambat).</span>
                                    </div>
                                @else
                                    <div class="px-3 py-2 bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-xl text-[10px] font-bold flex items-start gap-2">
                                        <span class="text-xs mt-0.5 shrink-0">✅</span>
                                        <span>Laporan telah selesai dikirim untuk periode ini.</span>
                                    </div>
                                @endif
                            @endif

                            <!-- Rejection Reason Alert Box -->
                            @if ($isDitolak && $alasanPenolakan)
                                <div class="px-3 py-2 bg-rose-50 text-rose-700 border border-rose-200/40 rounded-xl text-[10px] font-bold flex flex-col gap-1">
                                    <div class="flex items-center gap-1.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.008M12 10h.008M16 10h.008M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                        <span class="uppercase tracking-wider font-extrabold text-[9px]">Catatan Penolakan:</span>
                                    </div>
                                    <p class="text-rose-600/90 font-semibold leading-relaxed">{{ $alasanPenolakan }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-2 shrink-0">
                        @if(($status === 'Selesai' || $status === 'Terlambat') && $laporan)
                            @if(!$isDitolak)
                                @if($status === 'Terlambat')
                                    <button disabled class="flex-1 py-3 bg-amber-50 text-amber-700 text-[10px] font-black uppercase tracking-widest rounded-2xl border border-amber-100/50 flex items-center justify-center gap-1.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        Terkirim (Terlambat)
                                    </button>
                                @else
                                    <button disabled class="flex-1 py-3 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest rounded-2xl border border-emerald-100/50 flex items-center justify-center gap-1.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Terkirim
                                    </button>
                                @endif
                            @endif
                            @if($canEdit)
                                <button onclick="openReportModal({{ json_encode($p) }}, {{ json_encode($j) }}, {{ json_encode($tugas['laporans'] ?? []) }})" class="flex-1 py-3 bg-[#1A3636]/10 text-[#1A3636] text-[10px] font-black uppercase tracking-widest rounded-2xl hover:bg-[#1A3636] hover:text-white transition-all flex items-center justify-center gap-1.5 hover:shadow-lg hover:shadow-[#1A3636]/10 active:scale-[0.98]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit
                                </button>
                            @endif
                        @elseif($status === 'Aktif' || $status === 'Terlewat')
                            @if($status === 'Terlewat')
                                <button onclick="openReportModal({{ json_encode($p) }}, {{ json_encode($j) }})" class="w-full py-3.5 bg-amber-600 text-white text-[10px] font-black uppercase tracking-widest rounded-2xl hover:bg-amber-700 transition-all shadow-lg shadow-amber-600/10 hover:shadow-xl active:scale-[0.98] flex items-center justify-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Kirim Terlambat
                                </button>
                            @else
                                <button onclick="openReportModal({{ json_encode($p) }}, {{ json_encode($j) }})" class="w-full py-3.5 bg-[#4F6F52] text-white text-[10px] font-black uppercase tracking-widest rounded-2xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/10 hover:shadow-xl active:scale-[0.98] flex items-center justify-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Buat Laporan
                                </button>
                            @endif
                        @else
                            <button disabled class="w-full py-3 bg-gray-50/50 text-gray-400 text-[10px] font-black uppercase tracking-widest rounded-2xl cursor-not-allowed border border-dashed border-gray-200 flex items-center justify-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Belum Dimulai
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="shrink-0 w-full py-12 bg-gray-50 rounded-[2rem] border-2 border-dashed border-gray-200 text-center">
                <p class="text-sm text-gray-400 font-bold uppercase tracking-widest">Tidak ada jadwal pelaporan yang aktif.</p>
            </div>
        @endforelse
        
        <!-- Empty Search Result Fallback -->
        <div id="emptySearch" class="hidden shrink-0 w-full py-12 bg-gray-50 rounded-[2rem] border-2 border-dashed border-gray-200 text-center">
            <p class="text-sm text-gray-400 font-bold uppercase tracking-widest">Tidak ada jadwal pelaporan yang cocok dengan pencarian.</p>
        </div>
    </div>
</div>

<!-- RIGHT: Compact Calendar Sidebar -->
<div class="w-full lg:w-[380px] shrink-0">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sticky top-4">
        {{-- Calendar Header --}}
        <div class="flex items-center justify-between gap-2 mb-3">
            <h4 class="text-xs font-black text-[#1A3636] uppercase tracking-wider">Kalender</h4>
            <div class="flex items-center gap-1">
                <button id="calPrevBtn" class="w-7 h-7 flex items-center justify-center rounded-lg bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                </button>
                <button id="calTodayBtn" class="px-2 py-1 bg-[#4F6F52] hover:bg-[#1A3636] text-white text-[9px] font-black uppercase tracking-wider rounded-lg transition-all shadow-sm">Hari Ini</button>
                <button id="calNextBtn" class="w-7 h-7 flex items-center justify-center rounded-lg bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200/50 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                </button>
            </div>
        </div>

        {{-- Month/Year selectors --}}
        <div class="flex items-center gap-1.5 mb-3">
            <select id="calSelectMonth" class="flex-1 px-2 py-1.5 bg-gray-50 border border-gray-200 rounded-lg text-[11px] font-bold text-gray-700 outline-none focus:ring-1 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] transition-all cursor-pointer">
                <option value="0">Januari</option><option value="1">Februari</option><option value="2">Maret</option>
                <option value="3">April</option><option value="4">Mei</option><option value="5">Juni</option>
                <option value="6">Juli</option><option value="7">Agustus</option><option value="8">September</option>
                <option value="9">Oktober</option><option value="10">November</option><option value="11">Desember</option>
            </select>
            <select id="calSelectYear" class="w-20 px-2 py-1.5 bg-gray-50 border border-gray-200 rounded-lg text-[11px] font-bold text-gray-700 outline-none focus:ring-1 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] transition-all cursor-pointer"></select>
        </div>

        {{-- Calendar Container --}}
        <div id="pelaporanCalendar" class="compact-calendar"></div>

        {{-- Legend --}}
        <div class="grid grid-cols-3 gap-x-3 gap-y-1.5 mt-3 pt-3 border-t border-gray-100">
            <div class="flex items-center gap-1"><div class="w-2 h-2 rounded-full bg-[#4F6F52]"></div><span class="text-[9px] font-bold text-gray-500">Aktif</span></div>
            <div class="flex items-center gap-1"><div class="w-2 h-2 rounded-full bg-[#059669]"></div><span class="text-[9px] font-bold text-gray-500">Selesai</span></div>
            <div class="flex items-center gap-1"><div class="w-2 h-2 rounded-full bg-[#185FA5]"></div><span class="text-[9px] font-bold text-gray-500">Mendatang</span></div>
            <div class="flex items-center gap-1"><div class="w-2 h-2 rounded-full bg-[#D97706]"></div><span class="text-[9px] font-bold text-gray-500">Terlambat</span></div>
            <div class="flex items-center gap-1"><div class="w-2 h-2 rounded-full bg-[#DC2626]"></div><span class="text-[9px] font-bold text-gray-500">Terlewat</span></div>
            <div class="flex items-center gap-1"><div class="w-2 h-2 rounded-full bg-[#9CA3AF]"></div><span class="text-[9px] font-bold text-gray-500">Berakhir</span></div>
        </div>
    </div>
</div>

</div> {{-- End main flex layout --}}



<!-- Modal Container -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden transition-opacity duration-300 bg-black/50 backdrop-blur-[3px]"></div>

<!-- Modal Report -->
<div id="modalReport" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-xl rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">

        {{-- === HEADER MODAL (Figma style: dark green bg) === --}}
        <div class="relative bg-[#1A3636] px-7 pt-7 pb-6">
            <span class="text-[10px] font-black uppercase tracking-[0.18em] text-[#97c27b] block mb-1.5">Formulir Pelaporan</span>
            <h3 id="modalTitle" class="text-xl font-extrabold text-white tracking-tight leading-snug">Formulir Pelaporan</h3>
            <p id="modalSubtitle" class="text-xs text-white/60 font-semibold mt-1.5 flex items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <span id="modalSubtitleText"></span>
            </p>
            <button onclick="closeModal('modalReport')" class="absolute top-5 right-5 w-8 h-8 flex items-center justify-center rounded-full bg-white/15 hover:bg-white/25 transition-all text-white/80 hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <form id="formReport" action="{{ route('pelaporan.store') }}" method="POST" enctype="multipart/form-data" class="px-7 py-6 space-y-5 max-h-[68vh] overflow-y-auto custom-scrollbar">
            @csrf
            <div id="methodField"></div>
            <input type="hidden" name="kelompok_id" id="input_kelompok_id">
            <input type="hidden" name="jadwal_id" id="input_jadwal_id">

            {{-- Jumlah Produksi --}}
            @php
                $userKelompok = auth()->user()->kelompokBinaan;
            @endphp
            @if ($userKelompok && $userKelompok->subProduks->count() > 0)
                <div class="space-y-4">
                    @foreach($userKelompok->subProduks as $sp)
                        <div id="container_jumlah_produksi_{{ $sp->sub_produk_id }}">
                            <label class="block text-xs font-bold text-gray-600 mb-1.5 flex items-center flex-wrap gap-1.5">
                                Jumlah Produksi {{ $sp->nama_sub_produk ?: ($sp->produk->nama_produk ?? '') }} ({{ $sp->satuan ?? 'Qty/Kg/Liter' }})
                                <span class="text-rose-500 ml-0.5">*</span>
                                @if ($sp->produk && $sp->produk->menggunakan_target)
                                    <span class="text-[10px] font-bold text-[#1A3636] bg-[#4F6F52]/10 px-2 py-0.5 rounded-md border border-[#4F6F52]/20">
                                        Target: {{ number_format($sp->pivot->target_sub_produk ?? 0, 0, ',', '.') }} {{ $sp->satuan ?? '' }}
                                    </span>
                                @endif
                            </label>
                            <input type="number" name="jumlah_produksi[{{ $sp->sub_produk_id }}]" id="input_jumlah_produksi_{{ $sp->sub_produk_id }}" placeholder="0" min="0" required
                                class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold text-gray-800 placeholder-gray-300">
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Jumlah Stup --}}
            <div id="stup_container" class="space-y-4">
                <div id="stup_awal_wrapper" class="hidden">
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Jumlah Stup Awal</label>
                    <input type="number" name="jumlah_stup_awal" id="input_jumlah_stup_awal" placeholder="0" min="0"
                        class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold text-gray-800 placeholder-gray-300">
                </div>
                <div>
                    <label id="label_jumlah_stup" class="block text-xs font-bold text-gray-600 mb-1.5">
                        Jumlah Stup Sekarang
                        <span class="text-[10px] font-semibold text-gray-400 normal-case ml-1">Isi jika ada perubahan stup</span>
                    </label>
                    <input type="number" name="jumlah_stup" id="input_jumlah_stup" placeholder="0" min="0"
                        class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold text-gray-800 placeholder-gray-300">
                </div>
            </div>

            {{-- Jumlah WNA & WNI --}}
            <div id="pengunjung_container" class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Pengunjung WNA</label>
                    <input type="number" name="jumlah_wna" id="input_jumlah_wna" oninput="updateVisitorProduction()" placeholder="0" min="0"
                        class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold text-gray-800 placeholder-gray-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Pengunjung WNI</label>
                    <input type="number" name="jumlah_wni" id="input_jumlah_wni" oninput="updateVisitorProduction()" placeholder="0" min="0"
                        class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold text-gray-800 placeholder-gray-300">
                </div>
            </div>

            {{-- === BUKTI PELAPORAN (Figma drag-drop style) === --}}
            <div>
                <p class="text-sm font-bold text-gray-700 mb-1">Bukti Pelaporan</p>
                <p class="text-xs text-gray-400 mb-3">Bisa upload lebih dari satu foto atau dokumen</p>

                {{-- Drop Zone --}}
                <div id="dropZone"
                    class="relative border-2 border-dashed border-gray-200 rounded-2xl bg-gray-50 hover:border-[#4F6F52]/50 hover:bg-[#4F6F52]/5 transition-all cursor-pointer"
                    onclick="document.getElementById('input_bukti_file').click()"
                    ondragover="event.preventDefault(); this.classList.add('border-[#4F6F52]','bg-[#4F6F52]/8');"
                    ondragleave="this.classList.remove('border-[#4F6F52]','bg-[#4F6F52]/8');"
                    ondrop="handleDrop(event)">
                    <div class="flex flex-col items-center justify-center py-5 px-3 select-none">
                        <div class="w-10 h-10 rounded-full bg-[#1A3636]/8 flex items-center justify-center mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#4F6F52]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-600 mb-0.5">Klik atau seret file ke sini</p>
                        <p class="text-[10px] text-gray-400 mb-3">PDF, PNG, JPG, JPEG — maks. 2 MB per file · bisa lebih dari 1 file</p>
                        <button type="button" onclick="event.stopPropagation(); document.getElementById('input_bukti_file').click()"
                            class="px-4 py-1.5 bg-[#1A3636] hover:bg-[#4F6F52] text-white text-[10px] font-bold rounded-lg transition-all shadow-sm hover:shadow-md">
                            Pilih File
                        </button>
                    </div>
                    <input type="file" name="bukti_file[]" id="input_bukti_file" accept="image/*,application/pdf" multiple class="hidden">
                </div>

                {{-- Footer info --}}
                <p id="buktiEmptyHint" class="text-[11px] text-gray-400 text-center mt-2">Belum ada bukti ditambahkan</p>

                {{-- Preview new files --}}
                <div id="newFilesPreviewContainer" class="mt-3 hidden">
                    <p class="text-[10px] text-gray-400 font-bold mb-1.5 uppercase tracking-wider">File baru terpilih:</p>
                    <div id="newFilesList" class="flex flex-col gap-1.5"></div>
                </div>

                {{-- Edit existing bukti --}}
                <div id="editBuktiContainer" class="mt-3 hidden">
                    <p class="text-[10px] text-gray-400 font-bold mb-1.5 uppercase tracking-wider">Bukti saat ini:</p>
                    <div id="buktiFilesList" class="flex flex-col gap-1"></div>
                </div>
            </div>

            {{-- Keterangan Bukti --}}
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1.5">Keterangan Bukti</label>
                <textarea name="bukti_keterangan" id="input_bukti_keterangan" rows="3"
                    placeholder="Deskripsikan bukti yang diupload..."
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold text-gray-800 placeholder-gray-300 resize-none"></textarea>
            </div>

            {{-- Footer / Actions --}}
            <div class="pt-2 pb-1">
                <p id="buktiCountLabel" class="text-[11px] text-gray-400 mb-4 text-center">Belum ada bukti ditambahkan</p>
                <div class="flex gap-3">
                    <button type="button" onclick="closeModal('modalReport')"
                        class="flex-1 px-6 py-3 border border-gray-300 text-gray-600 hover:bg-gray-50 font-bold text-sm rounded-xl transition-all">
                        Batal
                    </button>
                    <button type="button" onclick="showConfirmSubmit()" id="btnSubmit"
                        class="flex-[2] px-6 py-3 bg-[#1A3636] text-white font-bold text-sm rounded-xl hover:bg-[#4F6F52] transition-all shadow-lg shadow-[#1A3636]/20 disabled:opacity-50 disabled:cursor-not-allowed">
                        Simpan Laporan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Kirim -->
<div id="modalConfirmSubmit" class="fixed inset-0 z-[80] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[2.5rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content border border-gray-100">
        <div class="p-6 text-center space-y-4">
            <div class="w-16 h-16 bg-[#4F6F52]/10 text-[#4F6F52] rounded-full flex items-center justify-center mx-auto mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-[#1A3636]">Konfirmasi</h3>
            <p class="text-sm text-gray-500 font-semibold leading-relaxed">Apakah data yang Anda inputkan sudah betul?</p>
        </div>
        <div class="px-6 py-4 bg-gray-50 flex gap-3">
            <button type="button" onclick="cancelConfirmSubmit()" class="flex-1 py-3 border-2 border-red-500 text-red-500 font-black uppercase tracking-widest text-[10px] rounded-2xl hover:bg-red-50 transition-all">Batal</button>
            <button type="button" onclick="submitReportForm()" class="flex-1 py-3 bg-[#4F6F52] text-white font-black uppercase tracking-widest text-[10px] rounded-2xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20">Kirim</button>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 10px; }

    /* FullCalendar Customization */
    :root {
        --fc-border-color: #f3f4f6;
        --fc-today-bg-color: #f0fdf4;
        --fc-button-bg-color: #4F6F52;
        --fc-button-border-color: #4F6F52;
        --fc-button-hover-bg-color: #1A3636;
        --fc-button-hover-border-color: #1A3636;
        --fc-button-active-bg-color: #1A3636;
        --fc-button-active-border-color: #1A3636;
    }
    .fc { font-family: 'Inter', sans-serif; }
    .fc .fc-toolbar-title { font-size: 1.25rem !important; font-weight: 800; color: #1A3636; }
    .fc .fc-button { padding: 0.5rem 1rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-radius: 0.75rem; transition: all 0.2s; }
    .fc .fc-button-primary:not(:disabled).fc-button-active, .fc .fc-button-primary:not(:disabled):active { background-color: #1A3636; border-color: #1A3636; }
    .fc-theme-standard td, .fc-theme-standard th { border-color: #f3f4f6 !important; }
    .fc-col-header-cell { background-color: #f9fafb; padding: 0.75rem 0 !important; }
    .fc-col-header-cell-cushion { font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #4b5563; text-decoration: none !important; }
    .fc-daygrid-day-number { font-size: 0.875rem; font-weight: 600; color: #4b5563; padding: 8px !important; text-decoration: none !important; }
    .fc-daygrid-day.fc-day-today .fc-daygrid-day-number { color: #4F6F52; font-weight: 800; }
    .fc-event { cursor: pointer; border-radius: 0.5rem !important; padding: 4px 8px !important; font-weight: 700 !important; font-size: 0.7rem !important; border: none !important; box-shadow: 0 2px 4px rgba(0,0,0,0.04); margin: 2px 4px !important; transition: transform 0.15s ease, box-shadow 0.15s ease; }
    .fc-event:hover { transform: translateY(-1px); box-shadow: 0 4px 6px rgba(0,0,0,0.08); }
    .fc-h-event .fc-event-main { color: #fff; }

    /* Carousel scrollbar */
    #scheduleGrid::-webkit-scrollbar { height: 6px; }
    #scheduleGrid::-webkit-scrollbar-track { background: transparent; }
    #scheduleGrid::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
    #scheduleGrid::-webkit-scrollbar-thumb:hover { background: #d1d5db; }

    /* Card highlight animation */
    .schedule-card.cal-highlight {
        box-shadow: 0 0 0 3px rgba(79, 111, 82, 0.4), 0 20px 40px -10px rgba(79, 111, 82, 0.15);
        transform: translateY(-4px);
    }

    /* Compact calendar for sidebar */
    .compact-calendar .fc { font-size: 0.7rem; }
    .compact-calendar .fc .fc-toolbar-title { font-size: 0.9rem !important; }
    .compact-calendar .fc-col-header-cell { padding: 0.4rem 0 !important; }
    .compact-calendar .fc-col-header-cell-cushion { font-size: 0.65rem; letter-spacing: 0.03em; }
    .compact-calendar .fc-daygrid-day-number { font-size: 0.7rem; padding: 4px 6px !important; }
    .compact-calendar .fc-daygrid-day-frame { min-height: 50px !important; }
    .compact-calendar .fc-event { padding: 1px 4px !important; font-size: 0.6rem !important; margin: 1px 2px !important; border-radius: 4px !important; }
    .compact-calendar .fc-daygrid-event-dot { display: none; }
    .compact-calendar .fc-daygrid-block-event .fc-event-time { display: none; }
    .compact-calendar .fc-daygrid-more-link { font-size: 0.6rem; font-weight: 700; }
</style>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
    function openModal(id) {
        const overlay = document.getElementById('modalOverlay');
        const modal = document.getElementById(id);
        const content = modal.querySelector('.modal-content');
        overlay.classList.remove('hidden');
        modal.classList.remove('hidden');
        setTimeout(() => {
            overlay.classList.add('opacity-100');
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeModal(id) {
        const overlay = document.getElementById('modalOverlay');
        const modal = document.getElementById(id);
        const content = modal.querySelector('.modal-content');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        overlay.classList.remove('opacity-100');
        setTimeout(() => {
            overlay.classList.add('hidden');
            modal.classList.add('hidden');
        }, 300);
    }

    function showConfirmSubmit() {
        const form = document.getElementById('formReport');

        // --- Custom validation: cek bukti file ---
        const isEdit = document.getElementById('methodField').innerHTML.includes('PUT');
        const existingVisibleCount = document.querySelectorAll('#buktiFilesList > div:not(.opacity-50)').length;
        const hasNewFiles = selectedFilesList.length > 0;
        const hasBukti = hasNewFiles || existingVisibleCount > 0;

        if (!hasBukti) {
            // Scroll modal form ke drop zone dan highlight
            const dropZone = document.getElementById('dropZone');
            const formScroll = document.getElementById('formReport');

            // Hapus error lama jika ada
            const oldErr = document.getElementById('buktiErrorMsg');
            if (oldErr) oldErr.remove();

            // Tambahkan pesan error di bawah drop zone
            const errMsg = document.createElement('p');
            errMsg.id = 'buktiErrorMsg';
            errMsg.className = 'text-xs text-rose-600 font-bold mt-1.5 flex items-center gap-1';
            errMsg.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Bukti pelaporan wajib diupload sebelum mengirim laporan.`;
            dropZone.parentNode.insertBefore(errMsg, dropZone.nextSibling);

            // Highlight drop zone dengan border merah
            dropZone.classList.add('border-rose-400', 'bg-rose-50/50');
            dropZone.classList.remove('border-gray-200', 'bg-gray-50');

            // Scroll form modal ke drop zone
            dropZone.scrollIntoView({ behavior: 'smooth', block: 'center' });

            // Hapus highlight setelah beberapa detik
            setTimeout(() => {
                dropZone.classList.remove('border-rose-400', 'bg-rose-50/50');
                dropZone.classList.add('border-gray-200', 'bg-gray-50');
            }, 3000);

            // Hapus pesan error saat file ditambahkan
            const fileInput = document.getElementById('input_bukti_file');
            const removeErrOnce = () => {
                const e = document.getElementById('buktiErrorMsg');
                if (e) e.remove();
                fileInput.removeEventListener('change', removeErrOnce);
                dropZone.removeEventListener('drop', removeErrOnce);
            };
            fileInput.addEventListener('change', removeErrOnce);
            dropZone.addEventListener('drop', removeErrOnce);

            return;
        }

        // --- Validasi field HTML5 biasa ---
        // Sebelum reportValidity, pastikan file input tidak memblokir jika sudah ada bukti
        const fileInput = document.getElementById('input_bukti_file');
        const prevRequired = fileInput.required;
        fileInput.required = false; // sudah divalidasi manual di atas

        if (!form.reportValidity()) {
            fileInput.required = prevRequired;
            // Scroll ke elemen yang invalid di dalam modal
            const invalidEl = form.querySelector(':invalid');
            if (invalidEl) {
                invalidEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                invalidEl.focus();
            }
            return;
        }
        fileInput.required = prevRequired;

        // Hapus error bukti jika ada
        const oldErr = document.getElementById('buktiErrorMsg');
        if (oldErr) oldErr.remove();
        
        // Hide report modal
        const modalReport = document.getElementById('modalReport');
        const contentReport = modalReport.querySelector('.modal-content');
        contentReport.classList.remove('scale-100', 'opacity-100');
        contentReport.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modalReport.classList.add('hidden');
            
            // Show confirmation modal
            const modalConfirm = document.getElementById('modalConfirmSubmit');
            const contentConfirm = modalConfirm.querySelector('.modal-content');
            modalConfirm.classList.remove('hidden');
            setTimeout(() => {
                contentConfirm.classList.remove('scale-95', 'opacity-0');
                contentConfirm.classList.add('scale-100', 'opacity-100');
            }, 10);
        }, 150);
    }

    function cancelConfirmSubmit() {
        const modalConfirm = document.getElementById('modalConfirmSubmit');
        const contentConfirm = modalConfirm.querySelector('.modal-content');
        contentConfirm.classList.remove('scale-100', 'opacity-100');
        contentConfirm.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modalConfirm.classList.add('hidden');
            
            // Show report modal again
            const modalReport = document.getElementById('modalReport');
            const contentReport = modalReport.querySelector('.modal-content');
            modalReport.classList.remove('hidden');
            setTimeout(() => {
                contentReport.classList.remove('scale-95', 'opacity-0');
                contentReport.classList.add('scale-100', 'opacity-100');
            }, 10);
        }, 150);
    }

    function submitReportForm() {
        const modalConfirm = document.getElementById('modalConfirmSubmit');
        const submitBtn = modalConfirm.querySelector('button[onclick="submitReportForm()"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Mengirim...';
        }
        document.getElementById('formReport').submit();
    }

    function updateVisitorProduction() {
        const wnaVal = parseInt(document.getElementById('input_jumlah_wna').value) || 0;
        const wniVal = parseInt(document.getElementById('input_jumlah_wni').value) || 0;
        const total = wnaVal + wniVal;
        
        if (window.visitorBasedSubProdukIds && Array.isArray(window.visitorBasedSubProdukIds)) {
            window.visitorBasedSubProdukIds.forEach(id => {
                const input = document.getElementById('input_jumlah_produksi_' + id);
                if (input) {
                    input.value = total;
                }
            });
        }
    }

    function openReportModal(kelompok, jadwal, laporans = null) {
        const form = document.getElementById('formReport');
        const methodField = document.getElementById('methodField');
        const btnSubmit = document.getElementById('btnSubmit');
        const modalTitle = document.getElementById('modalTitle');
        const editBuktiContainer = document.getElementById('editBuktiContainer');
        const linkBuktiExist = document.getElementById('linkBuktiExist');
        
        // Reset file inputs and fields
        document.getElementById('input_bukti_file').value = '';
        document.getElementById('input_bukti_file').required = !laporans || laporans.length === 0;
        document.getElementById('input_bukti_keterangan').value = '';
        
        const previewContainer = document.getElementById('newFilesPreviewContainer');
        if (previewContainer) {
            previewContainer.classList.add('hidden');
            document.getElementById('newFilesList').innerHTML = '';
        }
        
        editBuktiContainer.classList.add('hidden');

        // Set dynamic unit and stup visibility based on all sub-products
        let usesStup = false;
        let usesPengunjung = false;
        window.visitorBasedSubProdukIds = [];
        
        if (kelompok.sub_produks && Array.isArray(kelompok.sub_produks)) {
            kelompok.sub_produks.forEach(sp => {
                const prod = sp.produk;
                let subUsesPengunjung = false;
                if (prod) {
                    if (prod.menggunakan_stup == 1 || prod.menggunakan_stup === true) {
                        usesStup = true;
                    }
                    if (prod.menggunakan_pengunjung == 1 || prod.menggunakan_pengunjung === true) {
                        usesPengunjung = true;
                        subUsesPengunjung = true;
                        window.visitorBasedSubProdukIds.push(sp.sub_produk_id);
                    }
                }

                const container = document.getElementById('container_jumlah_produksi_' + sp.sub_produk_id);
                const input = document.getElementById('input_jumlah_produksi_' + sp.sub_produk_id);
                if (container) {
                    if (subUsesPengunjung) {
                        container.classList.add('hidden');
                        if (input) {
                            input.removeAttribute('required');
                            if (!input.value) {
                                input.value = 0;
                            }
                        }
                    } else {
                        container.classList.remove('hidden');
                        if (input) {
                            input.setAttribute('required', 'required');
                        }
                    }
                }
            });
        }
        
        // Fallback for older data format
        if (!usesStup || !usesPengunjung) {
            let subProdukObj = kelompok.sub_produk || kelompok.subProduk || null;
            if (Array.isArray(subProdukObj)) {
                subProdukObj = subProdukObj.length > 0 ? subProdukObj[0] : null;
            }
            const prod = kelompok.produk || (subProdukObj ? subProdukObj.produk : null) || null;
            if (prod) {
                if (prod.menggunakan_stup == 1 || prod.menggunakan_stup === true) {
                    usesStup = true;
                }
                if (prod.menggunakan_pengunjung == 1 || prod.menggunakan_pengunjung === true) {
                    usesPengunjung = true;
                    
                    if (kelompok.sub_produks && Array.isArray(kelompok.sub_produks)) {
                        kelompok.sub_produks.forEach(sp => {
                            if (!window.visitorBasedSubProdukIds.includes(sp.sub_produk_id)) {
                                window.visitorBasedSubProdukIds.push(sp.sub_produk_id);
                            }
                            const container = document.getElementById('container_jumlah_produksi_' + sp.sub_produk_id);
                            const input = document.getElementById('input_jumlah_produksi_' + sp.sub_produk_id);
                            if (container) {
                                container.classList.add('hidden');
                                if (input) {
                                    input.removeAttribute('required');
                                    if (!input.value) {
                                        input.value = 0;
                                    }
                                }
                            }
                        });
                    }
                }
            }
        }

        const stupContainer = document.getElementById('stup_container');
        const stupAwalWrapper = document.getElementById('stup_awal_wrapper');
        const inputStupAwal = document.getElementById('input_jumlah_stup_awal');
        const hasPreviousStupReport = @json($hasPreviousStupReport ?? false);

        if (usesStup) {
            stupContainer.classList.remove('hidden');
            const isEdit = laporans && laporans.length > 0;
            if (isEdit) {
                const firstLaporan = laporans[0];
                if (firstLaporan.jumlah_stup_awal !== null && firstLaporan.jumlah_stup_awal !== undefined && firstLaporan.jumlah_stup_awal !== '') {
                    stupAwalWrapper.classList.remove('hidden');
                    inputStupAwal.setAttribute('required', 'required');
                    inputStupAwal.value = firstLaporan.jumlah_stup_awal;
                } else {
                    stupAwalWrapper.classList.add('hidden');
                    inputStupAwal.removeAttribute('required');
                    inputStupAwal.value = '';
                }
            } else {
                if (!hasPreviousStupReport) {
                    stupAwalWrapper.classList.remove('hidden');
                    inputStupAwal.setAttribute('required', 'required');
                    inputStupAwal.value = '';
                } else {
                    stupAwalWrapper.classList.add('hidden');
                    inputStupAwal.removeAttribute('required');
                    inputStupAwal.value = '';
                }
            }
        } else {
            stupContainer.classList.add('hidden');
            stupAwalWrapper.classList.add('hidden');
            inputStupAwal.removeAttribute('required');
            inputStupAwal.value = '';
            document.getElementById('input_jumlah_stup').value = '';
        }

        const pengunjungContainer = document.getElementById('pengunjung_container');
        if (usesPengunjung) {
            pengunjungContainer.classList.remove('hidden');
        } else {
            pengunjungContainer.classList.add('hidden');
            document.getElementById('input_jumlah_wna').value = '';
            document.getElementById('input_jumlah_wni').value = '';
        }

        document.getElementById('input_kelompok_id').value = kelompok.kelompok_id;
        document.getElementById('input_jadwal_id').value = jadwal.jadwal_id;

        let periodeLabel = '';
        if (jadwal && jadwal.tanggal_mulai) {
            const parts = jadwal.tanggal_mulai.split('-');
            if (parts.length >= 2) {
                const year = parts[0];
                const monthIndex = parseInt(parts[1], 10) - 1;
                const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                const bulan = months[monthIndex] || '';
                periodeLabel = `${bulan} ${year}`;
            }
        }
        document.getElementById('modalSubtitleText').innerText = `Periode ${periodeLabel} · ${kelompok.nama_usaha}`;
        
        // Reset all quantity inputs first
        const qtyInputs = form.querySelectorAll('input[name^="jumlah_produksi"]');
        qtyInputs.forEach(input => input.value = '');

        const hasLaporan = laporans && laporans.length > 0;
        
        if (hasLaporan) {
            const firstLaporan = laporans[0];
            modalTitle.innerText = 'Edit Laporan';
            form.action = `/pelaporan/${firstLaporan.laporan_id}`;
            methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
            btnSubmit.innerText = 'Simpan Laporan';
            
            // Populate quantity inputs
            laporans.forEach(lap => {
                const inputEl = document.getElementById('input_jumlah_produksi_' + lap.sub_produk_id);
                if (inputEl) {
                    inputEl.value = lap.jumlah_produksi !== null ? lap.jumlah_produksi : '';
                }
            });

            document.getElementById('input_jumlah_stup').value = firstLaporan.jumlah_stup !== null ? firstLaporan.jumlah_stup : '';
            document.getElementById('input_jumlah_wna').value = firstLaporan.jumlah_wna !== null ? firstLaporan.jumlah_wna : '';
            document.getElementById('input_jumlah_wni').value = firstLaporan.jumlah_wni !== null ? firstLaporan.jumlah_wni : '';
            updateVisitorProduction();
            
            // Collect all unique file paths in buktis
            let uniqueBuktis = [];
            let seenPaths = new Set();
            laporans.forEach(lap => {
                if (lap.buktis && lap.buktis.length > 0) {
                    lap.buktis.forEach(bukti => {
                        if (bukti.file_path && !seenPaths.has(bukti.file_path)) {
                            seenPaths.add(bukti.file_path);
                            uniqueBuktis.push(bukti);
                        }
                    });
                }
            });

            if (uniqueBuktis.length > 0) {
                editBuktiContainer.classList.remove('hidden');
                const listContainer = document.getElementById('buktiFilesList');
                listContainer.innerHTML = '';
                
                // Clear any leftover hidden inputs for deleted files
                const existingHiddenInputs = form.querySelectorAll('input[name="deleted_bukti_paths[]"]');
                existingHiddenInputs.forEach(el => el.remove());

                uniqueBuktis.forEach((bukti, idx) => {
                    const isPdf = bukti.file_path.toLowerCase().endsWith('.pdf');
                    const label = isPdf ? `Dokumen PDF ${idx + 1}` : `Foto Bukti ${idx + 1}`;
                    
                    // Create wrapper
                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'flex items-center justify-between bg-gray-50 hover:bg-gray-100/85 px-3.5 py-2.5 rounded-xl border border-gray-100 transition-all mb-1.5';
                    itemDiv.id = `bukti_item_${idx}`;

                    // Create link
                    const link = document.createElement('a');
                    link.href = `/storage/${bukti.file_path}`;
                    link.target = '_blank';
                    link.className = 'text-blue-600 hover:text-blue-800 hover:underline font-bold text-xs flex items-center gap-1.5 transition-all';
                    link.id = `bukti_link_${idx}`;
                    
                    // Add icon before link text
                    const docIcon = isPdf 
                        ? `<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>`
                        : `<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>`;
                    link.innerHTML = docIcon + `<span>${label}</span>`;

                    // Create Action button
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'text-rose-500 hover:text-rose-700 transition-all p-1 hover:bg-rose-50 rounded-lg';
                    btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>`;
                    
                    // Click handler to toggle deletion
                    btn.onclick = () => {
                        const isDeleted = itemDiv.classList.contains('opacity-50');
                        if (!isDeleted) {
                            // Mark as deleted
                            itemDiv.classList.add('opacity-50', 'bg-rose-50/50', 'border-rose-100');
                            link.classList.add('line-through', 'text-gray-400');
                            link.style.pointerEvents = 'none';
                            
                            // Change icon to undo
                            btn.className = 'text-gray-500 hover:text-gray-700 transition-all p-1 hover:bg-gray-200 rounded-lg';
                            btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" /></svg>`;
                            
                            // Append hidden input
                            const hiddenInput = document.createElement('input');
                            hiddenInput.type = 'hidden';
                            hiddenInput.name = 'deleted_bukti_paths[]';
                            hiddenInput.value = bukti.file_path;
                            hiddenInput.id = `hidden_delete_${idx}`;
                            form.appendChild(hiddenInput);
                            
                            updateBuktiCountLabel();
                        } else {
                            // Check limit before restoring
                            const existingVisibleCount = document.querySelectorAll('#buktiFilesList > div:not(.opacity-50)').length;
                            if (selectedFilesList.length + existingVisibleCount >= 5) {
                                alert('Maksimal total bukti pelaporan adalah 5 file. Batalkan file lain terlebih dahulu jika ingin mengaktifkan kembali file ini.');
                                return;
                            }

                            // Restore
                            itemDiv.classList.remove('opacity-50', 'bg-rose-50/50', 'border-rose-100');
                            link.classList.remove('line-through', 'text-gray-400');
                            link.style.pointerEvents = 'auto';
                            
                            // Change icon back to trash
                            btn.className = 'text-rose-500 hover:text-rose-700 transition-all p-1 hover:bg-rose-50 rounded-lg';
                            btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>`;
                            
                            // Remove hidden input
                            const hiddenInput = document.getElementById(`hidden_delete_${idx}`);
                            if (hiddenInput) {
                                hiddenInput.remove();
                            }
                            
                            updateBuktiCountLabel();
                        }
                    };

                    itemDiv.appendChild(link);
                    itemDiv.appendChild(btn);
                    listContainer.appendChild(itemDiv);
                });
                document.getElementById('input_bukti_keterangan').value = uniqueBuktis[0].keterangan || '';
                updateBuktiCountLabel();
            }
        } else {
            modalTitle.innerText = 'Formulir Pelaporan';
            form.action = "{{ route('pelaporan.store') }}";
            methodField.innerHTML = '';
            btnSubmit.innerText = 'Simpan Laporan';
            
            // Reset fields
            document.getElementById('input_jumlah_stup_awal').value = '';
            document.getElementById('input_jumlah_stup').value = '';
            document.getElementById('input_jumlah_wna').value = '';
            document.getElementById('input_jumlah_wni').value = '';
            updateBuktiCountLabel();
        }

        // Reset selectedFilesList
        selectedFilesList = [];
        syncFileInputAndPreview();
        
        openModal('modalReport');
    }

    let selectedFilesList = [];

    function handleFilesAdded(files) {
        const existingVisibleCount = document.querySelectorAll('#buktiFilesList > div:not(.opacity-50)').length;
        const remainingSlots = 5 - (selectedFilesList.length + existingVisibleCount);
        
        if (remainingSlots <= 0) {
            alert('Maksimal total bukti pelaporan adalah 5 file. Anda sudah mencapai batas maksimal.');
            return;
        }

        let filesToAdd = Array.from(files);
        if (filesToAdd.length > remainingSlots) {
            alert(`Maksimal total bukti pelaporan adalah 5 file. Hanya ${remainingSlots} file pertama yang akan ditambahkan.`);
            filesToAdd = filesToAdd.slice(0, remainingSlots);
        }

        // Validate size (2MB max) and format (pdf, png, jpg, jpeg, img, webp)
        const allowedExtensions = ['pdf', 'png', 'jpg', 'jpeg', 'img', 'webp'];
        const validFiles = [];

        filesToAdd.forEach(file => {
            const ext = file.name.split('.').pop().toLowerCase();
            if (!allowedExtensions.includes(ext)) {
                alert(`File "${file.name}" memiliki format yang tidak didukung. Harap gunakan PDF atau gambar (PNG, JPG, JPEG, WEBP).`);
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                alert(`File "${file.name}" melebihi ukuran maksimal 2 MB.`);
                return;
            }
            validFiles.push(file);
        });

        selectedFilesList = [...selectedFilesList, ...validFiles];
        syncFileInputAndPreview();
    }

    function syncFileInputAndPreview() {
        const fileInput = document.getElementById('input_bukti_file');
        const container = document.getElementById('newFilesPreviewContainer');
        const list = document.getElementById('newFilesList');
        
        // Sync to input.files
        const dt = new DataTransfer();
        selectedFilesList.forEach(f => dt.items.add(f));
        fileInput.files = dt.files;

        // Render preview
        list.innerHTML = '';
        if (selectedFilesList.length > 0) {
            container.classList.remove('hidden');
            selectedFilesList.forEach((file, idx) => {
                const isPdf = file.name.toLowerCase().endsWith('.pdf') || file.type === 'application/pdf';
                
                const itemDiv = document.createElement('div');
                itemDiv.className = 'flex items-center justify-between bg-slate-50 hover:bg-slate-100 px-3.5 py-2.5 rounded-xl border border-slate-100 transition-all mb-1.5';
                
                const link = document.createElement('a');
                link.href = URL.createObjectURL(file);
                link.target = '_blank';
                link.className = 'text-blue-600 hover:text-blue-800 hover:underline font-bold text-xs flex items-center gap-1.5 transition-all';
                
                const docIcon = isPdf 
                    ? `<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>`
                    : `<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>`;
                
                link.innerHTML = docIcon + `<span>${file.name} (${(file.size / (1024 * 1024)).toFixed(2)} MB)</span>`;
                
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'text-rose-500 hover:text-rose-700 transition-all p-1 hover:bg-rose-50 rounded-lg';
                btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>`;
                
                btn.onclick = function() {
                    selectedFilesList.splice(idx, 1);
                    syncFileInputAndPreview();
                };
                
                itemDiv.appendChild(link);
                itemDiv.appendChild(btn);
                list.appendChild(itemDiv);
            });
        } else {
            container.classList.add('hidden');
        }
        
        updateBuktiCountLabel();
        
        const isEdit = document.getElementById('methodField').innerHTML.includes('PUT');
        const existingVisibleCount = document.querySelectorAll('#buktiFilesList > div:not(.opacity-50)').length;
        fileInput.required = !isEdit && selectedFilesList.length === 0 && existingVisibleCount === 0;
    }

    // Update bukti count label
    function updateBuktiCountLabel() {
        const newFilesCount = selectedFilesList.length;
        const existingVisible = document.querySelectorAll('#buktiFilesList > div:not(.opacity-50)');
        const total = newFilesCount + existingVisible.length;
        const label = document.getElementById('buktiCountLabel');
        const hint = document.getElementById('buktiEmptyHint');
        if (total > 0) {
            if (label) label.innerText = `${total} file siap diupload`;
            if (hint) hint.classList.add('hidden');
        } else {
            if (label) label.innerText = 'Belum ada bukti ditambahkan';
            if (hint) hint.classList.remove('hidden');
        }
    }

    // Handle drag-and-drop
    function handleDrop(event) {
        event.preventDefault();
        const dropZone = document.getElementById('dropZone');
        dropZone.classList.remove('border-[#4F6F52]', 'bg-[#4F6F52]/8');
        if (event.dataTransfer.files && event.dataTransfer.files.length > 0) {
            handleFilesAdded(event.dataTransfer.files);
        }
    }

    // Real-time Search and Sort handler
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchSchedule');
        const sortSelect = document.getElementById('sortSchedule');
        const cardsContainer = document.getElementById('scheduleGrid');
        const emptyState = document.getElementById('emptySearch');

        if (!searchInput || !sortSelect || !cardsContainer) return;

        function filterAndSort() {
            const query = searchInput.value.toLowerCase().trim();
            const sortBy = sortSelect.value;
            const cards = Array.from(cardsContainer.querySelectorAll('.schedule-card'));
            let visibleCount = 0;

            cards.forEach(card => {
                const subjek = card.getAttribute('data-subjek') || '';
                const products = card.getAttribute('data-products') || '';
                
                const matches = subjek.includes(query) || products.includes(query);
                if (matches) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (visibleCount === 0) {
                if (emptyState) emptyState.classList.remove('hidden');
            } else {
                if (emptyState) emptyState.classList.add('hidden');
            }

            // Sorting (only sort cards that are not the fallback emptySearch element)
            const cardElements = cards.filter(c => c !== emptyState);
            cardElements.sort((a, b) => {
                if (sortBy === 'num-asc') {
                    return parseInt(a.getAttribute('data-number')) - parseInt(b.getAttribute('data-number'));
                } else if (sortBy === 'num-desc') {
                    return parseInt(b.getAttribute('data-number')) - parseInt(a.getAttribute('data-number'));
                } else if (sortBy === 'prod-asc') {
                    const prodA = a.getAttribute('data-name-a-z') || '';
                    const prodB = b.getAttribute('data-name-a-z') || '';
                    return prodA.localeCompare(prodB);
                } else if (sortBy === 'prod-desc') {
                    const prodA = a.getAttribute('data-name-a-z') || '';
                    const prodB = b.getAttribute('data-name-a-z') || '';
                    return prodB.localeCompare(prodA);
                }
                return 0;
            });

            // Re-append sorted cards in container (keeping emptySearch at the bottom if needed)
            cardElements.forEach(card => cardsContainer.appendChild(card));
            if (emptyState) cardsContainer.appendChild(emptyState);
        }

        searchInput.addEventListener('input', filterAndSort);
        sortSelect.addEventListener('change', filterAndSort);

        // Listen for new file uploads and provide dynamic live check/preview
        const fileInput = document.getElementById('input_bukti_file');
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const newFiles = Array.from(e.target.files);
                if (newFiles.length === selectedFilesList.length && newFiles.every((f, i) => f === selectedFilesList[i])) {
                    return;
                }
                if (newFiles.length > 0) {
                    handleFilesAdded(newFiles);
                }
            });
        }
    });

    // ============ FULLCALENDAR INITIALIZATION ============
    (function() {
        var calendarEl = document.getElementById('pelaporanCalendar');
        if (!calendarEl) return;

        var calEventsData = @json($calendarEvents);

        // Populate year dropdown
        var calYearSelect = document.getElementById('calSelectYear');
        if (calYearSelect) {
            var currentYear = new Date().getFullYear();
            for (var y = currentYear - 3; y <= currentYear + 3; y++) {
                var opt = document.createElement('option');
                opt.value = y;
                opt.textContent = y;
                calYearSelect.appendChild(opt);
            }
        }

        var pelaporanCal = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'id',
            height: 'auto',
            headerToolbar: false,
            events: calEventsData,
            datesSet: function(info) {
                var date = pelaporanCal.getDate();
                var monthSel = document.getElementById('calSelectMonth');
                var yearSel = document.getElementById('calSelectYear');
                if (monthSel) monthSel.value = date.getMonth();
                if (yearSel) yearSel.value = date.getFullYear();
            },
            eventClick: function(info) {
                var cardIdx = info.event.extendedProps.cardIndex;
                var cards = document.querySelectorAll('#scheduleGrid .schedule-card');
                if (cards[cardIdx]) {
                    // Scroll carousel to card
                    var container = document.getElementById('scheduleGrid');
                    if (container) {
                        var cardLeft = cards[cardIdx].offsetLeft - container.offsetLeft;
                        container.scrollTo({ left: cardLeft - 20, behavior: 'smooth' });
                    }
                    // Highlight card
                    cards.forEach(function(c) { c.classList.remove('cal-highlight'); });
                    cards[cardIdx].classList.add('cal-highlight');
                    // Scroll page to cards section
                    cards[cardIdx].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    setTimeout(function() { cards[cardIdx].classList.remove('cal-highlight'); }, 3000);
                }
            }
        });

        pelaporanCal.render();

        // Custom navigation buttons
        var calPrev = document.getElementById('calPrevBtn');
        var calNext = document.getElementById('calNextBtn');
        var calToday = document.getElementById('calTodayBtn');
        if (calPrev) calPrev.addEventListener('click', function() { pelaporanCal.prev(); });
        if (calNext) calNext.addEventListener('click', function() { pelaporanCal.next(); });
        if (calToday) calToday.addEventListener('click', function() { pelaporanCal.today(); });

        // Month/Year dropdowns
        var calMonthSel = document.getElementById('calSelectMonth');
        var calYearSel = document.getElementById('calSelectYear');
        function updateCalDate() {
            var m = parseInt(calMonthSel.value);
            var yr = parseInt(calYearSel.value);
            pelaporanCal.gotoDate(new Date(yr, m, 1));
        }
        if (calMonthSel) calMonthSel.addEventListener('change', updateCalDate);
        if (calYearSel) calYearSel.addEventListener('change', updateCalDate);

        // Carousel scroll buttons
        var scrollContainer = document.getElementById('scheduleGrid');
        var scrollLeftBtn = document.getElementById('carouselPrev');
        var scrollRightBtn = document.getElementById('carouselNext');
        if (scrollContainer && scrollLeftBtn && scrollRightBtn) {
            scrollLeftBtn.addEventListener('click', function() {
                scrollContainer.scrollBy({ left: -360, behavior: 'smooth' });
            });
            scrollRightBtn.addEventListener('click', function() {
                scrollContainer.scrollBy({ left: 360, behavior: 'smooth' });
            });
        }
    })();
</script>
@endpush



