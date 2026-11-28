@extends('layouts.app')
@section('title', 'Pelaporan Kelompok')
@section('content')

<div class="relative bg-[#1A3636] rounded-3xl px-8 pt-8 pb-6 mb-8 overflow-hidden">
    <div class="absolute top-0 right-0 w-48 h-48 bg-white/5 rounded-full -mr-16 -mt-16 pointer-events-none"></div>
    <div class="relative flex items-center gap-5">
        <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center shrink-0 border border-white/10">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div>
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-[#97c27b] block mb-0.5">Lembaga</span>
            <h1 class="text-xl font-extrabold text-white tracking-tight">Pelaporan Kelompok Binaan</h1>
            <p class="text-xs text-white/50 mt-0.5">Kirimkan laporan produksi atas nama kelompok binaan di bawah naungan <span class="text-[#97c27b] font-bold">{{ $lembaga->nama_lembaga }}</span></p>
        </div>
    </div>
</div>




@forelse($kelompoks as $kelompok)
    @php
        $data = $tugasPerKelompok[$kelompok->kelompok_id] ?? null;
        $tasks = $data['tasks'] ?? [];
        $hasPendingTarget = $data['hasPendingTarget'] ?? false;
    @endphp

    <div class="mb-8 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        {{-- Kelompok Header --}}
        <div class="flex items-center gap-4 px-6 py-4 bg-gray-50 border-b border-gray-100">
            <div class="w-10 h-10 rounded-xl bg-[#1A3636] flex items-center justify-center shrink-0">
                <span class="text-white text-xs font-black">{{ strtoupper(substr($kelompok->nama_usaha, 0, 2)) }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="font-extrabold text-sm text-[#1A3636] truncate">{{ $kelompok->nama_usaha }}</h3>
                <p class="text-[10px] text-gray-400 font-semibold">{{ $kelompok->jenis_kelompok_binaan ?? '-' }} &bull; {{ $kelompok->daftar_produk ? implode(', ', $kelompok->daftar_produk) : '-' }}</p>
            </div>
            <a href="{{ route('lembaga.riwayat') }}" class="text-[10px] font-bold text-[#4F6F52] hover:underline shrink-0">Lihat Riwayat →</a>
        </div>

        @if($hasPendingTarget)
        <div class="px-6 py-5 text-sm text-amber-700 bg-amber-50 flex items-start gap-3">
            <span class="text-lg shrink-0">⚠️</span>
            <span class="font-semibold">Pelaporan belum bisa dilakukan. Target produksi kelompok ini belum diisi oleh Seksi.</span>
        </div>
        @elseif(empty($tasks))
        <div class="px-6 py-5 text-sm text-gray-400 text-center font-semibold">Tidak ada jadwal pelaporan aktif untuk kelompok ini.</div>
        @else
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($tasks as $tugas)
                @php
                    $j = $tugas['jadwal'];
                    $status = $tugas['status'];
                    $laporan = $tugas['laporan'];
                    $reportedByKelompok = $tugas['reportedByKelompok'] ?? false;
                    $reportedByLembaga = $tugas['reportedByLembaga'] ?? false;
                    $isDitolak = $laporan && ($laporan->status_verifikasi_penyuluh === 'ditolak' || $laporan->status_validasi_seksi === 'ditolak');
                    $canLapor = (in_array($status, ['Aktif', 'Terlewat']) || ($laporan && $isDitolak)) && !$reportedByKelompok;
                @endphp

                <div class="bg-gray-50 rounded-2xl border border-gray-200 p-4 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        @if($reportedByKelompok)
                            <span class="text-[9px] font-black uppercase tracking-wider px-2.5 py-1 rounded-lg border bg-blue-50 text-blue-700 border-blue-200">
                                Dilaporkan Kelompok
                            </span>
                        @else
                            <span class="text-[9px] font-black uppercase tracking-wider px-2.5 py-1 rounded-lg border
                                {{ $isDitolak ? 'bg-rose-50 text-rose-700 border-rose-200' : ($status === 'Selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($status === 'Aktif' ? 'bg-sky-50 text-sky-700 border-sky-200' : ($status === 'Terlewat' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-gray-100 text-gray-400 border-gray-200'))) }}">
                                {{ $isDitolak ? 'Ditolak' : $status }}
                            </span>
                        @endif
                        <span class="text-[10px] text-gray-400 font-semibold">{{ \Carbon\Carbon::parse($j->tanggal_mulai)->translatedFormat('F Y') }}</span>
                    </div>
                    <div>
                        <p class="text-sm font-extrabold text-[#1A3636] leading-snug">{{ $j->subjek ?? 'Jadwal Pelaporan' }}</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">{{ date('d M Y', strtotime($j->tanggal_mulai)) }} – {{ date('d M Y', strtotime($j->tanggal_selesai)) }}</p>
                    </div>

                    @if($reportedByKelompok)
                        <div class="w-full py-2.5 bg-blue-50 text-blue-800 text-[10px] font-black uppercase tracking-widest rounded-xl flex items-center justify-center gap-1.5 border border-blue-200 text-center" title="Laporan sudah dikirimkan secara mandiri oleh Kelompok Binaan">
                            ℹ️ Dilaporkan oleh Kelompok
                        </div>
                    @elseif($canLapor)
                        <button onclick="openReportModal({{ json_encode($kelompok->load('subProduks.produk')) }}, {{ json_encode($j) }}, {{ $laporan ? json_encode($tugas['laporans']) : 'null' }})"
                            class="w-full py-2.5 {{ $isDitolak ? 'bg-amber-500 hover:bg-amber-600' : ($status === 'Terlewat' ? 'bg-orange-500 hover:bg-orange-600' : 'bg-[#4F6F52] hover:bg-[#1A3636]') }} text-white text-[10px] font-black uppercase tracking-widest rounded-xl transition-all shadow-sm flex items-center justify-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $isDitolak ? 'Kirim Ulang' : ($status === 'Terlewat' ? 'Kirim Terlambat' : 'Buat Laporan') }}
                        </button>
                    @elseif($status === 'Selesai' && $laporan && !$isDitolak)
                        <div class="w-full py-2.5 bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase tracking-widest rounded-xl flex items-center justify-center gap-1.5 border border-emerald-200">
                            ✅ Terkirim oleh Lembaga
                        </div>
                    @else
                        <div class="w-full py-2.5 bg-gray-100 text-gray-400 text-[10px] font-black uppercase tracking-widest rounded-xl flex items-center justify-center gap-1.5 border border-dashed border-gray-200">
                            ⏰ Belum Dimulai
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
        @endif
    </div>
