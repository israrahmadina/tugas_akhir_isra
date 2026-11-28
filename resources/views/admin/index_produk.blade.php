@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')

<div class="flex justify-between items-center mb-8">
    <div>
        <h3 class="text-2xl font-bold text-[#1A3636]">Kelola Produk</h3>
        <p class="text-sm text-gray-500 mt-1">Kelola daftar komoditas/produk yang diproduksi oleh kelompok binaan.</p>
    </div>
    <button onclick="openTambahModal()"
       class="bg-[#4F6F52] text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-[#1A3636] transition-all duration-300 shadow-lg shadow-[#4F6F52]/20 flex items-center gap-2 group">
        <div class="bg-white/20 p-1 rounded-lg group-hover:bg-white/30 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
        </div>
        Tambah Produk
    </button>
</div>




<!-- Search & Filter Card -->
<div class="bg-white rounded-3xl p-6 mb-8 border border-gray-100 shadow-sm transition-all duration-500 hover:shadow-md">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Search Input -->
        <div class="md:col-span-2 relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input type="text" id="tableSearch" oninput="filterTable()" placeholder="Cari nama produk, kategori, sub produk, satuan..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-xs text-gray-700 font-semibold shadow-sm transition-all duration-300">
        </div>
        
        <!-- Filter Kategori -->
        <div>
            <select id="filterKategori" onchange="filterTable()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-xs text-gray-600 font-bold cursor-pointer shadow-sm transition-all duration-300">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $kat)
                    <option value="{{ $kat->nama_kategori }}">{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        
        <!-- Filter Satuan -->
        <div>
            <select id="filterSatuan" onchange="filterTable()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-xs text-gray-600 font-bold cursor-pointer shadow-sm transition-all duration-300">
                <option value="">Semua Satuan</option>
                <option value="KG">Kg</option>
                <option value="TON">Ton</option>
                <option value="LITER">Liter</option>
                <option value="M3">M³</option>
                <option value="ORANG">Orang</option>
            </select>
        </div>
    </div>
    
    <!-- Info & Reset Row -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mt-4 pt-4 border-t border-gray-50 text-[11px] text-gray-500 font-semibold px-1">
        <div class="flex items-center gap-2">
            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span id="filteredCountInfo">Menampilkan semua data ({{ $produk->count() }} produk)</span>
        </div>
        <button onclick="resetFilters()" class="text-red-500 hover:text-red-700 transition-colors flex items-center gap-1.5 self-end sm:self-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            Reset Pencarian
        </button>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse border border-gray-200/80 rounded-2xl overflow-hidden shadow-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-950 font-black uppercase tracking-wider text-[11px]">
                    <th class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none" onclick="sortTable(0, true)">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>No</span>
                            <svg data-sort-icon="0" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400 transition-all duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none" onclick="sortTable(1)">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Nama Produk</span>
                            <svg data-sort-icon="1" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400 transition-all duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none" onclick="sortTable(2)">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Kategori</span>
                            <svg data-sort-icon="2" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400 transition-all duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none" onclick="sortTable(3)">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Sub Produk</span>
                            <svg data-sort-icon="3" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400 transition-all duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none" onclick="sortTable(4)">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Satuan</span>
                            <svg data-sort-icon="4" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400 transition-all duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none text-center" onclick="sortTable(5)">
                        <div class="flex items-center gap-1.5 justify-center">
                            <span>Aturan Pelaporan</span>
                            <svg data-sort-icon="5" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400 transition-all duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 cursor-pointer hover:bg-gray-100 transition-colors select-none text-center" onclick="sortTable(6, true)">
                        <div class="flex items-center gap-1.5 justify-center">
                            <span>Jumlah Kelompok</span>
                            <svg data-sort-icon="6" xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400 transition-all duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($produk as $index => $item)
                    @php
                        $searchtext = strtolower(implode(' ', [
                            $item->nama_produk,
                            $item->produk_id,
                            $item->kategoriProduk->nama_kategori ?? '',
                            $item->subProduks->pluck('nama_sub_produk')->filter()->join(' '),
                            $item->subProduks->pluck('satuan')->filter()->join(' '),
                            $item->aturan_pelaporan
                        ]));
                        
                        $satuans = $item->subProduks->pluck('satuan')->filter()->map(fn($s) => strtoupper($s))->values()->toArray();
                    @endphp
                <tr class="table-row-data hover:bg-gray-50/80 transition-all duration-300 group" 
                    data-search-text="{{ $searchtext }}"
                    data-kategori="{{ $item->kategoriProduk->nama_kategori ?? '' }}"
                    data-satuans="{{ json_encode($satuans) }}">
                    <td class="text-row-index py-3 px-4 border border-gray-200/60 text-gray-400 font-medium">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="font-bold text-gray-700 group-hover:text-[#4F6F52] transition-colors">{{ $item->nama_produk }}</span>
                            @if($item->menggunakan_target)
                                <span class="px-1.5 py-0.5 rounded bg-amber-50 border border-amber-200 text-amber-700 text-[9px] font-bold">Target</span>
                            @endif
                        </div>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="text-xs font-semibold text-gray-700">
                            {{ $item->kategoriProduk->nama_kategori ?? '-' }}
                        </span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        @php
                            // Sub produk dengan nama = sub produk bernama
                            // Sub produk tanpa nama (nama=null) = satuan default produk
                            $namedSubs   = $item->subProduks->filter(fn($s) => !is_null($s->nama_sub_produk));
                            $defaultSub  = $item->subProduks->firstWhere('nama_sub_produk', null);
                        @endphp
                        @if($namedSubs->count() > 0)
                            <div class="space-y-1">
                                @foreach($namedSubs as $sp)
                                <div class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#4F6F52] flex-shrink-0"></span>
                                    <span class="text-xs text-gray-600">
                                        {{ $sp->nama_sub_produk }}
                                    </span>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        @if($namedSubs->count() > 0)
                            <div class="space-y-1">
                                @foreach($namedSubs as $sp)
                                @php
                                    $sat = strtolower($sp->satuan ?? '');
                                    $fmtSat = match($sat) {
                                        'm3' => 'M³',
                                        'kg' => 'Kg',
                                        default => ucfirst($sat)
                                    };
                                @endphp
                                <div class="text-xs text-gray-600 font-semibold">
                                    {{ $fmtSat }}
                                </div>
                                @endforeach
                            </div>
                        @elseif($defaultSub)
                            @php
                                $sat = strtolower($defaultSub->satuan ?? '');
                                $fmtSat = match($sat) {
                                    'm3' => 'M³',
                                    'kg' => 'Kg',
                                    default => ucfirst($sat)
                                };
                            @endphp
                            <span class="text-xs font-semibold text-gray-700">
                                {{ $fmtSat }}
                            </span>
                        @else
                            <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-center">
                        @if($item->aturan_pelaporan === 'semua_sub_produk')
                            <span class="text-xs font-semibold text-emerald-600">
                                Semua Sub Produk
                            </span>
                        @elseif($item->aturan_pelaporan === 'per_sub_produk')
                            <span class="text-xs font-semibold text-blue-600">
                                Per Sub Produk
                            </span>
                        @elseif($item->aturan_pelaporan === 'tunggal')
                            <span class="text-xs font-semibold text-purple-600">
                                Satuan Tunggal
                            </span>
                        @elseif($item->aturan_pelaporan === 'target')
                            <span class="text-xs font-semibold text-amber-600">
                                Target Produksi
                            </span>
                        @elseif($item->aturan_pelaporan === 'stup')
                            <span class="text-xs font-semibold text-rose-600">
                                Stup Lebah
                            </span>
                        @elseif($item->aturan_pelaporan === 'pengunjung')
                            <span class="text-xs font-semibold text-indigo-600">
                                Laporan Pengunjung
                            </span>
                        @else
                            <span class="text-xs font-semibold text-gray-500">
                                {{ $item->aturan_pelaporan }}
                            </span>
                        @endif
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-center font-bold text-gray-700">
                        {{ $item->kelompokUsahas()->count() }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex justify-center gap-2">
                            <button onclick="openEditModal({{ json_encode([
                                 'produk_id'   => $item->produk_id,
                                 'kategori_id' => $item->kategori_id,
                                 'nama_produk' => $item->nama_produk,
                                 'tipe_produk' => $item->tipe_produk,
                                 'jenis_pelaporan' => $item->jenis_pelaporan,
                                 'indikator_pelaporan' => $item->indikator_pelaporan,
                                 'aturan_pelaporan' => $item->aturan_pelaporan,
                                 'satuan_default' => optional($item->subProduks->firstWhere('nama_sub_produk', null))->satuan,
                                 'sub_produks' => $item->subProduks
                                     ->filter(fn($s) => !is_null($s->nama_sub_produk))
                                     ->values()
                                     ->map(fn($s) => ['nama' => $s->nama_sub_produk, 'satuan' => $s->satuan])
                            ]) }}, false)"
                               class="w-9 h-9 flex items-center justify-center text-[#4F6F52] bg-[#4F6F52]/10 hover:bg-[#4F6F52] hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Lihat Detail Produk">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                            <button onclick="openEditModal({{ json_encode([
                                 'produk_id'   => $item->produk_id,
                                 'kategori_id' => $item->kategori_id,
                                 'nama_produk' => $item->nama_produk,
                                 'tipe_produk' => $item->tipe_produk,
                                 'jenis_pelaporan' => $item->jenis_pelaporan,
                                 'indikator_pelaporan' => $item->indikator_pelaporan,
                                 'aturan_pelaporan' => $item->aturan_pelaporan,
                                 'satuan_default' => optional($item->subProduks->firstWhere('nama_sub_produk', null))->satuan,
                                 'sub_produks' => $item->subProduks
                                     ->filter(fn($s) => !is_null($s->nama_sub_produk))
                                     ->values()
                                     ->map(fn($s) => ['nama' => $s->nama_sub_produk, 'satuan' => $s->satuan])
                            ]) }}, true)"
                               class="w-9 h-9 flex items-center justify-center text-amber-600 bg-amber-50 hover:bg-amber-500 hover:text-white rounded-xl transition-all duration-300 shadow-sm border border-amber-200/60" title="Edit Data Produk">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                            </button>
                            <button onclick="openDeleteModal('{{ $item->produk_id }}', '{{ $item->nama_produk }}')"
                               class="w-9 h-9 flex items-center justify-center text-red-600 bg-red-50 hover:bg-red-600 hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Hapus Produk">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr id="noMatchesRow" class="hidden">
                    <td colspan="8" class="text-center py-20 text-gray-400 border border-gray-200/60">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Tidak ada data produk yang cocok dengan pencarian / filter Anda.</span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-20 text-gray-400 border border-gray-200/60">Belum ada data produk</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Overlay -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden bg-black/50 backdrop-blur-md transition-opacity duration-300"></div>

