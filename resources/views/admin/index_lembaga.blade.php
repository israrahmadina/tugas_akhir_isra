@extends('layouts.app')

@section('title', 'Manajemen Lembaga')

@section('content')

<!-- Header Section -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h3 class="text-2xl font-bold text-[#1A3636]">Data Lembaga</h3>
        <p class="text-sm text-gray-500 mt-1">Kelola data lembaga yang terdaftar dalam sistem.</p>
    </div>
    <button onclick="openModal('modalTambah')"
       class="bg-[#4F6F52] text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-[#1A3636] transition-all duration-300 shadow-lg shadow-[#4F6F52]/20 flex items-center gap-2 group">
        <div class="bg-white/20 p-1 rounded-lg group-hover:bg-white/30 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
        </div>
        Tambah Lembaga
    </button>
</div>


<!-- Search Card -->
<div class="bg-white rounded-3xl p-6 mb-8 border border-gray-100 shadow-sm transition-all duration-500 hover:shadow-md">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Search Input -->
        <div class="md:col-span-2 relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input type="text" id="tableSearch" oninput="filterTable()" placeholder="Cari nama lembaga, SK, kode, penyuluh, NIP..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-xs text-gray-700 font-semibold shadow-sm transition-all duration-300">
        </div>
        
        <!-- Filter Penyuluh -->
        <div>
            <select id="filterPenyuluh" onchange="filterTable()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-xs text-gray-600 font-bold cursor-pointer shadow-sm transition-all duration-300">
                <option value="">Semua Penyuluh</option>
                @php
                    $registeredNips = $lembagas->pluck('nip_penyuluh')->filter()->unique();
                    $filterPenyuluhs = $penyuluhs->filter(fn($p) => $registeredNips->contains($p->nip_penyuluh));
                @endphp
                @foreach($filterPenyuluhs as $penyuluh)
                    <option value="{{ $penyuluh->nip_penyuluh }}">{{ $penyuluh->user->nama ?? 'Penyuluh' }}</option>
                @endforeach
            </select>
        </div>
    </div>
    
    <!-- Info & Reset Row -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mt-4 pt-4 border-t border-gray-50 text-[11px] text-gray-500 font-semibold px-1">
        <div class="flex items-center gap-2">
            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span id="filteredCountInfo">Menampilkan semua data ({{ count($lembagas) }} lembaga)</span>
        </div>
        <button onclick="resetSearch()" class="text-[#4F6F52] hover:text-[#1A3636] font-bold transition-colors flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89H18V4" />
            </svg>
            Reset Filter & Sort
        </button>
    </div>
</div>

