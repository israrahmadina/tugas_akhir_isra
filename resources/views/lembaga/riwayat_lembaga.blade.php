@extends('layouts.app')

@section('title', 'Riwayat Laporan')

@section('content')

<!-- Header Section -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h3 class="text-2xl font-bold text-[#1A3636]">Riwayat Laporan Kelompok Binaan</h3>
        <p class="text-sm text-gray-500 mt-1">Menampilkan seluruh riwayat pelaporan kelompok usaha binaan.</p>
    </div>
</div>

<!-- Search Card -->
<div class="bg-white rounded-3xl p-6 mb-8 border border-gray-100 shadow-sm transition-all duration-500 hover:shadow-md">
    <div class="relative max-w-md">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </span>
        <input type="text" id="tableSearch" oninput="filterTable()" placeholder="Cari kelompok, produk, periode..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-xs text-gray-700 font-semibold shadow-sm transition-all duration-300">
    </div>
    
    <!-- Info & Reset Row -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mt-4 pt-4 border-t border-gray-50 text-[11px] text-gray-500 font-semibold px-1">
        <div class="flex items-center gap-2">
            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span id="filteredCountInfo">Menampilkan semua data ({{ count($pelaporans) }} laporan)</span>
        </div>
        <button onclick="resetSearch()" class="text-[#4F6F52] hover:text-[#1A3636] font-bold transition-colors flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89H18V4" />
            </svg>
            Reset Pencarian
        </button>
    </div>
</div>

<!-- Table Card -->
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-500 hover:shadow-md">
    <div class="p-6 overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse border border-gray-200/80 rounded-2xl overflow-hidden shadow-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-700 font-bold uppercase tracking-wider text-[10px]">
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold w-16">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>No</span>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">Kelompok</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">Produk</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">Periode</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Verifikasi Penyuluh</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Validasi Seksi</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pelaporans as $index => $laporan)
                @php
                    $verifikasi = $laporan->riwayatVerifikasis->firstWhere('role','Penyuluh');
                    $validasi = $laporan->riwayatVerifikasis->firstWhere('role','Seksi');
                    $namaKelompok = $laporan->kelompokUsaha->nama_kelompok ?? '-';
                    $namaProduk = $laporan->subProduk->nama_sub_produk ?? $laporan->subProduk->produk->nama_produk ?? '-';
                    $periode = ($laporan->jadwal->bulan ?? '-') . ' ' . ($laporan->jadwal->tahun ?? '');
                @endphp
                <tr class="hover:bg-gray-50/80 transition-all duration-300 group table-row-data"
                    data-search-text="{{ strtolower($namaKelompok) }} {{ strtolower($namaProduk) }} {{ strtolower($periode) }}">
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-400 font-medium text-row-index">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="font-bold text-gray-700">{{ $namaKelompok }}</span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-600 font-medium">{{ $namaProduk }}</td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-500 text-xs">{{ $periode }}</td>
                    
                    <td class="py-3 px-4 border border-gray-200/60 text-center">
                        @if($verifikasi)
                            @if($verifikasi->status=="Disetujui")
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-50 text-green-600 border border-green-200">
                                    Disetujui
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-50 text-red-600 border border-red-200">
                                    Ditolak
                                </span>
                            @endif
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-yellow-50 text-yellow-600 border border-yellow-200">
                                Menunggu
                            </span>
                        @endif
                    </td>

                    <td class="py-3 px-4 border border-gray-200/60 text-center">
                        @if($validasi)
                            @if($validasi->status=="Disetujui")
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-50 text-green-600 border border-green-200">
                                    Disetujui
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-50 text-red-600 border border-red-200">
                                    Ditolak
                                </span>
                            @endif
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-yellow-50 text-yellow-600 border border-yellow-200">
                                Menunggu
                            </span>
                        @endif
                    </td>

                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex justify-center gap-3">
                            <button onclick="openDetailModal({{ json_encode($laporan) }}, {{ json_encode($namaKelompok) }}, {{ json_encode($namaProduk) }}, {{ json_encode($verifikasi) }}, {{ json_encode($validasi) }})"
                               class="w-9 h-9 flex items-center justify-center text-gray-500 bg-gray-50 hover:bg-gray-500 hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Lihat Detail">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="empty-row-fallback">
                    <td colspan="7" class="text-center py-20 text-gray-400 border border-gray-200/60">Belum ada data pelaporan.</td>
                </tr>
                @endforelse
                <tr id="noMatchesRow" class="hidden">
                    <td colspan="7" class="text-center py-20 text-gray-400 border border-gray-200/60 italic">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Tidak ada data laporan yang cocok dengan pencarian Anda.</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Container -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden transition-opacity duration-300 bg-black/40 backdrop-blur-[2px]"></div>

