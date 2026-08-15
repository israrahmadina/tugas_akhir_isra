@extends('layouts.app')
@section('title', 'Verifikasi Laporan - Lembaga')
@section('content')

<div class="mb-8 flex items-center gap-4">
    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#1A3636] to-[#4F6F52] flex items-center justify-center shadow-lg flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
    </div>
    <div>
        <h1 class="text-2xl font-bold text-[#1A3636] leading-tight">Verifikasi Laporan</h1>
        <p class="text-sm text-gray-500 mt-0.5 font-medium">Periksa dan verifikasi laporan perkembangan kelompok usaha binaan.</p>
    </div>
</div>




<div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-8 py-6 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
        <h3 class="text-sm font-semibold text-[#1A3636]">Daftar Laporan Menunggu Verifikasi</h3>
        <span class="text-xs bg-yellow-50 text-yellow-700 border border-yellow-100 font-bold px-3.5 py-1 rounded-full">{{ $pelaporans->count() }} Laporan</span>
    </div>

    @if($pelaporans->isEmpty())
    <div class="py-20 text-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto text-gray-200 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-sm text-gray-400 font-medium">Tidak ada laporan yang perlu diverifikasi</p>
    </div>
    @else
    <div class="p-6 overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse border border-gray-200/80 rounded-2xl overflow-hidden shadow-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-700 font-bold uppercase tracking-wider text-[10px]">
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>ID Laporan</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Kelompok Usaha</span>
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
                            <span>Status Penyuluh</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($pelaporans as $p)
                <tr class="hover:bg-gray-50/80 transition-all duration-300 group">
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="text-xs font-bold text-gray-500">#{{ $p->laporan_id }}</span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-gray-700">{{ $p->kelompokBinaan->nama_usaha ?? '-' }}</span>
                            <span class="text-[10px] text-gray-400 font-medium">ID Kelompok: {{ $p->kelompok_id }}</span>
                        </div>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        @if($p->jadwal)
                            <span class="text-xs font-bold text-gray-700 block">
                                {{ \Carbon\Carbon::parse($p->jadwal->tanggal_mulai)->translatedFormat('F Y') }}
                            </span>
                            <span class="text-[10px] text-gray-400 font-semibold block mt-0.5">
                                Kirim: {{ $p->created_at ? $p->created_at->translatedFormat('d M Y, H:i') : '-' }} WIB
                            </span>
                            @if($p->is_terlambat)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 mt-1 rounded-lg text-[9px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200/50">
                                    <svg class="w-2.5 h-2.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    {{ $p->keterangan_keterlambatan }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 mt-1 rounded-lg text-[9px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/50">
                                    <svg class="w-2.5 h-2.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                    Tepat Waktu
                                </span>
                            @endif
                        @else
                            <span class="text-xs text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        @if($p->status_verifikasi_penyuluh === 'diverifikasi')
                            <span class="px-3 py-1 text-[9px] font-black uppercase tracking-wider bg-green-50 text-green-700 border border-green-100 rounded-full">Diverifikasi</span>
                        @elseif($p->status_verifikasi_penyuluh === 'ditolak')
                            <span class="px-3 py-1 text-[9px] font-black uppercase tracking-wider bg-red-50 text-red-600 border border-red-100 rounded-full">Ditolak</span>
                        @else
                            <span class="px-3 py-1 text-[9px] font-black uppercase tracking-wider bg-yellow-50 text-yellow-600 border border-yellow-100 rounded-full">Pending</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-center">
                        <button onclick="openVerifyModal({{ json_encode(['laporan_id' => $p->laporan_id, 'kelompok_id' => $p->kelompok_id, 'nama_usaha' => $p->kelompokBinaan->nama_usaha ?? '-']) }})"
                            class="px-5 py-3 bg-[#4F6F52] hover:bg-[#1A3636] text-white text-xs font-black uppercase tracking-widest rounded-2xl transition-all shadow-lg shadow-[#4F6F52]/10 hover:shadow-xl hover:shadow-[#4F6F52]/20">
                            Verifikasi
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- OVERLAY --}}
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden bg-black/40 backdrop-blur-[2px] transition-opacity duration-300"></div>

