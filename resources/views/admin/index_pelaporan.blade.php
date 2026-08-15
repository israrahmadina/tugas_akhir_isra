@extends('layouts.app')

@section('title', 'Daftar Pelaporan Kelompok')

@section('content')

<!-- Header Section -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h3 class="text-2xl font-bold text-[#1A3636]">Daftar Pelaporan</h3>
        <p class="text-sm text-gray-500 mt-1">Pantau semua laporan yang masuk dari berbagai kelompok binaan.</p>
    </div>
    <div>
        <button onclick="openDownloadModal()" class="px-5 py-2.5 text-xs font-bold text-white bg-[#3B6D11] hover:bg-[#27500A] rounded-2xl transition-all shadow-sm flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 3v13m-4-4l4 4 4-4"/>
            </svg>
            Unduh Laporan (Excel)
        </button>
    </div>
</div>

<!-- Table Card -->
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-500 hover:shadow-md">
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
                            <span>Kelompok</span>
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
                            <span>Jumlah Produksi</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Jumlah Stup</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">WNA</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">WNI</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pelaporans as $index => $pelaporan)
                <tr class="hover:bg-gray-50/80 transition-all duration-300 group">
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-400 font-medium">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="font-bold text-gray-700">{{ $pelaporan->kelompokUsaha->nama_usaha ?? $pelaporan->kelompokUsaha->nama_kelompok ?? '-' }}</span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex flex-col">
                            <span class="text-gray-700 font-bold text-xs">{{ $pelaporan->subProduk->nama_sub_produk ?? '-' }}</span>
                            <span class="text-[10px] text-gray-500 font-medium">{{ $pelaporan->subProduk->produk->nama_produk ?? '-' }} ({{ $pelaporan->subProduk->produk->kategoriProduk->nama_kategori ?? '-' }})</span>
                        </div>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-[11px] font-bold">
                            {{ \Carbon\Carbon::parse($pelaporan->jadwal->tanggal_mulai)->translatedFormat('F Y') }}
                        </span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-600 font-medium">{{ number_format($pelaporan->jumlah_produksi ?? 0, 0, ',', '.') }} {{ $pelaporan->subProduk->satuan ?? '' }}</td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-600 font-medium">{{ $pelaporan->jumlah_stup ?? '-' }}</td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-600 font-medium">{{ $pelaporan->jumlah_wna ?? '-' }}</td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-600 font-medium">{{ $pelaporan->jumlah_wni ?? '-' }}</td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex justify-center gap-3">
                            <button onclick="viewDetail({{ json_encode($pelaporan) }})"
                               class="px-4 py-2 text-xs font-bold text-white bg-[#4F6F52] hover:bg-[#1A3636] rounded-xl transition-all shadow-sm">
                                Detail
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-20 text-gray-400 border border-gray-200/60">Belum ada laporan yang masuk</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Detail -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden transition-opacity duration-300 bg-black/40 backdrop-blur-[2px]"></div>
<div id="modalDetail" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-[#1A3636]">Detail Atribut Pelaporan</h3>
            <button onclick="closeModal('modalDetail')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <div class="p-8">
            <div id="atributList" class="space-y-4">
                <!-- Content will be injected by JS -->
            </div>
            <div class="mt-8 pt-6 border-t border-gray-100">
                <button onclick="closeModal('modalDetail')" class="w-full px-6 py-3 bg-[#4F6F52] text-white font-bold rounded-2xl hover:bg-[#1A3636] transition-all">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Download Filter -->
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
        <form action="{{ route('admin.download') }}" method="GET" class="p-6 space-y-4">
            <!-- Jenis Laporan -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Jenis Laporan</label>
                <div class="space-y-2 text-xs font-semibold text-gray-700 bg-gray-50/80 p-3.5 rounded-2xl border border-gray-200/80">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="radio" name="jenis_laporan" value="all" checked onclick="toggleAdminKelompokModal(false)" class="w-4 h-4 text-[#3B6D11] focus:ring-[#3B6D11]">
                        <span>Rekap Seluruh Kelompok Usaha</span>
                    </label>
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="radio" name="jenis_laporan" value="per_kelompok" onclick="toggleAdminKelompokModal(true)" class="w-4 h-4 text-[#3B6D11] focus:ring-[#3B6D11]">
                        <span>Laporan Per Kelompok Usaha</span>
                    </label>
                </div>
            </div>

            <!-- Tahun Pelaporan -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Tahun Pelaporan</label>
                <select name="tahun" class="w-full px-3.5 py-2.5 text-xs font-semibold border border-gray-200 rounded-xl focus:outline-none focus:border-[#3B6D11] text-gray-700 bg-white shadow-sm">
                    <option value="all">Semua Tahun</option>
                    <option value="{{ date('Y') }}" selected>{{ date('Y') }}</option>
                    <option value="{{ date('Y') - 1 }}">{{ date('Y') - 1 }}</option>
                    <option value="{{ date('Y') - 2 }}">{{ date('Y') - 2 }}</option>
                </select>
            </div>

            <!-- Kelompok Usaha (Tampil jika memilih Per Kelompok Usaha) -->
            <div id="adminDlKelompokContainer" class="hidden space-y-1.5 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kelompok Usaha</label>
                    <span class="text-[10px] text-gray-400 font-semibold">(Pilih Kelompok)</span>
                </div>
                <select id="adminDlKelompokSelect" disabled class="w-full px-3.5 py-2.5 text-xs font-semibold border border-gray-200 rounded-xl focus:outline-none focus:border-[#3B6D11] text-gray-700 bg-white shadow-sm">
                    <option value="" disabled selected>Pilih Kelompok Usaha</option>
                    @foreach($kelompokUsahas as $kelompok)
                        <option value="{{ $kelompok->kelompok_id }}">{{ $kelompok->nama_usaha }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Default hidden input for kelompok_id when Rekap selected -->
            <input type="hidden" id="adminDlKelompokHidden" name="kelompok_id" value="all">

            <!-- Filter Produk (Opsional) -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Produk <span class="text-[10px] font-normal text-gray-400">(Opsional)</span></label>
                <select name="produk_id" class="w-full px-3.5 py-2.5 text-xs font-semibold border border-gray-200 rounded-xl focus:outline-none focus:border-[#3B6D11] text-gray-700 bg-white shadow-sm">
                    <option value="all">Semua Produk</option>
                    @foreach($produks as $produk)
                        <option value="{{ $produk->produk_id }}">{{ $produk->nama_produk }}</option>
                    @endforeach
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
        overlay.classList.add('opacity-0');

        setTimeout(() => {
            overlay.classList.add('hidden');
            modal.classList.add('hidden');
        }, 300);
    }

    function viewDetail(pelaporan) {
        const list = document.getElementById('atributList');
        list.innerHTML = '';
        
        const subProduk = pelaporan.sub_produk || null;
        const satuan = subProduk ? subProduk.satuan : 'Unit';

        // Add Jumlah Produksi
        const prodItem = document.createElement('div');
        prodItem.className = 'flex flex-col gap-2 p-4 bg-gray-50 rounded-2xl border border-gray-100';
        prodItem.innerHTML = `
            <div class="flex justify-between items-center w-full">
                <span class="text-sm font-bold text-gray-500 uppercase tracking-wider">Jumlah Produksi</span>
                <span class="text-lg font-bold text-[#4F6F52]">${pelaporan.jumlah_produksi ?? 0} ${satuan}</span>
            </div>
        `;
        list.appendChild(prodItem);

        // Add Jumlah Stup if present
        if (pelaporan.jumlah_stup !== null && pelaporan.jumlah_stup !== undefined) {
            const stupItem = document.createElement('div');
            stupItem.className = 'flex flex-col gap-2 p-4 bg-gray-50 rounded-2xl border border-gray-100';
            stupItem.innerHTML = `
                <div class="flex justify-between items-center w-full">
                    <span class="text-sm font-bold text-gray-500 uppercase tracking-wider">Jumlah Stup (Kotak Lebah)</span>
                    <span class="text-lg font-bold text-[#4F6F52]">${pelaporan.jumlah_stup}</span>
                </div>
            `;
            list.appendChild(stupItem);
        }

        // Add Jumlah WNA if present
        if (pelaporan.jumlah_wna !== null && pelaporan.jumlah_wna !== undefined) {
            const wnaItem = document.createElement('div');
            wnaItem.className = 'flex flex-col gap-2 p-4 bg-gray-50 rounded-2xl border border-gray-100';
            wnaItem.innerHTML = `
                <div class="flex justify-between items-center w-full">
                    <span class="text-sm font-bold text-gray-500 uppercase tracking-wider">Pengunjung WNA</span>
                    <span class="text-lg font-bold text-[#4F6F52]">${pelaporan.jumlah_wna} Orang</span>
                </div>
            `;
            list.appendChild(wnaItem);
        }

        // Add Jumlah WNI if present
        if (pelaporan.jumlah_wni !== null && pelaporan.jumlah_wni !== undefined) {
            const wniItem = document.createElement('div');
            wniItem.className = 'flex flex-col gap-2 p-4 bg-gray-50 rounded-2xl border border-gray-100';
            wniItem.innerHTML = `
                <div class="flex justify-between items-center w-full">
                    <span class="text-sm font-bold text-gray-500 uppercase tracking-wider">Pengunjung WNI</span>
                    <span class="text-lg font-bold text-[#4F6F52]">${pelaporan.jumlah_wni} Orang</span>
                </div>
            `;
            list.appendChild(wniItem);
        }

        // Add Waktu Upload Laporan
        if (pelaporan.created_at) {
            const uploadDate = new Date(pelaporan.created_at);
            const uploadItem = document.createElement('div');
            uploadItem.className = 'flex flex-col gap-2 p-4 bg-gray-50 rounded-2xl border border-gray-100';
            uploadItem.innerHTML = `
                <div class="flex flex-col w-full">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Waktu Upload Laporan</span>
                    <span class="text-sm font-bold text-gray-700 mt-1">${uploadDate.toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'medium' })} WIB</span>
                </div>
            `;
            list.appendChild(uploadItem);
        }

        // Add Riwayat Verifikasi/Validasi
        const r = pelaporan.riwayat_verifikasis && pelaporan.riwayat_verifikasis.length > 0 ? pelaporan.riwayat_verifikasis[0] : null;
        if (r) {
            // Verification step
            const verifItem = document.createElement('div');
            verifItem.className = 'flex flex-col gap-2 p-4 bg-gray-50 rounded-2xl border border-gray-100';
            const verifDate = r.tanggal_verifikasi ? new Date(r.tanggal_verifikasi).toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'medium' }) + ' WIB' : '-';
            const verifStatus = r.status_verifikasi_penyuluh ? r.status_verifikasi_penyuluh.toUpperCase() : 'PENDING';
            verifItem.innerHTML = `
                <div class="flex flex-col w-full">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Verifikasi Penyuluh</span>
                    <span class="text-sm font-bold text-gray-700 mt-1">${verifDate} (${verifStatus})</span>
                    ${r.catatan_verifikasi_penyuluh ? `<span class="text-xs text-gray-500 italic mt-1 bg-white p-2 rounded-xl border border-gray-100">Catatan: ${r.catatan_verifikasi_penyuluh}</span>` : ''}
                </div>
            `;
            list.appendChild(verifItem);

            // Validation step
            const validItem = document.createElement('div');
            validItem.className = 'flex flex-col gap-2 p-4 bg-gray-50 rounded-2xl border border-gray-100';
            const validDate = r.tanggal_validasi ? new Date(r.tanggal_validasi).toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'medium' }) + ' WIB' : '-';
            const validStatus = r.status_validasi_seksi ? r.status_validasi_seksi.toUpperCase() : 'PENDING';
            validItem.innerHTML = `
                <div class="flex flex-col w-full">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Validasi Seksi (KPHL)</span>
                    <span class="text-sm font-bold text-gray-700 mt-1">${validDate} (${validStatus})</span>
                    ${r.catatan_validasi_seksi ? `<span class="text-xs text-gray-500 italic mt-1 bg-white p-2 rounded-xl border border-gray-100">Catatan: ${r.catatan_validasi_seksi}</span>` : ''}
                </div>
            `;
            list.appendChild(validItem);
        } else {
            const noHistItem = document.createElement('div');
            noHistItem.className = 'flex flex-col gap-2 p-4 bg-gray-50 rounded-2xl border border-gray-100';
            noHistItem.innerHTML = `
                <div class="flex flex-col w-full">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Status Proses</span>
                    <span class="text-sm font-bold text-amber-600 mt-1">Menunggu Verifikasi Penyuluh</span>
                </div>
            `;
            list.appendChild(noHistItem);
        }

        // Add Buktis if present
        if (pelaporan.buktis && pelaporan.buktis.length > 0) {
            pelaporan.buktis.forEach(bukti => {
                const buktiItem = document.createElement('div');
                buktiItem.className = 'flex flex-col gap-2 p-4 bg-gray-50 rounded-2xl border border-gray-100';
                const isPdf = bukti.file_path.toLowerCase().endsWith('.pdf');
                const contentHtml = isPdf 
                    ? `<a href="/storage/${bukti.file_path}" target="_blank" class="text-blue-500 hover:text-blue-700 underline font-bold text-xs inline-flex items-center gap-1.5 mt-2">
                         <svg class="w-4.5 h-4.5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6l-4-4H9z"/></svg>
                         Lihat Dokumen PDF
                       </a>`
                    : `<a href="/storage/${bukti.file_path}" target="_blank" class="inline-block mt-2">
                         <img src="/storage/${bukti.file_path}" class="w-full max-w-[200px] h-32 object-cover rounded-xl border border-gray-200 hover:scale-105 transition-transform" />
                       </a>`;
                buktiItem.innerHTML = `
                    <div class="flex flex-col w-full">
                        <span class="text-sm font-bold text-gray-500 uppercase tracking-wider font-semibold">${isPdf ? 'Bukti Dokumen' : 'Bukti Foto'}</span>
                        <div class="mt-2">
                            ${contentHtml}
                        </div>
                        <span class="text-xs text-gray-400 mt-1">${bukti.keterangan || '-'}</span>
                    </div>
                `;
                list.appendChild(buktiItem);
            });
        }
        
        openModal('modalDetail');
    }

    function openDownloadModal() {
        const modal = document.getElementById('downloadModal');
        modal.classList.remove('hidden');
    }

    function closeDownloadModal() {
        const modal = document.getElementById('downloadModal');
        modal.classList.add('hidden');
    }

    function toggleAdminKelompokModal(isPerKelompok) {
        const container = document.getElementById('adminDlKelompokContainer');
        const select = document.getElementById('adminDlKelompokSelect');
        const hiddenInput = document.getElementById('adminDlKelompokHidden');

        if (isPerKelompok) {
            container.classList.remove('hidden');
            select.removeAttribute('disabled');
            select.setAttribute('name', 'kelompok_id');
            if (hiddenInput) hiddenInput.setAttribute('disabled', 'disabled');
        } else {
            container.classList.add('hidden');
            select.setAttribute('disabled', 'disabled');
            select.removeAttribute('name');
            if (hiddenInput) hiddenInput.removeAttribute('disabled');
        }
    }
</script>
@endpush
