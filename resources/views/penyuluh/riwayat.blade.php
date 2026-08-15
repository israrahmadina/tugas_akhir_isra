@extends('layouts.app')

@section('title', 'Riwayat Verifikasi')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="mb-8 flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#1A3636] to-[#4F6F52] flex items-center justify-center shadow-lg flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-[#1A3636] leading-tight">Riwayat Verifikasi</h1>
            <p class="text-sm text-gray-500 mt-0.5 font-medium">Daftar lengkap verifikasi laporan yang telah diproses.</p>
        </div>
    </div>

    @if($riwayats->isEmpty())
        <div class="bg-blue-50 border border-blue-200 rounded-3xl p-8 text-center">
            <p class="text-sm text-gray-400 font-bold uppercase tracking-widest">Belum ada riwayat verifikasi</p>
        </div>
    @else
        <!-- Riwayat Verifikasi Table -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-gray-50/30">
                <h3 class="text-sm font-bold text-[#1A3636]">Daftar Riwayat Verifikasi</h3>
                <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                    <!-- Search -->
                    <div class="relative w-full sm:w-64">
                        <input type="text" id="searchRiwayat" placeholder="Cari kelompok..." 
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
                                    <span>Periode</span>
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
                            <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                                <div class="flex items-center gap-1.5 justify-start">
                                    <span>Tanggal Proses</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                                    </svg>
                                </div>
                            </th>
                            <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                                <div class="flex items-center gap-1.5 justify-start">
                                    <span>Keterangan</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                                    </svg>
                                </div>
                            </th>
                            <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="riwayatTableBody" class="divide-y divide-gray-100">
                        @foreach($riwayats as $riwayat)
                            <tr class="hover:bg-gray-50/80 transition-all duration-300 group riwayat-row"
                                data-kelompok="{{ strtolower(optional($riwayat->pelaporan->kelompokBinaan)->nama_kelompok ?? '') }}"
                                data-date="{{ $riwayat->tanggal_verifikasi ?? '' }}">
                                <!-- Kelompok -->
                                <td class="py-3 px-4 border border-gray-200/60">
                                    <div class="font-bold text-gray-700">
                                        {{ optional($riwayat->pelaporan->kelompokBinaan)->nama_kelompok ?? 'N/A' }}
                                    </div>
                                </td>

                                <!-- Periode -->
                                <td class="py-3 px-4 border border-gray-200/60">
                                    <div class="text-xs text-gray-700 font-bold">
                                        {{ $riwayat->pelaporan && $riwayat->pelaporan->jadwal ? \Carbon\Carbon::parse($riwayat->pelaporan->jadwal->tanggal_mulai)->translatedFormat('F Y') : 'N/A' }}
                                    </div>
                                    @if($riwayat->pelaporan)
                                        <div class="text-[10px] text-gray-400 font-semibold mt-0.5">
                                            Kirim: {{ $riwayat->pelaporan->created_at ? $riwayat->pelaporan->created_at->translatedFormat('d M Y, H:i') : '-' }} WIB
                                        </div>
                                        @if($riwayat->pelaporan->is_terlambat)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 mt-1 rounded-lg text-[9px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200/50">
                                                <svg class="w-2.5 h-2.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                {{ $riwayat->pelaporan->keterangan_keterlambatan }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 mt-1 rounded-lg text-[9px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/50">
                                                <svg class="w-2.5 h-2.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                                Tepat Waktu
                                            </span>
                                        @endif
                                    @endif
                                </td>

                               <!-- Status -->
                                 <td class="py-3 px-4 border border-gray-200/60">
                                   @if($riwayat->status_validasi_seksi === 'divalidasi')
                                         <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-600 border border-blue-100">
                                            ✓ Divalidasi
                                         </span>
                                    @elseif($riwayat->status_validasi_seksi === 'ditolak')
                                         <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-red-50 text-red-600 border border-red-100">
                                            ✗ Ditolak KPHL
                                         </span>

                                    @elseif($riwayat->status_verifikasi_penyuluh === 'diverifikasi')
                                         <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-green-50 text-green-600 border border-green-100">
                                            ✓ Diverifikasi Penyuluh
                                         </span>

                                    @elseif($riwayat->status_verifikasi_penyuluh === 'ditolak')
                                         <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-red-50 text-red-600 border border-red-100">
                                             ✗ Ditolak Penyuluh
                                         </span>

                                    @else
                                         <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-yellow-50 text-yellow-600 border border-yellow-100">
                                            ⏳ Pending
                                         </span>
                                    @endif
                                    </td>

                                <!-- Tanggal Verifikasi & Validasi -->
                                <td class="py-3 px-4 border border-gray-200/60">
                                    <div class="flex flex-col gap-1 text-[11px] font-semibold text-gray-500">
                                        <div><span class="text-green-600 font-bold">Verifikasi:</span> {{ $riwayat->tanggal_verifikasi ? \Carbon\Carbon::parse($riwayat->tanggal_verifikasi)->translatedFormat('d M Y, H:i') : '-' }} WIB</div>
                                        <div><span class="text-blue-600 font-bold">Validasi:</span> {{ $riwayat->tanggal_validasi ? \Carbon\Carbon::parse($riwayat->tanggal_validasi)->translatedFormat('d M Y, H:i') : '-' }} WIB</div>
                                    </div>
                                </td>

                                <!-- Catatan Verifikasi -->
                                <td class="py-3 px-4 border border-gray-200/60">
                                    <div class="text-xs text-gray-500 max-w-xs truncate" title="{{ $riwayat->catatan_verifikasi_penyuluh ?? '-' }}">
                                        @if($riwayat->catatan_verifikasi_penyuluh)
                                            <span class="italic font-medium">{{ Str::limit($riwayat->catatan_verifikasi_penyuluh, 50) }}</span>
                                        @else
                                            <span class="text-gray-400 font-medium">-</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Aksi -->
                                <td class="py-3 px-4 border border-gray-200/60 text-center">
                                    <button onclick="showDetailRiwayat({{ $riwayat->toJson() }})" 
                                        class="w-9 h-9 flex items-center justify-center bg-gray-100 text-gray-500 hover:bg-gray-500 hover:text-white rounded-xl transition-all duration-300 shadow-sm mx-auto" title="Lihat Detail">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        <tr id="emptySearch" class="hidden">
                            <td colspan="6" class="py-24 text-center border border-gray-200/60 text-gray-400 font-bold uppercase tracking-widest">
                                Riwayat tidak ditemukan
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($riwayats->hasPages())
                <div class="px-4 py-4 border-t border-gray-100 flex justify-center">
                    {{ $riwayats->links() }}
                </div>
            @endif
        </div>
    @endif
</div>

<!-- Modal Detail Riwayat -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden transition-opacity duration-300 bg-black/40 backdrop-blur-[2px]"></div>
<div id="modalDetailRiwayat" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-2xl rounded-[3rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content max-h-[85vh] flex flex-col">
        <div class="p-8 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h3 class="text-xl font-bold text-[#1A3636] leading-tight">Detail Riwayat Verifikasi</h3>
                <p class="text-xs text-gray-400 font-medium mt-0.5">Status dan Catatan Laporan</p>
            </div>
            <button onclick="closeDetailRiwayat()" class="w-10 h-10 flex items-center justify-center rounded-2xl hover:bg-white hover:shadow-md transition-all text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        
        <div class="p-8 space-y-6 overflow-y-auto custom-scrollbar flex-1">
            <div id="detailContent"></div>
        </div>

        <div class="p-8 border-t border-gray-100 bg-gray-50/30 flex justify-end">
            <button onclick="closeDetailRiwayat()" 
                class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-black uppercase tracking-widest rounded-2xl transition-all">
                Tutup
            </button>
        </div>
    </div>
</div>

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

function showDetailRiwayat(riwayat) {
    const content = document.getElementById('detailContent');
    
    const tanggalVerifikasi = riwayat.tanggal_verifikasi ? new Date(riwayat.tanggal_verifikasi).toLocaleDateString('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    }) + ' WIB' : '-';

    const tanggalValidasi = riwayat.tanggal_validasi ? new Date(riwayat.tanggal_validasi).toLocaleDateString('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    }) + ' WIB' : 'Belum divalidasi';

    let statusBadge = '';
    let statusColor = '';
    
    if (riwayat.status_validasi_seksi === 'divalidasi') {
        statusBadge = '✓ DIVALIDASI KPHL';
        statusColor = 'bg-blue-50 text-blue-700 border-blue-200/50';
    } else if (riwayat.status_validasi_seksi === 'ditolak') {
        statusBadge = '✗ DITOLAK KPHL';
        statusColor = 'bg-red-50 text-red-700 border-red-200/50';
    } else if (riwayat.status_verifikasi_penyuluh === 'diverifikasi') {
        statusBadge = '✓ DIVERIFIKASI PENYULUH';
        statusColor = 'bg-green-50 text-green-700 border-green-200/50';
    } else if (riwayat.status_verifikasi_penyuluh === 'ditolak') {
        statusBadge = '✗ DITOLAK PENYULUH';
        statusColor = 'bg-red-50 text-red-700 border-red-200/50';
    } else {
        statusBadge = '⏳ PENDING';
        statusColor = 'bg-yellow-50 text-yellow-700 border-yellow-200/50';
    }

    content.innerHTML = `
        <div class="space-y-6">
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Status Verifikasi</label>
                <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-black uppercase tracking-wider border ${statusColor}">
                    ${statusBadge}
                </span>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Tanggal Verifikasi</label>
                    <p class="text-xs font-bold text-gray-700">${tanggalVerifikasi}</p>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Tanggal Validasi</label>
                    <p class="text-xs font-bold text-gray-700">${tanggalValidasi}</p>
                </div>
            </div>

            ${riwayat.catatan_verifikasi_penyuluh ? `
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5">
                        ${riwayat.status_verifikasi_penyuluh === 'ditolak' ? 'Alasan Penolakan' : 'Catatan'}
                    </label>
                    <p class="text-xs font-semibold text-gray-600 bg-gray-50 p-4 rounded-2xl border border-gray-100 leading-relaxed italic">
                        "${riwayat.catatan_verifikasi_penyuluh}"
                    </p>
                </div>
            ` : ''}

            <div class="pt-6 border-t border-gray-100 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">
                            Diverifikasi Oleh Penyuluh
                        </label>
                        <p class="text-xs font-bold text-gray-700">
                            ${riwayat.pelaporan?.kelompok_binaan?.penyuluh?.user?.nama ?? 'Nama Penyuluh Tidak Ada'}
                        </p>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">
                            Divalidasi Oleh KPHL
                        </label>
                        <p class="text-xs font-bold text-gray-700">
                            ${
                              riwayat.status_validasi_seksi === 'divalidasi'
                               ? (riwayat.user?.nama ?? 'KPHL')
                               : 'Belum divalidasi'
                            }
                        </p>
                    </div>
                </div>

                ${
                    riwayat.catatan_validasi_seksi ? `
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5">
                            Catatan Validasi KPHL
                        </label>
                        <p class="text-xs font-semibold text-gray-600 bg-gray-50 p-4 rounded-2xl border border-gray-100 leading-relaxed italic">
                            "${riwayat.catatan_validasi_seksi}"
                        </p>
                    </div>
                    ` : ''
                }
            </div>
        </div>
    `;

    openModal('modalDetailRiwayat');
}

function closeDetailRiwayat() {
    closeModal('modalDetailRiwayat');
}

// Real-time Search and Sort handler for Riwayat Verifikasi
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
            const kelompok = row.getAttribute('data-kelompok') || '';
            const matches = kelompok.includes(query);
            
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

@endsection