@empty
    <div class="py-16 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200 text-center">
        <p class="text-sm text-gray-400 font-bold uppercase tracking-widest">Belum ada kelompok binaan di bawah lembaga ini.</p>
    </div>
@endforelse

{{-- Modal Overlay --}}
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden bg-black/50 backdrop-blur-[3px] transition-opacity duration-300"></div>

{{-- Modal Laporan --}}
<div id="modalReport" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-xl rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="relative bg-[#1A3636] px-7 pt-7 pb-6">
            <span class="text-[10px] font-black uppercase tracking-[0.18em] text-[#97c27b] block mb-1.5">Formulir Pelaporan Lembaga</span>
            <h3 id="modalTitle" class="text-xl font-extrabold text-white tracking-tight">Buat Laporan</h3>
            <p id="modalSubtitle" class="text-xs text-white/60 font-semibold mt-1.5"></p>
            <button onclick="closeModal('modalReport')" class="absolute top-5 right-5 w-8 h-8 flex items-center justify-center rounded-full bg-white/15 hover:bg-white/25 text-white/80 hover:text-white">✕</button>
        </div>

        <form id="formReport" action="{{ route('lembaga.pelaporan.store') }}" method="POST" enctype="multipart/form-data" class="px-7 py-6 space-y-5 max-h-[68vh] overflow-y-auto custom-scrollbar">
            @csrf
            <input type="hidden" name="kelompok_id" id="input_kelompok_id">
            <input type="hidden" name="jadwal_id" id="input_jadwal_id">

            {{-- Info Kelompok --}}
            <div id="info_kelompok" class="bg-[#1A3636]/5 border border-[#4F6F52]/20 rounded-xl px-4 py-3">
                <p class="text-[10px] text-gray-400 uppercase font-black tracking-wider">Laporan atas nama</p>
                <p id="nama_kelompok_display" class="text-sm font-extrabold text-[#1A3636] mt-0.5"></p>
            </div>

            {{-- Jumlah Produksi (rendered dynamically by JS) --}}
            <div id="produksi_fields" class="space-y-4"></div>

            {{-- Stup --}}
            <div id="stup_container" class="space-y-4 hidden">
                <div id="stup_awal_wrapper" class="hidden">
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Jumlah Stup Awal</label>
                    <input type="number" name="jumlah_stup_awal" id="input_jumlah_stup_awal" placeholder="0" min="0" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Jumlah Stup Sekarang</label>
                    <input type="number" name="jumlah_stup" id="input_jumlah_stup" placeholder="0" min="0" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-sm">
                </div>
            </div>

            {{-- Pengunjung --}}
            <div id="pengunjung_container" class="grid grid-cols-2 gap-4 hidden">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Pengunjung WNA</label>
                    <input type="number" name="jumlah_wna" id="input_jumlah_wna" oninput="updateVisitorProduction()" placeholder="0" min="0" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 outline-none text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Pengunjung WNI</label>
                    <input type="number" name="jumlah_wni" id="input_jumlah_wni" oninput="updateVisitorProduction()" placeholder="0" min="0" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 outline-none text-sm">
                </div>
            </div>

            {{-- Bukti --}}
            <div>
                <p class="text-sm font-bold text-gray-700 mb-1">Bukti Pelaporan</p>
                <div class="relative border-2 border-dashed border-gray-200 rounded-2xl bg-gray-50 hover:border-[#4F6F52]/50 transition-all cursor-pointer py-6 text-center"
                    onclick="document.getElementById('input_bukti_file').click()"
                    ondragover="event.preventDefault(); this.classList.add('border-[#4F6F52]','bg-[#4F6F52]/5');"
                    ondragleave="this.classList.remove('border-[#4F6F52]','bg-[#4F6F52]/5');"
                    ondrop="event.preventDefault(); this.classList.remove('border-[#4F6F52]','bg-[#4F6F52]/5'); handleFilesAdded(event.dataTransfer.files);">
                    <p class="text-xs font-semibold text-gray-500">Klik untuk pilih file</p>
                    <p class="text-[10px] text-gray-400">PDF, PNG, JPG — maks. 2 MB per file (maksimal 5 file)</p>
                    <input type="file" name="bukti_file[]" id="input_bukti_file" accept="image/*,application/pdf" multiple class="hidden" onchange="handleFilesAdded(this.files)">
                </div>
                <div id="file_preview_list" class="mt-2 space-y-1.5"></div>
            </div>

            {{-- Keterangan --}}
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1.5">Keterangan Bukti</label>
                <textarea name="bukti_keterangan" rows="2" placeholder="Deskripsikan bukti yang diupload..." class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 outline-none text-sm resize-none"></textarea>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeModal('modalReport')" class="flex-1 px-6 py-3 border border-gray-300 text-gray-600 font-bold text-sm rounded-xl hover:bg-gray-50 transition-all">Batal</button>
                <button type="submit" class="flex-[2] px-6 py-3 bg-[#1A3636] text-white font-bold text-sm rounded-xl hover:bg-[#4F6F52] transition-all shadow-lg">Simpan Laporan</button>
            </div>
        </form>
    </div>
