@extends('layouts.app')

@section('title', 'Validasi Laporan')

@section('content')

<div class="mb-8 flex items-center gap-4">
    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#1A3636] to-[#4F6F52] flex items-center justify-center shadow-lg flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
    </div>
    <div>
        <h1 class="text-2xl font-bold text-[#1A3636] leading-tight">Validasi Laporan</h1>
        <p class="text-sm text-gray-500 mt-0.5 font-medium">Validasi laporan perkembangan kelompok binaan yang telah diverifikasi oleh penyuluh.</p>
    </div>
</div>




<div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gray-50/30">
        <h3 class="text-sm font-bold text-[#1A3636]">Daftar Validasi Seksi</h3>
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 w-full sm:w-auto">
            <!-- Month Filter -->
            <form method="GET" action="{{ route('seksi.validasi') }}" class="flex items-center gap-2">
                <select name="month" onchange="this.form.submit()" class="pl-4 pr-8 py-2 bg-white border border-gray-200 rounded-2xl text-xs font-semibold text-gray-700 focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all shadow-sm appearance-none cursor-pointer">
                    <option value="" {{ request('month') == '' ? 'selected' : '' }}>Semua Bulan</option>
                    @foreach($months as $m)
                        @php
                            $monthLabel = \Carbon\Carbon::createFromFormat('Y-m', $m)->translatedFormat('F Y');
                        @endphp
                        <option value="{{ $m }}" {{ request('month', $currentMonth) == $m ? 'selected' : '' }}>{{ $monthLabel }}</option>
                    @endforeach
                </select>
            </form>
            <!-- Sort -->
            <select id="sortValidasi" class="pl-4 pr-8 py-2 bg-white border border-gray-200 rounded-2xl text-xs font-semibold text-gray-700 focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all shadow-sm appearance-none cursor-pointer">
                <option value="oldest">Terlama</option>
                <option value="latest">Terbaru</option>
                <option value="kelompok_asc">Kelompok A-Z</option>
                <option value="kelompok_desc">Kelompok Z-A</option>
            </select>
            <!-- Search -->
            <div class="relative w-full sm:w-64">
                <input type="text" id="searchValidasi" placeholder="Cari kelompok/produk..." 
                    class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-2xl text-xs font-semibold text-gray-700 focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all placeholder-gray-400 shadow-sm" />
                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <div class="p-6 overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse border border-gray-200/80 rounded-2xl overflow-hidden shadow-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-700 font-bold uppercase tracking-wider text-[10px]">
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center w-12">No</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Kelompok</span>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Produk</span>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Periode</span>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="validasiTableBody" class="divide-y divide-gray-100">
                @forelse($pelaporans as $index => $p)
                @php
                    $statusValidasi = $p['status_validasi_seksi'] ?? 'pending';
                @endphp
                <tr class="hover:bg-gray-50/80 transition-all duration-300 group validasi-row" 
                    data-kelompok="{{ strtolower($p['kelompokUsaha']->nama_usaha ?? $p['kelompokUsaha']->nama_kelompok ?? '') }}"
                    data-produk="{{ strtolower($p['laporans']->map(function($lap) { return ($lap->subProduk->produk->nama_produk ?? '') . ' ' . ($lap->subProduk->nama_sub_produk ?? ''); })->implode(' ')) }}"
                    data-date="{{ $p['created_at'] }}">
                    <td class="py-3 px-4 border border-gray-200/60 text-center text-xs font-black text-gray-400">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        @php
                            $kelompokUsahaObj = $p['kelompokUsaha'];
                            $firstLap = $p['laporans']->first();
                            $identitas = $firstLap ? $firstLap->identitas_pelapor : null;
                        @endphp
                        <div class="flex flex-col">
                            <span class="font-bold text-gray-700">{{ $kelompokUsahaObj->nama_usaha ?? $kelompokUsahaObj->nama_kelompok ?? '-' }}</span>
                            <span class="text-[9px] text-gray-400 font-black uppercase tracking-widest">{{ $kelompokUsahaObj->jenis_kelompok_binaan ?? '-' }}</span>
                            
                            @if($identitas)
                                @if($identitas['is_lembaga'])
                                    <span class="inline-flex items-center gap-1 mt-1 text-[9px] font-bold text-blue-700 bg-blue-50 border border-blue-200/60 px-1.5 py-0.5 rounded-md w-fit" title="Laporan dikirimkan oleh {{ $identitas['nama_pelapor'] }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5" />
                                        </svg>
                                        Pelapor: {{ $identitas['nama_pelapor'] }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 mt-1 text-[9px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200/60 px-1.5 py-0.5 rounded-md w-fit" title="Laporan dikirimkan mandiri oleh Kelompok">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        Pelapor: Kelompok Binaan
                                    </span>
                                @endif
                            @endif
                        </div>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex flex-col gap-1">
                            @foreach($p['laporans'] as $lap)
                                <span class="font-bold text-[#4F6F52]">
                                    {{ $lap->subProduk && $lap->subProduk->nama_sub_produk ? ($lap->subProduk->produk->nama_produk ?? '') . ' - ' . $lap->subProduk->nama_sub_produk : ($lap->subProduk->produk->nama_produk ?? '-') }}
                                </span>
                            @endforeach
                        </div>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        @php
                            $firstLaporan = $p['laporans']->first();
                            $isTerlambat = $firstLaporan ? $firstLaporan->is_terlambat : false;
                            $keteranganTerlambat = $firstLaporan ? $firstLaporan->keterangan_keterlambatan : '';
                            $subjekJadwal = $p['jadwal']->subjek ?? null;
                        @endphp
                        @if($subjekJadwal)
                            <span class="block text-xs font-black text-[#1A3636] leading-snug mb-0.5">
                                {{ $subjekJadwal }}
                            </span>
                        @endif
                        <span class="text-[11px] font-bold text-gray-500 uppercase block">
                            {{ $p['jadwal'] ? \Carbon\Carbon::parse($p['jadwal']->tanggal_mulai)->translatedFormat('F Y') : '-' }}
                        </span>
                        <span class="text-[10px] text-gray-400 font-semibold block mt-0.5">
                            Kirim: {{ \Carbon\Carbon::parse($p['created_at'])->translatedFormat('d M Y, H:i') }} WIB
                        </span>
                        @if($isTerlambat)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 mt-1 rounded-lg text-[9px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200/50">
                                <svg class="w-2.5 h-2.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                {{ $keteranganTerlambat }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 mt-1 rounded-lg text-[9px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/50">
                                <svg class="w-2.5 h-2.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                Tepat Waktu
                            </span>
                        @endif
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex flex-col items-center gap-2">
                            @if($statusValidasi === 'pending')
                                <button onclick="openValidateDetailModal({{ json_encode($p) }})"
                                    class="px-5 py-3 bg-[#4F6F52] hover:bg-[#1A3636] text-white text-xs font-black uppercase tracking-widest rounded-2xl transition-all shadow-lg shadow-[#4F6F52]/10 hover:shadow-xl hover:shadow-[#4F6F52]/20">
                                    Periksa Laporan
                                </button>
                            @elseif($statusValidasi === 'divalidasi')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                    Selesai Validasi
                                </span>
                                <button onclick="openValidateDetailModal({{ json_encode($p) }})" class="text-[10px] font-bold text-[#4F6F52] hover:text-[#1A3636] underline underline-offset-2 transition-colors">Detail Laporan</button>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200/60">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                                    Ditolak
                                </span>
                                <button onclick="openValidateDetailModal({{ json_encode($p) }})" class="text-[10px] font-bold text-[#4F6F52] hover:text-[#1A3636] underline underline-offset-2 transition-colors">Detail Laporan</button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-16 text-center text-gray-400 font-bold text-xs uppercase tracking-wider border border-gray-200/60">
                        Tidak ada laporan untuk ditampilkan
                    </td>
                </tr>
                @endforelse
                <tr id="emptySearch" class="hidden">
                    <td colspan="6" class="py-16 text-center text-gray-400 font-bold text-xs uppercase tracking-wider border border-gray-200/60">
                        Laporan tidak ditemukan
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL OVERLAY --}}
<div id="modalOverlay" class="fixed inset-0 bg-[#1A3636]/40 backdrop-blur-[2px] z-[90] hidden transition-all duration-300"></div>

{{-- MODAL DETAIL VALIDASI --}}
<div id="modalValidateDetail" class="fixed inset-0 z-[100] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-2xl rounded-[3rem] shadow-2xl overflow-hidden border border-gray-100 transform transition-all duration-300 scale-95 opacity-0 modal-content">
        
        <!-- Header -->
        <div class="px-8 py-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/30">
            <div>
                <h3 class="font-bold text-[#1A3636] text-base leading-tight">Validasi Detail Laporan</h3>
                <p id="verifySubtitle" class="text-[10px] text-gray-400 font-medium mt-0.5">Periode Laporan</p>
            </div>
            <button onclick="closeModal('modalValidateDetail')" class="w-10 h-10 flex items-center justify-center rounded-2xl hover:bg-gray-100 transition-all text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <form id="formVerifyDetail" action="" method="POST">
            @csrf
            
            <div class="p-8 space-y-6 max-h-[60vh] overflow-y-auto custom-scrollbar">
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

                <!-- Attributes List -->
                <div class="space-y-3">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block">Metrik Perkembangan</span>
                    <div id="detailAttributesList" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <!-- Filled via JavaScript -->
                    </div>
                </div>

                <!-- Status Validasi -->
                <div class="space-y-3">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block">Keputusan Validasi</span>
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Setujui -->
                        <label class="relative flex items-center justify-between p-4 rounded-2xl border border-gray-200 cursor-pointer hover:bg-gray-50 transition-all group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-green-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-gray-700">Setujui</span>
                                    <span class="text-[9px] text-gray-400">Laporan disetujui untuk diproses</span>
                                </div>
                            </div>
                            <input type="radio" name="status" value="approved" checked onchange="toggleVerificationCatatan(false)"
                                class="w-4 h-4 text-[#4F6F52] border-gray-300 focus:ring-[#4F6F52] focus:ring-2">
                        </label>

                        <!-- Tolak -->
                        <label class="relative flex items-center justify-between p-4 rounded-2xl border border-gray-200 cursor-pointer hover:bg-gray-50 transition-all group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-red-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path d="M18 6 6 18M6 6l12 12"/>
                                    </svg>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-gray-700">Tolak</span>
                                    <span class="text-[9px] text-gray-400">Laporan ditolak & perlu revisi</span>
                                </div>
                            </div>
                            <input type="radio" name="status" value="rejected" onchange="toggleVerificationCatatan(true)"
                                class="w-4 h-4 text-[#4F6F52] border-gray-300 focus:ring-[#4F6F52] focus:ring-2">
                        </label>
                    </div>
                </div>

                <!-- Catatan / Reason -->
                <div class="space-y-2">
                    <label id="labelCatatanVerify" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest transition-colors">Catatan Validasi</label>
                    <textarea id="catatanVerify" name="catatan" rows="3" placeholder="Tambahkan catatan jika diperlukan..."
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl text-xs font-semibold text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] focus:bg-white outline-none transition-all resize-none"></textarea>
                </div>
            </div>

            <!-- Footer Buttons -->
            <div class="p-8 border-t border-gray-50 bg-gray-50/20 flex gap-3">
                <button type="button" onclick="closeModal('modalValidateDetail')"
                    class="flex-1 py-4 border border-gray-200 text-gray-400 font-bold uppercase tracking-widest text-xs rounded-2xl hover:bg-gray-50 transition-all">
                    Batal
                </button>
                <button type="button" onclick="showConfirmVerify()" id="btnSubmitVerify"
                    class="flex-1 py-4 bg-[#4F6F52] hover:bg-[#1A3636] text-white font-black uppercase tracking-widest text-xs rounded-2xl transition-all shadow-xl shadow-[#4F6F52]/20">
                    Kirim Keputusan
                </button>
            </div>
        </form>

        <!-- Read-only Status container -->
        <div id="validasiReadOnlyStatus" class="hidden p-8 border-t border-gray-100 space-y-4">
            <div class="p-5 rounded-3xl border flex flex-col gap-2" id="validasiReadOnlyStatusBox">
                <div class="flex items-center gap-2 font-bold text-sm" id="validasiReadOnlyStatusText">
                    <!-- Icon & text -->
                </div>
                <div class="text-xs text-gray-500 font-semibold" id="validasiReadOnlyCatatanText">
                    <!-- Catatan -->
                </div>
            </div>
            <button type="button" onclick="closeModal('modalValidateDetail')" class="w-full py-4 border border-gray-200 text-gray-500 font-bold uppercase tracking-widest text-xs rounded-2xl hover:bg-gray-50 transition-all">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Validasi -->