<!-- Modal Detail -->
<div id="modalDetail" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-[#1A3636]">Detail Laporan</h3>
            <button onclick="closeModal('modalDetail')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        
        <div class="p-6 max-h-[75vh] overflow-y-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Kelompok</p>
                    <p id="detail_kelompok" class="font-bold text-gray-800 mt-1"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Produk</p>
                    <p id="detail_produk" class="font-medium text-gray-700 mt-1"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Target</p>
                    <p id="detail_target" class="font-medium text-gray-700 mt-1"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Produksi</p>
                    <p id="detail_produksi" class="font-medium text-gray-700 mt-1"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Jumlah Stup</p>
                    <p id="detail_stup" class="font-medium text-gray-700 mt-1"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Jumlah Pengunjung</p>
                    <p id="detail_pengunjung" class="font-medium text-gray-700 mt-1"></p>
                </div>
            </div>

            <div class="border-t border-gray-100 py-6">
                <h4 class="font-bold text-[#1A3636] mb-4 text-sm">Bukti Laporan</h4>
                <div id="detail_buktis" class="space-y-2">
                    <!-- Bukti links will be injected here -->
                </div>
            </div>

            <div class="border-t border-gray-100 pt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400 mb-2">Catatan Penyuluh</p>
                    <div id="detail_catatan_penyuluh" class="bg-gray-50 p-4 rounded-xl text-sm text-gray-600 min-h-[80px]"></div>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400 mb-2">Catatan Seksi</p>
                    <div id="detail_catatan_seksi" class="bg-gray-50 p-4 rounded-xl text-sm text-gray-600 min-h-[80px]"></div>
                </div>
            </div>
        </div>
        
        <div class="p-6 border-t border-gray-100 bg-gray-50 flex justify-end">
            <button type="button" onclick="closeModal('modalDetail')" class="px-6 py-2.5 bg-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-300 transition-all text-xs">Tutup</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openModal(id) {
        const overlay = document.getElementById('modalOverlay');
        const modal = document.getElementById(id);
        const content = modal.querySelector('.modal-content');

        overlay.classList.remove('hidden');
        modal.classList.remove('hidden');
        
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
        }, 300);
    }

    function openDetailModal(laporan, namaKelompok, namaProduk, verifikasi, validasi) {
        document.getElementById('detail_kelompok').innerText = namaKelompok || '-';
        document.getElementById('detail_produk').innerText = namaProduk || '-';
        document.getElementById('detail_target').innerText = laporan.target || '-';
        document.getElementById('detail_produksi').innerText = laporan.jumlah_produksi || '-';
        document.getElementById('detail_stup').innerText = laporan.jumlah_stup || '-';
        document.getElementById('detail_pengunjung').innerText = laporan.jumlah_pengunjung || '-';
        
        const buktisContainer = document.getElementById('detail_buktis');
        buktisContainer.innerHTML = '';
        if (laporan.buktis && laporan.buktis.length > 0) {
            laporan.buktis.forEach(bukti => {
                const filename = bukti.file_path.split('/').pop();
                const a = document.createElement('a');
                a.href = \`/storage/\${bukti.file_path}\`;
                a.target = '_blank';
                a.className = 'flex items-center gap-2 text-sm text-[#4F6F52] hover:text-[#1A3636] font-semibold bg-gray-50 p-3 rounded-lg border border-gray-100 hover:bg-gray-100 transition-colors';
                a.innerHTML = \`
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                    </svg>
                    \${filename}
                \`;
                buktisContainer.appendChild(a);
            });
        } else {
            buktisContainer.innerHTML = '<p class="text-sm text-gray-500 italic">Tidak ada berkas bukti.</p>';
        }

        document.getElementById('detail_catatan_penyuluh').innerText = (verifikasi && verifikasi.catatan) ? verifikasi.catatan : '-';
        document.getElementById('detail_catatan_seksi').innerText = (validasi && validasi.catatan) ? validasi.catatan : '-';

        openModal('modalDetail');
    }

    function filterTable() {
        const searchInput = document.getElementById('tableSearch').value.toLowerCase().trim();
        const rows = document.querySelectorAll('.table-row-data');
        let visibleCount = 0;

        rows.forEach(row => {
            const searchText = row.getAttribute('data-search-text') || '';
            const matchesSearch = !searchInput || searchText.includes(searchInput);

            if (matchesSearch) {
                row.classList.remove('hidden');
                visibleCount++;
            } else {
                row.classList.add('hidden');
            }
        });

        let currentIndex = 1;
        rows.forEach(row => {
            if (!row.classList.contains('hidden')) {
                const indexCell = row.querySelector('.text-row-index');
                if (indexCell) {
                    indexCell.innerText = String(currentIndex++).padStart(2, '0');
                }
            }
        });

        const emptyRow = document.querySelector('.empty-row-fallback');
        const noMatchesRow = document.getElementById('noMatchesRow');
        
        if (visibleCount === 0) {
            if (noMatchesRow) noMatchesRow.classList.remove('hidden');
            if (emptyRow) emptyRow.classList.add('hidden');
        } else {
            if (noMatchesRow) noMatchesRow.classList.add('hidden');
            if (emptyRow) emptyRow.classList.remove('hidden');
        }

        const info = document.getElementById('filteredCountInfo');
        if (info) {
            if (searchInput) {
                info.innerText = \`Menampilkan \${visibleCount} dari \${rows.length} laporan\`;
            } else {
                info.innerText = \`Menampilkan semua data (\${rows.length} laporan)\`;
            }
        }
    }

    function resetSearch() {
        document.getElementById('tableSearch').value = '';
        filterTable();
    }

    // Close modals on escape key
    window.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            const modal = document.getElementById('modalDetail');
            if (modal && !modal.classList.contains('hidden')) {
                closeModal('modalDetail');
            }
        }
    });

    // Close on overlay click
    document.getElementById('modalOverlay').addEventListener('click', function () {
        const modal = document.getElementById('modalDetail');
        if (modal && !modal.classList.contains('hidden')) {
            closeModal('modalDetail');
        }
    });
</script>
@endpush
@endsection