</div>

<style>.custom-scrollbar::-webkit-scrollbar{width:6px}.custom-scrollbar::-webkit-scrollbar-thumb{background:#E5E7EB;border-radius:10px}</style>
@endsection

@push('scripts')
<script>
    window.visitorBasedSubProdukIds = [];
    let selectedFilesList = [];

    function openModal(id) {
        const overlay = document.getElementById('modalOverlay');
        const modal = document.getElementById(id);
        const content = modal.querySelector('.modal-content');
        overlay.classList.remove('hidden');
        modal.classList.remove('hidden');
        setTimeout(() => { overlay.classList.add('opacity-100'); content.classList.remove('scale-95','opacity-0'); content.classList.add('scale-100','opacity-100'); }, 10);
    }

    function closeModal(id) {
        const overlay = document.getElementById('modalOverlay');
        const modal = document.getElementById(id);
        const content = modal.querySelector('.modal-content');
        content.classList.remove('scale-100','opacity-100');
        content.classList.add('scale-95','opacity-0');
        overlay.classList.remove('opacity-100');
        setTimeout(() => { overlay.classList.add('hidden'); modal.classList.add('hidden'); }, 300);
    }

    function updateVisitorProduction() {
        const total = (parseInt(document.getElementById('input_jumlah_wna').value)||0) + (parseInt(document.getElementById('input_jumlah_wni').value)||0);
        window.visitorBasedSubProdukIds.forEach(id => {
            const inp = document.getElementById('input_jumlah_produksi_' + id);
            if (inp) inp.value = total;
        });
    }

    function handleFilesAdded(files) {
        if (!files || files.length === 0) return;

        const remainingSlots = 5 - selectedFilesList.length;
        if (remainingSlots <= 0) {
            alert('Maksimal total bukti pelaporan adalah 5 file. Anda sudah mencapai batas maksimal.');
            return;
        }

        let filesToAdd = Array.from(files);
        if (filesToAdd.length > remainingSlots) {
            alert(`Maksimal total bukti pelaporan adalah 5 file. Hanya ${remainingSlots} file pertama yang akan ditambahkan.`);
            filesToAdd = filesToAdd.slice(0, remainingSlots);
        }

        const allowedTypes = ['application/pdf', 'image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
        const allowedExtensions = ['pdf', 'png', 'jpg', 'jpeg', 'webp'];
        const maxSize = 2 * 1024 * 1024; // 2MB

        filesToAdd.forEach(f => {
            const ext = f.name.split('.').pop().toLowerCase();
            if (!allowedTypes.includes(f.type) && !allowedExtensions.includes(ext)) {
                alert(`File "${f.name}" format tidak diizinkan. Hanya PDF, PNG, JPG, JPEG, WEBP yang diperbolehkan.`);
                return;
            }
            if (f.size > maxSize) {
                alert(`File "${f.name}" melebihi batas ukuran maksimal 2MB.`);
                return;
            }
            if (!selectedFilesList.some(existing => existing.name === f.name && existing.size === f.size)) {
                selectedFilesList.push(f);
            }
        });

        syncFileInputAndPreview();
    }

    function syncFileInputAndPreview() {
        const input = document.getElementById('input_bukti_file');
        const list = document.getElementById('file_preview_list');

        const dt = new DataTransfer();
        selectedFilesList.forEach(f => dt.items.add(f));
        input.files = dt.files;

        list.innerHTML = '';
        selectedFilesList.forEach((f, index) => {
            const isPdf = f.name.toLowerCase().endsWith('.pdf') || f.type === 'application/pdf';
            const iconSvg = isPdf 
                ? `<svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>`
                : `<svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>`;

            const itemHtml = `
                <div class="flex items-center justify-between text-xs text-gray-700 bg-emerald-50/70 px-3 py-2 rounded-xl border border-emerald-200/80 shadow-sm transition-all hover:bg-emerald-50">
                    <div class="flex items-center gap-2 truncate pr-2">
                        ${iconSvg}
                        <span class="truncate font-bold text-gray-800">${f.name}</span>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="text-[10px] text-gray-400 font-semibold">(${(f.size / (1024 * 1024)).toFixed(2)} MB)</span>
                        <button type="button" onclick="removeSelectedFile(${index})" class="text-gray-400 hover:text-rose-600 hover:bg-rose-50 rounded-md p-1 transition-all" title="Hapus file">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            `;
            list.insertAdjacentHTML('beforeend', itemHtml);
        });
    }

    function removeSelectedFile(index) {
        selectedFilesList.splice(index, 1);
        syncFileInputAndPreview();
    }

    function openReportModal(kelompok, jadwal, laporans = null) {
        // Reset
        document.getElementById('produksi_fields').innerHTML = '';
        selectedFilesList = [];
        syncFileInputAndPreview();
        document.getElementById('input_jumlah_stup_awal').value = '';
        document.getElementById('input_jumlah_stup').value = '';
        document.getElementById('input_jumlah_wna').value = '';
        document.getElementById('input_jumlah_wni').value = '';
        window.visitorBasedSubProdukIds = [];

        document.getElementById('input_kelompok_id').value = kelompok.kelompok_id;
        document.getElementById('input_jadwal_id').value = jadwal.jadwal_id;
        document.getElementById('modalTitle').textContent = 'Laporan: ' + (jadwal.subjek || 'Jadwal Pelaporan');
        document.getElementById('modalSubtitle').textContent = new Date(jadwal.tanggal_mulai).toLocaleDateString('id-ID',{day:'2-digit',month:'long',year:'numeric'}) + ' – ' + new Date(jadwal.tanggal_selesai).toLocaleDateString('id-ID',{day:'2-digit',month:'long',year:'numeric'});
        document.getElementById('nama_kelompok_display').textContent = kelompok.nama_usaha;

        let usesStup = false, usesPengunjung = false;
        const firstLaporan = laporans && laporans.length > 0 ? laporans[0] : null;

        // Build produksi fields
        const container = document.getElementById('produksi_fields');
        if (kelompok.sub_produks && kelompok.sub_produks.length > 0) {
            kelompok.sub_produks.forEach(sp => {
                const prod = sp.produk;
                const mengPengunjung = prod && (prod.menggunakan_pengunjung == 1 || prod.menggunakan_pengunjung === true);
                const mengStup = prod && (prod.menggunakan_stup == 1 || prod.menggunakan_stup === true);
                const mengTarget = prod && (prod.menggunakan_target == 1 || prod.menggunakan_target === true);
                const pivot = sp.pivot || {};

                if (mengStup) usesStup = true;
                if (mengPengunjung) { usesPengunjung = true; window.visitorBasedSubProdukIds.push(sp.sub_produk_id); }

                const prevVal = firstLaporan ? (laporans.find(l => l.sub_produk_id == sp.sub_produk_id)?.jumlah_produksi ?? '') : '';
                const targetBadge = mengTarget && pivot.target_sub_produk ? `<span class="text-[10px] font-bold text-[#1A3636] bg-[#4F6F52]/10 px-2 py-0.5 rounded-md border border-[#4F6F52]/20 ml-1">Target: ${Number(pivot.target_sub_produk).toLocaleString()} ${sp.satuan||''}</span>` : '';

                const fieldHtml = `<div class="${mengPengunjung ? 'hidden' : ''}">
                    <label class="block text-xs font-bold text-gray-600 mb-1.5 flex items-center flex-wrap gap-1">
                        Jumlah Produksi ${sp.nama_sub_produk||(prod?.nama_produk||'')} (${sp.satuan||'Qty'})
                        <span class="text-rose-500">*</span>${targetBadge}
                    </label>
                    <input type="number" name="jumlah_produksi[${sp.sub_produk_id}]" id="input_jumlah_produksi_${sp.sub_produk_id}" value="${prevVal}" placeholder="0" min="0" ${mengPengunjung ? '' : 'required'}
                        class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-sm font-semibold">
                </div>`;
                container.insertAdjacentHTML('beforeend', fieldHtml);

                // hidden input for visitor-based
                if (mengPengunjung) {
                    container.insertAdjacentHTML('beforeend', `<input type="hidden" name="jumlah_produksi[${sp.sub_produk_id}]" id="input_jumlah_produksi_${sp.sub_produk_id}" value="${prevVal||0}">`);
                }
            });
        }

        // Stup
        const stupContainer = document.getElementById('stup_container');
        const stupAwalWrapper = document.getElementById('stup_awal_wrapper');
        if (usesStup) {
            stupContainer.classList.remove('hidden');
            if (firstLaporan && firstLaporan.jumlah_stup_awal !== null) {
                stupAwalWrapper.classList.remove('hidden');
                document.getElementById('input_jumlah_stup_awal').value = firstLaporan.jumlah_stup_awal;
            } else if (!firstLaporan) {
                stupAwalWrapper.classList.remove('hidden');
            } else {
                stupAwalWrapper.classList.add('hidden');
            }
            if (firstLaporan) document.getElementById('input_jumlah_stup').value = firstLaporan.jumlah_stup || '';
        } else {
            stupContainer.classList.add('hidden');
        }

        // Pengunjung
        const pengContainer = document.getElementById('pengunjung_container');
        if (usesPengunjung) {
            pengContainer.classList.remove('hidden');
            if (firstLaporan) {
                document.getElementById('input_jumlah_wna').value = firstLaporan.jumlah_wna || '';
                document.getElementById('input_jumlah_wni').value = firstLaporan.jumlah_wni || '';
                updateVisitorProduction();
            }
        } else {
            pengContainer.classList.add('hidden');
        }

        // If edit mode, change form action to use update or just store again (re-submit clears old)
        document.getElementById('formReport').action = "{{ route('lembaga.pelaporan.store') }}";

        openModal('modalReport');
    }
</script>
@endpush