{{-- MODAL VERIFIKASI --}}
<div id="modalVerifikasi" class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[3rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content border border-gray-100">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h3 class="font-bold text-[#1A3636] text-base leading-tight">Verifikasi Laporan</h3>
                <p id="modalSubtitle" class="text-[10px] text-gray-400 font-medium mt-0.5"></p>
            </div>
            <button onclick="closeModal('modalVerifikasi')" class="w-10 h-10 flex items-center justify-center rounded-2xl hover:bg-gray-100 text-gray-400 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <div class="p-8 space-y-6">
            <div class="bg-gray-50 border border-gray-100 rounded-2xl p-4 space-y-2">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Detail Laporan</p>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-[9px] text-gray-400 block uppercase font-bold">Kelompok Usaha</span>
                        <span id="infoKelompok" class="text-xs font-bold text-gray-700">-</span>
                    </div>
                    <div>
                        <span class="text-[9px] text-gray-400 block uppercase font-bold">ID Laporan</span>
                        <span id="infoLaporanId" class="text-xs font-bold text-gray-700">-</span>
                    </div>
                </div>
            </div>

            <form id="formVerifikasi" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Keputusan</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center gap-2 p-4 bg-gray-50 rounded-2xl border border-gray-200 cursor-pointer hover:bg-gray-100/50 transition-all">
                            <input type="radio" name="status" value="approved" checked required onclick="toggleCatatan(false)" class="h-4 w-4 text-[#4F6F52] focus:ring-[#4F6F52]">
                            <div class="ml-1">
                                <span class="block text-xs font-bold text-gray-700">Setujui</span>
                                <span class="text-[9px] text-gray-400 font-medium">Laporan valid</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-2 p-4 bg-gray-50 rounded-2xl border border-gray-200 cursor-pointer hover:bg-gray-100/50 transition-all">
                            <input type="radio" name="status" value="rejected" required onclick="toggleCatatan(true)" class="h-4 w-4 text-red-600 focus:ring-red-500">
                            <div class="ml-1">
                                <span class="block text-xs font-bold text-gray-700">Tolak</span>
                                <span class="text-[9px] text-gray-400 font-medium">Perlu perbaikan</span>
                            </div>
                        </label>
                    </div>
                </div>
                <div>
                    <label id="labelCatatan" class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Catatan (Opsional)</label>
                    <textarea name="catatan" id="inputCatatan" rows="3"
                        placeholder="Tambahkan catatan jika diperlukan..."
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-xs font-semibold resize-none transition-all"></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="closeModal('modalVerifikasi')"
                        class="flex-1 py-4 border border-gray-200 text-gray-400 font-bold uppercase tracking-widest text-xs rounded-2xl hover:bg-gray-50 transition-all">Batal</button>
                    <button type="submit" id="btnSubmit"
                        class="flex-1 py-4 bg-[#4F6F52] hover:bg-[#1A3636] text-white font-black uppercase tracking-widest text-xs rounded-2xl transition-all shadow-xl shadow-[#4F6F52]/20">Kirim</button>
                </div>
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
    modal.classList.add('flex');
    setTimeout(() => {
        overlay.classList.add('opacity-100');
        content.classList.remove('scale-95','opacity-0');
        content.classList.add('scale-100','opacity-100');
    }, 10);
}
function closeModal(id) {
    const overlay = document.getElementById('modalOverlay');
    const modal = document.getElementById(id);
    const content = modal.querySelector('.modal-content');
    content.classList.remove('scale-100','opacity-100');
    content.classList.add('scale-95','opacity-0');
    overlay.classList.remove('opacity-100');
    setTimeout(() => {
        overlay.classList.add('hidden');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 300);
}
function toggleCatatan(isRequired) {
    const label = document.getElementById('labelCatatan');
    const textarea = document.getElementById('inputCatatan');
    const btn = document.getElementById('btnSubmit');
    if (isRequired) {
        label.innerText = 'Alasan Penolakan (Wajib)';
        label.className = 'block text-[10px] font-black text-red-500 uppercase tracking-widest';
        textarea.setAttribute('required','required');
        textarea.placeholder = 'Jelaskan alasan penolakan...';
        btn.className = 'flex-1 py-4 bg-red-600 hover:bg-red-700 text-white font-black uppercase tracking-widest text-xs rounded-2xl transition-all shadow-xl shadow-red-600/20';
    } else {
        label.innerText = 'Catatan (Opsional)';
        label.className = 'block text-[10px] font-black text-gray-400 uppercase tracking-widest';
        textarea.removeAttribute('required');
        textarea.placeholder = 'Tambahkan catatan jika diperlukan...';
        btn.className = 'flex-1 py-4 bg-[#4F6F52] hover:bg-[#1A3636] text-white font-black uppercase tracking-widest text-xs rounded-2xl transition-all shadow-xl shadow-[#4F6F52]/20';
    }
}
function openVerifyModal(data) {
    document.getElementById('infoKelompok').innerText = data.nama_usaha ?? '-';
    document.getElementById('infoLaporanId').innerText = data.laporan_id;
    document.getElementById('modalSubtitle').innerText = 'ID: ' + data.laporan_id;
    document.getElementById('formVerifikasi').action = `/lembaga/verifikasi/${data.laporan_id}`;
    document.getElementsByName('status')[0].checked = true;
    toggleCatatan(false);
    document.getElementById('inputCatatan').value = '';
    openModal('modalVerifikasi');
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal('modalVerifikasi'); });
</script>
@endpush