<!-- Table Card -->
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-500 hover:shadow-md">
    <div class="p-6 overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse border border-gray-200/80 rounded-2xl overflow-hidden shadow-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-950 font-black uppercase tracking-wider text-[11px]">
                    <th onclick="sortTable(0, true)" class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>No</span>
                            <svg data-sort-icon="0" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>

                    <th onclick="sortTable(1, false)" class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Nama Lembaga</span>
                            <svg data-sort-icon="1" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th onclick="sortTable(2, false)" class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>SK Penetapan</span>
                            <svg data-sort-icon="2" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th onclick="sortTable(3, false)" class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Email Akun</span>
                            <svg data-sort-icon="3" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th onclick="sortTable(4, false)" class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Kode</span>
                            <svg data-sort-icon="4" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th onclick="sortTable(5, false)" class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Penyuluh</span>
                            <svg data-sort-icon="5" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th onclick="sortTable(6, false)" class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>NIP Penyuluh</span>
                            <svg data-sort-icon="6" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th onclick="sortTable(7, true)" class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none text-center group/th">
                        <div class="flex items-center gap-1.5 justify-center">
                            <span>Jumlah Kelompok</span>
                            <svg data-sort-icon="7" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($lembagas as $index => $lembaga)
                <tr class="hover:bg-gray-50/80 transition-all duration-300 group table-row-data"
                    data-nip-penyuluh="{{ $lembaga->nip_penyuluh ?? '' }}"
                    data-search-text="{{ strtolower($lembaga->nama_lembaga ?? '') }} {{ strtolower($lembaga->SK_penetapan ?? '') }} {{ strtolower($lembaga->kode_lembaga ?? '') }} {{ strtolower($lembaga->user?->email ?? '') }} {{ strtolower($lembaga->penyuluh?->user?->nama ?? '') }} {{ strtolower($lembaga->nip_penyuluh ?? '') }}">
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-400 font-medium text-row-index" data-original-index="{{ $index }}">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>

                    <td class="py-3 px-4 border border-gray-200/60 font-bold text-gray-700 group-hover:text-[#4F6F52] transition-colors">
                        <button type="button" onclick="openDetailModal({{ json_encode($lembaga) }}, {{ json_encode($lembaga->penyuluh) }})"
                            class="text-left font-bold text-gray-700 hover:text-[#4F6F52] transition-colors focus:outline-none">
                            {{ $lembaga->nama_lembaga }}
                        </button>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 font-medium text-gray-600 text-xs">
                        {{ $lembaga->SK_penetapan }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 font-medium text-gray-600 text-xs">
                        {{ $lembaga->user?->email ?? '-' }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-600 font-medium">
                        {{ $lembaga->kode_lembaga }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-700 font-medium">
                        {{ $lembaga->penyuluh?->user?->nama ?? '-' }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-500 text-xs font-mono">
                        {{ $lembaga->nip_penyuluh ?? '-' }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-center font-bold text-gray-700 text-xs">
                        {{ $lembaga->kelompokUsahas->count() }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex justify-center gap-2">
                            <button onclick="openDetailModal({{ json_encode($lembaga) }}, {{ json_encode($lembaga->penyuluh) }})"
                               class="w-9 h-9 flex items-center justify-center text-gray-500 bg-gray-50 hover:bg-gray-500 hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Lihat Detail">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                            <button onclick="openEditModal({{ json_encode($lembaga) }})"
                               class="w-9 h-9 flex items-center justify-center text-amber-600 bg-amber-50 hover:bg-amber-500 hover:text-white rounded-xl transition-all duration-300 shadow-sm border border-amber-200/60" title="Edit Data">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                            </button>
                            <button onclick="openDeleteModal('{{ $lembaga->lembaga_id }}', '{{ $lembaga->nama_lembaga }}')"
                               class="w-9 h-9 flex items-center justify-center text-red-600 bg-red-50 hover:bg-red-600 hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Hapus Data">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="empty-row-fallback">
                    <td colspan="9" class="text-center py-20 text-gray-400 border border-gray-200/60 italic">Belum ada data lembaga</td>
                </tr>
                @endforelse
                <tr id="noMatchesRow" class="hidden">
                    <td colspan="9" class="text-center py-20 text-gray-400 border border-gray-200/60 italic">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Tidak ada data lembaga yang cocok dengan pencarian Anda.</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Overlay -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden transition-opacity duration-300 bg-black/30 backdrop-blur-[2.5px]" style="-webkit-backdrop-filter: blur(2.5px); backdrop-filter: blur(2.5px);"></div>

<!-- Modal Tambah -->
<div id="modalTambah" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4 bg-black/30 backdrop-blur-[2.5px]" style="-webkit-backdrop-filter: blur(2.5px); backdrop-filter: blur(2.5px);">
    <div class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-[#1A3636]">Tambah Lembaga Baru</h3>
            <button onclick="closeModal('modalTambah')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('lembaga.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nama Lembaga</label>
                    <input type="text" name="nama_lembaga" required placeholder="Masukkan nama lembaga"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">SK Penetapan</label>
                    <input type="text" name="SK_penetapan" required placeholder="Contoh: SK.88/KPHL/2026"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Kode Lembaga</label>
                    <input type="text" name="kode_lembaga" required placeholder="Contoh: LBG01 (maks 5 karakter)" maxlength="5"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm font-mono uppercase">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Penyuluh Pembina</label>
                    <select name="nip_penyuluh" required
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                        <option value="" disabled selected>-- Pilih Penyuluh --</option>
                        @foreach($penyuluhs as $p)
                            <option value="{{ $p->nip_penyuluh }}">
                                {{ $p->user?->nama ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <hr class="border-gray-100 my-2">
            <h4 class="text-xs font-bold text-[#1A3636] uppercase tracking-widest">Informasi Akun</h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nama Pengelola / Penanggung Jawab</label>
                    <input type="text" name="nama_pengelola" placeholder="Nama lengkap pengelola / ketua"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Email Address</label>
                    <input type="email" name="email" required autocomplete="off" placeholder="email@lembaga.com"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Password Akun</label>
                    <div class="relative">
                        <input type="password" id="tambah_password" name="password" required placeholder="Minimal 6 karakter" minlength="6"
                            class="w-full pl-4 pr-10 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                        <button type="button" onclick="togglePasswordVisibility('tambah_password', 'tambah_password_icon')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg id="tambah_password_icon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Konfirmasi Password</label>
                    <div class="relative">
                        <input type="password" id="tambah_password_confirmation" name="password_confirmation" required placeholder="Ketik ulang password" minlength="6"
                            class="w-full pl-4 pr-10 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                        <button type="button" onclick="togglePasswordVisibility('tambah_password_confirmation', 'tambah_password_confirm_icon')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg id="tambah_password_confirm_icon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nomor Handphone</label>
                    <input type="text" name="contact_person" placeholder="Opsional (Misal: 08123456789)" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                </div>
            </div>
            <div class="pt-4 flex gap-3">
                <button type="button" onclick="closeModal('modalTambah')" class="flex-1 px-4 py-2.5 border-2 border-red-500 text-red-500 hover:bg-red-50 font-bold rounded-xl transition-all text-xs">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 bg-[#4F6F52] text-white font-bold rounded-xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20 text-xs">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail -->
<div id="modalDetail" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4 bg-black/30 backdrop-blur-[2.5px]" style="-webkit-backdrop-filter: blur(2.5px); backdrop-filter: blur(2.5px);">
    <div class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-[#1A3636]">Detail Lembaga</h3>
            <button onclick="closeModal('modalDetail')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <!-- Icon -->
            <div class="flex justify-center mb-1">
                <div class="w-14 h-14 bg-[#4F6F52]/10 rounded-2xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#4F6F52]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                    </svg>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Kode Lembaga</p>
                    <p id="detail_kode_lembaga" class="font-medium text-gray-700 mt-0.5"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">SK Penetapan</p>
                    <p id="detail_SK_penetapan" class="font-medium text-gray-700 mt-0.5"></p>
                </div>
                <div class="col-span-1 sm:col-span-2">
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Nama Lembaga</p>
                    <p id="detail_nama_lembaga" class="font-bold text-gray-800 mt-0.5"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Nama Pengelola / Penanggung Jawab</p>
                    <p id="detail_nama_pengelola" class="font-bold text-gray-800 mt-0.5"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Email Akun</p>
                    <p id="detail_email" class="font-medium text-gray-700 mt-0.5"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Penyuluh Pembina</p>
                    <p id="detail_penyuluh_nama" class="font-medium text-gray-700 mt-0.5"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">NIP Penyuluh</p>
                    <p id="detail_nip_penyuluh" class="font-medium text-gray-700 mt-0.5 font-mono"></p>
                </div>
            </div>
            
            <div id="detail_kelompok_list_wrap" class="mt-3 pt-3 border-t border-gray-100">
                <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400 mb-1.5">Kelompok Binaan</p>
                <ul id="detail_kelompok_list" class="max-h-[120px] overflow-y-auto space-y-1 pr-1"></ul>
            </div>

            <div class="flex gap-3 pt-2 justify-end">
                <button type="button" onclick="closeModal('modalDetail')"
                    class="flex-1 px-6 py-2.5 border-2 border-red-500 text-red-500 font-bold rounded-2xl hover:bg-red-50 transition-all text-xs">Tutup</button>
                <button type="button" onclick="closeModal('modalDetail'); openEditModal(window.detailLembaga);"
                    class="flex-1 px-6 py-2.5 bg-[#4F6F52] text-white font-bold rounded-2xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20 text-xs">Edit Data</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4 bg-black/30 backdrop-blur-[2.5px]" style="-webkit-backdrop-filter: blur(2.5px); backdrop-filter: blur(2.5px);">
    <div class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-[#1A3636]">Edit Data Lembaga</h3>
            <button onclick="closeModal('modalEdit')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form id="formEdit" action="" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nama Lembaga</label>
                    <input type="text" name="nama_lembaga" id="edit_nama_lembaga" required
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">SK Penetapan</label>
                    <input type="text" name="SK_penetapan" id="edit_SK_penetapan" required
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Kode Lembaga</label>
                    <input type="text" name="kode_lembaga" id="edit_kode_lembaga" required maxlength="5"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm font-mono uppercase">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Penyuluh Pembina</label>
                    <select name="nip_penyuluh" id="edit_nip_penyuluh" required
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm">
                        <option value="" disabled>-- Pilih Penyuluh --</option>
                        @foreach($penyuluhs as $p)
                            <option value="{{ $p->nip_penyuluh }}">
                                {{ $p->user?->nama ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <hr class="border-gray-100 my-2">
            <h4 class="text-xs font-bold text-[#1A3636] uppercase tracking-widest">Informasi Akun</h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nama Pengelola / Penanggung Jawab</label>
                    <input type="text" name="nama_pengelola" id="edit_nama_pengelola" placeholder="Nama lengkap pengelola / ketua"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Email Address</label>
                    <input type="email" name="email" id="edit_email" required autocomplete="off"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Password Baru</label>
                    <div class="relative">
                        <input type="password" name="password" id="edit_password" placeholder="Kosongkan jika tidak ingin diubah" minlength="6"
                            class="w-full pl-4 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm">
                        <button type="button" onclick="togglePasswordVisibility('edit_password', 'edit_password_icon')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg id="edit_password_icon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Konfirmasi Password Baru</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="edit_password_confirmation" placeholder="Ketik ulang password baru" minlength="6"
                            class="w-full pl-4 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm">
                        <button type="button" onclick="togglePasswordVisibility('edit_password_confirmation', 'edit_password_confirm_icon')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg id="edit_password_confirm_icon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nomor Handphone</label>
                    <input type="text" name="contact_person" id="edit_contact_person" placeholder="Opsional" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm">
                </div>
            </div>
            <div class="pt-4 flex gap-3">
                <button type="button" onclick="closeModal('modalEdit')" class="flex-1 px-4 py-2.5 border-2 border-red-500 text-red-500 hover:bg-red-50 font-bold rounded-xl transition-all text-xs">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 bg-[#4F6F52] text-white font-bold rounded-xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20 text-xs">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Delete -->
<div id="modalDelete" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-sm rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-8 text-center">
            <div class="w-20 h-20 bg-red-50 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Hapus Lembaga?</h3>
            <p class="text-gray-500 text-sm mb-8 px-4">Anda akan menghapus lembaga <span id="delete_name" class="font-bold text-gray-800"></span> secara permanen.</p>
            <form id="formDelete" action="" method="POST" class="flex gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModal('modalDelete')" class="flex-1 px-6 py-3 border border-red-500 text-red-500 hover:bg-red-50 font-bold rounded-2xl transition-all">Batal</button>
                <button type="submit" class="flex-1 px-6 py-3 bg-red-600 text-white font-bold rounded-2xl hover:bg-red-700 transition-all shadow-lg shadow-red-600/20">Hapus</button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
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

    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!input || !icon) return;

        if (input.type === 'password') {
            input.type = 'text';
            // Show eye-off icon
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
            `;
        } else {
            input.type = 'password';
            // Show eye icon
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            `;
        }
    }

    function openDetailModal(lembaga, penyuluh) {
        window.detailLembaga = lembaga;
        document.getElementById('detail_nama_lembaga').innerText = lembaga.nama_lembaga;
        document.getElementById('detail_SK_penetapan').innerText = lembaga.SK_penetapan ?? '-';
        document.getElementById('detail_kode_lembaga').innerText = lembaga.kode_lembaga;
        document.getElementById('detail_nip_penyuluh').innerText = lembaga.nip_penyuluh ?? '-';
        document.getElementById('detail_penyuluh_nama').innerText = penyuluh?.user?.nama ?? '-';

        // Informasi Akun
        document.getElementById('detail_nama_pengelola').innerText = lembaga.user?.nama ?? '-';
        document.getElementById('detail_email').innerText          = lembaga.user?.email ?? '-';

        // Render kelompok usahas list
        const kelompokList = document.getElementById('detail_kelompok_list');
        kelompokList.innerHTML = '';
        
        const kelompokUsahas = lembaga.kelompok_usahas || [];
        if (kelompokUsahas.length > 0) {
            kelompokUsahas.forEach(ku => {
                const li = document.createElement('li');
                li.className = 'flex items-center gap-2 py-1 text-xs text-gray-700';
                li.innerHTML = `
                    <span class="w-1.5 h-1.5 rounded-full bg-[#4F6F52] flex-shrink-0"></span>
                    <span class="font-medium">${ku.nama_usaha}</span>
                `;
                kelompokList.appendChild(li);
            });
        } else {
            const li = document.createElement('li');
            li.className = 'text-xs text-gray-400 italic py-1';
            li.innerText = 'Tidak ada kelompok binaan yang dikelola';
            kelompokList.appendChild(li);
        }

        openModal('modalDetail');
    }

    function openEditModal(lembaga) {
        const form = document.getElementById('formEdit');
        form.action = `/admin/lembaga/${lembaga.lembaga_id}`;
        document.getElementById('edit_nama_lembaga').value = lembaga.nama_lembaga;
        document.getElementById('edit_SK_penetapan').value = lembaga.SK_penetapan ?? '';
        document.getElementById('edit_kode_lembaga').value = lembaga.kode_lembaga;
        document.getElementById('edit_nip_penyuluh').value = lembaga.nip_penyuluh;
        
        // Akun
        document.getElementById('edit_nama_pengelola').value = lembaga.user?.nama ?? '';
        document.getElementById('edit_email').value          = lembaga.user?.email ?? '';
        document.getElementById('edit_contact_person').value  = lembaga.user?.contact_person ?? '';
        document.getElementById('edit_password').value = '';
        document.getElementById('edit_password_confirmation').value = '';

        openModal('modalEdit');
    }

    function openDeleteModal(id, name) {
        const form = document.getElementById('formDelete');
        form.action = `/admin/lembaga/${id}`;
        document.getElementById('delete_name').innerText = name;
        openModal('modalDelete');
    }

    window.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            ['modalTambah', 'modalEdit', 'modalDelete', 'modalDetail'].forEach(id => {
                const modal = document.getElementById(id);
                if (modal && !modal.classList.contains('hidden')) closeModal(id);
            });
        }
    });

    document.getElementById('modalOverlay').addEventListener('click', function () {
        ['modalTambah', 'modalEdit', 'modalDelete', 'modalDetail'].forEach(id => {
            const modal = document.getElementById(id);
            if (modal && !modal.classList.contains('hidden')) closeModal(id);
        });
    });

    // --- SEARCH, FILTER & SORT LOGIC ---
    let sortDirections = {};
    const totalRowsCount = document.querySelectorAll('.table-row-data').length;

    function filterTable() {
        const searchInput = document.getElementById('tableSearch').value.toLowerCase().trim();
        const selectedNip = document.getElementById('filterPenyuluh').value;
        const rows = document.querySelectorAll('.table-row-data');
        let visibleCount = 0;

        rows.forEach(row => {
            const searchText = row.getAttribute('data-search-text') || '';
            const nipPenyuluh = row.getAttribute('data-nip-penyuluh') || '';

            const matchesSearch = !searchInput || searchText.includes(searchInput);
            const matchesPenyuluh = !selectedNip || nipPenyuluh === selectedNip;

            if (matchesSearch && matchesPenyuluh) {
                row.classList.remove('hidden');
                visibleCount++;
            } else {
                row.classList.add('hidden');
            }
        });

        // Update row numbers dynamically
        let currentIndex = 1;
        rows.forEach(row => {
            if (!row.classList.contains('hidden')) {
                const indexCell = row.querySelector('.text-row-index');
                if (indexCell) {
                    indexCell.innerText = String(currentIndex++).padStart(2, '0');
                }
            }
        });

        // Show/hide empty state
        const emptyRow = document.querySelector('.empty-row-fallback');
        const noMatchesRow = document.getElementById('noMatchesRow');
        
        if (visibleCount === 0 && totalRowsCount > 0) {
            if (noMatchesRow) noMatchesRow.classList.remove('hidden');
            if (emptyRow) emptyRow.classList.add('hidden');
        } else {
            if (noMatchesRow) noMatchesRow.classList.add('hidden');
            if (emptyRow) emptyRow.classList.remove('hidden');
        }

        // Update filtered count info
        const info = document.getElementById('filteredCountInfo');
        if (info) {
            if (visibleCount === totalRowsCount) {
                info.innerText = `Menampilkan semua data (${totalRowsCount} lembaga)`;
            } else {
                info.innerText = `Menampilkan ${visibleCount} dari ${totalRowsCount} lembaga`;
            }
        }
    }

    function getCellValue(row, colIndex) {
        const cell = row.cells[colIndex];
        if (!cell) return '';

        if (colIndex === 1) { // Nama Lembaga
            const btn = cell.querySelector('button');
            if (btn) return btn.innerText.trim();
        }
        return cell.innerText.trim();
    }

    function sortTable(colIndex, isNumeric = false) {
        const tbody = document.querySelector('table tbody');
        const rows = Array.from(tbody.querySelectorAll('.table-row-data'));
        
        // Toggle direction
        const currentDir = sortDirections[colIndex] === 'asc' ? 'desc' : 'asc';
        sortDirections[colIndex] = currentDir;

        // Reset icon styling for all column headers
        document.querySelectorAll('[data-sort-icon]').forEach((svg, idx) => {
            if (idx === colIndex) {
                svg.classList.remove('text-gray-400');
                svg.classList.add('text-[#4F6F52]');
                svg.setAttribute('viewBox', '0 0 24 24');
                if (currentDir === 'asc') {
                    svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />';
                } else {
                    svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />';
                }
            } else {
                svg.classList.remove('text-[#4F6F52]');
                svg.classList.add('text-gray-400');
                svg.setAttribute('viewBox', '0 0 24 24');
                svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />';
            }
        });

        rows.sort((rowA, rowB) => {
            const valA = getCellValue(rowA, colIndex);
            const valB = getCellValue(rowB, colIndex);

            if (isNumeric) {
                const numA = parseFloat(valA.replace(/[^0-9.-]+/g, '')) || 0;
                const numB = parseFloat(valB.replace(/[^0-9.-]+/g, '')) || 0;
                return currentDir === 'asc' ? numA - numB : numB - numA;
            } else {
                return currentDir === 'asc'
                    ? valA.localeCompare(valB, undefined, {numeric: true, sensitivity: 'base'})
                    : valB.localeCompare(valA, undefined, {numeric: true, sensitivity: 'base'});
            }
        });

        const noMatchesRow = document.getElementById('noMatchesRow');
        rows.forEach(row => {
            tbody.insertBefore(row, noMatchesRow);
        });

        filterTable();
    }

    function resetSearch() {
        document.getElementById('tableSearch').value = '';
        document.getElementById('filterPenyuluh').value = '';
        sortDirections = {};

        document.querySelectorAll('[data-sort-icon]').forEach(svg => {
            svg.classList.remove('text-[#4F6F52]');
            svg.classList.add('text-gray-400');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />';
        });

        const tbody = document.querySelector('table tbody');
        const rows = Array.from(tbody.querySelectorAll('.table-row-data'));
        rows.sort((a, b) => {
            const indexA = parseInt(a.querySelector('.text-row-index').getAttribute('data-original-index') || 0);
            const indexB = parseInt(b.querySelector('.text-row-index').getAttribute('data-original-index') || 0);
            return indexA - indexB;
        });

        const noMatchesRow = document.getElementById('noMatchesRow');
        rows.forEach(row => {
            tbody.insertBefore(row, noMatchesRow);
        });

        filterTable();
    }
</script>
@endpush
