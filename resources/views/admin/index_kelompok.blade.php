@extends('layouts.app')

@section('title', 'Manajemen Kelompok Binaan')

@section('content')

{{-- ===== SUCCESS POPUP ===== --}}
@if(session('success'))
<div id="successPopup" class="fixed inset-0 z-[999] flex items-center justify-center bg-black/50 backdrop-blur-sm">
    <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-sm w-full mx-4 text-center animate-in zoom-in duration-300">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <h3 class="text-xl font-extrabold text-[#1A3636] mb-2">Berhasil!</h3>
        <p class="text-gray-500 text-sm mb-6">{{ session('success') }}</p>
        <button onclick="document.getElementById('successPopup').remove()"
            class="w-full px-6 py-3 bg-[#1A3636] text-white font-bold rounded-2xl hover:bg-[#4F6F52] transition-all">
            OK, Tutup
        </button>
    </div>
</div>
@endif

<!-- Header Section -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h3 class="text-2xl font-bold text-[#1A3636]">Data Kelompok Binaan</h3>
        <p class="text-sm text-gray-500 mt-1">Kelola data kelompok tani hutan (KTH) dan perhutanan sosial (KPS).</p>
    </div>

    <a href="{{ route('kelompok.create') }}"
       class="bg-[#4F6F52] text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-[#1A3636] transition-all duration-300 shadow-lg shadow-[#4F6F52]/20 flex items-center gap-2 group">
        <div class="bg-white/20 p-1 rounded-lg group-hover:bg-white/30 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
        </div>
        Tambah Kelompok
    </a>
</div>




<!-- Search & Filter Card -->
<div class="bg-white rounded-3xl p-6 mb-8 border border-gray-100 shadow-sm transition-all duration-500 hover:shadow-md">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        <!-- Search Input -->
        <div class="sm:col-span-2 md:col-span-3 lg:col-span-2 relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input type="text" id="tableSearch" oninput="filterTable()" placeholder="Cari kelompok, ketua, email, contact person, alamat, legalitas..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-xs text-gray-700 font-semibold shadow-sm transition-all duration-300">
        </div>
        
        <!-- Filter Jenis Kelompok -->
        <div>
            <select id="filterJenisKelompok" onchange="filterTable()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-xs text-gray-600 font-bold cursor-pointer shadow-sm transition-all duration-300">
                <option value="">Semua Jenis Kelompok</option>
                @php
                    $registeredJenis = $users->pluck('kelompokUsaha.jenis_kelompok_binaan')->filter()->unique()->values();
                @endphp
                @foreach($registeredJenis as $jenis)
                    <option value="{{ $jenis }}">{{ $jenis }}</option>
                @endforeach
            </select>
        </div>

        <!-- Filter Lembaga -->
        <div>
            <select id="filterLembaga" onchange="filterTable()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-xs text-gray-600 font-bold cursor-pointer shadow-sm transition-all duration-300">
                <option value="">Semua Lembaga</option>
                @foreach($filterLembagas as $lembaga)
                    <option value="{{ $lembaga->lembaga_id }}">{{ $lembaga->nama_lembaga }}</option>
                @endforeach
            </select>
        </div>
        
        <!-- Filter Penyuluh -->
        <div>
            <select id="filterPenyuluh" onchange="filterTable()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-xs text-gray-600 font-bold cursor-pointer shadow-sm transition-all duration-300">
                <option value="">Semua Penyuluh</option>
                @foreach($filterPenyuluhs as $penyuluh)
                    <option value="{{ $penyuluh->kode_penyuluh }}">{{ $penyuluh->user->nama ?? 'Penyuluh' }}</option>
                @endforeach
            </select>
        </div>

        <!-- Filter Produk -->
        <div>
            <select id="filterProduk" onchange="filterTable()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-xs text-gray-600 font-bold cursor-pointer shadow-sm transition-all duration-300">
                <option value="">Semua Produk</option>
                @foreach($filterSubProduks as $subProd)
                    @php
                        $prodLabel = $subProd->produk->nama_produk ?? '';
                        $subLabel  = $subProd->nama_sub_produk ?? '';
                        $fullLabel = ($prodLabel && $subLabel) ? ($prodLabel . ' - ' . $subLabel) : ($prodLabel ?: $subLabel);
                    @endphp
                    @if($fullLabel)
                        <option value="sub_{{ $subProd->sub_produk_id }}">
                            {{ $fullLabel }}
                        </option>
                    @endif
                @endforeach
                @foreach($filterProduks as $prod)
                    <option value="prod_{{ $prod->produk_id }}">
                        {{ $prod->nama_produk }} (Semua Sub)
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    
    <!-- Info & Reset Row -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mt-4 pt-4 border-t border-gray-50 text-[11px] text-gray-500 font-semibold px-1">
        <div class="flex items-center gap-2">
            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span id="filteredCountInfo">Menampilkan semua data ({{ count($users) }} kelompok)</span>
        </div>
        <button onclick="resetFilters()" class="text-[#4F6F52] hover:text-[#1A3636] font-bold transition-colors flex items-center gap-1">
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
        <table class="w-full min-w-[1300px] text-sm text-left border-collapse border border-gray-200/80 rounded-2xl overflow-hidden shadow-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-700 font-bold uppercase tracking-wider text-[10px]">
                    <th onclick="sortTable(0, true)" class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold cursor-pointer hover:bg-gray-100/70 active:bg-gray-200/50 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>No</span>
                            <svg data-sort-icon="0" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">Foto</th>
                    <th onclick="sortTable(2, false)" class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold cursor-pointer hover:bg-gray-100/70 active:bg-gray-200/50 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Nama Kelompok</span>
                            <svg data-sort-icon="2" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th onclick="sortTable(3, false)" class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold cursor-pointer hover:bg-gray-100/70 active:bg-gray-200/50 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Ketua / Email</span>
                            <svg data-sort-icon="3" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th onclick="sortTable(4, false)" class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold cursor-pointer hover:bg-gray-100/70 active:bg-gray-200/50 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Contact Person</span>
                            <svg data-sort-icon="4" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th onclick="sortTable(5, false)" class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold cursor-pointer hover:bg-gray-100/70 active:bg-gray-200/50 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Produk</span>
                            <svg data-sort-icon="5" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th onclick="sortTable(6, false)" class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold cursor-pointer hover:bg-gray-100/70 active:bg-gray-200/50 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Alamat</span>
                            <svg data-sort-icon="6" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th onclick="sortTable(7, false)" class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold cursor-pointer hover:bg-gray-100/70 active:bg-gray-200/50 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Penyuluh</span>
                            <svg data-sort-icon="7" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th onclick="sortTable(8, false)" class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold cursor-pointer hover:bg-gray-100/70 active:bg-gray-200/50 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Jenis Kelompok</span>
                            <svg data-sort-icon="8" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th onclick="sortTable(9, false)" class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold cursor-pointer hover:bg-gray-100/70 active:bg-gray-200/50 transition-colors select-none group/th">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Lembaga</span>
                            <svg data-sort-icon="9" xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400 group-hover/th:text-gray-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $index => $user)
                @php
                    $kUsaha = $user->kelompokUsaha;
                    $prodFilterValues = [];
                    if ($kUsaha) {
                        foreach ($kUsaha->subProduks as $sp) {
                            $prodFilterValues[] = 'sub_' . $sp->sub_produk_id;
                            if ($sp->produk_id) {
                                $prodFilterValues[] = 'prod_' . $sp->produk_id;
                            }
                            if ($sp->nama_sub_produk) {
                                $prodFilterValues[] = strtolower($sp->nama_sub_produk);
                            }
                            if ($sp->produk && $sp->produk->nama_produk) {
                                $prodFilterValues[] = strtolower($sp->produk->nama_produk);
                            }
                        }
                    }
                @endphp
                <tr class="hover:bg-gray-50/80 transition-all duration-300 group table-row-data"
                    data-jenis-kelompok="{{ $user->kelompokUsaha->jenis_kelompok_binaan ?? '' }}"
                    data-lembaga-id="{{ $user->kelompokUsaha->lembaga_id ?? '' }}"
                    data-penyuluh-id="{{ $user->kelompokUsaha->penyuluh->kode_penyuluh ?? '' }}"
                    data-produk-ids="{{ json_encode(array_values(array_unique($prodFilterValues))) }}"
                    data-search-text="{{ strtolower($user->kelompokUsaha->nama_usaha ?? '') }} {{ strtolower($user->nama ?? '') }} {{ strtolower($user->email ?? '') }} {{ strtolower($user->contact_person ?? '') }} {{ strtolower(implode(' ', $user->kelompokUsaha->daftar_produk ?? [])) }} {{ strtolower($user->kelompokUsaha->formatted_alamat ?? '') }} {{ strtolower($user->kelompokUsaha->penyuluh->user->nama ?? '') }} {{ strtolower($user->kelompokUsaha->jenis_kelompok_binaan ?? '') }} {{ strtolower($user->kelompokUsaha->skema ?? '') }} {{ strtolower($user->kelompokUsaha->lembaga->nama_lembaga ?? '') }} {{ strtolower($user->kelompokUsaha->legalitas_perizinan ?? '') }}">
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-400 font-medium text-row-index" data-original-index="{{ $index }}">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="relative w-10 h-10 rounded-full overflow-hidden border border-gray-100 shadow-sm transition-transform duration-300 hover:scale-105 hover:shadow-md">
                            <img 
                                src="{{ $user->foto_profile 
                                    ? asset('storage/' . $user->foto_profile) 
                                    : 'https://ui-avatars.com/api/?name=' . urlencode($user->kelompokUsaha->nama_usaha ?? $user->nama) . '&background=4F6F52&color=fff' }}"
                                class="w-full h-full object-cover"
                                alt="Foto {{ $user->nama }}"
                            >
                        </div>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <button type="button" onclick="openDetailModal({{ json_encode($user) }}, {{ json_encode($user->kelompokUsaha) }})" class="text-left font-bold text-gray-700 hover:text-[#4F6F52] transition-colors focus:outline-none">
                            {{ $user->kelompokUsaha->nama_usaha ?? '-' }}
                        </button>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex flex-col">
                            <span class="font-bold text-gray-700 text-xs">{{ $user->nama }}</span>
                            <span class="text-[9px] text-gray-400 font-mono tracking-tight">{{ $user->email }}</span>
                        </div>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-600 text-xs">
                        {{ $user->contact_person ?? '-' }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex flex-col gap-0.5 text-xs text-gray-700 font-medium">
                            @foreach($user->kelompokUsaha->daftar_produk as $prodName)
                                <span>{{ $prodName }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-500 text-xs max-w-[200px]">
                        <span class="line-clamp-2">{{ $user->kelompokUsaha->formatted_alamat }}</span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-600 text-xs">
                        {{ $user->kelompokUsaha->penyuluh->user->nama ?? 'Belum Ditentukan' }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-xs font-semibold text-gray-700">{{ $user->kelompokUsaha->jenis_kelompok_binaan ?? '-' }}</span>
                            @if(($user->kelompokUsaha->skema ?? null))
                            <span class="text-[10px] text-gray-400">Skema: {{ $user->kelompokUsaha->skema }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-600 text-xs font-semibold">
                        {{ $user->kelompokUsaha->lembaga->nama_lembaga ?? '-' }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex justify-center gap-2">
                            <button onclick="openDetailModal({{ json_encode($user) }}, {{ json_encode($user->kelompokUsaha) }})"
                               class="w-9 h-9 flex items-center justify-center text-gray-500 bg-gray-50 hover:bg-gray-500 hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Lihat Detail">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                            <button onclick="openEditModal({{ json_encode($user) }}, {{ json_encode($user->kelompokUsaha) }})"
                               class="w-9 h-9 flex items-center justify-center text-amber-600 bg-amber-50 hover:bg-amber-500 hover:text-white rounded-xl transition-all duration-300 shadow-sm border border-amber-200/60" title="Edit Data">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                            </button>
                            <button onclick="openDeleteModal('{{ $user->user_id }}', '{{ $user->kelompokUsaha->nama_usaha ?? $user->nama }}')"
                               class="w-9 h-9 flex items-center justify-center text-red-600 bg-red-50 hover:bg-red-600 hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Hapus Data">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="empty-row-fallback">
                    <td colspan="11" class="text-center py-20 text-gray-400 border border-gray-200/60 italic">Belum ada data kelompok binaan</td>
                </tr>
                @endforelse
                <tr id="noMatchesRow" class="hidden">
                    <td colspan="11" class="text-center py-20 text-gray-400 border border-gray-200/60 italic">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Tidak ada data kelompok binaan yang cocok dengan pencarian / filter Anda.</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Container -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden transition-opacity duration-300 bg-black/30 backdrop-blur-[2.5px]" style="-webkit-backdrop-filter: blur(2.5px); backdrop-filter: blur(2.5px);"></div>

<!-- Modal Detail -->
<div id="modalDetail" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 bg-black/30 backdrop-blur-[2.5px]" style="-webkit-backdrop-filter: blur(2.5px); backdrop-filter: blur(2.5px);">
    <div class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">

        {{-- Header dark green - same vibe as modalTambah --}}
        <div class="relative bg-[#1A3636] px-7 pt-6 pb-5">
            <span class="text-[10px] font-black uppercase tracking-[0.18em] text-[#97c27b] block mb-1">Manajemen Kelompok Binaan</span>
            <h3 class="text-lg font-extrabold text-white tracking-tight">Detail Profil Kelompok</h3>
            <p class="text-xs text-white/50 mt-0.5">Informasi lengkap kelompok tani hutan atau kelompok perhutanan sosial</p>
            <button onclick="closeModal('modalDetail')" class="absolute top-5 right-5 w-8 h-8 flex items-center justify-center rounded-full bg-white/15 hover:bg-white/25 transition-all text-white/80 hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>

            {{-- Foto Profil & Foto Produk inside header --}}
            <div class="flex items-center gap-5 mt-5">
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-white/30 shadow-lg bg-white/10">
                        <img id="detail_foto" src="" alt="Foto Profil" class="w-full h-full object-cover">
                    </div>
                    <span class="text-[9px] uppercase font-bold text-white/50 mt-1.5 tracking-wider">Foto Ketua</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-xl overflow-hidden border-2 border-white/30 shadow-lg bg-white/10">
                        <img id="detail_foto_produk" src="" alt="Foto Produk" class="w-full h-full object-cover">
                    </div>
                    <span class="text-[9px] uppercase font-bold text-white/50 mt-1.5 tracking-wider">Foto Produk</span>
                </div>
                <div class="ml-2">
                    <p id="detail_nama_kelompok_header" class="text-white font-extrabold text-base leading-tight"></p>
                    <p id="detail_jenis_kelompok_header" class="text-[#97c27b] text-xs font-semibold mt-0.5"></p>
                </div>
            </div>
        </div>

        {{-- Body: 3 kolom info --}}
        <div class="px-7 py-5 grid grid-cols-3 gap-6 text-sm">

            {{-- Kolom 1: Akun Ketua --}}
            <div class="space-y-3.5">
                <h4 class="text-[9px] font-black text-[#4F6F52] uppercase tracking-[0.2em] pb-2.5 border-b border-gray-100">Akun Ketua</h4>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-0.5">Nama Ketua</p>
                    <p id="detail_nama" class="font-semibold text-gray-800 text-xs"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-0.5">Email</p>
                    <p id="detail_email" class="font-semibold text-gray-800 text-xs break-all"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-0.5">Contact Person</p>
                    <p id="detail_contact_person" class="font-semibold text-gray-800 text-xs"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-0.5">Penyuluh Pendamping</p>
                    <p id="detail_penyuluh" class="font-semibold text-gray-800 text-xs"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-1">Produk yang Dikelola</p>
                    <div id="detail_produk_list" class="flex flex-wrap gap-1"></div>
                </div>
            </div>

            {{-- Kolom 2: Info Kelompok --}}
            <div class="space-y-3.5">
                <h4 class="text-[9px] font-black text-[#4F6F52] uppercase tracking-[0.2em] pb-2.5 border-b border-gray-100">Informasi Kelompok</h4>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-0.5">Nama Kelompok</p>
                    <p id="detail_nama_kelompok" class="font-semibold text-gray-800 text-xs"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-0.5">Jenis Kelompok</p>
                    <p id="detail_jenis_kelompok" class="font-semibold text-gray-800 text-xs"></p>
                </div>
                <div id="detail_skema_container">
                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-0.5">Skema</p>
                    <p id="detail_skema" class="font-semibold text-gray-800 text-xs"></p>
                </div>
                <div id="detail_kode_tambahan_container">
                    <p id="detail_kode_tambahan_label" class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-0.5"></p>
                    <p id="detail_kode_tambahan_val" class="font-semibold text-gray-800 text-xs"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-0.5">Nomor SK</p>
                    <p id="detail_legalitas_perizinan" class="font-semibold text-gray-800 text-xs"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-0.5">Tahun Berdiri</p>
                    <p id="detail_tahun_berdiri" class="font-semibold text-gray-800 text-xs"></p>
                </div>
            </div>

            {{-- Kolom 3: Alamat & Deskripsi --}}
            <div class="space-y-3.5">
                <h4 class="text-[9px] font-black text-[#4F6F52] uppercase tracking-[0.2em] pb-2.5 border-b border-gray-100">Alamat & Deskripsi</h4>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-0.5">Alamat Lengkap</p>
                    <p id="detail_alamat_lengkap" class="font-semibold text-gray-800 whitespace-pre-line text-xs leading-relaxed"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400 mb-0.5">Deskripsi Kelompok</p>
                    <p id="detail_deskripsi" class="font-semibold text-gray-800 whitespace-pre-line text-xs leading-relaxed"></p>
                </div>
            </div>
        </div>

        {{-- Footer Buttons --}}
        <div class="px-7 pb-6 pt-4 border-t border-gray-100 flex gap-3 justify-end">
            <button type="button" onclick="closeModal('modalDetail')" class="flex-1 px-4 py-2.5 border-2 border-red-500 text-red-500 font-bold rounded-xl hover:bg-red-50 transition-all text-xs">Tutup</button>
            <button type="button" onclick="closeModal('modalDetail'); openEditModal(window.detailUser, window.detailKelompok);" class="flex-[2] px-4 py-2.5 bg-[#1A3636] text-white font-bold rounded-xl hover:bg-[#4F6F52] transition-all shadow-lg shadow-[#1A3636]/20 text-xs">Edit Profil</button>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 bg-black/30 backdrop-blur-[2.5px]" style="-webkit-backdrop-filter: blur(2.5px); backdrop-filter: blur(2.5px);">
    <div class="bg-white w-full max-w-[95vw] xl:max-w-[1600px] rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        {{-- Header --}}
        <div class="relative bg-[#1A3636] px-7 pt-6 pb-5">
            <span class="text-[10px] font-black uppercase tracking-[0.18em] text-[#97c27b] block mb-1">Manajemen Kelompok Binaan</span>
            <h3 class="text-lg font-extrabold text-white tracking-tight">Edit Data Kelompok</h3>
            <p class="text-xs text-white/50 mt-0.5">Perbarui informasi kelompok yang sudah terdaftar</p>
            <button onclick="closeModal('modalEdit')" class="absolute top-5 right-5 w-8 h-8 flex items-center justify-center rounded-full bg-white/15 hover:bg-white/25 transition-all text-white/80 hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form id="formEdit" action="" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-3 gap-6">
                <!-- Col 1: Update Akun Ketua -->
                <div class="space-y-3">
                    {{-- Foto Profil Circular Upload Edit --}}
                    <div class="flex items-center gap-3.5 pb-3 border-b border-gray-100">
                        <div class="relative group shrink-0">
                            <div class="w-20 h-20 rounded-full overflow-hidden border-2 border-blue-500 shadow-md bg-gray-50 flex items-center justify-center cursor-pointer">
                                <img id="edit-foto-preview" src="https://ui-avatars.com/api/?name=Kelompok&background=2563eb&color=fff" alt="Foto Profil" class="w-full h-full object-cover">
                            </div>
                            <label for="edit_foto_profil_input" class="absolute inset-0 rounded-full flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                                </svg>
                            </label>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-xs font-bold text-gray-500 uppercase">Foto Profil Ketua</span>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="text-[10px] text-gray-400 font-semibold leading-tight">Klik gambar untuk ganti</span>
                                <button type="button" id="btn-hapus-foto-edit" class="text-[10px] text-red-500 hover:text-red-700 font-semibold hidden">| Hapus</button>
                            </div>
                        </div>
                        <input type="file" id="edit_foto_profil_input" name="foto_profile" accept="image/jpg,image/jpeg,image/png,image/webp" class="hidden">
                        <input type="hidden" name="hapus_foto" id="edit_hapus_foto_input" value="0">
                    </div>

                    <h4 class="text-[9px] font-black text-blue-600 uppercase tracking-[0.2em]">Update Akun Ketua</h4>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Nama Ketua</label>
                        <input type="text" name="nama" id="edit_nama" required class="w-full px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Email</label>
                        <input type="email" name="email" id="edit_email" required class="w-full px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Password Baru (Opsional)</label>
                        <div class="relative">
                            <input type="password" id="edit_password" name="password" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah" class="w-full pl-3 pr-10 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs">
                            <button type="button" onclick="togglePasswordVisibility('edit_password', this)" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-blue-600 focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 eye-open" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 eye-closed hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Konfirmasi Password Baru</label>
                        <div class="relative">
                            <input type="password" id="edit_password_confirmation" name="password_confirmation" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah" class="w-full pl-3 pr-10 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs">
                            <button type="button" onclick="togglePasswordVisibility('edit_password_confirmation', this)" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-blue-600 focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 eye-open" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 eye-closed hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Contact Person</label>
                        <input type="text" name="contact_person" id="edit_contact_person" placeholder="Contoh: 081234567890" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs">
                    </div>
                </div>

                <!-- Col 2: Update Data Kelompok -->
                <div class="space-y-3">
                    <h4 class="text-[9px] font-black text-blue-600 uppercase tracking-[0.2em] pb-3 border-b border-gray-100">Update Data Kelompok</h4>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Nama Kelompok</label>
                        <input type="text" name="nama_usaha" id="edit_nama_usaha" required class="w-full px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Nomor SK</label>
                        <input type="text" name="legalitas_perizinan" id="edit_legalitas_perizinan" required placeholder="Contoh: SK.123/MENLHK/..." class="w-full px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Tahun Berdiri</label>
                        <input type="date" name="tahun_berdiri" id="edit_tahun_berdiri" required class="w-full px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs text-gray-700">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Jenis Kelompok</label>
                        <select name="jenis_kelompok_binaan" id="edit_jenis_kelompok_binaan" required class="w-full px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs">
                            <option value="KPS (Kelompok Perhutanan Sosial)">KPS (Kelompok Perhutanan Sosial)</option>
                            <option value="KTH (Kelompok Tani Hutan)">KTH (Kelompok Tani Hutan)</option>
                        </select>
                    </div>

                    <!-- KPS fields edit -->
                    <div id="edit_kps_fields" class="hidden space-y-3">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Skema</label>
                            <select name="skema" id="edit_skema" class="w-full px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs">
                                <option value="">-- Pilih Skema --</option>
                                <option value="HD/HN">HD/HN (Hutan Desa / Hutan Nagari)</option>
                                <option value="HKm">HKm (Hutan Kemasyarakatan)</option>
                                <option value="HTR">HTR (Hutan Tanaman Rakyat)</option>
                                <option value="HA">HA (Hutan Adat)</option>
                                <option value="KK">KK (Kemitraan Kehutanan)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Lembaga</label>
                            <select name="kode_lembaga" id="edit_kode_lembaga" class="w-full px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs">
                                <option value="">-- Pilih Lembaga --</option>
                                @foreach($lembagas as $lembaga)
                                    <option value="{{ $lembaga->kode_lembaga }}">
                                        {{ $lembaga->nama_lembaga }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- KTH fields edit -->
                    <div id="edit_kth_fields" class="hidden space-y-3">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Kode Penyuluh</label>
                            <select name="kode_penyuluh" id="edit_kode_penyuluh" class="w-full px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs">
                                <option value="">-- Pilih Penyuluh --</option>
                                @foreach($penyuluhs as $penyuluh)
                                    <option value="{{ $penyuluh->kode_penyuluh }}">
                                        {{ $penyuluh->user->nama ?? 'Penyuluh' }} ({{ $penyuluh->kode_penyuluh }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <div class="flex justify-between items-center mb-1">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Produk yang Dikelola</label>
                            <button type="button" id="btn_edit_add_product" onclick="addProductRow('edit')" class="text-[9px] bg-blue-50/20 hover:bg-blue-100/20 text-blue-600 border border-blue-200/50 font-black px-2 py-0.5 rounded transition-all">+ Tambah</button>
                        </div>
                        <div id="edit_products_container" class="space-y-2 max-h-48 overflow-y-auto pr-1">
                            <!-- Injected dynamically -->
                        </div>
                    </div>
                </div>

                <!-- Col 3: Alamat Lengkap -->
                <div class="space-y-3">
                    <h4 class="text-[9px] font-black text-blue-600 uppercase tracking-[0.2em] pb-3 border-b border-gray-100">Alamat Lengkap</h4>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Provinsi</label>
                            <select id="edit_provinsi" name="provinsi" required class="w-full px-2.5 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-[11px]">
                                <option value="">Provinsi</option>
                            </select>
                            <input type="hidden" name="provinsi_nama" id="edit_provinsi_nama">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Kabupaten</label>
                            <select id="edit_kabupaten" name="kabupaten" required class="w-full px-2.5 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-[11px]">
                                <option value="">Kabupaten</option>
                            </select>
                            <input type="hidden" name="kabupaten_nama" id="edit_kabupaten_nama">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Kecamatan</label>
                            <select id="edit_kecamatan" name="kecamatan" required class="w-full px-2.5 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-[11px]">
                                <option value="">Kecamatan</option>
                            </select>
                            <input type="hidden" name="kecamatan_nama" id="edit_kecamatan_nama">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-0.5">Desa</label>
                            <select id="edit_desa" name="desa" required class="w-full px-2.5 py-1.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-[11px]">
                                <option value="">Desa</option>
                            </select>
                            <input type="hidden" name="desa_nama" id="edit_desa_nama">
                        </div>
                    </div>
                    <div class="space-y-3 pt-1">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Detail Alamat</label>
                            <textarea name="alamat_detail" id="edit_alamat_detail" required class="w-full px-3 py-2 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs h-[75px] resize-none" placeholder="Nama jalan, nomor rumah, RT/RW, dll."></textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Deskripsi Kelompok</label>
                            <textarea name="deskripsi" id="edit_deskripsi" class="w-full px-3 py-2 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-xs h-[75px] resize-none" placeholder="Deskripsi kelompok binaan..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-4 border-t border-gray-100 mt-4 justify-end">
                <button type="button" onclick="closeModal('modalEdit')" class="flex-1 px-4 py-2.5 border-2 border-red-500 text-red-500 font-bold rounded-xl hover:bg-red-50 transition-all text-xs">Batal</button>
                <button type="submit" class="flex-[2] px-4 py-2.5 bg-[#1A3636] text-white font-bold rounded-xl hover:bg-[#4F6F52] transition-all shadow-lg shadow-[#1A3636]/20 text-xs">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Delete -->
<div id="modalDelete" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 bg-black/30 backdrop-blur-[2.5px]" style="-webkit-backdrop-filter: blur(2.5px); backdrop-filter: blur(2.5px);">
    <div class="bg-white w-full max-w-sm rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-8 text-center">
            <div class="w-20 h-20 bg-red-50 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Hapus Kelompok Binaan?</h3>
            <p class="text-gray-500 text-sm mb-8 px-4">Seluruh data kelompok <span id="delete_name" class="font-bold text-gray-800"></span> akan dihapus dari sistem.</p>
            
            <form id="formDelete" action="" method="POST" class="flex gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModal('modalDelete')" class="flex-1 px-6 py-3 border border-gray-300 text-gray-500 font-bold rounded-2xl hover:bg-gray-50 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-6 py-3 bg-red-600 text-white font-bold rounded-2xl hover:bg-red-700 transition-all shadow-lg shadow-red-600/20">Hapus</button>
            </form>
        </div>
    </div>
</div>

<template id="product-row-template">
    <div class="flex items-start gap-2 bg-gray-50 p-2 rounded-xl border border-gray-100 relative group product-row">
        <div class="flex-1 space-y-1">
            <select name="products[INDEX][sub_produk_id]" required class="w-full px-2 py-1 bg-white border border-gray-200 rounded-lg text-xs font-semibold outline-none sub-produk-select">
                <option value="">-- Pilih Produk --</option>
                @foreach($subProduks as $subProd)
                    @if(!$subProd->produk || $subProd->produk->aturan_pelaporan !== 'semua_sub_produk')
                        <option value="sub_{{ $subProd->sub_produk_id }}">
                            @if($subProd->nama_sub_produk)
                                {{ $subProd->produk->nama_produk ?? '' }} - {{ $subProd->nama_sub_produk }}
                            @else
                                {{ $subProd->produk->nama_produk ?? '' }}
                            @endif
                        </option>
                    @endif
                @endforeach
                @foreach($produks as $prod)
                    @if($prod->aturan_pelaporan === 'semua_sub_produk' && $prod->subProduks->count() > 0)
                        <option value="prod_{{ $prod->produk_id }}">{{ $prod->nama_produk }}</option>
                    @endif
                @endforeach
            </select>
            <div class="flex items-center gap-2.5 mt-1 pb-1">
                <div class="w-12 h-12 rounded-lg overflow-hidden border border-gray-200 bg-white shrink-0 flex items-center justify-center shadow-sm">
                    <img class="w-full h-full object-cover row-preview-img" src="https://ui-avatars.com/api/?name=P&background=4F6F52&color=fff">
                </div>
                <input type="file" name="products[INDEX][foto_produk]" accept="image/*" class="row-file-input text-xs text-gray-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:bg-gray-100 hover:file:bg-gray-200 file:text-gray-700 file:font-bold w-full overflow-hidden cursor-pointer">
            </div>
        </div>
        <button type="button" onclick="removeProductRow(this)" class="text-red-400 hover:text-red-600 self-center p-1 font-bold text-xs" title="Hapus Produk">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>
</template>

@endsection

@push('scripts')
<script>
    // Preview upload foto pada modal Tambah
    const tambahFotoInput = document.getElementById('tambah_foto_profil_input');
    const tambahFotoPreview = document.getElementById('tambah-foto-preview');
    tambahFotoInput?.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                tambahFotoPreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Preview upload foto produk pada modal Tambah
    const tambahFotoProdukInput = document.getElementById('tambah_foto_produk_input');
    const tambahFotoProdukPreview = document.getElementById('tambah-foto-produk-preview');
    tambahFotoProdukInput?.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                tambahFotoProdukPreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Preview upload foto produk pada modal Edit
    const editFotoProdukInput = document.getElementById('edit_foto_produk_input');
    const editFotoProdukPreview = document.getElementById('edit-foto-produk-preview');
    editFotoProdukInput?.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                editFotoProdukPreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Preview upload foto pada modal Edit
    const editFotoInput = document.getElementById('edit_foto_profil_input');
    const editFotoPreview = document.getElementById('edit-foto-preview');
    const editHapusFotoInput = document.getElementById('edit_hapus_foto_input');
    const btnHapusFotoEdit = document.getElementById('btn-hapus-foto-edit');

    editFotoInput?.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                editFotoPreview.src = e.target.result;
                editHapusFotoInput.value = '0';
                btnHapusFotoEdit.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    btnHapusFotoEdit?.addEventListener('click', function () {
        if (confirm('Yakin ingin menghapus foto profil kelompok ini?')) {
            const namaKelompok = document.getElementById('edit_nama_usaha').value || 'Kelompok';
            editFotoPreview.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(namaKelompok)}&background=2563eb&color=fff`;
            editFotoInput.value = '';
            editHapusFotoInput.value = '1';
            btnHapusFotoEdit.classList.add('hidden');
        }
    });

    // Conditional visibility untuk Tambah Modal
    const createJenis = document.getElementById('create_jenis_kelompok_binaan');
    const createKthFields = document.getElementById('create_kth_fields');
    const createKpsFields = document.getElementById('create_kps_fields');
    const createKodePenyuluh = document.getElementById('create_kode_penyuluh');
    const createKodeLembaga = document.getElementById('create_kode_lembaga');
    const createSkema = document.getElementById('create_skema');

    createJenis?.addEventListener('change', function() {
        toggleFields(this.value, createKthFields, createKpsFields, createKodePenyuluh, createKodeLembaga, createSkema);
    });

    // Conditional visibility untuk Edit Modal
    const editJenis = document.getElementById('edit_jenis_kelompok_binaan');
    const editKthFields = document.getElementById('edit_kth_fields');
    const editKpsFields = document.getElementById('edit_kps_fields');
    const editKodePenyuluh = document.getElementById('edit_kode_penyuluh');
    const editKodeLembaga = document.getElementById('edit_kode_lembaga');
    const editSkema = document.getElementById('edit_skema');

    editJenis?.addEventListener('change', function() {
        toggleFields(this.value, editKthFields, editKpsFields, editKodePenyuluh, editKodeLembaga, editSkema);
    });

    function toggleFields(value, kthContainer, kpsContainer, penyuluhInput, lembagaInput, skemaSelect) {
        const btnAddProduct = document.getElementById('btn_edit_add_product');
        const isKPS = value.includes('KPS');

        if (btnAddProduct) {
            btnAddProduct.classList.toggle('hidden', isKPS);
            if (isKPS) {
                const container = document.getElementById('edit_products_container');
                if (container) {
                    while (container.children.length > 1) {
                        container.removeChild(container.lastElementChild);
                    }
                }
            }
        }

        if (value.includes('KTH')) {
            kthContainer.classList.remove('hidden');
            kpsContainer.classList.add('hidden');
            penyuluhInput.required = true;
            lembagaInput.required = false;
            skemaSelect.required = false;
        } else if (value.includes('KPS')) {
            kpsContainer.classList.remove('hidden');
            kthContainer.classList.add('hidden');
            penyuluhInput.required = false;
            lembagaInput.required = true;
            skemaSelect.required = true;
        } else {
            kthContainer.classList.add('hidden');
            kpsContainer.classList.add('hidden');
            penyuluhInput.required = false;
            lembagaInput.required = false;
            skemaSelect.required = false;
        }
    }

    let rowCounter = 0;

    function addProductRow(type) {
        const container = document.getElementById(type + '_products_container');
        if (!container) return;

        const template = document.getElementById('product-row-template');
        if (!template) return;

        const clone = template.content.cloneNode(true);
        const row = clone.querySelector('.product-row');
        
        const index = rowCounter++;
        row.dataset.index = index;

        const select = row.querySelector('.sub-produk-select');
        select.name = `products[${index}][sub_produk_id]`;
        
        const fileInput = row.querySelector('.row-file-input');
        fileInput.name = `products[${index}][foto_produk]`;

        const previewImg = row.querySelector('.row-preview-img');
        if (type === 'create') {
            select.classList.add('focus:ring-[#4F6F52]', 'focus:border-[#4F6F52]', 'py-1.5', 'bg-gray-50', 'border-gray-100', 'rounded-xl', 'w-full', 'px-3', 'outline-none', 'text-xs');
            previewImg.src = `https://ui-avatars.com/api/?name=P&background=4F6F52&color=fff`;
            fileInput.classList.add('file:bg-[#4F6F52]/10', 'file:text-[#4F6F52]', 'hover:file:bg-[#4F6F52]/20');
        } else {
            select.classList.add('focus:ring-blue-500', 'focus:border-blue-500', 'py-1.5', 'bg-gray-50', 'border-gray-100', 'rounded-xl', 'w-full', 'px-3', 'outline-none', 'text-xs');
            previewImg.src = `https://ui-avatars.com/api/?name=P&background=2563eb&color=fff`;
            fileInput.classList.add('file:bg-blue-500/10', 'file:text-blue-500', 'hover:file:bg-blue-500/20');
        }

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        container.appendChild(row);
        return row;
    }

    function removeProductRow(button) {
        const row = button.closest('.product-row');
        const container = row.parentNode;
        
        if (container.id === 'create_products_container' && container.querySelectorAll('.product-row').length <= 1) {
            alert('Minimal satu produk harus didaftarkan.');
            return;
        }

        row.remove();
    }

    function openModal(id) {
        const overlay = document.getElementById('modalOverlay');
        const modal = document.getElementById(id);
        const content = modal.querySelector('.modal-content');

        overlay.classList.remove('hidden');
        modal.classList.remove('hidden');
        // Tambahkan flex ke SEMUA modal supaya items-center justify-center bekerja
        modal.classList.add('flex');

        if (id === 'modalTambah') {
            const container = document.getElementById('create_products_container');
            if (container) {
                container.innerHTML = '';
                addProductRow('create');
            }
            resetPasswordFields('modalTambah');
        } else if (id === 'modalEdit') {
            resetPasswordFields('modalEdit');
        }
        
        setTimeout(() => {
            overlay.classList.remove('opacity-0');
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
        overlay.classList.add('opacity-0');

        setTimeout(() => {
            overlay.classList.add('hidden');
            modal.classList.add('hidden');
            // Lepas flex dari semua modal saat ditutup
            modal.classList.remove('flex');
        }, 300);
    }

    function openDetailModal(user, kelompok) {
        window.detailUser = user;
        window.detailKelompok = kelompok;

        document.getElementById('detail_nama_kelompok').innerText = kelompok?.nama_usaha ?? '-';
        // Header elements
        const headerNama = document.getElementById('detail_nama_kelompok_header');
        const headerJenis = document.getElementById('detail_jenis_kelompok_header');
        if (headerNama) headerNama.innerText = kelompok?.nama_usaha ?? '-';
        if (headerJenis) headerJenis.innerText = kelompok?.jenis_kelompok_binaan ?? '-';

        document.getElementById('detail_nama').innerText = user.nama;
        document.getElementById('detail_email').innerText = user.email;
        document.getElementById('detail_contact_person').innerText = user.contact_person ?? '-';
        let penyuluhName = kelompok?.penyuluh?.user?.nama ?? '-';
        if (kelompok?.penyuluh?.user?.contact_person) {
            penyuluhName += ` (CP: ${kelompok.penyuluh.user.contact_person})`;
        }
        document.getElementById('detail_penyuluh').innerText = penyuluhName;


        const produkListContainer = document.getElementById('detail_produk_list');
        if (produkListContainer) {
            produkListContainer.innerHTML = '';
            if (kelompok && kelompok.sub_produks) {
                const grouped = {};
                kelompok.sub_produks.forEach(sp => {
                    if (!grouped[sp.produk_id]) grouped[sp.produk_id] = [];
                    grouped[sp.produk_id].push(sp);
                });
                
                Object.values(grouped).forEach(subProds => {
                    const first = subProds[0];
                    const p = first.produk;
                    if (p) {
                        if (p.aturan_pelaporan === 'semua_sub_produk') {
                            const badge = document.createElement('button');
                            badge.type = 'button';
                            badge.className = 'inline-flex items-center gap-1.5 px-2 py-1 rounded-lg text-[10px] font-semibold bg-[#4F6F52]/10 text-[#1A3636] hover:bg-[#4F6F52]/25 transition-all border border-transparent focus:border-[#4F6F52] focus:outline-none';
                            const photoUrl = first.pivot?.foto_produk ? `/storage/${first.pivot.foto_produk}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(p.nama_produk)}&background=4F6F52&color=fff`;
                            badge.innerHTML = `
                                <img class="w-4 h-4 rounded object-cover" src="${photoUrl}">
                                <span>${p.nama_produk}</span>
                            `;
                            badge.onclick = () => {
                                document.getElementById('detail_foto_produk').src = photoUrl;
                            };
                            produkListContainer.appendChild(badge);
                        } else {
                            subProds.forEach(sp => {
                                const badge = document.createElement('button');
                                badge.type = 'button';
                                badge.className = 'inline-flex items-center gap-1.5 px-2 py-1 rounded-lg text-[10px] font-semibold bg-[#4F6F52]/10 text-[#1A3636] hover:bg-[#4F6F52]/25 transition-all border border-transparent focus:border-[#4F6F52] focus:outline-none';
                                const name = sp.nama_sub_produk || p.nama_produk;
                                const photoUrl = sp.pivot?.foto_produk ? `/storage/${sp.pivot.foto_produk}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=4F6F52&color=fff`;
                                badge.innerHTML = `
                                    <img class="w-4 h-4 rounded object-cover" src="${photoUrl}">
                                    <span>${name}</span>
                                `;
                                badge.onclick = () => {
                                    document.getElementById('detail_foto_produk').src = photoUrl;
                                };
                                produkListContainer.appendChild(badge);
                            });
                        }
                    } else {
                        subProds.forEach(sp => {
                            const badge = document.createElement('button');
                            badge.type = 'button';
                            badge.className = 'inline-flex items-center gap-1.5 px-2 py-1 rounded-lg text-[10px] font-semibold bg-[#4F6F52]/10 text-[#1A3636] hover:bg-[#4F6F52]/25 transition-all border border-transparent focus:border-[#4F6F52] focus:outline-none';
                            const name = sp.nama_sub_produk || '-';
                            const photoUrl = sp.pivot?.foto_produk ? `/storage/${sp.pivot.foto_produk}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=4F6F52&color=fff`;
                            badge.innerHTML = `
                                <img class="w-4 h-4 rounded object-cover" src="${photoUrl}">
                                <span>${name}</span>
                            `;
                            badge.onclick = () => {
                                document.getElementById('detail_foto_produk').src = photoUrl;
                            };
                            produkListContainer.appendChild(badge);
                        });
                    }
                });
            }
            if (produkListContainer.innerHTML === '') {
                produkListContainer.innerHTML = '<span class="text-xs text-gray-400 font-medium">-</span>';
            }
        }
        
        const jenisBinaan = kelompok?.jenis_kelompok_binaan ?? '-';
        document.getElementById('detail_jenis_kelompok').innerText = jenisBinaan;

        const detailSkemaContainer = document.getElementById('detail_skema_container');
        const detailKodeContainer = document.getElementById('detail_kode_tambahan_container');
        const detailKodeLabel = document.getElementById('detail_kode_tambahan_label');
        const detailKodeVal = document.getElementById('detail_kode_tambahan_val');

        if (jenisBinaan.includes('KPS')) {
            detailSkemaContainer.classList.remove('hidden');
            document.getElementById('detail_skema').innerText = kelompok?.skema ?? '-';
            
            detailKodeContainer.classList.remove('hidden');
            detailKodeLabel.innerText = 'Lembaga';
            let nameVal = kelompok?.lembaga?.nama_lembaga ?? '-';
            detailKodeVal.innerText = nameVal;
        } else if (jenisBinaan.includes('KTH')) {
            detailSkemaContainer.classList.add('hidden');
            
            detailKodeContainer.classList.remove('hidden');
            detailKodeLabel.innerText = 'Kode Penyuluh';
            detailKodeVal.innerText = kelompok?.penyuluh?.kode_penyuluh ?? '-';
        } else {
            detailSkemaContainer.classList.add('hidden');
            detailKodeContainer.classList.add('hidden');
        }

        document.getElementById('detail_legalitas_perizinan').innerText = kelompok?.legalitas_perizinan ?? '-';
        document.getElementById('detail_tahun_berdiri').innerText = kelompok?.tahun_berdiri ?? '-';
        document.getElementById('detail_deskripsi').innerText = kelompok?.deskripsi ?? '-';

        // Tampilkan foto profil
        const detailFoto = document.getElementById('detail_foto');
        if (user.foto_profile) {
            detailFoto.src = `/storage/${user.foto_profile}`;
        } else {
            detailFoto.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(kelompok?.nama_usaha ?? user.nama)}&background=4F6F52&color=fff`;
        }

        // Tampilkan foto produk (pilih foto produk pertama secara default)
        const detailFotoProduk = document.getElementById('detail_foto_produk');
        const firstSubProd = kelompok?.sub_produks?.[0];
        if (firstSubProd && firstSubProd.pivot?.foto_produk) {
            detailFotoProduk.src = `/storage/${firstSubProd.pivot.foto_produk}`;
        } else {
            detailFotoProduk.src = `https://ui-avatars.com/api/?name=Produk&background=4F6F52&color=fff`;
        }

        // Format alamat lengkap agar readable
        let addressText = '-';
        if (kelompok && kelompok.alamat_lengkap) {
            try {
                const addr = typeof kelompok.alamat_lengkap === 'string' ? JSON.parse(kelompok.alamat_lengkap) : kelompok.alamat_lengkap;
                addressText = `${addr.detail ?? ''}\nDesa: ${addr.desa?.nama ?? ''}, Kec: ${addr.kecamatan?.nama ?? ''}\nKab: ${addr.kabupaten?.nama ?? ''}, Prov: ${addr.provinsi?.nama ?? ''}`;
            } catch(e) {
                addressText = kelompok.alamat_lengkap;
            }
        }
        document.getElementById('detail_alamat_lengkap').innerText = addressText;

        openModal('modalDetail');
    }

    function openEditModal(user, kelompok) {
        const form = document.getElementById('formEdit');
        form.action = `/admin/kelompok/${user.user_id}`;
        
        document.getElementById('edit_nama').value = user.nama;
        document.getElementById('edit_email').value = user.email;
        document.getElementById('edit_contact_person').value = user.contact_person ?? '';
        document.getElementById('edit_password').value = '';
        document.getElementById('edit_password_confirmation').value = '';
        
        // Reset file input dan hapus_foto state
        editFotoInput.value = '';
        editHapusFotoInput.value = '0';
        
        // Atur preview foto
        if (user.foto_profile) {
            editFotoPreview.src = `/storage/${user.foto_profile}`;
            btnHapusFotoEdit.classList.remove('hidden');
        } else {
            editFotoPreview.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(kelompok?.nama_usaha ?? user.nama)}&background=2563eb&color=fff`;
            btnHapusFotoEdit.classList.add('hidden');
        }
        
        if (kelompok) {
            document.getElementById('edit_nama_usaha').value = kelompok.nama_usaha;
            
            const jenisBinaan = kelompok.jenis_kelompok_binaan ?? '';
            document.getElementById('edit_jenis_kelompok_binaan').value = jenisBinaan;

            // Trigger change visibility
            toggleFields(jenisBinaan, editKthFields, editKpsFields, editKodePenyuluh, editKodeLembaga, editSkema);

            if (jenisBinaan.includes('KTH')) {
                document.getElementById('edit_kode_penyuluh').value = kelompok.penyuluh?.kode_penyuluh ?? '';
                document.getElementById('edit_kode_lembaga').value = '';
                document.getElementById('edit_skema').value = '';
            } else if (jenisBinaan.includes('KPS')) {
                document.getElementById('edit_kode_penyuluh').value = '';
                document.getElementById('edit_kode_lembaga').value = kelompok.lembaga?.kode_lembaga ?? '';
                document.getElementById('edit_skema').value = kelompok.skema ?? '';
            } else {
                document.getElementById('edit_kode_penyuluh').value = '';
                document.getElementById('edit_kode_lembaga').value = '';
                document.getElementById('edit_skema').value = '';
            }

            document.getElementById('edit_legalitas_perizinan').value = kelompok.legalitas_perizinan ?? '';
            document.getElementById('edit_tahun_berdiri').value = kelompok.tahun_berdiri ?? '';
            document.getElementById('edit_deskripsi').value = kelompok.deskripsi ?? '';

            const editContainer = document.getElementById('edit_products_container');
            editContainer.innerHTML = '';
            
            if (kelompok && kelompok.sub_produks && kelompok.sub_produks.length > 0) {
                const addedKeys = new Set();
                kelompok.sub_produks.forEach(sp => {
                    const key = (sp.produk && sp.produk.aturan_pelaporan === 'semua_sub_produk') 
                        ? `prod_${sp.produk_id}` 
                        : `sub_${sp.sub_produk_id}`;
                    
                    if (addedKeys.has(key)) return;
                    addedKeys.add(key);

                    // Add a row
                    const row = addProductRow('edit');
                    const select = row.querySelector('.sub-produk-select');
                    select.value = key;

                    // Set preview photo
                    const previewImg = row.querySelector('.row-preview-img');
                    if (sp.pivot && sp.pivot.foto_produk) {
                        previewImg.src = `/storage/${sp.pivot.foto_produk}`;
                    } else {
                        previewImg.src = `https://ui-avatars.com/api/?name=P&background=2563eb&color=fff`;
                    }
                });
            } else {
                addProductRow('edit');
            }
            
            let savedAddress = null;
            if (kelompok.alamat_lengkap) {
                try {
                    savedAddress = typeof kelompok.alamat_lengkap === 'string' ? JSON.parse(kelompok.alamat_lengkap) : kelompok.alamat_lengkap;
                } catch(e) {
                    savedAddress = { detail: kelompok.alamat_lengkap };
                }
            }
            initRegionSelects('edit', savedAddress);
        }
        
        openModal('modalEdit');
    }

    function initRegionSelects(prefix, savedData = null) {
        const provSelect = document.getElementById(`${prefix}_provinsi`);
        const kabSelect = document.getElementById(`${prefix}_kabupaten`);
        const kecSelect = document.getElementById(`${prefix}_kecamatan`);
        const desSelect = document.getElementById(`${prefix}_desa`);
        const detailTextarea = document.getElementById(`${prefix}_alamat_detail`);
        
        const provNamaInput = document.getElementById(`${prefix}_provinsi_nama`);
        const kabNamaInput = document.getElementById(`${prefix}_kabupaten_nama`);
        const kecNamaInput = document.getElementById(`${prefix}_kecamatan_nama`);
        const desNamaInput = document.getElementById(`${prefix}_desa_nama`);

        function resetSelect(select, placeholder) {
            select.innerHTML = `<option value="">${placeholder}</option>`;
        }

        // Load Provinsi
        fetch('/wilayah/provinsi')
            .then(res => res.json())
            .then(data => {
                resetSelect(provSelect, 'Pilih Provinsi');
                data.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.code;
                    opt.textContent = p.name;
                    provSelect.appendChild(opt);
                });

                if (savedData && savedData.provinsi) {
                    provSelect.value = savedData.provinsi.id;
                    if (provNamaInput) provNamaInput.value = savedData.provinsi.nama;
                    loadKabupaten(savedData.provinsi.id, savedData.kabupaten);
                }
            })
            .catch(err => console.error('Gagal mengambil data provinsi:', err));

        provSelect.onchange = function() {
            const val = this.value;
            const txt = this.options[this.selectedIndex].text;
            if (provNamaInput) provNamaInput.value = val ? txt : '';

            resetSelect(kabSelect, 'Pilih Kabupaten');
            resetSelect(kecSelect, 'Pilih Kecamatan');
            resetSelect(desSelect, 'Pilih Desa');
            if (val) {
                loadKabupaten(val);
            }
        };

        function loadKabupaten(provId, savedKab = null) {
            fetch(`/wilayah/kabupaten/${provId}`)
                .then(res => res.json())
                .then(data => {
                    resetSelect(kabSelect, 'Pilih Kabupaten');
                    data.forEach(k => {
                        const opt = document.createElement('option');
                        opt.value = k.code;
                        opt.textContent = k.name;
                        kabSelect.appendChild(opt);
                    });

                    if (savedKab) {
                        kabSelect.value = savedKab.id;
                        if (kabNamaInput) kabNamaInput.value = savedKab.nama;
                        loadKecamatan(savedKab.id, savedData.kecamatan);
                    }
                })
                .catch(err => console.error('Gagal mengambil data kabupaten:', err));
        }

        kabSelect.onchange = function() {
            const val = this.value;
            const txt = this.options[this.selectedIndex].text;
            if (kabNamaInput) kabNamaInput.value = val ? txt : '';

            resetSelect(kecSelect, 'Pilih Kecamatan');
            resetSelect(desSelect, 'Pilih Desa');
            if (val) {
                loadKecamatan(val);
            }
        };

        function loadKecamatan(kabId, savedKec = null) {
            fetch(`/wilayah/kecamatan/${kabId}`)
                .then(res => res.json())
                .then(data => {
                    resetSelect(kecSelect, 'Pilih Kecamatan');
                    data.forEach(k => {
                        const opt = document.createElement('option');
                        opt.value = k.code;
                        opt.textContent = k.name;
                        kecSelect.appendChild(opt);
                    });

                    if (savedKec) {
                        kecSelect.value = savedKec.id;
                        if (kecNamaInput) kecNamaInput.value = savedKec.nama;
                        loadDesa(savedKec.id, savedData.desa);
                    }
                })
                .catch(err => console.error('Gagal mengambil data kecamatan:', err));
        }

        kecSelect.onchange = function() {
            const val = this.value;
            const txt = this.options[this.selectedIndex].text;
            if (kecNamaInput) kecNamaInput.value = val ? txt : '';

            resetSelect(desSelect, 'Pilih Desa');
            if (val) {
                loadDesa(val);
            }
        };

        function loadDesa(kecId, savedDesa = null) {
            fetch(`/wilayah/desa/${kecId}`)
                .then(res => res.json())
                .then(data => {
                    resetSelect(desSelect, 'Pilih Desa');
                    data.forEach(d => {
                        const opt = document.createElement('option');
                        opt.value = d.code;
                        opt.textContent = d.name;
                        desSelect.appendChild(opt);
                    });

                    if (savedDesa) {
                        desSelect.value = savedDesa.id;
                        if (desNamaInput) desNamaInput.value = savedDesa.nama;
                    }
                })
                .catch(err => console.error('Gagal mengambil data desa:', err));
        }

        desSelect.onchange = function() {
            const val = this.value;
            const txt = this.options[this.selectedIndex].text;
            if (desNamaInput) desNamaInput.value = val ? txt : '';
        };

        if (savedData && savedData.detail && detailTextarea) {
            detailTextarea.value = savedData.detail;
        } else if (detailTextarea) {
            detailTextarea.value = '';
        }
    }

    function openDeleteModal(id, name) {
        const form = document.getElementById('formDelete');
        form.action = `/admin/kelompok/${id}`;
        document.getElementById('delete_name').innerText = name;
        openModal('modalDelete');
    }

    window.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            ['modalTambah', 'modalEdit', 'modalDelete', 'modalDetail'].forEach(id => {
                const modal = document.getElementById(id);
                if (modal && !modal.classList.contains('hidden')) {
                    closeModal(id);
                }
            });
        }
    });

    document.getElementById('modalOverlay').addEventListener('click', function () {
        ['modalTambah', 'modalEdit', 'modalDelete', 'modalDetail'].forEach(id => {
            const modal = document.getElementById(id);
            if (modal && !modal.classList.contains('hidden')) {
                closeModal(id);
            }
        });
    });

    // --- SEARCH, FILTER & SORT LOGIC ---
    let sortDirections = {};
    const totalRowsCount = document.querySelectorAll('.table-row-data').length;

    function filterTable() {
        const searchQuery = document.getElementById('tableSearch').value.toLowerCase().trim();
        const selectedJenis = document.getElementById('filterJenisKelompok').value;
        const selectedLembaga = document.getElementById('filterLembaga').value;
        const selectedPenyuluh = document.getElementById('filterPenyuluh').value;
        const selectedProduk = document.getElementById('filterProduk').value;
        
        let matchCount = 0;
        const rows = document.querySelectorAll('.table-row-data');
        
        rows.forEach(row => {
            const searchText = row.getAttribute('data-search-text') || '';
            const jenisKelompok = row.getAttribute('data-jenis-kelompok') || '';
            const lembagaId = row.getAttribute('data-lembaga-id') || '';
            const penyuluhId = row.getAttribute('data-penyuluh-id') || '';
            const produkIdsStr = row.getAttribute('data-produk-ids') || '[]';
            let produkIds = [];
            try {
                produkIds = JSON.parse(produkIdsStr);
            } catch(e) {}
            
            const matchesSearch = !searchQuery || searchText.includes(searchQuery);
            const matchesJenis = !selectedJenis || jenisKelompok === selectedJenis;
            const matchesLembaga = !selectedLembaga || lembagaId === selectedLembaga;
            const matchesPenyuluh = !selectedPenyuluh || penyuluhId === selectedPenyuluh;
            const matchesProduk = !selectedProduk || produkIds.includes(selectedProduk);
            
            if (matchesSearch && matchesJenis && matchesLembaga && matchesPenyuluh && matchesProduk) {
                row.classList.remove('hidden');
                matchCount++;
            } else {
                row.classList.add('hidden');
            }
        });
        
        // Update shown index numbers for visible rows
        let visibleIndex = 1;
        rows.forEach(row => {
            if (!row.classList.contains('hidden')) {
                const indexCell = row.querySelector('.text-row-index');
                if (indexCell) {
                    indexCell.textContent = visibleIndex.toString().padStart(2, '0');
                }
                visibleIndex++;
            }
        });
        
        // Handle "No matches" visibility
        const noMatchesRow = document.getElementById('noMatchesRow');
        if (matchCount === 0 && totalRowsCount > 0) {
            if (noMatchesRow) noMatchesRow.classList.remove('hidden');
        } else {
            if (noMatchesRow) noMatchesRow.classList.add('hidden');
        }
        
        // Update count info text
        const countInfo = document.getElementById('filteredCountInfo');
        if (countInfo) {
            if (matchCount === totalRowsCount) {
                countInfo.textContent = `Menampilkan semua data (${totalRowsCount} kelompok)`;
            } else {
                countInfo.textContent = `Menampilkan ${matchCount} dari ${totalRowsCount} kelompok`;
            }
        }
    }

    function getCellValue(row, colIndex) {
        const cell = row.cells[colIndex];
        if (!cell) return '';
        
        // Extract inner values based on column index
        if (colIndex === 2) { // Nama Kelompok
            const btn = cell.querySelector('button');
            if (btn) return btn.innerText.trim();
        }
        if (colIndex === 3) { // Ketua / Email
            const span = cell.querySelector('span');
            if (span) return span.innerText.trim();
        }
        if (colIndex === 5) { // Produk
            const span = cell.querySelector('span');
            if (span) return span.innerText.trim();
        }
        if (colIndex === 8) { // Jenis Kelompok
            const span = cell.querySelector('span');
            if (span) return span.innerText.trim();
        }
        
        return cell.innerText.trim();
    }

    function sortTable(colIndex, isNumeric = false) {
        const tbody = document.querySelector('table tbody');
        const rows = Array.from(tbody.querySelectorAll('.table-row-data'));
        
        const currentDir = sortDirections[colIndex] === 'asc' ? 'desc' : 'asc';
        sortDirections = {}; // reset all
        sortDirections[colIndex] = currentDir;
        
        // Update UI Sort Icons
        document.querySelectorAll('[data-sort-icon]').forEach(svg => {
            const iconCol = parseInt(svg.getAttribute('data-sort-icon'));
            if (iconCol === colIndex) {
                svg.classList.remove('text-gray-400');
                svg.classList.add('text-[#4F6F52]');
                if (currentDir === 'asc') {
                    svg.setAttribute('viewBox', '0 0 24 24');
                    svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />';
                } else {
                    svg.setAttribute('viewBox', '0 0 24 24');
                    svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />';
                }
            } else {
                svg.classList.remove('text-[#4F6F52]');
                svg.classList.add('text-gray-400');
                svg.setAttribute('viewBox', '0 0 24 24');
                svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />';
            }
        });
        
        // Sort rows array
        rows.sort((a, b) => {
            let valA = getCellValue(a, colIndex);
            let valB = getCellValue(b, colIndex);
            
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
        
        // Re-append sorted rows to the table body
        const noMatchesRow = document.getElementById('noMatchesRow');
        rows.forEach(row => {
            tbody.insertBefore(row, noMatchesRow);
        });
        
        // Refresh indexes and layout
        filterTable();
    }

    function resetFilters() {
        document.getElementById('tableSearch').value = '';
        document.getElementById('filterJenisKelompok').value = '';
        document.getElementById('filterLembaga').value = '';
        document.getElementById('filterPenyuluh').value = '';
        document.getElementById('filterProduk').value = '';
        
        sortDirections = {};
        
        // Reset sort icons
        document.querySelectorAll('[data-sort-icon]').forEach(svg => {
            svg.classList.remove('text-[#4F6F52]');
            svg.classList.add('text-gray-400');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />';
        });
        
        // Sort back to original index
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

    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const eyeOpen = btn.querySelector('.eye-open');
        const eyeClosed = btn.querySelector('.eye-closed');
        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
        } else {
            input.type = 'password';
            eyeOpen.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
        }
    }

    function resetPasswordFields(containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;
        container.querySelectorAll('input[name="password"], input[name="password_confirmation"]').forEach(input => {
            input.value = '';
            input.type = 'password';
        });
        container.querySelectorAll('.eye-open').forEach(el => el.classList.remove('hidden'));
        container.querySelectorAll('.eye-closed').forEach(el => el.classList.add('hidden'));
    }

</script>
@endpush
