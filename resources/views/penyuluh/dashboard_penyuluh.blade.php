@extends('layouts.app')

@section('hide_topbar', true)

@section('content')

@php
    $user = auth()->user();
    $notifikasis = $user->notifikasis()->latest()->limit(10)->get();
    $unreadCount = $notifikasis->where('is_read', false)->count();
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-wrap items-center justify-between gap-3 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <div>
            <h2 class="text-2xl font-bold text-[#1A3636]">Dashboard Penyuluh</h2>
            <div class="flex items-center gap-2 mt-1">
                <p class="text-xs text-gray-500 font-medium">Selamat datang kembali, <span class="font-bold text-[#4F6F52]">{{ $user->nama }}</span></p>
                <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                <span class="text-[10px] text-[#4F6F52] bg-[#4F6F52]/5 px-2 py-0.5 rounded-md font-bold">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
            </div>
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
                            @php
                                $redirectUrl = null;
                                if (str_contains(strtolower($notif->pesan), 'verifikasi')) {
                                    $redirectUrl = route('penyuluh.verifikasi');
                                } elseif (str_contains(strtolower($notif->pesan), 'laporan')) {
                                    $redirectUrl = route('penyuluh.riwayat');
                                }
                            @endphp
                            <div class="flex gap-4 px-6 py-4 hover:bg-gray-50/70 transition-all duration-200 cursor-pointer notif-item {{ $notif->is_read ? 'opacity-60' : '' }}"
                                 data-id="{{ $notif->notifikasi_id }}"
                                 onclick="markAsRead('{{ $notif->notifikasi_id }}', this, '{{ $redirectUrl }}')">
                                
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
                                        {{ $notif->formatted_waktu }}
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

    <!-- CARD STATS -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <!-- TOTAL KELOMPOK -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:-translate-y-1 hover:shadow-md transition-all duration-300 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Kelompok</p>
                <h2 class="text-3xl font-black mt-2 text-[#1A3636] leading-none">
                    {{ $totalKelompok }}
                </h2>
                <p class="text-[10px] text-gray-400 mt-2 font-medium">Kelompok Binaan Aktif</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-[#1A3636] flex items-center justify-center border border-emerald-100/50">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
        </div>

        <!-- PENDING -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:-translate-y-1 hover:shadow-md transition-all duration-300 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Pending Verifikasi</p>
                <h2 class="text-3xl font-black mt-2 text-amber-600 leading-none">
                    {{ $pending }}
                </h2>
                <p class="text-[10px] text-amber-500 mt-2 font-medium">Butuh Tindakan Segera</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100/50">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <!-- DIVERIFIKASI -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:-translate-y-1 hover:shadow-md transition-all duration-300 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Diverifikasi</p>
                <h2 class="text-3xl font-black mt-2 text-emerald-600 leading-none">
                    {{ $verified }}
                </h2>
                <p class="text-[10px] text-emerald-500 mt-2 font-medium">Laporan Disetujui</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100/50">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <!-- DITOLAK -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:-translate-y-1 hover:shadow-md transition-all duration-300 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Ditolak</p>
                <h2 class="text-3xl font-black mt-2 text-rose-600 leading-none">
                    {{ $rejected }}
                </h2>
                <p class="text-[10px] text-rose-500 mt-2 font-medium">Perlu Perbaikan</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center border border-rose-100/50">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

    </div>

    <!-- DASHBOARD CONTENT -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- PRODUK KELOMPOK -->
        <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col justify-between">

            <div class="flex flex-wrap justify-between items-start gap-4 mb-4">
                <div>
                    <h2 class="text-lg font-bold text-[#1A3636]">
                        Produk Kelompok Binaan
                    </h2>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Komoditas & produk yang dikelola oleh {{ $totalKelompok }} kelompok binaan Anda.
                    </p>
                </div>
                <div class="text-xs font-bold text-gray-500 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">
                    Tahun 2026
                </div>
            </div>

            <!-- Legend & Subtitle Info (Matching Reference Screenshot) -->
            <div class="flex flex-wrap items-center gap-4 text-xs font-semibold text-gray-600 mb-6 bg-gray-50/70 p-3 rounded-xl border border-gray-100/80">
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 rounded bg-gradient-to-t from-[#1F3D2B] to-[#4F6F52] inline-block shadow-sm"></span>
                    <span class="text-gray-700 font-bold">Total Produksi Produk</span>
                </div>
                <span class="text-[11px] text-gray-400 font-normal italic ml-auto">(Klik batang grafik untuk melihat detail produksi)</span>
            </div>

            <!-- Custom Chart Representation with Y-Axis (Jumlah Produksi) -->
            @php
                $laporanPerProdukValid = collect($laporanPerProduk)->filter(fn($p) => (float)$p->total_produksi > 0);
                // Hitung skala maksimum Y-Axis dinamis berdasarkan nilai produksi tertinggi riil
                $maxValData = (float)$maxJumlah;
                if ($maxValData <= 0) {
                    $ceilMax = 40;
                } else {
                    // Cari pembulatan kelipatan terdekat (misal: 179 -> 200, 13 -> 20, 240 -> 250)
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
                <!-- Y-Axis Title & Labels (Flush tightly against left chart border) -->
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

                <!-- Chart Wrapper (Grid + Bars + X-Axis Labels Below) -->
                <div class="flex-1 flex flex-col min-w-0">
                    <!-- Main Chart Area (Bars sit directly on bottom border) -->
                    <div class="relative h-80 border-b-2 border-l-2 border-gray-400 overflow-hidden rounded-bl-sm">
                        <!-- Gridlines -->
                        <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                            <div class="border-t border-gray-200/80 w-full h-0"></div>
                            <div class="border-t border-gray-100 w-full h-0"></div>
                            <div class="border-t border-gray-100 w-full h-0"></div>
                            <div class="border-t border-gray-100 w-full h-0"></div>
                            <div class="border-t-2 border-gray-400 w-full h-0"></div>
                        </div>
                        
                        <!-- Bars Container (Aligned closely from Left) -->
                        <div class="relative z-10 h-full flex items-end justify-start gap-8 pl-2 pr-4">
                            @forelse($laporanPerProdukValid as $prodStat)
                                @php
                                    $prodVal = (float)$prodStat->total_produksi;
                                    $targetVal = (float)$prodStat->total_target;
                                    $hasTarget = ($prodStat->indikator_pelaporan === 'target') && $targetVal > 0;
                                    $persentase = $hasTarget ? round(($prodVal / $targetVal) * 100, 1) : 0;
                                    
                                    // Hitung persentase tinggi relatif terhadap batas skala maksimum $ceilMax (0 - 100%)
                                    $prodHeightPercent = min(($prodVal / ($ceilMax ?: 1)) * 100, 100);
                                    $targetHeightPercent = $hasTarget ? min(($targetVal / ($ceilMax ?: 1)) * 100, 100) : 0;
                                @endphp
                            <div class="flex items-end justify-center h-full cursor-pointer group shrink-0"
                                 onclick="showRincianProdukModal({{ json_encode($prodStat->nama_produk) }}, {{ json_encode($prodStat->satuan) }}, {{ json_encode(number_format($prodVal, 0, ',', '.')) }}, {{ json_encode($prodStat->rincian_kelompok ?? []) }}, {{ json_encode($hasTarget) }}, {{ json_encode($hasTarget ? number_format($targetVal, 0, ',', '.') : '0') }}, {{ json_encode($hasTarget ? $persentase : 0) }})">
                                <!-- Green Bar: Total Produksi (Rounded Top Corners & Soft Gradient) -->
                                <div style="height: {{ max($prodHeightPercent, 5) }}%" class="w-16 rounded-t-2xl bg-gradient-to-t from-[#1F3D2B] via-[#355438] to-[#4F6F52] hover:from-[#4F6F52] hover:to-[#688D65] transition-all cursor-pointer shadow-md flex flex-col items-center justify-center p-1.5 text-center group-hover:brightness-110">
                                    <span class="text-white text-[13px] font-black leading-none drop-shadow">{{ number_format($prodVal, 0, ',', '.') }}</span>
                                    <span class="text-white/80 text-[9px] font-bold uppercase mt-1">{{ $prodStat->satuan }}</span>
                                </div>
                            </div>
                            @empty
                            <div class="flex flex-col items-center justify-center text-gray-400 text-xs py-24 w-full gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.75 7.5h16.5M6.75 7.5V4.875c0-.621.504-1.125 1.125-1.125h8.25c.621 0 1.125.504 1.125 1.125V7.5" />
                                </svg>
                                <span>Belum ada data produk/komoditas kelompok binaan</span>
                            </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- X-Axis Labels (Aligned closely from Left matching bars) -->
                    <div class="flex items-center justify-start gap-8 pl-2 pr-4 pt-3 pb-1">
                        @foreach($laporanPerProdukValid as $prodStat)
                        @php
                            $hasTargetLabel = ($prodStat->indikator_pelaporan === 'target') && ((float)$prodStat->total_target > 0);
                            $targetValLabel = (float)$prodStat->total_target;
                            $prodValLabel = (float)$prodStat->total_produksi;
                            $persentaseLabel = $hasTargetLabel ? round(($prodValLabel / $targetValLabel) * 100, 1) : 0;
                        @endphp
                        <div class="w-16 shrink-0 text-center cursor-pointer group"
                             onclick="showRincianProdukModal({{ json_encode($prodStat->nama_produk) }}, {{ json_encode($prodStat->satuan) }}, {{ json_encode(number_format($prodValLabel, 0, ',', '.')) }}, {{ json_encode($prodStat->rincian_kelompok ?? []) }}, {{ json_encode($hasTargetLabel) }}, {{ json_encode($hasTargetLabel ? number_format($targetValLabel, 0, ',', '.') : '0') }}, {{ json_encode($hasTargetLabel ? $persentaseLabel : 0) }})">
                            <span class="block text-xs font-black text-gray-800 tracking-tight leading-tight group-hover:text-[#4F6F52]" title="{{ $prodStat->nama_produk }}">
                                {{ $prodStat->nama_produk }}
                            </span>
                            <span class="block text-[9px] font-bold text-gray-400 uppercase mt-0.5">
                                ({{ $prodStat->satuan }})
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>

        <!-- SIDE PANEL: RINCIAN PRODUKSI KELOMPOK (Samping Grafik) -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4 border-b border-gray-100 pb-3">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-[#4F6F52]">Detail Produksi</span>
                        <h2 id="sideRincianTitle" class="text-base font-bold text-[#1A3636] mt-0.5">
                            Rincian Produksi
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
                        <p class="text-xs font-bold text-gray-700">Pilih Produk pada Grafik</p>
                        <p class="text-[11px] text-gray-400 mt-1 max-w-[200px] leading-relaxed">
                            Klik salah satu batang diagram produk di samping untuk melihat rincian produksi per kelompok binaan.
                        </p>
                    </div>
                </div>

                <!-- Content Body (Hidden by default until clicked) -->
                <div id="sideRincianContent" class="hidden space-y-4">
                    <!-- Total Card -->
                    <div class="bg-emerald-50/80 border border-emerald-200/70 rounded-2xl p-3.5 flex items-center justify-between">
                        <div>
                            <p class="text-[9px] font-extrabold text-emerald-800 uppercase tracking-wider">Total Akumulasi</p>
                            <h4 id="sideRincianTotalText" class="text-xl font-black text-[#1A3636] mt-0.5">0</h4>
                        </div>
                        <div class="w-8 h-8 rounded-xl bg-[#4F6F52] text-white flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 1312-9 9 9 0 0118 0z" /></svg>
                        </div>
                    </div>

                    <!-- Target Info (shown only if product has target) -->
                    <div id="sideRincianTargetInfo" class="hidden bg-amber-50/80 border border-amber-200/70 rounded-2xl p-3.5">
                        <p class="text-[9px] font-extrabold text-amber-800 uppercase tracking-wider">Target & Capaian</p>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-sm font-bold text-gray-700">Target: <span id="sideRincianTargetVal" class="text-[#1A3636] font-black">-</span></span>
                            <span id="sideRincianPersentase" class="text-sm font-black text-[#4F6F52] bg-emerald-50 px-2 py-0.5 rounded-lg border border-emerald-200/50">0%</span>
                        </div>
                    </div>

                    <!-- List Kelompok Table -->
                    <div class="border border-gray-150 rounded-2xl overflow-hidden max-h-80 overflow-y-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-gray-50 border-b border-gray-200 text-[9px] font-black uppercase text-gray-500 tracking-wider">
                                <tr>
                                    <th class="py-2.5 px-3">Kelompok Binaan</th>
                                    <th class="py-2.5 px-3 text-right">Produksi</th>
                                </tr>
                            </thead>
                            <tbody id="sideRincianBody" class="divide-y divide-gray-100">
                                <!-- Dynamic JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/30 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-lg font-bold text-[#1A3636]">
                        Monitoring Pelaporan
                    </h2>
                    <span class="text-[10px] font-bold text-[#1A3636] bg-[#1A3636]/5 px-2.5 py-1 rounded-full">
                        {{ $pelaporan->count() }} Laporan
                    </span>
                </div>
                <p class="text-xs text-gray-400 mt-0.5 font-medium">
                    Daftar laporan kelompok binaan yang masuk ke sistem.
                </p>
            </div>
            
            <div class="relative w-full md:w-72">
                <input
                    type="text"
                    id="searchTableInput"
                    placeholder="Cari kelompok atau produk..."
                    class="w-full pl-9 pr-4 py-2 text-xs font-medium bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-emerald-500/5 focus:border-[#4F6F52] outline-none transition-all">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        <div class="p-6 overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse border border-gray-200/80 rounded-2xl overflow-hidden shadow-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-700 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                            <div class="flex items-center gap-1.5 justify-start">
                                <span>Kelompok</span>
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
                                <span>Bulan</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                                </svg>
                            </div>
                        </th>
                        <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                            <div class="flex items-center gap-1.5 justify-start">
                                <span>Status</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                                </svg>
                            </div>
                        </th>
                        <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pelaporan as $item)
                    <tr class="hover:bg-gray-50/80 transition-all duration-300 group table-row-item">
                        <td class="py-3 px-4 border border-gray-200/60">
                            <span class="font-bold text-gray-700 group-hover:text-[#4F6F52] transition-colors">{{ $item->kelompokUsaha->nama_usaha ?? $item->kelompokUsaha->nama_kelompok ?? '-' }}</span>
                        </td>
                        <td class="py-3 px-4 border border-gray-200/60">
                            <span class="px-2.5 py-1 bg-green-50 text-green-600 border border-green-100 text-[9px] font-bold rounded-lg uppercase tracking-widest">{{ $item->kelompokUsaha->subProduk->nama_sub_produk ?? '-' }}</span>
                        </td>
                        <td class="py-3 px-4 border border-gray-200/60">
                            <span class="text-xs text-gray-500 font-semibold">
                                {{ $item->jadwal ? \Carbon\Carbon::parse($item->jadwal->tanggal_mulai)->translatedFormat('F Y') : '-' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 border border-gray-200/60">
                            @if($item->status_verifikasi_penyuluh == 'pending')
                                <span class="px-2 py-0.5 text-[8px] font-black uppercase tracking-wider rounded-full bg-amber-50 text-amber-700 border border-amber-100 animate-pulse">
                                    Pending
                                </span>
                            @elseif($item->status_verifikasi_penyuluh == 'diverifikasi')
                                <span class="px-2 py-0.5 text-[8px] font-black uppercase tracking-wider rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    Diverifikasi
                                </span>
                            @else
                                <span class="px-2 py-0.5 text-[8px] font-black uppercase tracking-wider rounded-full bg-rose-50 text-rose-700 border border-rose-100">
                                    Ditolak
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 border border-gray-200/60 text-center">
                            @if($item->status_verifikasi_penyuluh == 'pending')
                                <a href="{{ route('penyuluh.verifikasi') }}"
                                   class="inline-block px-3.5 py-1.5 bg-[#4F6F52] hover:bg-[#1A3636] text-white text-[10px] font-black uppercase tracking-widest rounded-lg transition-all shadow-sm">
                                    Verifikasi
                                </a>
                            @else
                                <a href="{{ route('penyuluh.riwayat') }}"
                                   class="inline-block px-3.5 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200 text-[10px] font-black uppercase tracking-widest rounded-lg transition-all">
                                    Detail
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-gray-400 border border-gray-200/60 font-semibold text-sm">
                            <div class="flex flex-col items-center gap-2">
                                <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>Belum ada data pelaporan</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    document.getElementById('searchTableInput')?.addEventListener('keyup', function(e) {
        const query = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('.table-row-item');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
function markAsRead(notifId, el, redirectUrl) {
    if (el.dataset.read === 'true') {
        if (redirectUrl) window.location.href = redirectUrl;
        return;
    }
    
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

            if (redirectUrl) window.location.href = redirectUrl;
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

// Function to populate Side Panel Rincian Produksi per Kelompok on bar click
function showRincianProdukModal(namaProduk, satuan, totalProduksi, listKelompok, hasTarget, targetVal, persentase) {
    const emptyState = document.getElementById('sideRincianEmpty');
    const contentState = document.getElementById('sideRincianContent');
    const titleEl = document.getElementById('sideRincianTitle');
    const badgeEl = document.getElementById('sideRincianTotalBadge');
    const totalTextEl = document.getElementById('sideRincianTotalText');
    const body = document.getElementById('sideRincianBody');
    const targetInfoEl = document.getElementById('sideRincianTargetInfo');
    const targetValEl = document.getElementById('sideRincianTargetVal');
    const persentaseEl = document.getElementById('sideRincianPersentase');

    // Update Header & Badge
    titleEl.textContent = 'Rincian: ' + namaProduk;
    badgeEl.textContent = satuan;
    totalTextEl.textContent = totalProduksi + ' ' + satuan;

    // Show/hide target info
    if (hasTarget && targetInfoEl) {
        targetInfoEl.classList.remove('hidden');
        if (targetValEl) targetValEl.textContent = targetVal + ' ' + satuan;
        if (persentaseEl) persentaseEl.textContent = persentase + '%';
    } else if (targetInfoEl) {
        targetInfoEl.classList.add('hidden');
    }

    // Build Table Body
    body.innerHTML = '';
    if (!listKelompok || listKelompok.length === 0) {
        body.innerHTML = `
            <tr class="text-center text-gray-400 text-xs py-4">
                <td colspan="2" class="py-4 font-semibold">Belum ada data produksi kelompok.</td>
            </tr>
        `;
    } else {
        listKelompok.forEach((item) => {
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-gray-50/80 transition-all border-b border-gray-100/80';
            tr.innerHTML = `
                <td class="py-2.5 px-3 text-xs font-bold text-gray-700">
                    ${item.nama_usaha || '-'}
                </td>
                <td class="py-2.5 px-3 text-xs font-extrabold text-[#4F6F52] text-right">
                    ${Number(item.total_produksi_kelompok || 0).toLocaleString('id-ID')} ${satuan}
                </td>
            `;
            body.appendChild(tr);
        });
    }

    // Hide empty state & show side content
    if (emptyState) emptyState.classList.add('hidden');
    if (contentState) contentState.classList.remove('hidden');
}
</script>
@endpush
