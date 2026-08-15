@extends('layouts.app')

@section('hide_topbar', true)

@section('content')

@php
    $user = auth()->user();
    $notifikasis = $user->notifikasis()->latest()->limit(10)->get();
    $unreadCount = $notifikasis->where('is_read', false)->count();
@endphp

@if(session('success'))
    <div id="alert-success" class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-xl shadow-sm flex items-center justify-between transition-all duration-300">
        <div class="flex items-center gap-3">
            <div class="bg-green-500 text-white p-1 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <span class="text-sm font-bold">{{ session('success') }}</span>
        </div>
        <button onclick="document.getElementById('alert-success').remove()" class="text-green-500 hover:text-green-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
    </div>
@endif

@if($errors->any())
    <div id="alert-error" class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl shadow-sm flex items-center justify-between transition-all duration-300">
        <div class="flex items-center gap-3">
            <div class="bg-red-500 text-white p-1 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </div>
            <span class="text-sm font-bold">{{ $errors->first() }}</span>
        </div>
        <button onclick="document.getElementById('alert-error').remove()" class="text-red-500 hover:text-red-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
    </div>
@endif

<!-- Hidden form for updating product photo -->
<form id="formFotoProduk" action="{{ route('kelompok.update-foto-produk') }}" method="POST" enctype="multipart/form-data" class="hidden">
    @csrf
    <input type="file" id="inputFotoProduk" name="foto_produk" accept="image/*" onchange="previewFotoProduk(this)">
</form>