<!-- ══════════════════════════ MODAL TAMBAH ══════════════════════════ -->
<div id="modalTambah" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-4xl rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        {{-- Header --}}
        <div class="relative bg-[#1A3636] px-7 pt-6 pb-5">
            <span class="text-[10px] font-black uppercase tracking-[0.18em] text-[#97c27b] block mb-1">Manajemen Produk</span>
            <h3 class="text-lg font-extrabold text-white tracking-tight">Tambah Produk Baru</h3>
            <p class="text-xs text-white/50 mt-0.5">Isi data produk yang akan dikelola kelompok binaan</p>
            <button onclick="closeModal('modalTambah')" class="absolute top-5 right-5 w-8 h-8 flex items-center justify-center rounded-full bg-white/15 hover:bg-white/25 transition-all text-white/80 hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form id="formTambah" action="{{ route('produk.store') }}" method="POST" class="px-7 py-6 space-y-4 max-h-[70vh] overflow-y-auto custom-scrollbar">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1.5">Kategori Produk <span class="text-rose-500">*</span></label>
                <select name="kategori_id" required class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all text-sm text-gray-700">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->kategori_id }}">{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1.5">Nama Produk <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_produk" required placeholder="Contoh: Madu Lebah Odeng"
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all text-sm text-gray-700 placeholder-gray-300">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1.5">Tipe Produk <span class="text-rose-500">*</span></label>
                <select name="tipe_produk" id="tambah_tipe_produk" required onchange="handleTipeChange('tambah')"
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all text-sm text-gray-700">
                    <option value="satuan_tunggal">Satuan Tunggal (Tanpa Sub Produk)</option>
                    <option value="punya_sub_produk">Punya Sub Produk</option>
                </select>
            </div>

            <div id="tambah_satuan_wrap" class="space-y-2">
                <label class="block text-xs font-bold text-gray-600">Satuan Produk <span class="text-rose-500">*</span></label>
                <select name="satuan" id="tambah_satuan" required
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all text-sm text-gray-700">
                    <option value="">-- Pilih Satuan --</option>
                    <option value="kg">Kilogram (Kg)</option>
                    <option value="ton">Ton</option>
                    <option value="liter">Liter</option>
                    <option value="m3">Meter Kubik (M³)</option>
                    <option value="orang">Orang</option>
                </select>
            </div>

            <div id="tambah_sub_wrap" class="hidden space-y-3 p-4 bg-[#4F6F52]/5 rounded-2xl border border-[#4F6F52]/10">
                <div class="flex items-center justify-between">
                    <label class="text-[10px] font-bold text-[#4F6F52] uppercase tracking-widest">Daftar Sub Produk</label>
                    <button type="button" onclick="addSubRow('tambah')"
                        class="flex items-center gap-1.5 px-3 py-1.5 bg-[#4F6F52]/10 hover:bg-[#4F6F52] text-[#4F6F52] hover:text-white text-[10px] font-bold rounded-lg transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                        Tambah Baris
                    </button>
                </div>
                <div id="tambah_sub_rows" class="space-y-2.5"></div>
            </div>

            <div id="tambah_jenis_pelaporan_wrap" class="hidden">
                <label class="block text-xs font-bold text-gray-600 mb-1.5">Jenis Pelaporan</label>
                <select name="jenis_pelaporan" id="tambah_jenis_pelaporan"
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all text-sm text-gray-700">
                    <option value="per_sub_produk">Per Sub Produk</option>
                    <option value="semua_sub_produk">Semua Sub Produk</option>
                </select>
            </div>

            <div id="tambah_indikator_pelaporan_wrap">
                <label class="block text-xs font-bold text-gray-600 mb-1.5">Indikator Pelaporan <span class="text-gray-400 font-normal">(Opsional)</span></label>
                <select name="indikator_pelaporan" id="tambah_indikator_pelaporan"
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all text-sm text-gray-700">
                    <option value="">-- Tanpa Indikator --</option>
                    <option value="target">Target Produksi & Capaian</option>
                    <option value="stup">Stup Lebah / Madu Hutan</option>
                    <option value="pengunjung">Laporan Pengunjung WNA/WNI</option>
                </select>
            </div>

            <div class="pt-2 pb-1 flex gap-3">
                <button type="button" onclick="closeModal('modalTambah')" class="flex-1 px-6 py-3 border border-red-500 text-red-500 hover:bg-red-50 font-bold text-sm rounded-xl transition-all">Batal</button>
                <button type="button" onclick="submitTambahProduk()" class="flex-[2] px-6 py-3 bg-[#1A3636] text-white font-bold text-sm rounded-xl hover:bg-[#4F6F52] transition-all shadow-lg shadow-[#1A3636]/20">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- ══════════════════════════ MODAL EDIT ══════════════════════════ -->
<div id="modalEdit" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-4xl rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        {{-- Header --}}
        <div class="relative bg-[#1A3636] px-7 pt-6 pb-5 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-black uppercase tracking-[0.18em] text-[#97c27b] block mb-1">Manajemen Produk</span>
                <h3 id="modalProdukTitle" class="text-lg font-extrabold text-white tracking-tight">Detail Data Produk</h3>
                <p id="modalProdukSubtitle" class="text-xs text-white/50 mt-0.5">Informasi detail produk yang dikelola kelompok binaan</p>
            </div>
            <div class="flex items-center gap-3">
                <button type="button" id="btnToggleEditProduk" onclick="enableProdukEditMode()" class="px-3.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-md border border-amber-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                    <span>Edit Data</span>
                </button>
                <button onclick="closeModal('modalEdit')" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/15 hover:bg-white/25 transition-all text-white/80 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
        </div>
        <form id="formEdit" action="" method="POST" class="px-7 py-6 space-y-4 max-h-[70vh] overflow-y-auto custom-scrollbar">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Kategori Produk</label>
                <select name="kategori_id" id="edit_kategori_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->kategori_id }}">{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Nama Produk</label>
                <input type="text" name="nama_produk" id="edit_nama_produk" required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Tipe Produk</label>
                <select name="tipe_produk" id="edit_tipe_produk" required onchange="handleTipeChange('edit')"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm font-medium text-gray-700">
                    <option value="satuan_tunggal">Satuan Tunggal (Tanpa Sub Produk)</option>
                    <option value="punya_sub_produk">Punya Sub Produk</option>
                </select>
            </div>

            <!-- Satuan Produk (Tunggal) - Dibawah Tipe Produk -->
            <div id="edit_satuan_wrap" class="space-y-2">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest">Satuan Produk</label>
                <select name="satuan" id="edit_satuan" required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm font-medium text-gray-700">
                    <option value="">-- Pilih Satuan --</option>
                    <option value="kg">Kilogram (Kg)</option>
                    <option value="ton">Ton</option>
                    <option value="liter">Liter</option>
                    <option value="m3">Meter Kubik (M³)</option>
                    <option value="orang">Orang</option>
                </select>
            </div>

            <!-- Sub Produk (Multi) - Dibawah Tipe Produk -->
            <div id="edit_sub_wrap" class="hidden space-y-3 p-4 bg-[#4F6F52]/5 rounded-2xl border border-[#4F6F52]/10">
                <div class="flex items-center justify-between">
                    <label class="text-[10px] font-bold text-[#4F6F52] uppercase tracking-widest">Daftar Sub Produk</label>
                    <button type="button" onclick="addSubRow('edit')"
                        class="flex items-center gap-1.5 px-3 py-1.5 bg-[#4F6F52]/10 hover:bg-[#4F6F52] text-[#4F6F52] hover:text-white text-[10px] font-bold rounded-lg transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                        Tambah Baris
                    </button>
                </div>
                <div id="edit_sub_rows" class="space-y-2.5"></div>
            </div>

            <!-- Jenis Pelaporan - Dibawah Sub Produk -->
            <div id="edit_jenis_pelaporan_wrap" class="hidden">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Jenis Pelaporan</label>
                <select name="jenis_pelaporan" id="edit_jenis_pelaporan"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm font-medium text-gray-700">
                     <option value="">-- Pilih Jenis Pelaporan --</option>
                    <option value="per_sub_produk">Per Sub Produk</option>
                    <option value="semua_sub_produk">Semua Sub Produk </option>
                </select>
            </div>

            <!-- Indikator Pelaporan (Opsional) - Dibawah Jenis Pelaporan -->
            <div id="edit_indikator_pelaporan_wrap">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Indikator Pelaporan (Opsional)</label>
                <select name="indikator_pelaporan" id="edit_indikator_pelaporan"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm font-medium text-gray-700">
                    <option value="">-- Tanpa Indikator --</option>
                    <option value="target">Target Produksi & Capaian</option>
                    <option value="stup">Stup Lebah / Madu Hutan</option>
                    <option value="pengunjung">Laporan Pengunjung WNA/WNI</option>
                </select>
            </div>

            <div id="editProdukActions" class="pt-2 pb-1 flex gap-3 hidden">
                <button type="button" onclick="closeModal('modalEdit')" class="flex-1 px-6 py-3 border border-red-500 text-red-500 hover:bg-red-50 font-bold text-sm rounded-xl transition-all">Batal</button>
                <button type="submit" class="flex-[2] px-6 py-3 bg-[#1A3636] text-white font-bold text-sm rounded-xl hover:bg-[#4F6F52] transition-all shadow-lg shadow-[#1A3636]/20">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Delete -->
<div id="modalDelete" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-sm rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-8 text-center">
            <div class="w-20 h-20 bg-red-50 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Hapus Produk?</h3>
            <p class="text-gray-500 text-sm mb-8 px-4">Anda akan menghapus produk <span id="delete_name" class="font-bold text-gray-800"></span> beserta seluruh sub produknya.</p>
            <form id="formDelete" action="" method="POST" class="flex gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModal('modalDelete')" class="flex-1 px-6 py-3 border border-red-500 text-red-500 hover:bg-red-50 font-bold rounded-2xl transition-all">Batal</button>
                <button type="submit" class="flex-1 px-6 py-3 bg-red-600 text-white font-bold rounded-2xl hover:bg-red-700 transition-all shadow-lg shadow-red-600/20">Hapus</button>
            </form>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi -->
<div id="modalKonfirmasi" class="fixed inset-0 z-[80] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-sm rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-8 text-center">
            <div class="w-16 h-16 bg-[#4F6F52]/10 text-[#4F6F52] rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Simpan Produk?</h3>
            <p id="confirmMessage" class="text-gray-500 text-sm mb-6 px-4">Apakah Anda yakin ingin menyimpan produk baru ini?</p>

            <div class="flex gap-3">
                <button type="button" onclick="closeConfirmModal()" class="flex-1 px-6 py-3 border border-red-500 text-red-500 hover:bg-red-50 font-bold rounded-2xl transition-all">Batal</button>
                <button type="button" id="confirmSubmitBtn" class="flex-1 px-6 py-3 bg-[#4F6F52] text-white font-bold rounded-2xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20">Simpan</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // ── Modal helpers ────────────────────────────────────────────
    function openModal(id) {
        const overlay = document.getElementById('modalOverlay');
        const modal   = document.getElementById(id);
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
        const modal   = document.getElementById(id);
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

    // ── Open Tambah Modal ────────────────────────────────────────
    function openTambahModal() {
        const form = document.querySelector('#modalTambah form');
        form.reset();
        document.getElementById('tambah_sub_rows').innerHTML = '';
        document.getElementById('tambah_tipe_produk').value = 'satuan_tunggal';
        document.getElementById('tambah_jenis_pelaporan').value = 'per_sub_produk';
        document.getElementById('tambah_indikator_pelaporan').value = '';
        handleTipeChange('tambah');
        openModal('modalTambah');
    }

    // ── Handle Tipe Produk Change ────────────────────────────
    function handleTipeChange(prefix) {
        const tipe = document.getElementById(prefix + '_tipe_produk').value;
        const isMulti = (tipe === 'punya_sub_produk');
        
        const jenisWrap     = document.getElementById(prefix + '_jenis_pelaporan_wrap');
        const jenisEl       = document.getElementById(prefix + '_jenis_pelaporan');
        const satuanWrap    = document.getElementById(prefix + '_satuan_wrap');
        const subWrap       = document.getElementById(prefix + '_sub_wrap');
        const satuanEl      = document.getElementById(prefix + '_satuan');
        
        if (isMulti) {
            if (jenisWrap) jenisWrap.classList.remove('hidden');
            if (jenisEl) jenisEl.setAttribute('required', 'required');
            if (satuanWrap) satuanWrap.classList.add('hidden');
            if (subWrap) subWrap.classList.remove('hidden');
            if (satuanEl) satuanEl.removeAttribute('required');
            
            const subRows = document.getElementById(prefix + '_sub_rows');
            if (subRows && subRows.children.length === 0) {
                addSubRow(prefix);
            }
        } else {
            if (jenisWrap) jenisWrap.classList.add('hidden');
            if (jenisEl) {
                jenisEl.removeAttribute('required');
                jenisEl.value = '';
            }
            if (satuanWrap) satuanWrap.classList.remove('hidden');
            if (subWrap) subWrap.classList.add('hidden');
            if (satuanEl) satuanEl.setAttribute('required', 'required');
        }
    }

    // ── Sub produk row builder ───────────────────────────────────
    function addSubRow(prefix, nama, satuan) {
        nama = nama || ''; satuan = satuan || '';
        var c   = document.getElementById(prefix + '_sub_rows');
        var idx = c.children.length;
        var num = idx + 1;
        var d   = document.createElement('div');
        d.className = 'flex items-center gap-3 bg-white p-3 rounded-2xl border border-gray-100 shadow-sm relative group hover:border-[#4F6F52]/30 transition-all duration-300';
        d.innerHTML =
            '<div class="flex-shrink-0 w-6 h-6 rounded-full bg-[#4F6F52]/10 text-[#4F6F52] text-xs font-bold flex items-center justify-center sub-row-badge">' + num + '</div>' +
            '<div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2">' +
                '<div>' +
                    '<input type="text" name="sub_produks[' + idx + '][nama]" value="' + nama + '" required placeholder="Nama Sub Produk (Contoh: Madu Odeng)" ' +
                           'class="w-full px-3 py-2 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-xs text-gray-700 font-semibold transition-all sub-row-name-input">' +
                '</div>' +
                '<div>' +
                    '<select name="sub_produks[' + idx + '][satuan]" required ' +
                            'class="w-full px-3 py-2 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-xs text-gray-600 font-bold transition-all cursor-pointer sub-row-satuan-select">' +
                        '<option value="">-- Pilih Satuan --</option>' +
                        '<option value="kg"' + (satuan === 'kg' ? ' selected' : '') + '>Kilogram (Kg)</option>' +
                        '<option value="ton"' + (satuan === 'ton' ? ' selected' : '') + '>Ton</option>' +
                        '<option value="liter"' + (satuan === 'liter' ? ' selected' : '') + '>Liter</option>' +
                        '<option value="m3"' + (satuan === 'm3' ? ' selected' : '') + '>Meter Kubik (M³)</option>' +
                        '<option value="orang"' + (satuan === 'orang' ? ' selected' : '') + '>Orang</option>' +
                    '</select>' +
                '</div>' +
            '</div>' +
            '<button type="button" onclick="this.closest(\'.flex\').remove(); renumberSubRows(\'' + prefix + '\');" ' +
                    'class="flex-shrink-0 w-8 h-8 flex items-center justify-center border border-red-200 text-red-500 bg-red-50/50 hover:bg-red-100 hover:text-red-600 rounded-xl transition-all duration-200">' +
                '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">' +
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />' +
                '</svg>' +
            '</button>';
        c.appendChild(d);
    }

    function renumberSubRows(prefix) {
        var c = document.getElementById(prefix + '_sub_rows');
        var rows = c.children;
        for (var i = 0; i < rows.length; i++) {
            var row = rows[i];
            var num = i + 1;
            
            // 1. Update badge number
            var badge = row.querySelector('.sub-row-badge');
            if (badge) {
                badge.textContent = num;
            }
            
            // 2. Update name attributes
            var nameInput = row.querySelector('.sub-row-name-input');
            if (nameInput) {
                nameInput.name = 'sub_produks[' + i + '][nama]';
            }
            
            var satuanSelect = row.querySelector('.sub-row-satuan-select');
            if (satuanSelect) {
                satuanSelect.name = 'sub_produks[' + i + '][satuan]';
            }
        }
    }

    // ── Open view/edit modal ──────────────────────────────────────────
    function openEditModal(item, startInEditMode = false) {
        var form = document.getElementById('formEdit');
        form.action = '/admin/produk/' + item.produk_id;
        document.getElementById('edit_kategori_id').value = item.kategori_id;
        document.getElementById('edit_nama_produk').value  = item.nama_produk;
        
        document.getElementById('edit_tipe_produk').value = item.tipe_produk || 'satuan_tunggal';
        document.getElementById('edit_jenis_pelaporan').value = item.jenis_pelaporan || 'per_sub_produk';
        document.getElementById('edit_indikator_pelaporan').value = item.indikator_pelaporan || '';
        handleTipeChange('edit');

        document.getElementById('edit_sub_rows').innerHTML = '';

        var isMulti = (item.tipe_produk === 'punya_sub_produk');
        if (isMulti) {
            if (item.sub_produks && item.sub_produks.length > 0) {
                item.sub_produks.forEach(function(sp) { addSubRow('edit', sp.nama || '', sp.satuan); });
            }
        } else {
            document.getElementById('edit_satuan').value = item.satuan_default || '';
        }

        if (startInEditMode) {
            enableProdukEditMode();
        } else {
            setFormInputsState('formEdit', true);
            document.getElementById('modalProdukTitle').innerText = "Detail Data Produk";
            document.getElementById('modalProdukSubtitle').innerText = "Informasi detail produk yang dikelola kelompok binaan";
            document.getElementById('btnToggleEditProduk').classList.remove('hidden');
            document.getElementById('editProdukActions').classList.add('hidden');
        }

        openModal('modalEdit');
    }

    function enableProdukEditMode() {
        setFormInputsState('formEdit', false);
        document.getElementById('modalProdukTitle').innerText = "Edit Data Produk";
        document.getElementById('modalProdukSubtitle').innerText = "Perbarui informasi produk yang dikelola kelompok binaan";
        document.getElementById('btnToggleEditProduk').classList.add('hidden');
        document.getElementById('editProdukActions').classList.remove('hidden');
    }

    function setFormInputsState(formId, disabled) {
        const form = document.getElementById(formId);
        if (!form) return;
        const inputs = form.querySelectorAll('input, select, textarea, button:not(#btnToggleEditProduk)');
        inputs.forEach(el => {
            if (el.type === 'hidden' || el.name === '_token' || el.name === '_method') return;
            if (disabled) {
                el.setAttribute('disabled', 'disabled');
                el.classList.add('bg-gray-100', 'cursor-not-allowed');
            } else {
                el.removeAttribute('disabled');
                el.classList.remove('bg-gray-100', 'cursor-not-allowed');
            }
        });
    }

    function openDeleteModal(id, name) {
        document.getElementById('formDelete').action = `/admin/produk/${id}`;
        document.getElementById('delete_name').innerText = name;
        openModal('modalDelete');
    }

    // ── Search, Filter & Sort Logic ──────────────────────────────
    let sortDirections = {};
    const totalRowsCount = document.querySelectorAll('.table-row-data').length;

    function filterTable() {
        const searchQuery = document.getElementById('tableSearch').value.toLowerCase().trim();
        const selectedKategori = document.getElementById('filterKategori').value;
        const selectedSatuan = document.getElementById('filterSatuan').value;
        
        let matchCount = 0;
        const rows = document.querySelectorAll('.table-row-data');
        
        rows.forEach(row => {
            const searchText = row.getAttribute('data-search-text') || '';
            const kategori = row.getAttribute('data-kategori') || '';
            const satuansStr = row.getAttribute('data-satuans') || '[]';
            let satuans = [];
            try {
                satuans = JSON.parse(satuansStr);
            } catch(e) {}
            
            const matchesSearch = !searchQuery || searchText.includes(searchQuery);
            const matchesKategori = !selectedKategori || kategori === selectedKategori;
            const matchesSatuan = !selectedSatuan || satuans.includes(selectedSatuan.toUpperCase());
            
            if (matchesSearch && matchesKategori && matchesSatuan) {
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
                countInfo.textContent = `Menampilkan semua data (${totalRowsCount} produk)`;
            } else {
                countInfo.textContent = `Menampilkan ${matchCount} dari ${totalRowsCount} produk`;
            }
        }
    }

    function getCellValue(row, colIndex) {
        const cell = row.cells[colIndex];
        if (!cell) return '';
        
        if (colIndex === 1) { // Nama Produk
            const span = cell.querySelector('span');
            if (span) return span.innerText.trim();
        }
        if (colIndex === 2) { // Kategori
            const span = cell.querySelector('span');
            if (span) return span.innerText.trim();
        }
        if (colIndex === 3) { // Sub Produk
            return cell.innerText.trim();
        }
        if (colIndex === 4) { // Satuan
            return cell.innerText.trim();
        }
        if (colIndex === 5) { // Aturan Pelaporan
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
        document.getElementById('filterKategori').value = '';
        document.getElementById('filterSatuan').value = '';
        
        sortDirections = {};
        
        // Reset sort icons
        document.querySelectorAll('[data-sort-icon]').forEach(svg => {
            svg.classList.remove('text-[#4F6F52]');
            svg.classList.add('text-gray-400');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />';
        });
        
        filterTable();
    }

    let confirmCallback = null;

    function showConfirmModal(message, callback) {
        document.getElementById('confirmMessage').innerText = message;
        confirmCallback = callback;
        
        const overlay = document.getElementById('modalOverlay');
        const modal = document.getElementById('modalKonfirmasi');
        const content = modal.querySelector('.modal-content');

        overlay.classList.remove('hidden');
        modal.classList.remove('hidden');

        setTimeout(() => {
            overlay.classList.add('opacity-100');
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeConfirmModal() {
        const modal = document.getElementById('modalKonfirmasi');
        const content = modal.querySelector('.modal-content');

        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modal.classList.add('hidden');
            const anyModalOpen = Array.from(document.querySelectorAll('#modalTambah, #modalEdit, #modalDelete')).some(m => !m.classList.contains('hidden'));
            if (!anyModalOpen) {
                const overlay = document.getElementById('modalOverlay');
                overlay.classList.remove('opacity-100');
                overlay.classList.add('hidden');
            }
        }, 300);
    }

    document.getElementById('confirmSubmitBtn').addEventListener('click', function() {
        if (confirmCallback) {
            confirmCallback();
        }
        closeConfirmModal();
    });

    function submitTambahProduk() {
        const form = document.getElementById('formTambah');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }
        showConfirmModal('Apakah Anda yakin ingin menyimpan produk baru ini?', function() {
            form.submit();
        });
    }

    // Run initially to ensure display consistency
    window.addEventListener('DOMContentLoaded', () => {
        filterTable();
    });
</script>
@endpush
