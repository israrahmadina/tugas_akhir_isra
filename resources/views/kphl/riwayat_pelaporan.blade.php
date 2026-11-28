@extends('layouts.app')

@section('title', 'Riwayat Pelaporan')

@section('content')

<!-- TITLE -->
<h2 class="text-base font-semibold text-gray-800 mb-4">Riwayat Pelaporan Kelompok Binaan</h2>

<!-- FILTER BAR CARD -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3 flex-1">
            <!-- SEARCH INPUT -->
            <div class="flex items-center gap-2 bg-white border border-gray-200 rounded-xl px-3.5 h-9 w-full sm:w-64 focus-within:border-[#3B6D11] transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                </svg>
                <input type="text" id="searchInput" placeholder="Cari kelompok, produk..."
                    class="bg-transparent text-xs text-gray-700 placeholder-gray-400 outline-none w-full" />
            </div>

            <!-- FILTER KELOMPOK -->
            <div class="flex items-center bg-white border border-gray-200 rounded-xl px-3 h-9">
                <select id="filterKelompok" class="bg-transparent text-xs text-gray-700 outline-none font-medium cursor-pointer">
                    <option value="all">Semua Kelompok</option>
                    @foreach($semuaKelompok as $kel)
                        <option value="{{ strtolower($kel->nama_usaha) }}">{{ $kel->nama_usaha }}</option>
                    @endforeach
                </select>
            </div>

            <!-- FILTER PRODUK -->
            <div class="flex items-center bg-white border border-gray-200 rounded-xl px-3 h-9">
                <select id="filterProduk" class="bg-transparent text-xs text-gray-700 outline-none font-medium cursor-pointer">
                    <option value="all">Semua Produk</option>
                    @foreach($semuaProduk as $prod)
                        <option value="{{ strtolower($prod->nama_produk) }}">{{ $prod->nama_produk }}</option>
                    @endforeach
                </select>
            </div>

            <!-- FILTER TAHUN -->
            <div class="flex items-center bg-white border border-gray-200 rounded-xl px-3 h-9">
                <select id="filterTahun" class="bg-transparent text-xs text-gray-700 outline-none font-medium cursor-pointer">
                    <option value="all">Semua Tahun</option>
                    @foreach($semuaTahun as $thn)
                        <option value="{{ $thn }}">{{ $thn }}</option>
                    @endforeach
                </select>
            </div>

            <!-- FILTER BULAN -->
            <div class="flex items-center bg-white border border-gray-200 rounded-xl px-3 h-9">
                <select id="filterBulan" class="bg-transparent text-xs text-gray-700 outline-none font-medium cursor-pointer">
                    <option value="all">Semua Bulan</option>
                    @foreach($semuaBulan as $nomor => $nama)
                        <option value="{{ $nomor }}">{{ $nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- SORT BY -->
            <div class="flex items-center bg-white border border-gray-200 rounded-xl px-3 h-9">
                <select id="sortRiwayat" class="bg-transparent text-xs text-gray-700 outline-none font-medium cursor-pointer">
                    <option value="latest">Terbaru</option>
                    <option value="oldest">Terlama</option>
                    <option value="kelompok_asc">Kelompok (A-Z)</option>
                    <option value="kelompok_desc">Kelompok (Z-A)</option>
                    <option value="produksi_desc">Produksi Tertinggi</option>
                    <option value="produksi_asc">Produksi Terendah</option>
                </select>
            </div>
        </div>

        <!-- UNDUH LAPORAN BUTTON -->
        <button onclick="openDownloadModal()"
            class="flex items-center gap-1.5 h-9 px-4 bg-[#3B6D11] hover:bg-[#27500A] text-white text-xs font-semibold rounded-xl transition-all shadow-sm shrink-0 ml-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 3v13m-4-4l4 4 4-4"/>
            </svg>
            Unduh Laporan
        </button>
    </div>
</div>

<!-- TABEL RIWAYAT PELAPORAN CARD -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse border border-gray-200/80 rounded-2xl overflow-hidden shadow-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-700 font-bold uppercase tracking-wider text-xs">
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
                            <span>Subjek</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Nama KUPS (Kelompok Binaan)</span>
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
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">
                        <div class="flex items-center gap-1.5 justify-center">
                            <span>Jumlah Stup</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">WNA</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">WNI</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-right">Target (Tahunan)</th>
                    <th id="headerJumlahProduksi" class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-right">
                        <div class="flex items-center gap-1.5 justify-end">
                             {{ $laporanKupsBulan->first()['menggunakan_pengunjung'] ?? false
                                ? 'Total Pengunjung'
                                : 'Jumlah Produksi' }}
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Capaian (%)</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Status</th>
                </tr>
            </thead>
            <tbody id="riwayatTableBody" class="divide-y divide-gray-100">
                @forelse($laporanKupsBulan as $index => $lap)
                <tr class="laporan-row hover:bg-gray-50/80 transition-all duration-300 group cursor-pointer"
                    onclick="openKphlDetailModal({{ json_encode($lap) }})"
                     data-kelompok="{{ strtolower($lap['nama_usaha']) }}"
                     data-bulan="{{ $lap['bulan_angka'] }}"
                     data-produk="{{ strtolower($lap['nama_produk']) }}"
                     data-tahun="{{ $lap['tahun'] }}"
                     data-date="{{ $lap['created_at'] }}"
                     data-produksi="{{ $lap['jumlah_produksi'] }}">
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-400 font-normal text-xs">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="text-xs font-normal text-gray-800 uppercase">{{ $lap['subjek'] }}</span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="text-xs font-normal text-gray-800">{{ $lap['nama_usaha'] }}</span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="text-xs font-normal text-gray-800">
                            {{ $lap['nama_produk'] }}
                        </span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-center text-xs font-normal text-gray-800">
                        {{ is_null($lap['jumlah_stup']) ? '-' : $lap['jumlah_stup'] }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-center text-xs font-normal text-gray-800">
                        {{ is_null($lap['jumlah_wna']) ? '-' : $lap['jumlah_wna'] }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-center text-xs font-normal text-gray-800">
                        {{ is_null($lap['jumlah_wni']) ? '-' : $lap['jumlah_wni'] }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-right text-xs font-normal text-gray-800">
                        @php
                            $satuanDisplay = (strtolower($lap['satuan'] ?? '') === 'm3') ? 'm³' : $lap['satuan'];
                        @endphp
                        @if(($lap['target_laporan'] ?? 0) > 0)
                            @if($lap['menggunakan_pengunjung'])
                                {{ number_format($lap['target_laporan'],0,',','.') }} Orang
                            @else
                                {{ number_format($lap['target_laporan'],0,',','.') }} {{ $satuanDisplay }}
                            @endif
                        @else
                            <span class="text-gray-400 font-normal">-</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-right text-xs font-normal text-gray-800">
                        {{ number_format($lap['jumlah_produksi'], 0, ',', '.') }} {{ $satuanDisplay }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-center text-xs font-normal text-gray-800">
                        @if(($lap['target_laporan'] ?? 0) > 0)
                            @php
                                $pct = round(($lap['jumlah_produksi'] / $lap['target_laporan']) * 100, 2);
                            @endphp
                            <span>
                                {{ $pct }}%
                            </span>
                        @else
                            <span class="text-gray-400 font-normal">-</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-left text-xs font-normal text-gray-800">
                        @php
                            $r = collect($lap['riwayat_verifikasis'] ?? [])->first();
                            $tglVerif = ($r && !empty($r->tanggal_verifikasi)) ? \Carbon\Carbon::parse($r->tanggal_verifikasi)->format('d/m/Y') : '-';
                            $tglValid = ($r && !empty($r->tanggal_validasi)) ? \Carbon\Carbon::parse($r->tanggal_validasi)->format('d/m/Y') : '-';
                        @endphp
                        <div class="inline-flex flex-col gap-1 text-xs min-w-[140px]">
                            <div class="flex items-center">
                                <span class="w-20 text-gray-600 font-normal">Verifikasi</span>
                                <span class="mr-1.5 text-gray-400 font-normal">:</span>
                                <span class="font-normal text-gray-800">{{ $tglVerif }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="w-20 text-gray-600 font-normal">Validasi</span>
                                <span class="mr-1.5 text-gray-400 font-normal">:</span>
                                <span class="font-normal text-gray-800">{{ $tglValid }}</span>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="py-12 text-center text-gray-400 border border-gray-200/60 font-medium">Belum ada laporan masuk.</td>
                </tr>
                @endforelse
                <tr id="emptySearch" class="hidden">
                    <td colspan="13" class="py-12 text-center text-gray-400 border border-gray-200/60 font-medium">Laporan tidak ditemukan.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Container Overlay -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden transition-opacity duration-300 bg-black/40 backdrop-blur-[2px]"></div>

<!-- Modal Detail Laporan KPHL -->
<div id="modalDetailKphl" class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-3xl rounded-[3rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <!-- Modal Header -->
        <div class="p-8 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h3 class="text-2xl font-black text-[#1A3636] uppercase tracking-tighter">Detail Riwayat Laporan</h3>
                <p id="detailSubtitle" class="text-xs text-gray-400 font-bold tracking-widest uppercase mt-1"></p>
            </div>
            <button onclick="closeModal('modalDetailKphl')" class="w-10 h-10 flex items-center justify-center rounded-2xl hover:bg-white hover:shadow-md transition-all text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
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
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Kelompok Binaan</span>
                            <span id="detailKelompokName" class="text-sm font-bold text-gray-800"></span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Produk / Sub Produk</span>
                            <span id="detailProdukName" class="text-sm font-bold text-gray-800"></span>
                        </div>
                        <div>
                            <span id="labelJumlahProduksi" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Jumlah Produksi</span>
                            <span id="detailJumlahProduksi" class="text-lg font-black text-gray-800"></span>
                            <div id="detailTargetContainer" class="mt-1 text-xs text-gray-500 font-medium hidden">
                                Target: <span id="detailTargetVal" class="font-bold text-gray-700"></span> - Capaian: <span id="detailPersentaseVal" class="font-extrabold text-[#4F6F52]"></span>
                            </div>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Jumlah Stup (Kotak Lebah)</span>
                            <span id="detailJumlahStup" class="text-lg font-black text-gray-800"></span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Pengunjung WNA</span>
                            <span id="detailJumlahWna" class="text-lg font-black text-gray-800"></span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Pengunjung WNI</span>
                            <span id="detailJumlahWni" class="text-lg font-black text-gray-800"></span>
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

                <!-- Right: Stepper Timeline -->
                <div class="space-y-6">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-6 bg-[#4F6F52] rounded-full"></div>
                        <h4 class="text-xs font-black text-[#1A3636] uppercase tracking-wider">Timeline Pelaporan & Verifikasi</h4>
                    </div>

                    <div class="relative border-l-2 border-gray-100 pl-6 ml-3 space-y-8">
                        
                        <!-- STEP 1: UPLOAD LAPORAN -->
                        <div class="relative">
                            <div class="absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-4 border-white shadow-sm bg-emerald-500"></div>
                            <div>
                                <h5 class="text-xs font-black text-gray-800 uppercase tracking-wider">Laporan Dikirim</h5>
                                <p id="stepUploadTanggal" class="text-[10px] text-gray-500 font-semibold mt-0.5"></p>
                            </div>
                        </div>

                        <!-- STEP 2: VERIFIKASI PENYULUH -->
                        <div class="relative">
                            <div id="stepPenyuluhDot" class="absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-4 border-white shadow-sm"></div>
                            <div>
                                <div class="flex justify-between items-start">
                                    <h5 class="text-xs font-black text-gray-800 uppercase tracking-wider">Verifikasi Penyuluh</h5>
                                    <span id="stepPenyuluhStatus" class="px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider"></span>
                                </div>
                                <p id="stepPenyuluhTanggal" class="text-[10px] text-gray-500 font-semibold mt-0.5"></p>
                                <div id="stepPenyuluhCatatanContainer" class="mt-2 p-3 bg-gray-50 border border-gray-100 rounded-xl text-xs font-medium text-gray-500">
                                    Catatan: <span id="stepPenyuluhCatatan" class="text-gray-700"></span>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 3: VALIDASI SEKSI -->
                        <div class="relative">
                            <div id="stepSeksiDot" class="absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-4 border-white shadow-sm"></div>
                            <div>
                                <div class="flex justify-between items-start">
                                    <h5 class="text-xs font-black text-gray-800 uppercase tracking-wider">Validasi Seksi (KPHL)</h5>
                                    <span id="stepSeksiStatus" class="px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider"></span>
                                </div>
                                <p id="stepSeksiTanggal" class="text-[10px] text-gray-500 font-semibold mt-0.5"></p>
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
                <button type="button" onclick="closeModal('modalDetailKphl')" class="px-8 py-4 bg-[#1A3636] hover:bg-[#4F6F52] text-white font-black uppercase tracking-widest text-xs rounded-2xl transition-all shadow-xl shadow-gray-200">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DOWNLOAD FILTER -->
<!-- MODAL DOWNLOAD FILTER -->
<div id="downloadModal" class="fixed inset-0 z-[80] hidden overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl transform transition-all border border-gray-100">
        <!-- Modal Header -->
        <div class="bg-[#3B6D11] px-6 py-4 flex justify-between items-center text-white">
            <div>
                <h3 class="text-xs font-black uppercase tracking-widest">UNDUH LAPORAN PRODUKSI</h3>
            </div>
            <button type="button" onclick="closeDownloadModal()" class="text-white/80 hover:text-white focus:outline-none transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Modal Body -->
        <form action="{{ Auth::user()->role->role_name === 'Seksi' ? route('seksi.download') : route('kphl.download') }}" method="GET" class="p-6 space-y-4">
            <!-- Jenis Laporan Dropdown -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Jenis Laporan</label>
                <select name="jenis_laporan" id="jenisLaporanSelect" onchange="toggleJenisLaporanDownloadModal(this.value)" class="w-full px-3.5 py-2.5 text-xs font-semibold border border-gray-200 rounded-xl focus:outline-none focus:border-[#3B6D11] text-gray-700 bg-white shadow-sm">
                    <option value="per_kelompok" selected>Rekapan Laporan Kelompok</option>
                    <option value="per_produk">Rekapan Produk</option>
                </select>
            </div>

            <!-- Kelompok Binaan Container (Tampil jika Laporan Per Kelompok) -->
            <div id="dlKelompokContainer" class="space-y-1.5 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kelompok Binaan</label>
                    <span class="text-[10px] text-gray-400 font-semibold">(Pilih Kelompok)</span>
                </div>
                <select id="dlKelompokSelect" name="kelompok_id" class="w-full px-3.5 py-2.5 text-xs font-semibold border border-gray-200 rounded-xl focus:outline-none focus:border-[#3B6D11] text-gray-700 bg-white shadow-sm">
                    <option value="all">Semua Kelompok Binaan</option>
                    @foreach($semuaKelompok as $kel)
                        <option value="{{ $kel->kelompok_id }}">{{ $kel->nama_usaha }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Produk Container (Tampil jika Laporan Per Produk) -->
            <div id="dlProdukContainer" class="hidden space-y-1.5 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Produk</label>
                    <span class="text-[10px] text-gray-400 font-semibold">(Pilih Produk)</span>
                </div>
                <select id="dlProdukSelect" disabled class="w-full px-3.5 py-2.5 text-xs font-semibold border border-gray-200 rounded-xl focus:outline-none focus:border-[#3B6D11] text-gray-700 bg-white shadow-sm">
                    <option value="all">Semua Produk</option>
                    @foreach($semuaProduk as $prod)
                        <option value="{{ $prod->produk_id }}">{{ $prod->nama_produk }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tahun Pelaporan (Di akhir) -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Tahun Pelaporan</label>
                <select name="tahun" class="w-full px-3.5 py-2.5 text-xs font-semibold border border-gray-200 rounded-xl focus:outline-none focus:border-[#3B6D11] text-gray-700 bg-white shadow-sm">
                    <option value="all">Semua Tahun</option>
                    @if(isset($semuaTahun) && count($semuaTahun) > 0)
                        @foreach($semuaTahun as $th)
                            <option value="{{ $th }}" {{ $th == date('Y') ? 'selected' : '' }}>{{ $th }}</option>
                        @endforeach
                    @else
                        <option value="{{ date('Y') }}" selected>{{ date('Y') }}</option>
                        <option value="{{ date('Y') - 1 }}">{{ date('Y') - 1 }}</option>
                    @endif
                </select>
            </div>

            <!-- Modal Footer -->
            <div class="pt-4 flex justify-end gap-3 border-t border-gray-100">
                <button type="button" onclick="closeDownloadModal()" class="px-5 py-2.5 border border-gray-200 text-gray-600 text-xs font-bold rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2.5 bg-[#3B6D11] hover:bg-[#27500A] text-white text-xs font-bold rounded-xl transition-all shadow-md flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 3v13m-4-4l4 4 4-4"/>
                    </svg>
                    Download
                </button>
            </div>
        </form>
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
// Client-side unified search, filters & sort
function applyFilters() {
    const searchVal = document.getElementById('searchInput').value.toLowerCase().trim();
    const kelompokVal = document.getElementById('filterKelompok').value;
    const produkVal = document.getElementById('filterProduk').value;
    const tahunVal = document.getElementById('filterTahun').value;
    const bulanVal = document.getElementById('filterBulan').value;
    const sortBy = document.getElementById('sortRiwayat').value;
    const tableBody = document.getElementById('riwayatTableBody');
    const emptyState = document.getElementById('emptySearch');
    if (!tableBody) return;

    const rows = Array.from(tableBody.querySelectorAll('.laporan-row'));
    let visibleCount = 0;

    // Filter
    rows.forEach(row => {
        const rowKelompok = row.getAttribute('data-kelompok') || '';
        const rowProduk = row.getAttribute('data-produk') || '';
        const rowTahun = row.getAttribute('data-tahun') || '';
        const rowBulan = row.getAttribute('data-bulan') || '';

        // Check search match
        const matchesSearch = !searchVal || rowKelompok.includes(searchVal) || rowProduk.includes(searchVal);

        // Check kelompok match
        const matchesKelompok = kelompokVal === 'all' || rowKelompok === kelompokVal || rowKelompok.includes(kelompokVal);

        // Check produk match
        const matchesProduk = produkVal === 'all' || rowProduk === produkVal || rowProduk.includes(produkVal);

        // Check tahun match
        const matchesTahun = tahunVal === 'all' || rowTahun === tahunVal;
        const matchesBulan = bulanVal === 'all' || rowBulan === bulanVal;

        if (matchesSearch &&
            matchesKelompok &&
            matchesProduk &&
            matchesTahun &&
            matchesBulan) {
            row.style.display = '';
            row.classList.remove('hidden-by-filter');
            visibleCount++;
        } else {
            row.style.display = 'none';
            row.classList.add('hidden-by-filter');
        }
    });

    // Sort
    const sortedRows = rows.filter(row => !row.classList.contains('hidden-by-filter'));
    sortedRows.sort((a, b) => {
        if (sortBy === 'kelompok_asc') {
            return (a.getAttribute('data-kelompok') || '').localeCompare(b.getAttribute('data-kelompok') || '');
        } else if (sortBy === 'kelompok_desc') {
            return (b.getAttribute('data-kelompok') || '').localeCompare(a.getAttribute('data-kelompok') || '');
        } else if (sortBy === 'latest') {
            return new Date(b.getAttribute('data-date') || 0) - new Date(a.getAttribute('data-date') || 0);
        } else if (sortBy === 'oldest') {
            return new Date(a.getAttribute('data-date') || 0) - new Date(b.getAttribute('data-date') || 0);
        } else if (sortBy === 'produksi_desc') {
            return parseFloat(b.getAttribute('data-produksi') || 0) - parseFloat(a.getAttribute('data-produksi') || 0);
        } else if (sortBy === 'produksi_asc') {
            return parseFloat(a.getAttribute('data-produksi') || 0) - parseFloat(b.getAttribute('data-produksi') || 0);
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

    if (visibleCount === 0) {
        emptyState.classList.remove('hidden');
    } else {
        emptyState.classList.add('hidden');
    }
}

document.getElementById('searchInput').addEventListener('input', applyFilters);
document.getElementById('filterKelompok').addEventListener('change', applyFilters);
document.getElementById('filterProduk').addEventListener('change', applyFilters);
document.getElementById('filterTahun').addEventListener('change', applyFilters);
document.getElementById('filterBulan').addEventListener('change', applyFilters);
document.getElementById('sortRiwayat').addEventListener('change', applyFilters);

function openKphlDetailModal(lap) {
    const modal = document.getElementById('modalDetailKphl');
    const overlay = document.getElementById('modalOverlay');

    // Fill details
    document.getElementById('detailSubtitle').innerText = 'Periode: ' + lap.bulan;
    document.getElementById('detailKelompokName').innerText = lap.nama_usaha;
    document.getElementById('detailProdukName').innerText = lap.nama_produk;
    
    const labelEl = document.getElementById('labelJumlahProduksi');
    if (labelEl) {
        labelEl.innerText = lap.menggunakan_pengunjung ? 'Total Pengunjung' : 'Jumlah Produksi';
    }
    const headerEl = document.getElementById('headerJumlahProduksi');

if (headerEl) {
    headerEl.querySelector('span').innerText =
        lap.menggunakan_pengunjung
            ? 'Total Pengunjung'
            : 'Jumlah Produksi';
}
    document.getElementById('detailJumlahProduction' ? 'detailJumlahProduction' : 'detailJumlahProduksi').innerText = Number(lap.jumlah_produksi).toLocaleString('id-ID') + ' ' + lap.satuan;

    const target = parseFloat(lap.target_laporan) || 0;
    const targetContainer = document.getElementById('detailTargetContainer');
    if (target > 0) {
        targetContainer.classList.remove('hidden');
        const persentase = ((lap.jumlah_produksi / target) * 100).toFixed(2);
        document.getElementById('detailTargetVal').innerText = `${target.toLocaleString('id-ID')} ${lap.satuan}`;
        document.getElementById('detailPersentaseVal').innerText = `${persentase}%`;
    } else {
        targetContainer.classList.add('hidden');
    }
    document.getElementById('detailJumlahStup').innerText = lap.jumlah_stup !== null && lap.jumlah_stup !== undefined ? Number(lap.jumlah_stup).toLocaleString('id-ID') + ' Stup' : '-';
    document.getElementById('detailJumlahWna').innerText = lap.jumlah_wna !== null && lap.jumlah_wna !== undefined ? Number(lap.jumlah_wna).toLocaleString('id-ID') + ' Orang' : '-';
    document.getElementById('detailJumlahWni').innerText = lap.jumlah_wni !== null && lap.jumlah_wni !== undefined ? Number(lap.jumlah_wni).toLocaleString('id-ID') + ' Orang' : '-';

    // Buktis
    const buktisList = document.getElementById('detailBuktisList');
    buktisList.innerHTML = '';
    const fotoContainer = document.getElementById('detailFotoContainer');
    if (lap.buktis && lap.buktis.length > 0) {
        fotoContainer.classList.remove('hidden');
        lap.buktis.forEach(bukti => {
            const isPdf = bukti.file_path.toLowerCase().endsWith('.pdf');
            const div = document.createElement('div');
            div.className = 'relative rounded-2xl overflow-hidden border border-gray-200/60 bg-gray-100 p-2';
            
            if (isPdf) {
                div.innerHTML = `
                    <a href="/storage/${bukti.file_path}" target="_blank" class="text-blue-500 hover:text-blue-700 underline font-bold text-xs flex items-center gap-2 p-2">
                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6l-4-4H9z"/></svg>
                        Lihat Dokumen PDF
                    </a>
                `;
            } else {
                div.innerHTML = `
                    <div class="relative group rounded-xl overflow-hidden">
                        <img src="/storage/${bukti.file_path}" class="w-full h-32 object-cover">
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <a href="/storage/${bukti.file_path}" target="_blank" class="px-3 py-1.5 bg-white text-[#1A3636] text-[9px] font-black uppercase tracking-widest rounded-lg shadow-lg hover:scale-105 transition-all">
                                Ukuran Penuh
                            </a>
                        </div>
                    </div>
                `;
            }
            buktisList.appendChild(div);
        });
        document.getElementById('detailKeteranganBukti').innerText = lap.buktis[0].keterangan || '-';
    } else {
        fotoContainer.classList.add('hidden');
        document.getElementById('detailKeteranganBukti').innerText = '-';
    }

    // Step 1: Upload time
    const step1Tanggal = document.getElementById('stepUploadTanggal');
    if (lap.created_at) {
        const date = new Date(lap.created_at);
        step1Tanggal.innerText = 'Dikirim pada: ' + date.toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'medium' }) + ' WIB';
    } else {
        step1Tanggal.innerText = '-';
    }

    // Riwayat Verifikasi
    const r = lap.riwayat_verifikasis && lap.riwayat_verifikasis.length > 0 ? lap.riwayat_verifikasis[0] : null;

    // Step 2: Penyuluh
    const step2Dot = document.getElementById('stepPenyuluhDot');
    const step2Status = document.getElementById('stepPenyuluhStatus');
    const step2Tanggal = document.getElementById('stepPenyuluhTanggal');
    const step2CatatanContainer = document.getElementById('stepPenyuluhCatatanContainer');
    const step2Catatan = document.getElementById('stepPenyuluhCatatan');

    if (r && r.status_verifikasi_penyuluh) {
        const isApproved = r.status_verifikasi_penyuluh === 'diverifikasi';
        step2Status.innerText = isApproved ? 'Diverifikasi' : 'Ditolak';
        step2Status.className = isApproved 
            ? 'px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider bg-green-100 text-green-700' 
            : 'px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider bg-red-100 text-red-700';
        step2Dot.className = isApproved 
            ? 'absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-4 border-white shadow-sm bg-emerald-500' 
            : 'absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-4 border-white shadow-sm bg-rose-500';
        
        if (r.tanggal_verifikasi) {
            const date = new Date(r.tanggal_verifikasi);
            step2Tanggal.innerText = (isApproved ? 'Diverifikasi pada: ' : 'Ditolak pada: ') + date.toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'medium' }) + ' WIB';
        } else {
            step2Tanggal.innerText = 'Sudah diproses';
        }

        if (r.catatan_verifikasi_penyuluh) {
            step2Catatan.innerText = r.catatan_verifikasi_penyuluh;
            step2CatatanContainer.classList.remove('hidden');
        } else {
            step2CatatanContainer.classList.add('hidden');
        }
    } else {
        step2Status.innerText = 'Pending';
        step2Status.className = 'px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider bg-yellow-100 text-yellow-700';
        step2Dot.className = 'absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-4 border-white shadow-sm bg-yellow-400';
        step2Tanggal.innerText = 'Menunggu verifikasi';
        step2CatatanContainer.classList.add('hidden');
    }

    // Step 3: Seksi
    const step3Dot = document.getElementById('stepSeksiDot');
    const step3Status = document.getElementById('stepSeksiStatus');
    const step3Tanggal = document.getElementById('stepSeksiTanggal');
    const step3CatatanContainer = document.getElementById('stepSeksiCatatanContainer');
    const step3Catatan = document.getElementById('stepSeksiCatatan');

    if (r && r.status_validasi_seksi) {
        const isApproved = r.status_validasi_seksi === 'divalidasi';
        step3Status.innerText = isApproved ? 'Divalidasi' : 'Ditolak';
        step3Status.className = isApproved 
            ? 'px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider bg-blue-100 text-blue-700' 
            : 'px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider bg-red-100 text-red-700';
        step3Dot.className = isApproved 
            ? 'absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-4 border-white shadow-sm bg-blue-500' 
            : 'absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-4 border-white shadow-sm bg-rose-500';
        
        if (r.tanggal_validasi) {
            const date = new Date(r.tanggal_validasi);
            step3Tanggal.innerText = (isApproved ? 'Divalidasi pada: ' : 'Ditolak pada: ') + date.toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'medium' }) + ' WIB';
        } else {
            step3Tanggal.innerText = 'Sudah diproses';
        }

        if (r.catatan_validasi_seksi) {
            step3Catatan.innerText = r.catatan_validasi_seksi;
            step3CatatanContainer.classList.remove('hidden');
        } else {
            step3CatatanContainer.classList.add('hidden');
        }
    } else {
        step3Status.innerText = 'Pending';
        step3Status.className = 'px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-wider bg-yellow-100 text-yellow-700';
        step3Dot.className = 'absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-4 border-white shadow-sm bg-yellow-400';
        step3Tanggal.innerText = 'Menunggu validasi';
        step3CatatanContainer.classList.add('hidden');
    }

    // Open Modal Anim
    overlay.classList.remove('hidden');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => {
        modal.querySelector('.modal-content').classList.remove('scale-95', 'opacity-0');
        modal.querySelector('.modal-content').classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeModal(id) {
    const modal = document.getElementById(id);
    const overlay = document.getElementById('modalOverlay');

    if (modal) {
        modal.querySelector('.modal-content').classList.remove('scale-100', 'opacity-100');
        modal.querySelector('.modal-content').classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            overlay.classList.add('hidden');
        }, 150);
    }
}

// ── Modal Download functions ──────────────────────────────
window.openDownloadModal = function() {
    document.getElementById('downloadModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
};

window.closeDownloadModal = function() {
    document.getElementById('downloadModal').classList.add('hidden');
    document.body.style.overflow = '';
};

window.toggleJenisLaporanDownloadModal = function(jenis) {
    const kelContainer = document.getElementById('dlKelompokContainer');
    const kelSelect = document.getElementById('dlKelompokSelect');
    const prodContainer = document.getElementById('dlProdukContainer');
    const prodSelect = document.getElementById('dlProdukSelect');

    if (jenis === 'per_produk') {
        kelContainer.classList.add('hidden');
        kelSelect.setAttribute('disabled', 'disabled');
        kelSelect.removeAttribute('name');

        prodContainer.classList.remove('hidden');
        prodSelect.removeAttribute('disabled');
        prodSelect.setAttribute('name', 'produk_id');
    } else {
        prodContainer.classList.add('hidden');
        prodSelect.setAttribute('disabled', 'disabled');
        prodSelect.removeAttribute('name');

        kelContainer.classList.remove('hidden');
        kelSelect.removeAttribute('disabled');
        kelSelect.setAttribute('name', 'kelompok_id');
    }
};
</script>
@endpush
