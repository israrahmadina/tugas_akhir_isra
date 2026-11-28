@extends('layouts.app')

@section('title', 'Riwayat Pelaporan')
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
        <h1 class="text-2xl font-bold text-[#1A3636]">Riwayat Pelaporan</h1>
        <p class="text-xs text-gray-500 mt-1 font-medium">Lihat dan lacak status setiap laporan yang telah Anda kirimkan.</p>
    </div>

    {{-- RIGHT: NOTIFICATIONS & PROFILE --}}
    <div class="flex items-center gap-6">
        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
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
            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 translate-y-[-8px]" x-transition:enter-end="opacity-100 scale-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-[-8px]" x-cloak class="absolute right-0 top-[calc(100%+12px)] w-80 bg-white rounded-[2rem] shadow-2xl shadow-black/10 border border-gray-100 overflow-hidden z-50">
                <div class="flex items-center justify-between px-6 py-5 border-b border-gray-50">
                    <div>
                        <h3 class="text-sm font-black text-[#1A3636] uppercase tracking-wider">Notifikasi</h3>
                        <p class="text-[10px] text-gray-400 font-bold mt-0.5">@if($unreadCount > 0){{ $unreadCount }} belum dibaca@else Semua sudah dibaca @endif</p>
                    </div>
                    @if($unreadCount > 0)<form action="{{ route('notifikasi.read-all') }}" method="POST">@csrf<button type="submit" class="text-[10px] font-black text-[#4F6F52] hover:text-[#1A3636] uppercase tracking-widest transition-colors">Tandai Semua Dibaca</button></form>@endif
                </div>
                <div class="max-h-72 overflow-y-auto divide-y divide-gray-50">
                    @forelse($notifikasis as $notif)
                        <div class="flex gap-3 px-5 py-3 hover:bg-gray-50/70 cursor-pointer notif-item {{ $notif->is_read ? 'opacity-60' : '' }}" onclick="markAsReadR('{{ $notif->notifikasi_id }}', this)">
                            <div class="w-7 h-7 rounded-xl {{ $notif->is_read ? 'bg-gray-100' : 'bg-[#4F6F52]/10' }} flex items-center justify-center shrink-0 mt-0.5">
                                @if($notif->is_read)<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m22 10-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 10"/><path d="M22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6Z"/></svg>@else<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-[#4F6F52]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>@endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-{{ $notif->is_read ? 'medium' : 'bold' }} text-gray-700 leading-relaxed">{{ $notif->pesan }}</p>
                                <p class="text-[10px] text-gray-400 mt-0.5">{{ $notif->created_at ? $notif->created_at->diffForHumans() : '-' }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center"><p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Tidak ada notifikasi</p></div>
                    @endforelse
                </div>
            </div>
        </div>
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 pl-6 border-l border-gray-100 group hover:opacity-80 transition-opacity">
            <div class="text-right">
                <p class="text-sm font-bold text-gray-800 group-hover:text-[#4F6F52] transition-colors">{{ $user->nama }}</p>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Kelompok Binaan</p>
            </div>
            @if($user->foto_profile)
                <img src="{{ asset('storage/' . $user->foto_profile) }}" class="w-10 h-10 rounded-full object-cover border-2 border-[#4F6F52]/30 shadow-sm">
            @else
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#4F6F52] to-[#1A3636] text-white flex items-center justify-center font-bold text-sm shadow-sm">{{ strtoupper(substr($user->nama, 0, 1)) }}</div>
            @endif
        </a>
    </div>
</div>

<!-- History Table Section -->
<div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-8 border-b border-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-gray-50/20">
        <div class="flex items-center gap-3">
            <div class="w-1 h-5 bg-[#4F6F52] rounded-full"></div>
            <h4 class="text-sm font-black text-[#1A3636] uppercase tracking-widest">Daftar Riwayat Laporan</h4>
        </div>
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
            <!-- Search -->
            <div class="relative w-full sm:w-64">
                <input type="text" id="searchRiwayat" placeholder="Cari produk/periode..." 
                    class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-2xl text-xs font-semibold text-gray-700 focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all placeholder-gray-400 shadow-sm" />
                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
            <!-- Sort -->
            <div class="relative w-full sm:w-48">
                <select id="sortRiwayat" 
                    class="w-full pl-9 pr-8 py-2 bg-white border border-gray-200 rounded-2xl text-xs font-semibold text-gray-700 focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all appearance-none cursor-pointer shadow-sm">
                    <option value="latest">Terbaru</option>
                    <option value="oldest">Terlama</option>
                    <option value="status_diverifikasi">Diverifikasi</option>
                    <option value="status_divalidasi">Divalidasi</option>
                </select>
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12" />
                    </svg>
                </div>
                <div class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>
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
                            <span>Nama Usaha</span>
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
                            <span>Periode</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Tanggal Kirim</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Status Verifikasi</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="riwayatTableBody" class="divide-y divide-gray-100">
                @forelse($pelaporans as $index => $p)
                <tr class="hover:bg-gray-50/80 transition-all duration-300 group riwayat-row" 
                    data-produk="{{ strtolower($p->subProduk && $p->subProduk->nama_sub_produk ? $p->subProduk->nama_sub_produk : ($p->subProduk->produk->nama_produk ?? ($p->kelompokUsaha->nama_produk_utama ?? ''))) }}"
                    data-periode="{{ \Carbon\Carbon::parse($p->jadwal->tanggal_mulai)->translatedFormat('F Y') }}"
                    data-date="{{ $p->created_at ? $p->created_at->toISOString() : '' }}"
                    data-status-penyuluh="{{ $p->status_verifikasi_penyuluh }}"
                    data-status-seksi="{{ $p->status_validasi_seksi }}">
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-400 font-medium">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="font-black text-gray-700 group-hover:text-[#4F6F52] transition-colors">{{ $p->kelompokUsaha->nama_usaha ?? '-' }}</span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-[#4F6F52]/5 text-[#4F6F52] text-[9px] font-black rounded-full border border-[#4F6F52]/10 uppercase tracking-widest">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-[#4F6F52]/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ $p->subProduk && $p->subProduk->nama_sub_produk ? $p->subProduk->nama_sub_produk : ($p->subProduk->produk->nama_produk ?? ($p->kelompokUsaha->nama_produk_utama ?? '-')) }}
                        </span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="text-xs font-bold text-gray-500 uppercase">
                            {{ \Carbon\Carbon::parse($p->jadwal->tanggal_mulai)->translatedFormat('F Y') }}
                        </span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="text-xs text-gray-500 font-semibold block">
                            {{ $p->created_at ? $p->created_at->translatedFormat('d M Y, H:i') : '-' }} WIB
                        </span>
                        @if($p->is_terlambat)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 mt-1 rounded-lg text-[9px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200/50">
                                <svg class="w-2.5 h-2.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                {{ $p->keterangan_keterlambatan }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 mt-1 rounded-lg text-[9px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/50">
                                <svg class="w-2.5 h-2.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                Tepat Waktu
                            </span>
                        @endif
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex flex-col gap-1 items-start justify-center">
                            @php
                                $rPenyuluh = $p->riwayatVerifikasis->first(function($r) {
                                    return !is_null($r->status_verifikasi_penyuluh);
                                });
                                $rSeksi = $p->riwayatVerifikasis->first(function($r) {
                                    return !is_null($r->status_validasi_seksi);
                                });
                            @endphp
                            <div class="flex flex-col mb-1">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[8px] font-black uppercase tracking-wider border {{ $p->status_verifikasi_penyuluh === 'diverifikasi' ? 'bg-emerald-50 text-emerald-700 border-emerald-200/50' : ($p->status_verifikasi_penyuluh === 'ditolak' ? 'bg-rose-50 text-rose-700 border-rose-200/50' : 'bg-amber-50 text-amber-700 border-amber-200/50') }}">
                                    <span class="w-1 h-1 rounded-full {{ $p->status_verifikasi_penyuluh === 'diverifikasi' ? 'bg-emerald-500' : ($p->status_verifikasi_penyuluh === 'ditolak' ? 'bg-rose-500' : 'bg-amber-500') }}"></span>
                                    Penyuluh: {{ $p->status_verifikasi_penyuluh }}
                                </span>
                                @if($p->status_verifikasi_penyuluh !== 'pending' && $rPenyuluh && $rPenyuluh->tanggal_verifikasi)
                                    <span class="text-[9px] text-gray-400 font-semibold mt-0.5 ml-1">
                                        {{ \Carbon\Carbon::parse($rPenyuluh->tanggal_verifikasi)->translatedFormat('d M Y, H:i') }} WIB
                                    </span>
                                @endif
                            </div>
                            <div class="flex flex-col">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[8px] font-black uppercase tracking-wider border {{ $p->status_validasi_seksi === 'divalidasi' ? 'bg-emerald-50 text-emerald-700 border-emerald-200/50' : ($p->status_validasi_seksi === 'ditolak' ? 'bg-rose-50 text-rose-700 border-rose-200/50' : 'bg-amber-50 text-amber-700 border-amber-200/50') }}">
                                    <span class="w-1 h-1 rounded-full {{ $p->status_validasi_seksi === 'divalidasi' ? 'bg-emerald-500' : ($p->status_validasi_seksi === 'ditolak' ? 'bg-rose-500' : 'bg-amber-500') }}"></span>
                                    Seksi: {{ $p->status_validasi_seksi }}
                                </span>
                                @if($p->status_validasi_seksi !== 'pending' && $rSeksi && $rSeksi->tanggal_validasi)
                                    <span class="text-[9px] text-gray-400 font-semibold mt-0.5 ml-1">
                                        {{ \Carbon\Carbon::parse($rSeksi->tanggal_validasi)->translatedFormat('d M Y, H:i') }} WIB
                                    </span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-right">
                        <button onclick="openDetailModal(this)" data-laporan="{{ json_encode($p) }}" 
                            class="w-9 h-9 flex items-center justify-center bg-gray-100 text-gray-500 hover:bg-gray-600 hover:text-white rounded-xl transition-all duration-300 shadow-sm ml-auto" title="Detail Laporan">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-24 text-center text-gray-400 border border-gray-200/60">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                            </div>
                            <span class="text-sm font-bold uppercase tracking-widest">Belum ada riwayat laporan</span>
                        </div>
                    </td>
                </tr>
                @endforelse
                <tr id="emptySearch" class="hidden">
                    <td colspan="7" class="py-24 text-center text-gray-400 border border-gray-200/60">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                            </div>
                            <span class="text-sm font-bold uppercase tracking-widest">Laporan tidak ditemukan</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Container Overlay -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden transition-opacity duration-300 bg-black/40 backdrop-blur-[2px]"></div>

<!-- Modal Detail Laporan -->
<div id="modalDetail" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-3xl rounded-[2.5rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        {{-- Header --}}
        <div class="relative bg-[#1A3636] px-8 pt-7 pb-6">
            <div class="absolute top-0 right-0 w-36 h-36 bg-white/5 rounded-full -mr-10 -mt-10 pointer-events-none"></div>
            <span class="text-[10px] font-black uppercase tracking-[0.18em] text-[#97c27b] block mb-1">Riwayat Pelaporan</span>
            <h3 class="text-lg font-extrabold text-white tracking-tight">Detail Laporan</h3>
            <p id="detailSubtitle" class="text-xs text-white/50 mt-0.5 font-medium"></p>
            <button onclick="closeModal('modalDetail')" class="absolute top-5 right-5 w-8 h-8 flex items-center justify-center rounded-full bg-white/15 hover:bg-white/25 transition-all text-white/80 hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-8 space-y-8 max-h-[75vh] overflow-y-auto custom-scrollbar">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Left: Laporan Details -->
                <div class="space-y-6">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-6 bg-[#4F6F52] rounded-full"></div>
                        <h4 class="text-xs font-black text-[#1A3636] uppercase tracking-wider">Informasi Laporan</h4>
                    </div>

                    <div class="space-y-4 bg-gray-50/50 border border-gray-100 rounded-3xl p-6">
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Produk / Sub Produk</span>
                            <span id="detailProdukName" class="text-sm font-bold text-gray-800"></span>
                        </div>
                        <div>
                            <span id="labelJumlahProduksi" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Jumlah Produksi</span>
                            <span id="detailJumlahProduksi" class="text-lg font-black text-gray-800"></span>
                            <div id="detailTargetContainer" class="mt-1 text-xs text-gray-500 font-medium hidden">
                                Target Tahunan: <span id="detailTargetVal" class="font-bold text-gray-700"></span> - Capaian: <span id="detailPersentaseVal" class="font-extrabold text-[#4F6F52]"></span>
                            </div>
                        </div>
                        <div id="detailStupContainer">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Jumlah Stup (Kotak Lebah)</span>
                            <span id="detailJumlahStup" class="text-lg font-black text-gray-800"></span>
                        </div>
                        <div id="detailWnaContainer">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Pengunjung WNA</span>
                            <span id="detailJumlahWna" class="text-lg font-black text-gray-800"></span>
                        </div>
                        <div id="detailWniContainer">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Pengunjung WNI</span>
                            <span id="detailJumlahWni" class="text-lg font-black text-gray-800"></span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Tanggal Kirim Laporan</span>
                            <span id="detailTanggalKirim" class="text-sm font-bold text-gray-700"></span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Keterangan Bukti</span>
                            <span id="detailKeteranganBukti" class="text-sm text-gray-600 font-medium"></span>
                        </div>
                    </div>

                    <!-- Bukti Pelaporan -->
                    <div id="detailFotoContainer" class="space-y-3">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Bukti Pelaporan</span>
                        <div id="detailBuktisList" class="grid grid-cols-1 gap-4">
                            <!-- Dynamically generated in JS -->
                        </div>
                    </div>
                </div>

                <!-- Right: Stepper Timeline of Verification -->
                <div class="space-y-6">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-6 bg-[#4F6F52] rounded-full"></div>
                        <h4 class="text-xs font-black text-[#1A3636] uppercase tracking-wider">Status Verifikasi & Validasi</h4>
                    </div>

                    <div class="relative border-l-2 border-gray-100 pl-6 ml-3 space-y-8">
                        


                        <!-- STEP 2: VERIFIKASI PENYULUH -->
                        <div class="relative">
                            <!-- Dot Indicator -->
                            <div id="stepPenyuluhDot" class="absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-4 border-white shadow-sm"></div>
                            
                            <div>
                                <div class="flex justify-between items-start">
                                    <h5 class="text-xs font-black text-gray-800 uppercase tracking-wider">Verifikasi Penyuluh</h5>
                                    <span id="stepPenyuluhStatus" class="px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider"></span>
                                </div>
                                <p id="stepPenyuluhTanggal" class="text-[10px] text-gray-400 font-semibold mt-0.5"></p>
                                <div id="stepPenyuluhCatatanContainer" class="mt-2 p-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-medium text-gray-500">
                                    Catatan: <span id="stepPenyuluhCatatan" class="text-gray-700"></span>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 3: VALIDASI SEKSI -->
                        <div class="relative">
                            <!-- Dot Indicator -->
                            <div id="stepSeksiDot" class="absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-4 border-white shadow-sm"></div>
                            
                            <div>
                                <div class="flex justify-between items-start">
                                    <h5 class="text-xs font-black text-gray-800 uppercase tracking-wider">Validasi Seksi (KPHL)</h5>
                                    <span id="stepSeksiStatus" class="px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider"></span>
                                </div>
                                <p id="stepSeksiTanggal" class="text-[10px] text-gray-400 font-semibold mt-0.5"></p>
                                <div id="stepSeksiCatatanContainer" class="mt-2 p-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-medium text-gray-500">
                                    Catatan: <span id="stepSeksiCatatan" class="text-gray-700"></span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Close Button -->
            <div class="pt-6 flex justify-end">
                <button type="button" onclick="closeModal('modalDetail')" class="px-8 py-3 bg-[#1A3636] hover:bg-[#4F6F52] text-white font-bold text-sm rounded-xl transition-all shadow-lg shadow-[#1A3636]/20">Tutup</button>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 10px; }
</style>

@endsection

@push('scripts')
<script>
    function openModal(id) {
        const overlay = document.getElementById('modalOverlay');
        const modal = document.getElementById(id);
        const content = modal.querySelector('.modal-content');
        overlay.classList.remove('hidden');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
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
            modal.classList.remove('flex');
        }, 300);
    }

    function openDetailModal(btn) {
        try {
            const laporanRaw = btn.getAttribute('data-laporan');
            if (!laporanRaw) return;
            const laporan = JSON.parse(laporanRaw);
            let periodeLabel = '';
            if (laporan.jadwal && laporan.jadwal.tanggal_mulai) {
                const parts = laporan.jadwal.tanggal_mulai.split('-');
                if (parts.length >= 2) {
                    const year = parts[0];
                    const monthIndex = parseInt(parts[1], 10) - 1;
                    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    const bulan = months[monthIndex] || '';
                    periodeLabel = `${bulan} ${year}`;
                }
            }
            const namaUsaha = laporan.kelompok_usaha?.nama_usaha || laporan.kelompok_binaan?.nama_usaha || laporan.kelompok_binaan?.nama_kelompok || '';
            document.getElementById('detailSubtitle').innerText = `${namaUsaha}${periodeLabel ? ' - Periode ' + periodeLabel : ''}`;
            
            const subProduk = laporan.sub_produk || null;
            const prod = subProduk ? subProduk.produk : null;
            const fallbackProdName = laporan.kelompok_usaha?.nama_produk_utama || '-';
            const subName = subProduk && subProduk.nama_sub_produk ? `${prod ? prod.nama_produk : ''} - ${subProduk.nama_sub_produk}` : (prod ? prod.nama_produk : fallbackProdName);
            document.getElementById('detailProdukName').innerText = subName;
            
            const labelEl = document.getElementById('labelJumlahProduksi');
            const isVisitor = prod && (prod.menggunakan_pengunjung == 1 || prod.menggunakan_pengunjung === true);
            if (labelEl) {
                labelEl.innerText = isVisitor ? 'Total Pengunjung' : 'Jumlah Produksi';
            }
            
            const satuan = subProduk ? subProduk.satuan : 'Unit';
            document.getElementById('detailJumlahProduksi').innerText = `${laporan.jumlah_produksi || 0} ${satuan}`;

            const target = parseFloat(laporan.target_laporan) || 0;
            const targetContainer = document.getElementById('detailTargetContainer');
            if (target > 0) {
                targetContainer.classList.remove('hidden');
                const persentase = (((laporan.jumlah_produksi || 0) / target) * 100).toFixed(2);
                document.getElementById('detailTargetVal').innerText = `${target.toLocaleString('id-ID')} ${satuan}`;
                document.getElementById('detailPersentaseVal').innerText = `${persentase}%`;
            } else {
                targetContainer.classList.add('hidden');
            }
            
            if (laporan.jumlah_stup !== null && laporan.jumlah_stup !== undefined) {
                document.getElementById('detailStupContainer').classList.remove('hidden');
                document.getElementById('detailJumlahStup').innerText = `${laporan.jumlah_stup} Kotak`;
            } else {
                document.getElementById('detailStupContainer').classList.add('hidden');
            }

            if (laporan.jumlah_wna !== null && laporan.jumlah_wna !== undefined) {
                document.getElementById('detailWnaContainer').classList.remove('hidden');
                document.getElementById('detailJumlahWna').innerText = `${laporan.jumlah_wna} Orang`;
            } else {
                document.getElementById('detailWnaContainer').classList.add('hidden');
            }

            if (laporan.jumlah_wni !== null && laporan.jumlah_wni !== undefined) {
                document.getElementById('detailWniContainer').classList.remove('hidden');
                document.getElementById('detailJumlahWni').innerText = `${laporan.jumlah_wni} Orang`;
            } else {
                document.getElementById('detailWniContainer').classList.add('hidden');
            }

            // Format Tanggal Kirim
            if (laporan.created_at) {
                const date = new Date(laporan.created_at);
                document.getElementById('detailTanggalKirim').innerText = date.toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'short' }) + ' WIB';
            } else {
                document.getElementById('detailTanggalKirim').innerText = '-';
            }

            // Handle Buktis
            const buktisList = document.getElementById('detailBuktisList');
            buktisList.innerHTML = '';
            if (laporan.buktis && laporan.buktis.length > 0) {
                document.getElementById('detailFotoContainer').classList.remove('hidden');
                laporan.buktis.forEach(bukti => {
                    const filePath = bukti.file_path || '';
                    const isPdf = filePath.toLowerCase().endsWith('.pdf');
                    const div = document.createElement('div');
                    div.className = 'relative rounded-2xl overflow-hidden border border-gray-200/60 bg-gray-100 p-2';
                    
                    if (isPdf) {
                        div.innerHTML = `
                            <a href="/storage/${filePath}" target="_blank" class="text-blue-500 hover:text-blue-700 underline font-bold text-xs flex items-center gap-2 p-2">
                                <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6l-4-4H9z"/></svg>
                                Lihat Dokumen PDF
                            </a>
                        `;
                    } else {
                        div.innerHTML = `
                            <div class="relative group rounded-xl overflow-hidden">
                                <img src="/storage/${filePath}" class="w-full h-32 object-cover">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <a href="/storage/${filePath}" target="_blank" class="px-3 py-1.5 bg-white text-[#1A3636] text-[9px] font-black uppercase tracking-widest rounded-lg shadow-lg hover:scale-105 transition-all">
                                        Ukuran Penuh
                                    </a>
                                </div>
                            </div>
                        `;
                    }
                    buktisList.appendChild(div);
                });
                document.getElementById('detailKeteranganBukti').innerText = laporan.buktis[0].keterangan || 'Tidak ada keterangan';
            } else {
                document.getElementById('detailFotoContainer').classList.add('hidden');
                document.getElementById('detailKeteranganBukti').innerText = 'Tidak ada bukti';
            }

            // --- STAGES STEPS LOGIC ---
            const rws = laporan.riwayat_verifikasis || [];

            // Helper: Find riwayat row by stage
            const rPenyuluh = rws.find(r => r.status_verifikasi_penyuluh !== null && r.status_verifikasi_penyuluh !== undefined);
            const rSeksi = rws.find(r => r.status_validasi_seksi !== null && r.status_validasi_seksi !== undefined);

            // 2. Penyuluh stage
            renderStep(
                'Penyuluh',
                laporan.status_verifikasi_penyuluh,
                rPenyuluh,
                'status_verifikasi_penyuluh',
                'catatan_verifikasi_penyuluh'
            );

            // 3. Seksi stage
            renderStep(
                'Seksi',
                laporan.status_validasi_seksi,
                rSeksi,
                'status_validasi_seksi',
                'catatan_validasi_seksi'
            );

            openModal('modalDetail');
        } catch (e) {
            console.error("Error opening detail modal:", e);
        }
    }

    function renderStep(stageName, statusField, riwayatRow, statusKey, catatanKey) {
        const statusTextEl = document.getElementById(`step${stageName}Status`);
        const tanggalEl = document.getElementById(`step${stageName}Tanggal`);
        const dotEl = document.getElementById(`step${stageName}Dot`);
        const notesContainer = document.getElementById(`step${stageName}CatatanContainer`);
        const notesText = document.getElementById(`step${stageName}Catatan`);

        if (!statusTextEl || !tanggalEl || !dotEl) return;

        let statusText = statusField ? statusField.toUpperCase() : 'PENDING';
        statusTextEl.innerText = statusText;

        // Reset classes
        statusTextEl.className = 'px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider';
        dotEl.className = 'absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-4 border-white shadow-sm';

        // Color styling based on status
        if (statusText === 'PENDING') {
            statusTextEl.classList.add('bg-amber-50', 'text-amber-700', 'border', 'border-amber-100');
            dotEl.classList.add('bg-amber-400');
        } else if (statusText === 'DIVERIFIKASI' || statusText === 'DIVALIDASI') {
            statusTextEl.classList.add('bg-emerald-50', 'text-emerald-700', 'border', 'border-emerald-100');
            dotEl.classList.add('bg-emerald-500');
        } else {
            statusTextEl.classList.add('bg-rose-50', 'text-rose-700', 'border', 'border-rose-100');
            dotEl.classList.add('bg-rose-500');
        }

        // Tanggal
        let dateVal = null;
        if (riwayatRow) {
            if (stageName === 'Penyuluh') {
                dateVal = riwayatRow.tanggal_verifikasi;
            } else if (stageName === 'Seksi') {
                dateVal = riwayatRow.tanggal_validasi;
            }
        }

        if (dateVal) {
            const date = new Date(dateVal);
            const actionText = stageName === 'Penyuluh' ? 'Diverifikasi pada: ' : 'Divalidasi pada: ';
            tanggalEl.innerText = actionText + date.toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'short' }) + ' WIB';
        } else {
            tanggalEl.innerText = statusText === 'PENDING' ? (stageName === 'Penyuluh' ? 'Menunggu verifikasi' : 'Menunggu validasi') : 'Sudah diproses';
        }

        // Catatan
        const catatanVal = riwayatRow ? riwayatRow[catatanKey] : null;
        if (catatanVal) {
            notesContainer.classList.remove('hidden');
            notesText.innerText = catatanVal;
        } else {
            notesContainer.classList.add('hidden');
        }
    }

    // Real-time Search and Sort handler for Riwayat
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchRiwayat');
        const sortSelect = document.getElementById('sortRiwayat');
        const tableBody = document.getElementById('riwayatTableBody');
        const emptyState = document.getElementById('emptySearch');
        if (!searchInput || !sortSelect || !tableBody) return;

        const rows = Array.from(tableBody.querySelectorAll('.riwayat-row'));

        function filterAndSort() {
            const query = searchInput.value.toLowerCase().trim();
            const sortBy = sortSelect.value;
            let visibleCount = 0;

            // Filter
            rows.forEach(row => {
                const produk = row.getAttribute('data-produk') || '';
                const periode = (row.getAttribute('data-periode') || '').toLowerCase();
                const matches = produk.includes(query) || periode.includes(query);
                
                if (matches) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });

            // Sort
            const sortedRows = rows.filter(row => !row.classList.contains('hidden'));
            sortedRows.sort((a, b) => {
                if (sortBy === 'latest') {
                    return new Date(b.getAttribute('data-date') || 0) - new Date(a.getAttribute('data-date') || 0);
                } else if (sortBy === 'oldest') {
                    return new Date(a.getAttribute('data-date') || 0) - new Date(b.getAttribute('data-date') || 0);
                } else if (sortBy === 'status_diverifikasi') {
                    const statusA = a.getAttribute('data-status-penyuluh') === 'diverifikasi' ? 1 : 0;
                    const statusB = b.getAttribute('data-status-penyuluh') === 'diverifikasi' ? 1 : 0;
                    return statusB - statusA;
                } else if (sortBy === 'status_divalidasi') {
                    const statusA = a.getAttribute('data-status-seksi') === 'divalidasi' ? 1 : 0;
                    const statusB = b.getAttribute('data-status-seksi') === 'divalidasi' ? 1 : 0;
                    return statusB - statusA;
                }
                return 0;
            });

            // Re-append sorted rows to container & update index numbers
            let visibleIndex = 1;
            sortedRows.forEach(row => {
                tableBody.appendChild(row);
                const indexCell = row.cells[0];
                if (indexCell) {
                    indexCell.innerText = String(visibleIndex++).padStart(2, '0');
                }
            });

            visibleCount = sortedRows.length;

            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }

        searchInput.addEventListener('input', filterAndSort);
        sortSelect.addEventListener('change', filterAndSort);
    });
</script>
@endpush