<div id="modalConfirmVerify" class="fixed inset-0 z-[120] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[2.5rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content border border-gray-100">
        <div class="p-6 text-center space-y-4">
            <div class="w-16 h-16 bg-[#4F6F52]/10 text-[#4F6F52] rounded-full flex items-center justify-center mx-auto mb-2" id="confirmVerifyIcon">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <h3 class="text-xl font-black text-[#1A3636] uppercase tracking-tight" id="confirmVerifyTitle">Konfirmasi Keputusan</h3>
            <p class="text-sm text-gray-500 font-semibold leading-relaxed" id="confirmVerifyMessage">Apakah Anda yakin dengan keputusan validasi ini?</p>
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

    function toggleVerificationCatatan(required) {
        const label = document.getElementById('labelCatatanVerify');
        const textarea = document.getElementById('catatanVerify');
        const btn = document.getElementById('btnSubmitVerify');

        if (required) {
            label.innerText = 'Catatan Penolakan (Wajib)';
            label.className = 'block text-[10px] font-black text-red-500 uppercase tracking-widest';
            textarea.setAttribute('required', 'required');
            textarea.placeholder = 'Berikan alasan mengapa laporan ini ditolak...';
            btn.className = 'w-full py-4 bg-red-600 hover:bg-red-700 text-white font-black uppercase tracking-widest text-xs rounded-2xl transition-all shadow-xl shadow-red-600/20';
        } else {
            label.innerText = 'Catatan Validasi';
            label.className = 'block text-[10px] font-black text-gray-400 uppercase tracking-widest';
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
        const modalVerify = document.getElementById('modalValidateDetail');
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
            const modalVerify = document.getElementById('modalValidateDetail');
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

    function openValidateDetailModal(p) {
        const start = formatIndonesiaDate(p.jadwal ? p.jadwal.tanggal_mulai : null);
        const end = formatIndonesiaDate(p.jadwal ? p.jadwal.tanggal_selesai : null);
        document.getElementById('verifySubtitle').innerText = `Periode ${start} s/d ${end}`;
        
        const kelompokUsaha = p.kelompokUsaha;
        document.getElementById('detailKelompok').innerText = kelompokUsaha ? (kelompokUsaha.nama_usaha || kelompokUsaha.nama_kelompok || '-') : '-';
        
        // Populate reporter identitas details
        const firstLap = p.laporans && p.laporans.length > 0 ? (p.laporans[0] || p.laporans.first) : null;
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
        
        // Toggle form vs read-only status based on status
        const status = p.status_validasi_seksi || 'pending';
        const form = document.getElementById('formVerifyDetail');
        const readOnlyContainer = document.getElementById('validasiReadOnlyStatus');

        if (status === 'pending') {
            form.classList.remove('hidden');
            readOnlyContainer.classList.add('hidden');
            form.action = `/seksi/validasi/${p.laporan_id}`;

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

            const statusBox = document.getElementById('validasiReadOnlyStatusBox');
            const statusText = document.getElementById('validasiReadOnlyStatusText');
            const catatanText = document.getElementById('validasiReadOnlyCatatanText');

            const riwayats = p.riwayat_verifikasis || p.riwayatVerifikasis || [];
            const latest = riwayats.length > 0 ? riwayats[riwayats.length - 1] : null;
            const catatan = latest ? (latest.catatan_validasi_seksi || '-') : '-';

            if (status === 'divalidasi') {
                statusBox.className = "p-5 rounded-3xl border border-green-200 bg-green-50/50 text-green-800 flex flex-col gap-2 shadow-sm";
                statusText.innerHTML = `
                    <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                    <span>Laporan Selesai Divalidasi (Disetujui)</span>
                `;
            } else {
                statusBox.className = "p-5 rounded-3xl border border-rose-200 bg-rose-50/50 text-rose-800 flex flex-col gap-2 shadow-sm";
                statusText.innerHTML = `
                    <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    <span>Laporan Ditolak / Butuh Perbaikan</span>
                `;
            }
            catatanText.innerHTML = `<span class="block text-[9px] text-gray-400 uppercase tracking-widest mb-1 font-black">Catatan Validasi:</span> <p class="text-xs font-semibold text-gray-700 leading-relaxed">${catatan}</p>`;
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

        openModal('modalValidateDetail');
    }

    // Real-time Search and Sort handler for Validasi
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchValidasi');
        const sortSelect = document.getElementById('sortValidasi');
        const tableBody = document.getElementById('validasiTableBody');
        const emptyState = document.getElementById('emptySearch');
        if (!searchInput || !sortSelect || !tableBody) return;

        const rows = Array.from(tableBody.querySelectorAll('.validasi-row'));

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

            // Re-append sorted rows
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
