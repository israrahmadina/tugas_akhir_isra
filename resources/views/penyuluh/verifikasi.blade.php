@extends('layouts.app')

@section('title', 'Verifikasi Pelaporan')

@section('content')

<div class="mb-8 flex items-center gap-4">
    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#1A3636] to-[#4F6F52] flex items-center justify-center shadow-lg flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
    </div>
    <div>
        <h1 class="text-2xl font-bold text-[#1A3636] leading-tight">Verifikasi Pelaporan</h1>
        <p class="text-sm text-gray-500 mt-0.5 font-medium">Verifikasi laporan perkembangan yang dikirimkan oleh kelompok binaan Anda.</p>
    </div>
</div>




<div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-gray-50/30">
        <h3 class="text-sm font-bold text-[#1A3636]">Daftar Verifikasi Laporan</h3>
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
            <!-- Filter Bulan -->
            <div class="relative w-full sm:w-48">
                <form method="GET" action="{{ route('penyuluh.verifikasi') }}" id="filterMonthForm" class="w-full">
                    <select name="month" onchange="document.getElementById('filterMonthForm').submit()"
                        class="w-full pl-9 pr-8 py-2 bg-white border border-gray-200 rounded-2xl text-xs font-semibold text-gray-700 focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all appearance-none cursor-pointer shadow-sm">
                        <option value="all" {{ $selectedMonth === 'all' ? 'selected' : '' }}>Semua Bulan</option>
                        @php
                            $currentMonthVal = date('Y-m');
                            $hasCurrent = $months->contains($currentMonthVal);
                            $displayMonths = $months->toArray();
                            if (!$hasCurrent) {
                                $displayMonths[] = $currentMonthVal;
                                sort($displayMonths);
                            }
                        @endphp
                        @foreach($displayMonths as $m)
                            <option value="{{ $m }}" {{ $selectedMonth === $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::parse($m . '-01')->translatedFormat('F Y') }}
                            </option>
                        @endforeach
                    </select>
                </form>
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </div>

            <!-- Search -->
            <div class="relative w-full sm:w-64">
                <input type="text" id="searchVerifikasi" placeholder="Cari kelompok/produk..." 
                    class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-2xl text-xs font-semibold text-gray-700 focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all placeholder-gray-400 shadow-sm" />
                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
            <!-- Sort -->
            <div class="relative w-full sm:w-48">
                <select id="sortVerifikasi" 
                    class="w-full pl-9 pr-8 py-2 bg-white border border-gray-200 rounded-2xl text-xs font-semibold text-gray-700 focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all appearance-none cursor-pointer shadow-sm">
                    <option value="oldest">Terlama (No. Urut)</option>
                    <option value="latest">Terbaru</option>
                    <option value="kelompok_asc">Kelompok (A-Z)</option>
                    <option value="kelompok_desc">Kelompok (Z-A)</option>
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
                <tr class="bg-gray-50 text-gray-700 font-bold uppercase tracking-wider text-xs">
                    <th class="py-4 px-4 border border-gray-200/80 text-gray-600 font-extrabold w-12 text-center">No</th>
                    <th class="py-4 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Subjek Jadwal</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-4 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Kelompok</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-4 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Produk</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-4 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Periode</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-4 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="verifikasiTableBody" class="divide-y divide-gray-100">
                @forelse($pelaporans as $index => $p)
                <tr class="hover:bg-gray-50/80 transition-all duration-300 group verifikasi-row" 
                    data-kelompok="{{ strtolower($p['kelompokUsaha']->nama_usaha ?? '') }}"
                    data-date="{{ $p['jadwal']->tanggal_mulai ?? '' }}"
                    data-produk="{{ strtolower($p['laporans']->map(function($lap) { return ($lap->subProduk->produk->nama_produk ?? '') . ' ' . ($lap->subProduk->nama_sub_produk ?? ''); })->implode(' ')) }}">
                    <td class="py-4 px-4 border border-gray-200/60 text-center font-extrabold text-gray-600 text-sm">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </td>
                    <td class="py-4 px-4 border border-gray-200/60">
                        <span class="font-extrabold text-[#1A3636] text-sm leading-snug">
                            {{ $p['jadwal']->subjek ?? '-' }}
                        </span>
                    </td>
                    <td class="py-4 px-4 border border-gray-200/60">
                        @php
                            $kelompokObj = $p['kelompokUsaha'];
                            $jenisKelompok = $kelompokObj->jenis_kelompok_binaan ?? '';
                            $firstLap = $p['laporans']->first();
                            $identitas = $firstLap ? $firstLap->identitas_pelapor : null;
                        @endphp
                        <div class="flex flex-col">
                            <span class="font-bold text-gray-800 text-sm">{{ $kelompokObj->nama_usaha ?? '-' }}</span>
                            <span class="text-[10px] text-gray-400 font-black uppercase tracking-widest mt-0.5">{{ $jenisKelompok ?: '-' }}</span>
                            
                            @if($identitas)
                                @if($identitas['is_lembaga'])
                                    <span class="inline-flex items-center gap-1 mt-1 text-[10px] font-bold text-blue-700 bg-blue-50 border border-blue-200/60 px-2 py-0.5 rounded-md w-fit" title="Laporan dikirimkan oleh {{ $identitas['nama_pelapor'] }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5" />
                                        </svg>
                                        Pelapor: {{ $identitas['nama_pelapor'] }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 mt-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200/60 px-2 py-0.5 rounded-md w-fit" title="Laporan dikirimkan mandiri oleh Kelompok">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        Pelapor: Kelompok Binaan
                                    </span>
                                @endif
                            @endif
                        </div>
                    </td>
                    <td class="py-4 px-4 border border-gray-200/60">
                        <div class="flex flex-col gap-1">
                            @foreach($p['laporans'] as $lap)
                                <span class="font-extrabold text-[#4F6F52] text-sm">
                                    {{ $lap->subProduk && $lap->subProduk->nama_sub_produk ? ($lap->subProduk->produk->nama_produk ?? '') . ' - ' . $lap->subProduk->nama_sub_produk : ($lap->subProduk->produk->nama_produk ?? '-') }}
                                </span>
                            @endforeach
                        </div>
                    </td>
                    <td class="py-4 px-4 border border-gray-200/60">
                        @php
                            $firstLaporan = $p['laporans']->first();
                            $isTerlambat = $firstLaporan ? $firstLaporan->is_terlambat : false;
                            $keteranganTerlambat = $firstLaporan ? $firstLaporan->keterangan_keterlambatan : '';
                        @endphp
                        <span class="text-sm font-extrabold text-gray-800 uppercase block">
                            {{ \Carbon\Carbon::parse($p['jadwal']->tanggal_mulai)->translatedFormat('F Y') }}
                        </span>
                        <span class="text-xs text-gray-400 font-semibold block mt-0.5">
                            Kirim: {{ \Carbon\Carbon::parse($p['created_at'])->translatedFormat('d M Y, H:i') }} WIB
                        </span>
                        @if($isTerlambat)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 mt-1.5 rounded-lg text-xs font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200/60">
                                <svg class="w-3 h-3 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                {{ $keteranganTerlambat }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 mt-1.5 rounded-lg text-xs font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                <svg class="w-3 h-3 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                Tepat Waktu
                            </span>
                        @endif
                    </td>
                    <td class="py-4 px-4 border border-gray-200/60">
                        <div class="flex flex-col items-center justify-center gap-2">
                            @if(($p['status_verifikasi_penyuluh'] ?? 'pending') === 'pending')
                                <button onclick="openVerifyDetailModal({{ json_encode($p) }})" class="px-5 py-2.5 bg-[#4F6F52] hover:bg-[#1A3636] text-white text-xs font-black uppercase tracking-widest rounded-2xl transition-all shadow-md shadow-[#4F6F52]/10 flex items-center gap-2 mx-auto">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <span>Periksa Laporan</span>
                                </button>
                            @else
                                @if($p['status_verifikasi_penyuluh'] === 'diverifikasi')
                                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-green-50 text-green-700 border border-green-200 shadow-sm">
                                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                        <span>Selesai Verifikasi</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200 shadow-sm">
                                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                                        <span>Ditolak</span>
                                    </span>
                                @endif
                                <button onclick="openVerifyDetailModal({{ json_encode($p) }})" class="text-xs text-[#4F6F52] hover:text-[#1A3636] font-bold underline mt-1">
                                    Detail Laporan
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-24 text-center border border-gray-200/60 text-gray-400 font-bold uppercase tracking-widest">
                        Tidak ada data verifikasi laporan
                    </td>
                </tr>
                @endforelse
                <tr id="emptySearch" class="hidden">
                    <td colspan="6" class="py-24 text-center border border-gray-200/60 text-gray-400 font-bold uppercase tracking-widest">
                        Laporan tidak ditemukan
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Detail & Verifikasi -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden transition-opacity duration-300 bg-black/40 backdrop-blur-[2px]"></div>
<div id="modalVerifyDetail" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-2xl rounded-[3rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-8 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h3 class="text-xl font-bold text-[#1A3636] leading-tight">Periksa & Verifikasi Laporan</h3>
                <p id="verifySubtitle" class="text-xs text-gray-400 font-medium mt-0.5"></p>
            </div>
            <button onclick="closeModal('modalVerifyDetail')" class="w-10 h-10 flex items-center justify-center rounded-2xl hover:bg-white hover:shadow-md transition-all text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        
        <div class="p-8 space-y-6 max-h-[70vh] overflow-y-auto custom-scrollbar">
            <!-- Info Section -->
            <div class="space-y-4">
                <div class="flex items-center gap-2 pb-2 border-b border-gray-100">
                    <div class="w-1.5 h-4 bg-[#4F6F52] rounded-full"></div>
                    <h4 class="text-xs font-black text-gray-700 uppercase tracking-wider">Identitas Pelapor & Kelompok Binaan</h4>
                </div>

                <!-- Box Akun Pelapor Sebenarnya -->
                <div class="p-4 rounded-2xl bg-gradient-to-r from-emerald-900/5 to-teal-900/5 border border-emerald-800/15 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#1A3636] text-[#D6BD98] flex items-center justify-center font-bold shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block">Akun Pengirim Laporan</span>
                            <span id="detailPelaporSebenarnya" class="text-sm font-extrabold text-[#1A3636]">-</span>
                        </div>
                    </div>
                    <span id="detailBadgeTipePelapor" class="text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-xl shadow-sm"></span>
                </div>

                <!-- Grid Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                    <!-- Kelompok Binaan -->
                    <div class="p-3.5 bg-gray-50/80 rounded-2xl border border-gray-150/70 hover:border-gray-200 transition-all flex flex-col justify-between">
                        <span class="text-[9px] font-extrabold text-gray-400 uppercase tracking-wider mb-1">Kelompok Binaan</span>
                        <span id="detailKelompok" class="text-sm font-extrabold text-[#1A3636]">-</span>
                    </div>

                    <!-- Komoditas & Produk -->
                    <div class="p-3.5 bg-gray-50/80 rounded-2xl border border-gray-150/70 hover:border-gray-200 transition-all flex flex-col justify-between">
                        <span class="text-[9px] font-extrabold text-gray-400 uppercase tracking-wider mb-1">Komoditas & Produk</span>
                        <span id="detailProduk" class="text-sm font-extrabold text-[#4F6F52]">-</span>
                    </div>

                    <!-- Ketua Kelompok -->
                    <div class="p-3.5 bg-gray-50/80 rounded-2xl border border-gray-150/70 hover:border-gray-200 transition-all flex flex-col justify-between">
                        <span class="text-[9px] font-extrabold text-gray-400 uppercase tracking-wider mb-1">Ketua / Pengelola Kelompok</span>
                        <span id="detailPengelolaKelompok" class="text-xs font-bold text-gray-800">-</span>
                    </div>

                    <!-- Lembaga Pembina -->
                    <div class="p-3.5 bg-gray-50/80 rounded-2xl border border-gray-150/70 hover:border-gray-200 transition-all flex flex-col justify-between">
                        <span class="text-[9px] font-extrabold text-gray-400 uppercase tracking-wider mb-1">Lembaga Pembina</span>
                        <span id="detailLembaga" class="text-xs font-bold text-gray-800">-</span>
                    </div>

                    <!-- Kontak & Email Kelompok -->
                    <div class="p-3.5 bg-gray-50/80 rounded-2xl border border-gray-150/70 hover:border-gray-200 transition-all flex flex-col justify-between">
                        <span class="text-[9px] font-extrabold text-gray-400 uppercase tracking-wider mb-1">Kontak & Email Kelompok</span>
                        <span id="detailKontakKelompok" class="text-xs font-semibold text-gray-600 truncate">-</span>
                    </div>

                    <!-- Pengelola Lembaga Pembina -->
                    <div class="p-3.5 bg-gray-50/80 rounded-2xl border border-gray-150/70 hover:border-gray-200 transition-all flex flex-col justify-between">
                        <span class="text-[9px] font-extrabold text-gray-400 uppercase tracking-wider mb-1">Pengelola Lembaga Pembina</span>
                        <span id="detailPengelolaLembaga" class="text-xs font-semibold text-gray-600 truncate">-</span>
                    </div>
                </div>
            </div>

            <!-- Dynamic Attributes Section -->
            <div class="space-y-4">
                <div class="flex items-center gap-4">
                    <div class="h-[1px] flex-1 bg-gray-100"></div>
                    <h5 class="text-[10px] font-black text-gray-300 uppercase tracking-[0.3em]">Nilai Atribut & Bukti</h5>
                    <div class="h-[1px] flex-1 bg-gray-100"></div>
                </div>
                <div id="detailAttributesList" class="grid grid-cols-2 gap-3">
                    <!-- Dynamic -->
                </div>
            </div>

            <!-- Verification Action Form -->
            <form id="formVerifyDetail" method="POST" class="border-t border-gray-100 pt-6 space-y-6">
                @csrf
                <div class="space-y-3">
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Keputusan Verifikasi</label>
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Setujui Option -->
                        <label class="relative flex items-center justify-between p-4 bg-gray-50 rounded-2xl border-2 border-gray-100 cursor-pointer hover:border-green-500/30 transition-all">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-green-50 flex items-center justify-center text-green-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                </div>
                                <div class="text-left">
                                    <span class="block text-xs font-black text-gray-700 uppercase tracking-wider">Setujui</span>
                                    <span class="text-[9px] text-gray-400 font-bold uppercase tracking-tight">Laporan VALID</span>
                                </div>
                            </div>
                            <input type="radio" name="status" value="approved" checked required onclick="toggleVerificationCatatan(false)" class="h-4 w-4 text-green-600 border-gray-300 focus:ring-green-500">
                        </label>
                        <!-- Tolak Option -->
                        <label class="relative flex items-center justify-between p-4 bg-gray-50 rounded-2xl border-2 border-gray-100 cursor-pointer hover:border-red-500/30 transition-all">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-red-50 flex items-center justify-center text-red-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                </div>
                                <div class="text-left">
                                    <span class="block text-xs font-black text-gray-700 uppercase tracking-wider">Tolak</span>
                                    <span class="text-[9px] text-gray-400 font-bold uppercase tracking-tight">Butuh Perbaikan</span>
                                </div>
                            </div>
                            <input type="radio" name="status" value="rejected" required onclick="toggleVerificationCatatan(true)" class="h-4 w-4 text-red-600 border-gray-300 focus:ring-red-500">
                        </label>
                    </div>
                </div>

                <!-- Notes / Reason -->
                <div id="wrapperCatatanVerify">
                    <label id="labelCatatanVerify" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Catatan Verifikasi (Opsional)</label>
                    <textarea name="catatan" id="catatanVerify" rows="3" placeholder="Tambahkan catatan jika diperlukan..." class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all font-medium text-gray-700"></textarea>
                </div>

                <!-- Submit -->
                <button type="button" onclick="showConfirmVerify()" id="btnSubmitVerifyDetail" class="w-full py-4 bg-[#4F6F52] hover:bg-[#1A3636] text-white font-black uppercase tracking-widest text-xs rounded-2xl transition-all shadow-xl shadow-[#4F6F52]/20">
                    Kirim Keputusan Verifikasi
                </button>
            </form>

            <!-- Read-only Status container -->
            <div id="verifyReadOnlyStatus" class="hidden border-t border-gray-100 pt-6 space-y-4">
                <div class="p-5 rounded-3xl border flex flex-col gap-2" id="verifyReadOnlyStatusBox">
                    <div class="flex items-center gap-2 font-bold text-sm" id="verifyReadOnlyStatusText">
                        <!-- Icon & text -->
                    </div>
                    <div class="text-xs text-gray-500 font-semibold" id="verifyReadOnlyCatatanText">
                        <!-- Catatan -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Verifikasi -->
<div id="modalConfirmVerify" class="fixed inset-0 z-[80] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[2.5rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content border border-gray-100">
        <div class="p-6 text-center space-y-4">
            <div class="w-16 h-16 bg-[#4F6F52]/10 text-[#4F6F52] rounded-full flex items-center justify-center mx-auto mb-2" id="confirmVerifyIcon">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <h3 class="text-xl font-black text-[#1A3636] uppercase tracking-tight" id="confirmVerifyTitle">Konfirmasi Keputusan</h3>
            <p class="text-sm text-gray-500 font-semibold leading-relaxed" id="confirmVerifyMessage">Apakah Anda yakin dengan keputusan verifikasi ini?</p>
        </div>
        <div class="px-6 py-4 bg-gray-50 flex gap-3">
            <button type="button" onclick="cancelConfirmVerify()" class="flex-1 py-3 border border-gray-300 text-gray-500 font-black uppercase tracking-widest text-[10px] rounded-2xl hover:bg-gray-100 transition-all">Batal</button>
            <button type="button" onclick="submitVerifyForm()" class="flex-1 py-3 bg-[#4F6F52] text-white font-black uppercase tracking-widest text-[10px] rounded-2xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20" id="btnConfirmVerifySubmit">Kirim</button>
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

    function toggleVerificationCatatan(isRequired) {
        const label = document.getElementById('labelCatatanVerify');
        const textarea = document.getElementById('catatanVerify');
        const btn = document.getElementById('btnSubmitVerifyDetail');
        
        if (isRequired) {
            label.innerText = 'Alasan Penolakan / Tidak Diverifikasi (Wajib)';
            label.classList.remove('text-gray-400');
            label.classList.add('text-red-500');
            textarea.setAttribute('required', 'required');
            textarea.placeholder = 'Jelaskan alasan penolakan secara detail...';
            btn.className = 'w-full py-4 bg-red-600 hover:bg-red-700 text-white font-black uppercase tracking-widest text-xs rounded-2xl transition-all shadow-xl shadow-red-600/20';
        } else {
            label.innerText = 'Catatan Verifikasi (Opsional)';
            label.classList.remove('text-red-500');
            label.classList.add('text-gray-400');
            textarea.removeAttribute('required');
            textarea.placeholder = 'Tambahkan catatan jika diperlukan...';
            btn.className = 'w-full py-4 bg-[#4F6F52] hover:bg-[#1A3636] text-white font-black uppercase tracking-widest text-xs rounded-2xl transition-all shadow-xl shadow-[#4F6F52]/20';
        }
    }

    function formatIndonesiaDate(dateString) {
        if (!dateString) return '-';
        const datePart = dateString.split('T')[0].split(' ')[0];
        const parts = datePart.split('-');
        if (parts.length === 3) {
            const year = parts[0];
            const monthIndex = parseInt(parts[1], 10) - 1;
            const day = parseInt(parts[2], 10);
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            return `${day} ${months[monthIndex]} ${year}`;
        }
        return dateString;
    }

    function showConfirmVerify() {
        const form = document.getElementById('formVerifyDetail');
        if (!form.reportValidity()) {
            return;
        }
        
        const selectedStatus = form.querySelector('input[name="status"]:checked').value;
        const confirmIcon = document.getElementById('confirmVerifyIcon');
        const confirmTitle = document.getElementById('confirmVerifyTitle');
        const confirmMessage = document.getElementById('confirmVerifyMessage');
        const confirmSubmitBtn = document.getElementById('btnConfirmVerifySubmit');
        
        if (selectedStatus === 'approved') {
            confirmIcon.className = "w-16 h-16 bg-green-50 text-green-600 rounded-full flex items-center justify-center mx-auto mb-2";
            confirmIcon.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            `;
            confirmTitle.innerText = "Setujui Laporan";
            confirmTitle.className = "text-xl font-black text-green-700 uppercase tracking-tight";
            confirmMessage.innerHTML = "Apakah Anda yakin data laporan yang diinputkan sudah betul dan ingin <strong>MENYETUJUI</strong> laporan ini?";
            confirmSubmitBtn.className = "flex-1 py-3 bg-[#4F6F52] text-white font-black uppercase tracking-widest text-[10px] rounded-2xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20";
        } else {
            confirmIcon.className = "w-16 h-16 bg-red-50 text-red-600 rounded-full flex items-center justify-center mx-auto mb-2";
            confirmIcon.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                </svg>
            `;
            confirmTitle.innerText = "Tolak Laporan";
            confirmTitle.className = "text-xl font-black text-red-700 uppercase tracking-tight";
            confirmMessage.innerHTML = "Apakah Anda yakin ingin <strong>MENOLAK</strong> laporan ini? Kelompok binaan harus melakukan perbaikan data.";
            confirmSubmitBtn.className = "flex-1 py-3 bg-red-600 text-white font-black uppercase tracking-widest text-[10px] rounded-2xl hover:bg-red-700 transition-all shadow-lg shadow-red-600/20";
        }
        
        // Hide detail modal
        const modalVerify = document.getElementById('modalVerifyDetail');
        const contentVerify = modalVerify.querySelector('.modal-content');
        contentVerify.classList.remove('scale-100', 'opacity-100');
        contentVerify.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
            modalVerify.classList.add('hidden');
            modalVerify.classList.remove('flex');
            
            // Show confirm modal
            const modalConfirm = document.getElementById('modalConfirmVerify');
            const contentConfirm = modalConfirm.querySelector('.modal-content');
            modalConfirm.classList.remove('hidden');
            modalConfirm.classList.add('flex');
            setTimeout(() => {
                contentConfirm.classList.remove('scale-95', 'opacity-0');
                contentConfirm.classList.add('scale-100', 'opacity-100');
            }, 10);
        }, 150);
    }

    function cancelConfirmVerify() {
        const modalConfirm = document.getElementById('modalConfirmVerify');
        const contentConfirm = modalConfirm.querySelector('.modal-content');
        contentConfirm.classList.remove('scale-100', 'opacity-100');
        contentConfirm.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
            modalConfirm.classList.add('hidden');
            modalConfirm.classList.remove('flex');
            
            // Show detail modal again
            const modalVerify = document.getElementById('modalVerifyDetail');
            const contentVerify = modalVerify.querySelector('.modal-content');
            modalVerify.classList.remove('hidden');
            modalVerify.classList.add('flex');
            setTimeout(() => {
                contentVerify.classList.remove('scale-95', 'opacity-0');
                contentVerify.classList.add('scale-100', 'opacity-100');
            }, 10);
        }, 150);
    }

    function submitVerifyForm() {
        const submitBtn = document.getElementById('btnConfirmVerifySubmit');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Mengirim...';
        }
        document.getElementById('formVerifyDetail').submit();
    }

    function openVerifyDetailModal(p) {
        const start = formatIndonesiaDate(p.jadwal ? p.jadwal.tanggal_mulai : null);
        const end = formatIndonesiaDate(p.jadwal ? p.jadwal.tanggal_selesai : null);
        document.getElementById('verifySubtitle').innerText = `Periode ${start} s/d ${end}`;
        
        const kelompokUsaha = p.kelompokUsaha;
        document.getElementById('detailKelompok').innerText = kelompokUsaha ? (kelompokUsaha.nama_usaha || kelompokUsaha.nama_kelompok || '-') : '-';
        
        // Populate reporter identitas details from created_by accessor
        const firstLap = p.laporans && p.laporans.length > 0 ? p.laporans[0] : null;
        const identitas = firstLap ? firstLap.identitas_pelapor : null;

        if (identitas) {
            const namaPelaporText = (identitas.akun_penginput && identitas.akun_penginput !== '-') 
                ? identitas.akun_penginput 
                : (identitas.nama_pelapor && identitas.nama_pelapor !== '-' ? identitas.nama_pelapor : (kelompokUsaha ? (kelompokUsaha.nama_usaha || '-') : '-'));
            
            document.getElementById('detailPelaporSebenarnya').innerText = namaPelaporText;
            const badge = document.getElementById('detailBadgeTipePelapor');
            badge.innerText = identitas.tipe_pelapor || 'Kelompok Binaan';
            if (identitas.is_lembaga) {
                badge.className = 'text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-xl bg-blue-100 text-blue-800 border border-blue-200';
            } else {
                badge.className = 'text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 border border-emerald-200';
            }
        } else {
            const userKelompokFallback = kelompokUsaha ? kelompokUsaha.user : null;
            const fallbackNama = userKelompokFallback ? userKelompokFallback.nama : (kelompokUsaha ? (kelompokUsaha.nama_usaha || 'Kelompok Binaan') : 'Kelompok Binaan');
            document.getElementById('detailPelaporSebenarnya').innerText = fallbackNama;
            const badge = document.getElementById('detailBadgeTipePelapor');
            badge.innerText = 'Kelompok Binaan';
            badge.className = 'text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 border border-emerald-200';
        }

        const userKelompok = kelompokUsaha ? kelompokUsaha.user : null;
        const lembaga = kelompokUsaha ? kelompokUsaha.lembaga : null;
        const userLembaga = lembaga ? lembaga.user : null;

        document.getElementById('detailPengelolaKelompok').innerText = userKelompok ? (userKelompok.nama || '-') : '-';
        document.getElementById('detailLembaga').innerText = lembaga ? (lembaga.nama_lembaga || '-') : 'Tidak Terhubung Lembaga';
        document.getElementById('detailKontakKelompok').innerText = userKelompok ? `${userKelompok.email || '-'} (${userKelompok.contact_person || '-'})` : '-';
        document.getElementById('detailPengelolaLembaga').innerText = userLembaga ? `${userLembaga.nama || '-'} (${userLembaga.email || '-'})` : '-';
        
        let prodNames = [];
        p.laporans.forEach(lap => {
            const sp = lap.sub_produk;
            const prod = sp ? sp.produk : null;
            const subName = sp && sp.nama_sub_produk ? `${prod ? prod.nama_produk : ''} - ${sp.nama_sub_produk}` : (prod ? prod.nama_produk : '-');
            prodNames.push(subName);
        });
        document.getElementById('detailProduk').innerText = prodNames.join(', ');
        
        // Toggle form vs read-only status box based on status
        const status = p.status_verifikasi_penyuluh || 'pending';
        const form = document.getElementById('formVerifyDetail');
        const readOnlyContainer = document.getElementById('verifyReadOnlyStatus');

        if (status === 'pending') {
            form.classList.remove('hidden');
            readOnlyContainer.classList.add('hidden');
            form.action = `/penyuluh/verifikasi/${p.laporan_id}`;

            // Reset radio & notes
            const radios = document.getElementsByName('status');
            if (radios.length > 0) {
                radios[0].checked = true; // approved
            }
            toggleVerificationCatatan(false);
            document.getElementById('catatanVerify').value = '';
        } else {
            form.classList.add('hidden');
            readOnlyContainer.classList.remove('hidden');

            const statusBox = document.getElementById('verifyReadOnlyStatusBox');
            const statusText = document.getElementById('verifyReadOnlyStatusText');
            const catatanText = document.getElementById('verifyReadOnlyCatatanText');

            const riwayats = p.riwayat_verifikasis || p.riwayatVerifikasis || [];
            const latest = riwayats.length > 0 ? riwayats[riwayats.length - 1] : null;
            const catatan = latest ? (latest.catatan_verifikasi_penyuluh || '-') : '-';

            if (status === 'diverifikasi') {
                statusBox.className = "p-5 rounded-3xl border border-green-200 bg-green-50/50 text-green-800 flex flex-col gap-2 shadow-sm";
                statusText.innerHTML = `
                    <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                    <span>Laporan Selesai Diverifikasi (Disetujui)</span>
                `;
            } else {
                statusBox.className = "p-5 rounded-3xl border border-rose-200 bg-rose-50/50 text-rose-800 flex flex-col gap-2 shadow-sm";
                statusText.innerHTML = `
                    <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    <span>Laporan Ditolak / Butuh Perbaikan</span>
                `;
            }
            catatanText.innerHTML = `<span class="block text-[9px] text-gray-400 uppercase tracking-widest mb-1 font-black">Catatan Verifikasi:</span> <p class="text-xs font-semibold text-gray-700 leading-relaxed">${catatan}</p>`;
        }

        // Dynamic Attributes & Proofs
        const list = document.getElementById('detailAttributesList');
        list.innerHTML = '';

        // Add Jumlah Produksi for each report
        p.laporans.forEach(lap => {
            const sp = lap.sub_produk;
            const prod = sp ? sp.produk : null;
            const subName = sp && sp.nama_sub_produk ? sp.nama_sub_produk : (prod ? prod.nama_produk : '-');
            const satuan = sp ? sp.satuan : 'Unit';
            const isVisitor = prod && (prod.menggunakan_pengunjung == 1 || prod.menggunakan_pengunjung === true);
            const label = isVisitor ? 'Total Pengunjung' : 'Produksi';

            const target = parseFloat(lap.target_laporan) || 0;
            const persentase = target > 0 ? ((lap.jumlah_produksi / target) * 100).toFixed(2) : 0;
            const targetInfo = target > 0 ? `<div class="text-[11px] text-gray-500 font-medium">Target Tahunan: ${target.toLocaleString('id-ID')} ${satuan} (Capaian: <span class="text-[#4F6F52] font-bold">${persentase}%</span>)</div>` : '';

            const prodDiv = document.createElement('div');
            prodDiv.className = target > 0 ? 'flex flex-col gap-1.5 p-3 bg-gray-50 rounded-xl border border-gray-100 col-span-2' : 'flex flex-col gap-1.5 p-3 bg-gray-50 rounded-xl border border-gray-100 col-span-1';
            prodDiv.innerHTML = `
                <div class="flex justify-between items-center w-full">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">${label} - ${subName}</span>
                    <span class="text-sm font-bold text-[#4F6F52]">${lap.jumlah_produksi ?? 0} ${satuan}</span>
                </div>
                ${targetInfo}
            `;
            list.appendChild(prodDiv);
        });

        // Add Jumlah Stup Awal if present
        let stupAwalVal = p.jumlah_stup_awal;
        if ((stupAwalVal === null || stupAwalVal === undefined) && p.laporans) {
            const firstLapWithAwal = p.laporans.find(l => l.jumlah_stup_awal !== null && l.jumlah_stup_awal !== undefined);
            if (firstLapWithAwal) {
                stupAwalVal = firstLapWithAwal.jumlah_stup_awal;
            }
        }

        if (stupAwalVal !== null && stupAwalVal !== undefined) {
            const stupAwalDiv = document.createElement('div');
            stupAwalDiv.className = 'flex flex-col gap-1 p-3.5 bg-amber-50/70 rounded-2xl border border-amber-200/70 col-span-1 shadow-sm';
            stupAwalDiv.innerHTML = `
                <div class="flex justify-between items-center w-full">
                    <span class="text-[10px] font-black text-amber-800 uppercase tracking-wider">Jumlah Stup Awal</span>
                    <span class="text-sm font-extrabold text-amber-900">${stupAwalVal} Kotak</span>
                </div>
            `;
            list.appendChild(stupAwalDiv);
        }

        // Add Jumlah Stup Saat Ini
        let stupVal = p.jumlah_stup;
        if ((stupVal === null || stupVal === undefined) && p.laporans) {
            const firstLapWithStup = p.laporans.find(l => l.jumlah_stup !== null && l.jumlah_stup !== undefined);
            if (firstLapWithStup) {
                stupVal = firstLapWithStup.jumlah_stup;
            }
        }

        if (stupVal !== null && stupVal !== undefined) {
            const stupDiv = document.createElement('div');
            stupDiv.className = 'flex flex-col gap-1 p-3.5 bg-emerald-50/70 rounded-2xl border border-emerald-200/70 col-span-1 shadow-sm';
            stupDiv.innerHTML = `
                <div class="flex justify-between items-center w-full">
                    <span class="text-[10px] font-black text-emerald-800 uppercase tracking-wider">Jumlah Stup Saat Ini</span>
                    <span class="text-sm font-extrabold text-emerald-900">${stupVal} Kotak</span>
                </div>
            `;
            list.appendChild(stupDiv);
        }

        // Add Jumlah WNA if present
        if (p.jumlah_wna !== null && p.jumlah_wna !== undefined) {
            const wnaDiv = document.createElement('div');
            wnaDiv.className = 'flex flex-col gap-1 p-3.5 bg-gray-50 rounded-2xl border border-gray-150 col-span-1 shadow-sm';
            wnaDiv.innerHTML = `
                <div class="flex justify-between items-center w-full">
                    <span class="text-[10px] font-black text-gray-500 uppercase tracking-wider">Pengunjung WNA</span>
                    <span class="text-sm font-extrabold text-[#4F6F52]">${p.jumlah_wna} Orang</span>
                </div>
            `;
            list.appendChild(wnaDiv);
        }

        // Add Jumlah WNI if present
        if (p.jumlah_wni !== null && p.jumlah_wni !== undefined) {
            const wniDiv = document.createElement('div');
            wniDiv.className = 'flex flex-col gap-1 p-3.5 bg-gray-50 rounded-2xl border border-gray-150 col-span-1 shadow-sm';
            wniDiv.innerHTML = `
                <div class="flex justify-between items-center w-full">
                    <span class="text-[10px] font-black text-gray-500 uppercase tracking-wider">Pengunjung WNI</span>
                    <span class="text-sm font-extrabold text-[#4F6F52]">${p.jumlah_wni} Orang</span>
                </div>
            `;
            list.appendChild(wniDiv);
        }

        // Add Buktis if present
        if (p.buktis && p.buktis.length > 0) {
            p.buktis.forEach(bukti => {
                const buktiDiv = document.createElement('div');
                buktiDiv.className = 'flex flex-col gap-2 p-4 bg-gray-50/80 rounded-2xl border border-gray-200/80 col-span-2 shadow-sm';
                const isPdf = bukti.file_path.toLowerCase().endsWith('.pdf');
                
                let contentHtml = '';
                if (isPdf) {
                    contentHtml = `
                        <div class="w-full flex flex-col gap-2">
                            <div class="relative w-full h-64 rounded-xl overflow-hidden border border-gray-300 bg-gray-900 shadow-inner">
                                <iframe src="/storage/${bukti.file_path}#toolbar=0&navpanes=0" class="w-full h-full rounded-xl pointer-events-none opacity-95"></iframe>
                            </div>
                            <div class="flex items-center justify-between pt-1">
                                <span class="text-[11px] font-bold text-gray-600 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6l-4-4H9z"/></svg>
                                    ${bukti.keterangan || 'Dokumen PDF Bukti Pelaporan'}
                                </span>
                                <a href="/storage/${bukti.file_path}" target="_blank" class="px-3.5 py-1.5 bg-red-600 hover:bg-red-700 text-white font-bold text-[10px] uppercase tracking-wider rounded-xl transition-all shadow-sm flex items-center gap-1.5 shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    Buka Full PDF
                                </a>
                            </div>
                        </div>
                    `;
                } else {
                    contentHtml = `
                        <div class="flex flex-col gap-2">
                            <a href="/storage/${bukti.file_path}" target="_blank" class="inline-block group relative rounded-xl overflow-hidden border border-gray-200">
                                <img src="/storage/${bukti.file_path}" class="w-full max-w-sm h-48 object-cover rounded-xl group-hover:scale-105 transition-transform duration-300" />
                                <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Lihat Foto Penuh
                                </div>
                            </a>
                            ${bukti.keterangan ? `<span class="text-[11px] font-medium text-gray-500">${bukti.keterangan}</span>` : ''}
                        </div>
                    `;
                }

                buktiDiv.innerHTML = `
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">${isPdf ? 'Lampiran Dokumen PDF' : 'Lampiran Foto Bukti'}</span>
                    ${contentHtml}
                `;
                list.appendChild(buktiDiv);
            });
        }

        openModal('modalVerifyDetail');
    }

    // Real-time Search and Sort handler for Verifikasi
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchVerifikasi');
        const sortSelect = document.getElementById('sortVerifikasi');
        const tableBody = document.getElementById('verifikasiTableBody');
        const emptyState = document.getElementById('emptySearch');
        if (!searchInput || !sortSelect || !tableBody) return;

        const rows = Array.from(tableBody.querySelectorAll('.verifikasi-row'));

        function filterAndSort() {
            const query = searchInput.value.toLowerCase().trim();
            const sortBy = sortSelect.value;
            let visibleCount = 0;

            // Filter
            rows.forEach(row => {
                const kelompok = row.getAttribute('data-kelompok') || '';
                const produk = row.getAttribute('data-produk') || '';
                const matches = kelompok.includes(query) || produk.includes(query);
                
                if (matches) {
                    row.classList.remove('hidden');
                    visibleCount++;
                } else {
                    row.classList.add('hidden');
                }
            });

            // Sort
            const sortedRows = rows.filter(row => !row.classList.contains('hidden'));
            sortedRows.sort((a, b) => {
                if (sortBy === 'kelompok_asc') {
                    return (a.getAttribute('data-kelompok') || '').localeCompare(b.getAttribute('data-kelompok') || '');
                } else if (sortBy === 'kelompok_desc') {
                    return (b.getAttribute('data-kelompok') || '').localeCompare(a.getAttribute('data-kelompok') || '');
                } else if (sortBy === 'latest') {
                    return new Date(b.getAttribute('data-date') || 0) - new Date(a.getAttribute('data-date') || 0);
                } else if (sortBy === 'oldest') {
                    return new Date(a.getAttribute('data-date') || 0) - new Date(b.getAttribute('data-date') || 0);
                }
                return 0;
            });

            // Re-append sorted rows to container
            sortedRows.forEach(row => tableBody.appendChild(row));

            // Update row numbers dynamically
            let currentIndex = 1;
            sortedRows.forEach(row => {
                const indexCell = row.querySelector('td:first-child');
                if (indexCell) {
                    indexCell.innerText = String(currentIndex++).padStart(2, '0');
                }
            });

            // Show empty state if needed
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