{{-- HEADER --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-6 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
    <div>
        <h2 class="text-2xl font-bold text-[#1A3636]">Dashboard Kelompok Usaha</h2>
        <p class="text-xs text-gray-500 mt-1 font-medium">Selamat datang kembali, <span class="font-bold text-[#4F6F52]">{{ $kelompok->nama_kelompok }}</span></p>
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

<!-- INFORMASI KELOMPOK (HERO PROFILE CARD) -->
@if($kelompok)
<div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden mb-10">
    <div class="p-8 md:p-10 flex flex-col md:flex-row gap-8 items-center md:items-stretch">
        <!-- Left side: Product Image / Group Badge -->
        <div class="w-full md:w-1/3 max-w-[260px] flex flex-col items-center justify-center bg-gray-50/50 rounded-[2rem] border border-gray-100 p-6 relative overflow-hidden shrink-0">
            <div class="absolute top-0 right-0 w-24 h-24 bg-[#4F6F52]/5 rounded-full -mr-8 -mt-8"></div>
            
            <!-- Photo/Avatar (Clickable & Editable) -->
            <div class="relative group/avatar w-28 h-28 mb-3 shrink-0 z-10">
                @if($kelompok->foto_produk)
                    <a id="avatarLink" href="{{ asset('storage/' . $kelompok->foto_produk) }}" target="_blank" title="Lihat Foto Produk" class="w-full h-full rounded-[2rem] overflow-hidden shadow-md border-2 border-white bg-white flex items-center justify-center relative z-10 hover:scale-105 transition-transform duration-300">
                        <img id="avatarImage" src="{{ asset('storage/' . $kelompok->foto_produk) }}" alt="Foto Usaha" class="w-full h-full object-cover">
                        <!-- Hover Eye Icon Overlay -->
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover/avatar:opacity-100 transition-opacity flex items-center justify-center text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </div>
                    </a>
                @else
                    <div id="avatarPlaceholder" class="w-full h-full rounded-[2rem] overflow-hidden shadow-md border-2 border-white bg-white flex items-center justify-center relative z-10">
                        <div class="w-full h-full bg-gradient-to-tr from-[#4F6F52] to-[#1A3636] flex items-center justify-center text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                    </div>
                    <!-- Hidden image container for previewing new uploads -->
                    <div id="avatarPreviewContainer" class="hidden w-full h-full rounded-[2rem] overflow-hidden shadow-md border-2 border-white bg-white flex items-center justify-center relative z-10">
                        <img id="avatarImagePreview" src="" alt="Preview Foto Usaha" class="w-full h-full object-cover">
                    </div>
                @endif

                <!-- Edit Button overlay -->
                <button onclick="document.getElementById('inputFotoProduk').click()" type="button" class="absolute bottom-0 right-0 w-8 h-8 bg-[#4F6F52] hover:bg-[#1A3636] text-white rounded-full flex items-center justify-center border-2 border-white shadow-md z-20 hover:scale-110 transition-transform cursor-pointer" title="Pilih Foto Produk">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 0 1 2-2h.93a2 2 0 0 0 1.664-.89l.812-1.22A2 2 0 0 1 10.07 4h3.86a2 2 0 0 1 1.664.89l.812 1.22A2 2 0 0 0 18.07 7H19a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </button>
            </div>

            <!-- Save & Cancel buttons -->
            <div id="actionFotoProduk" class="hidden flex items-center gap-1.5 mb-4 z-20">
                <button onclick="submitFotoProduk()" type="button" class="px-2.5 py-1 bg-green-600 hover:bg-green-700 text-white text-[9px] font-bold uppercase tracking-wider rounded-lg shadow-sm transition-all">
                    Simpan
                </button>
                <button onclick="cancelFotoProduk()" type="button" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-[9px] font-bold uppercase tracking-wider rounded-lg transition-all">
                    Batal
                </button>
            </div>

            <!-- Main Group Title & Subtitle -->
            <h4 class="text-base font-black text-[#1A3636] text-center tracking-tight line-clamp-2 mt-1">{{ $kelompok->nama_usaha }}</h4>
            <span class="mt-2 px-3 py-1 bg-[#4F6F52]/10 text-[#4F6F52] text-[10px] font-black rounded-full uppercase tracking-wider">
                {{ $kelompok->jenis_kelompok_binaan ?? 'Kelompok Usaha' }}
            </span>
        </div>

        <!-- Right side: Profile details grid -->
        <div x-data="{ openSchemeModal: false, selectedScheme: '' }" class="flex-1 flex flex-col justify-between space-y-5">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-1.5 h-6 bg-[#4F6F52] rounded-full"></div>
                    <h4 class="text-xs font-black text-[#1A3636] uppercase tracking-widest italic">Detail Profil Kelompok</h4>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Skema Kelompok Card -->
                    <div class="bg-gray-50/45 border border-gray-100 rounded-2xl p-4 flex flex-col justify-between min-h-[100px] hover:shadow-sm transition-shadow duration-300">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 border border-purple-100/50">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
                                </div>
                                <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest block">Skema Kelompok</span>
                            </div>
                            @if($kelompok->skema)
                                <button type="button" @click="selectedScheme = '{{ $kelompok->skema }}'; openSchemeModal = true" class="text-[10px] font-bold text-[#4F6F52] hover:text-[#1A3636] border border-gray-200 hover:border-[#4F6F52] px-2.5 py-0.5 rounded-lg bg-white transition-all shadow-sm">
                                    Preview
                                </button>
                            @endif
                        </div>
                        <div class="mt-3">
                            @if($kelompok->skema)
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-xl border border-emerald-100">
                                    <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                    {{ $kelompok->skema }}
                                </span>
                            @else
                                <span class="text-xs font-bold text-gray-400">-</span>
                            @endif
                        </div>
                    </div>

                    <!-- Daftar Produk Card -->
                    <div class="bg-gray-50/45 border border-gray-100 rounded-2xl p-4 flex flex-col justify-between min-h-[100px] hover:shadow-sm transition-shadow duration-300">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100/50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                            </div>
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest block">Daftar Produk</span>
                        </div>
                        <div class="flex flex-wrap gap-1.5 mt-3">
                            @forelse($kelompok->daftar_produk as $prod)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-50 text-amber-700 text-xs font-bold rounded-xl border border-amber-100">
                                    <svg class="w-3 h-3 text-amber-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    {{ $prod }}
                                </span>
                            @empty
                                <span class="text-xs font-bold text-gray-400">-</span>
                            @endforelse
                        </div>
                    </div>

                    <!-- Penyuluh Pendamping Card -->
                    <div class="bg-gray-50/45 border border-gray-100 rounded-2xl p-4 flex flex-col justify-between min-h-[100px] hover:shadow-sm transition-shadow duration-300">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100/50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </div>
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest block">Penyuluh Pendamping</span>
                        </div>
                        <div class="mt-3 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#4F6F52] to-[#1A3636] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                                {{ strtoupper(substr($kelompok->penyuluh?->user?->nama ?? 'P', 0, 1)) }}
                            </div>
                            <div>
                                <span class="text-sm font-bold text-gray-800 block leading-tight">{{ $kelompok->penyuluh?->user?->nama ?? '-' }}</span>
                                @if($kelompok->penyuluh?->user?->contact_person)
                                    <span class="text-[11px] text-gray-500 font-medium flex items-center gap-1 mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-[#4F6F52]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                        {{ $kelompok->penyuluh->user->contact_person }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Nomor SK / Legalitas Card -->
                    <div class="bg-gray-50/45 border border-gray-100 rounded-2xl p-4 flex flex-col justify-between min-h-[100px] hover:shadow-sm transition-shadow duration-300">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center shrink-0 border border-orange-100/50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </div>
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest block">Nomor SK / Legalitas</span>
                        </div>
                        <div class="mt-3">
                            <span class="text-xs font-bold text-gray-700 block leading-tight">{{ $kelompok->legalitas_perizinan ?? '-' }}</span>
                        </div>
                    </div>

                    <!-- Alamat Lengkap Card -->
                    <div class="sm:col-span-2 bg-gray-50/45 border border-gray-100 rounded-2xl p-4 flex flex-col justify-between hover:shadow-sm transition-shadow duration-300">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 border border-rose-100/50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            </div>
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest block">Alamat Lengkap</span>
                        </div>
                        <div class="mt-3">
                            @php
                                $addr = json_decode($kelompok->alamat_lengkap);
                                $isJsonAddr = (json_last_error() === JSON_ERROR_NONE && is_object($addr));
                                $detailAlamat = $isJsonAddr ? ($addr->detail ?? '') : $kelompok->alamat_lengkap;
                                $desa = $isJsonAddr ? ($addr->desa->nama ?? '') : '';
                                $kec = $isJsonAddr ? ($addr->kecamatan->nama ?? '') : '';
                                $kab = $isJsonAddr ? ($addr->kabupaten->nama ?? '') : '';
                                $prov = $isJsonAddr ? ($addr->provinsi->nama ?? '') : '';
                            @endphp
                            <span class="text-xs font-bold text-gray-700 block leading-relaxed mb-2.5">{{ $detailAlamat }}</span>
                            @if($isJsonAddr)
                                <div class="flex flex-wrap gap-1.5">
                                    @if($desa) <span class="px-2.5 py-1 bg-white border border-gray-100 text-gray-500 text-[10px] font-bold rounded-lg">{{ $desa }}</span> @endif
                                    @if($kec) <span class="px-2.5 py-1 bg-white border border-gray-100 text-gray-500 text-[10px] font-bold rounded-lg">Kec. {{ $kec }}</span> @endif
                                    @if($kab) <span class="px-2.5 py-1 bg-white border border-gray-100 text-gray-500 text-[10px] font-bold rounded-lg">{{ $kab }}</span> @endif
                                    @if($prov) <span class="px-2.5 py-1 bg-white border border-gray-100 text-gray-500 text-[10px] font-bold rounded-lg">{{ $prov }}</span> @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Preview Skema Kelompok -->
            <div x-show="openSchemeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 overflow-y-auto" x-transition x-cloak>
                <div @click.outside="openSchemeModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative border border-gray-100" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                    <button type="button" @click="openSchemeModal = false" class="absolute top-4 right-4 p-2 text-gray-400 hover:text-gray-600 rounded-full hover:bg-gray-50 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0 border border-purple-100/50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-[#1A3636] uppercase tracking-wider">Detail Skema</h3>
                            <p class="text-[10px] text-gray-400 font-bold mt-0.5">Penjelasan tentang skema Perhutanan Sosial</p>
                        </div>
                    </div>
                    <div class="space-y-4 pt-3 border-t border-gray-50 text-gray-600">
                        <div class="bg-purple-50/50 border border-purple-100 rounded-2xl p-4">
                            <span class="text-xs font-black text-[#1A3636] block" x-text="selectedScheme"></span>
                        </div>
                        <div class="text-xs leading-relaxed space-y-3 font-medium">
                            <template x-if="selectedScheme.includes('HN')">
                                <p><strong>Hutan Nagari (HN)</strong> adalah hutan desa atau hutan kemasyarakatan di wilayah Sumatera Barat (Nagari). Dikelola oleh lembaga Nagari untuk kesejahteraan masyarakat setempat serta untuk kelestarian fungsi hutan.</p>
                            </template>
                            <template x-if="selectedScheme.includes('HKm')">
                                <p><strong>Hutan Kemasyarakatan (HKm)</strong> adalah hutan negara yang pemanfaatan utamanya ditujukan untuk memberdayakan masyarakat setempat agar dapat mengelola hutan secara lestari demi keberlanjutan hidup mereka.</p>
                            </template>
                            <template x-if="selectedScheme.includes('HTR')">
                                <p><strong>Hutan Tanaman Rakyat (HTR)</strong> adalah hutan tanaman pada hutan produksi yang dibangun oleh kelompok masyarakat untuk meningkatkan potensi dan kualitas hutan produksi dengan menerapkan silvikultur.</p>
                            </template>
                            <template x-if="selectedScheme.includes('HA')">
                                <p><strong>Hutan Adat (HA)</strong> adalah hutan yang berada di dalam wilayah masyarakat hukum adat, diakui secara adat dan negara, serta dikelola secara komunal sesuai kearifan lokal setempat.</p>
                            </template>
                            <template x-if="selectedScheme.includes('KK')">
                                <p><strong>Kemitraan Kehutanan (KK)</strong> adalah bentuk kerjasama kemitraan antara masyarakat setempat dengan pengelola hutan (KPH/Perhutani/Pemegang Izin) untuk meningkatkan produktivitas kawasan hutan.</p>
                            </template>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button type="button" @click="openSchemeModal = false" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition-all">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>

            <!-- Deskripsi Usaha -->
            @if($kelompok->deskripsi)
            <div class="pt-3 border-t border-gray-100">
                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Deskripsi Kelompok Usaha</span>
                <p class="text-xs text-gray-500 font-medium leading-relaxed italic">"{{ $kelompok->deskripsi }}"</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endif

<!-- CARD STATISTIK -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 flex items-center justify-between group hover:shadow-md transition-all duration-500">
        <div>
            <p class="text-gray-400 text-[10px] font-black uppercase tracking-[0.2em] mb-1">Total Produk</p>
            <h2 class="text-4xl font-black text-[#1A3636] tracking-tighter italic">{{ $stats['total_produk'] }}</h2>
        </div>
        <div class="w-14 h-14 bg-[#4F6F52]/10 text-[#4F6F52] rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
        </div>
    </div>

    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 flex items-center justify-between group hover:shadow-md transition-all duration-500">
        <div>
            <p class="text-gray-400 text-[10px] font-black uppercase tracking-[0.2em] mb-1">Laporan Terkirim</p>
            <h2 class="text-4xl font-black text-[#1A3636] tracking-tighter italic">{{ $stats['total_laporan'] }}</h2>
        </div>
        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="M8 13h8"/><path d="M8 17h8"/><path d="M10 9H8"/></svg>
        </div>
    </div>

    <div class="bg-[#4F6F52] p-8 rounded-[2rem] shadow-xl shadow-[#4F6F52]/20 flex items-center justify-between group hover:bg-[#1A3636] transition-all duration-500">
        <div>
            <p class="text-white/50 text-[10px] font-black uppercase tracking-[0.2em] mb-1">Laporan Bulan Ini</p>
            <h2 class="text-4xl font-black text-white tracking-tighter italic">{{ $stats['laporan_bulan_ini'] }}</h2>
        </div>
        <div class="w-14 h-14 bg-white/10 text-white rounded-2xl flex items-center justify-center group-hover:rotate-12 transition-transform">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
        </div>
    </div>

</div>

<!-- Grafik Produksi Kelompok -->
<div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden mb-10">
    @php
        $title = 'Grafik Produksi Produk';
        $subtitle = 'Histori jumlah produksi komoditas usaha Anda per periode pelaporan.';
    @endphp
    <div class="mb-6 flex justify-between items-center">
        <div>
            <div class="flex items-center gap-3 mb-1">
                <div class="w-1 h-5 bg-[#4F6F52] rounded-full"></div>
                <h3 class="text-sm font-black text-[#1A3636] uppercase tracking-wider">{{ $title }}</h3>
            </div>
            <p class="text-xs text-gray-400 mt-1 font-medium ml-4">{{ $subtitle }}</p>
        </div>
    </div>

    @if(count($chartLabels) > 0)
    <div class="relative rounded-[2rem] bg-gray-50/30 p-6 border border-gray-100" style="height:320px;">
        <canvas id="kelompokChart"></canvas>
    </div>
    @else
    <div class="h-64 flex flex-col items-center justify-center text-gray-400 gap-3 border border-dashed border-gray-200 rounded-[2rem]">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 opacity-30 text-[#4F6F52]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        <p class="text-xs font-semibold">Belum ada data laporan untuk grafik</p>
    </div>
    @endif
</div>


@endsection

@push('scripts')
<script>
    const originalSrc = @json($kelompok->foto_produk ? asset('storage/' . $kelompok->foto_produk) : null);
    
    function previewFotoProduk(input) {
        const file = input.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            // Update preview image
            const imgEl = document.getElementById('avatarImage');
            const placeholder = document.getElementById('avatarPlaceholder');
            const previewContainer = document.getElementById('avatarPreviewContainer');
            const imgPreview = document.getElementById('avatarImagePreview');
            
            if (imgEl) {
                imgEl.src = e.target.result;
            } else if (placeholder && previewContainer && imgPreview) {
                placeholder.classList.add('hidden');
                previewContainer.classList.remove('hidden');
                imgPreview.src = e.target.result;
            }

            // Show Save/Cancel buttons
            document.getElementById('actionFotoProduk').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    function cancelFotoProduk() {
        const input = document.getElementById('inputFotoProduk');
        input.value = ''; // Reset input file

        const imgEl = document.getElementById('avatarImage');
        const placeholder = document.getElementById('avatarPlaceholder');
        const previewContainer = document.getElementById('avatarPreviewContainer');
        
        if (imgEl) {
            imgEl.src = originalSrc;
        } else if (placeholder && previewContainer) {
            placeholder.classList.remove('hidden');
            previewContainer.classList.add('hidden');
        }

        // Hide Save/Cancel buttons
        document.getElementById('actionFotoProduk').classList.add('hidden');
    }

    function submitFotoProduk() {
        document.getElementById('formFotoProduk').submit();
    }
</script>

@if(count($chartLabels) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const labels = @json($chartLabels);
    const datasets = @json($chartDatasets);
    const satuan = @json($satuan);

    const palette = ['#4F6F52', '#D6BD98', '#1A3636', '#739072', '#C6A97A'];
    const canvas = document.getElementById('kelompokChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');

    // Build chart datasets with premium bar styling
    const formattedDatasets = datasets.map((d, i) => {
        const color = palette[i % palette.length];
        
        // Bar gradient
        const gradient = ctx.createLinearGradient(0, 0, 0, 320);
        gradient.addColorStop(0, color);
        gradient.addColorStop(1, color + '55'); // semi-transparent bottom

        return {
            label: d.label,
            data: d.data,
            backgroundColor: gradient,
            borderColor: color,
            borderWidth: 1.5,
            borderRadius: { topLeft: 8, topRight: 8 },
            borderSkipped: false,
            barThickness: 'flex',
            maxBarThickness: 48,
        };
    });

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: formattedDatasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 800, easing: 'easeOutQuart' },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        boxWidth: 10,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 20,
                        font: { size: 11, weight: 'bold', family: 'sans-serif' },
                        color: '#4b5563'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(17,24,39,0.95)',
                    titleColor: '#f9fafb',
                    bodyColor: '#d1fae5',
                    titleFont: { size: 11, weight: 'bold' },
                    bodyFont: { size: 11, weight: '500' },
                    padding: { x: 14, y: 10 },
                    cornerRadius: 12,
                    callbacks: {
                        label: item => `  ${item.dataset.label}: ${item.raw} ${satuan}`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { color: '#6b7280', font: { size: 10, weight: '600' } }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.03)' },
                    border: { display: false },
                    ticks: {
                        color: '#9ca3af',
                        font: { size: 10, weight: '500' },
                        callback: v => v + ' ' + satuan
                    }
                }
            }
        }
    });
});
</script>
@endif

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

// Function to recalculate unread notifications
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