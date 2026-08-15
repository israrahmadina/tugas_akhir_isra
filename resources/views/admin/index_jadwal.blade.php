@extends('layouts.app')

@section('title', 'Manajemen Jadwal Pelaporan')

@section('content')

<!-- Header Section -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h3 class="text-2xl font-bold text-[#1A3636]">Jadwal Pelaporan</h3>
        <p class="text-sm text-gray-500 mt-1">Atur periode waktu pelaporan untuk setiap komoditas.</p>
    </div>

    <button onclick="openModal('modalTambah')"
       class="bg-[#4F6F52] text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-[#1A3636] transition-all duration-300 shadow-lg shadow-[#4F6F52]/20 flex items-center gap-2 group">
        <div class="bg-white/20 p-1 rounded-lg group-hover:bg-white/30 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
        </div>
        Buat Jadwal Baru
    </button>
</div>




<!-- Calendar List Presentation -->
{{-- JADWAL LIST (Memanjang) --}}
<!-- Search Card -->
<div class="bg-white rounded-3xl p-6 mb-8 border border-gray-100 shadow-sm transition-all duration-500 hover:shadow-md">
    <div class="relative max-w-md">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </span>
        <input type="text" id="tableSearch" oninput="filterTable()" placeholder="Cari komoditas, penanggung jawab, status..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-xs text-gray-700 font-semibold shadow-sm transition-all duration-300">
    </div>
    
    <!-- Info & Reset Row -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mt-4 pt-4 border-t border-gray-50 text-[11px] text-gray-500 font-semibold px-1">
        <div class="flex items-center gap-2">
            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span id="filteredCountInfo">Menampilkan semua data ({{ count($jadwals) }} jadwal)</span>
        </div>
        <button onclick="resetSearch()" class="text-[#4F6F52] hover:text-[#1A3636] font-bold transition-colors flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89H18V4" />
            </svg>
            Reset Pencarian
        </button>
    </div>
</div>

<div class="space-y-4">
    @forelse($jadwals as $jadwal)
    @php
        $today = date('Y-m-d');
        $isActive = ($today >= $jadwal->tanggal_mulai && $today <= $jadwal->tanggal_selesai);
        $isPast = ($today > $jadwal->tanggal_selesai);
        $statusText = $isActive ? 'sedang berjalan' : ($isPast ? 'berakhir' : 'mendatang');
    @endphp
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 group table-row-data"
         data-search-text="{{ strtolower($jadwal->komoditas->nama_komoditas ?? 'semua komoditas') }} {{ strtolower($jadwal->userKphl->nama ?? 'admin') }} {{ strtolower(\Carbon\Carbon::parse($jadwal->tanggal_mulai)->translatedFormat('F Y')) }} {{ strtolower($statusText) }}">
        {{-- Left side: Commodity & Month & Creator --}}
        <div class="flex items-center gap-4 min-w-[280px]">
            <div class="w-12 h-12 rounded-2xl bg-[#4F6F52]/10 flex items-center justify-center text-[#4F6F52] shrink-0 border border-[#4F6F52]/5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/>
                </svg>
            </div>
            <div>
                <span class="inline-block px-2 py-0.5 text-[8px] font-bold bg-[#4F6F52]/10 text-[#4F6F52] rounded-md mb-1">ID: #{{ $jadwal->jadwal_id }}</span>
                <h4 class="text-base font-black text-[#1A3636] uppercase tracking-tight">
                    {{ $jadwal->komoditas->nama_komoditas ?? 'Semua Komoditas' }}
                </h4>
                <div class="flex items-center gap-1.5 mt-1">
                    <div class="w-4 h-4 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-[7px] font-black uppercase">
                        {{ substr($jadwal->userKphl->nama ?? 'K', 0, 1) }}
                    </div>
                    <span class="text-[9px] text-gray-400 font-medium">Oleh: {{ $jadwal->userKphl->nama ?? 'Admin' }} ({{ \Carbon\Carbon::parse($jadwal->tanggal_mulai)->translatedFormat('F Y') }})</span>
                </div>
            </div>
        </div>

        {{-- Center side: Mulai & Batas Akhir --}}
        <div class="flex flex-1 flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-8 lg:gap-12">
            {{-- Mulai --}}
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gray-50 flex flex-col items-center justify-center text-gray-500 shrink-0 border border-gray-100">
                    <span class="text-base font-black leading-none">{{ date('d', strtotime($jadwal->tanggal_mulai)) }}</span>
                    <span class="text-[8px] font-bold uppercase mt-0.5">{{ date('M', strtotime($jadwal->tanggal_mulai)) }}</span>
                </div>
                <div>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Mulai Pelaporan</p>
                    <p class="text-xs font-bold text-gray-700">{{ date('l, d F Y', strtotime($jadwal->tanggal_mulai)) }}</p>
                </div>
            </div>

            {{-- Arrow separator --}}
            <div class="hidden xl:block text-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                </svg>
            </div>

            {{-- Selesai --}}
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-50 flex flex-col items-center justify-center text-rose-500 shrink-0 border border-rose-100">
                    <span class="text-base font-black leading-none">{{ date('d', strtotime($jadwal->tanggal_selesai)) }}</span>
                    <span class="text-[8px] font-bold uppercase mt-0.5">{{ date('M', strtotime($jadwal->tanggal_selesai)) }}</span>
                </div>
                <div>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Batas Akhir</p>
                    <p class="text-xs font-bold text-gray-700">{{ date('l, d F Y', strtotime($jadwal->tanggal_selesai)) }}</p>
                </div>
            </div>
        </div>

        {{-- Right side: Status Badge & Actions --}}
        <div class="flex items-center justify-between lg:justify-end gap-4 border-t lg:border-t-0 pt-3 lg:pt-0">
            <div>
                @if($isActive)
                    <span class="px-3 py-1 text-[9px] font-black uppercase tracking-wider bg-green-50 text-green-700 border border-green-100 rounded-full animate-pulse">Sedang Berjalan</span>
                @elseif($isPast)
                    <span class="px-3 py-1 text-[9px] font-black uppercase tracking-wider bg-gray-50 text-gray-400 border border-gray-100 rounded-full">Berakhir</span>
                @else
                    <span class="px-3 py-1 text-[9px] font-black uppercase tracking-wider bg-blue-50 text-blue-600 border border-blue-100 rounded-full">Mendatang</span>
                @endif
            </div>
            <div class="flex gap-1.5 opacity-100 lg:opacity-0 group-hover:opacity-100 transition-all duration-200">
                <button onclick="openEditModal({{ json_encode($jadwal) }})" class="w-8 h-8 flex items-center justify-center bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-lg transition-colors" title="Edit">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                </button>
                <button onclick="openDeleteModal('{{ $jadwal->jadwal_id }}', '{{ $jadwal->komoditas->nama_komoditas ?? 'Semua Komoditas' }} ({{ \Carbon\Carbon::parse($jadwal->tanggal_mulai)->translatedFormat('F Y') }})')" class="w-8 h-8 flex items-center justify-center bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-lg transition-colors" title="Hapus">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                </button>
            </div>
        </div>
    </div>
    @empty
    <div class="py-20 bg-white rounded-3xl border border-dashed border-gray-200 text-center empty-row-fallback">
        <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
        </div>
        <p class="text-gray-400 font-medium">Belum ada jadwal pelaporan yang dibuat.</p>
    </div>
    @endforelse
    <div id="noMatchesRow" class="py-20 bg-white rounded-3xl border border-dashed border-gray-200 text-center hidden">
        <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <p class="text-gray-400 font-medium italic">Tidak ada jadwal yang cocok dengan pencarian Anda.</p>
    </div>
</div>

<!-- Modal Container -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden transition-opacity duration-300 bg-black/40 backdrop-blur-[2px]"></div>

<!-- Modal Tambah -->
<div id="modalTambah" class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-[#1A3636]">Buat Jadwal Baru</h3>
            <button onclick="closeModal('modalTambah')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('jadwal.store') }}" method="POST" class="p-8 space-y-5">
            @csrf

            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Komoditas</label>
                <select name="komoditas_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all">
                    <option value="">Semua Komoditas (Umum)</option>
                    @foreach($komoditas as $k)
                        <option value="{{ $k->komoditas_id }}">{{ $k->nama_komoditas }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Petugas KPHL Penanggung Jawab</label>
                <select name="user_id_kphl" required class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all">
                    @foreach($kphls as $k)
                        <option value="{{ $k->user_id }}">{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" required class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" required class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all">
                </div>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="button" onclick="closeModal('modalTambah')" class="flex-1 px-6 py-3 border border-gray-300 text-gray-500 font-bold rounded-2xl hover:bg-gray-50 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-6 py-3 bg-[#4F6F52] text-white font-bold rounded-2xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-[#1A3636]">Edit Jadwal</h3>
            <button onclick="closeModal('modalEdit')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form id="formEdit" action="" method="POST" class="p-8 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Komoditas</label>
                <select name="komoditas_id" id="edit_komoditas_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                    <option value="">Semua Komoditas (Umum)</option>
                    @foreach($komoditas as $k)
                        <option value="{{ $k->komoditas_id }}">{{ $k->nama_komoditas }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Petugas KPHL Penanggung Jawab</label>
                <select name="user_id_kphl" id="edit_user_id_kphl" required class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                    @foreach($kphls as $k)
                        <option value="{{ $k->user_id }}">{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="edit_tanggal_mulai" required class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="edit_tanggal_selesai" required class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                </div>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="button" onclick="closeModal('modalEdit')" class="flex-1 px-6 py-3 border border-gray-300 text-gray-500 font-bold rounded-2xl hover:bg-gray-50 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20">Update Jadwal</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Delete -->
<div id="modalDelete" class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-sm rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-8 text-center">
            <div class="w-20 h-20 bg-red-50 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Hapus Jadwal?</h3>
            <p class="text-gray-500 text-sm mb-8 px-4">Anda akan menghapus jadwal <span id="delete_name" class="font-bold text-gray-800"></span>.</p>

            <form id="formDelete" action="" method="POST" class="flex gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModal('modalDelete')" class="flex-1 px-6 py-3 border border-gray-300 text-gray-500 font-bold rounded-2xl hover:bg-gray-50 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-6 py-3 bg-red-600 text-white font-bold rounded-2xl hover:bg-red-700 transition-all shadow-lg shadow-red-600/20">Hapus</button>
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
            overlay.classList.remove('opacity-0');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }

    function openEditModal(jadwal) {
        const form = document.getElementById('formEdit');
        form.action = `/admin/jadwal/${jadwal.jadwal_id}`;

        document.getElementById('edit_komoditas_id').value = jadwal.komoditas_id || '';
        document.getElementById('edit_user_id_kphl').value = jadwal.user_id_kphl;
        document.getElementById('edit_tanggal_mulai').value = jadwal.tanggal_mulai;
        document.getElementById('edit_tanggal_selesai').value = jadwal.tanggal_selesai;

        openModal('modalEdit');
    }

    function openDeleteModal(id, name) {
        const form = document.getElementById('formDelete');
        form.action = `/admin/jadwal/${id}`;
        document.getElementById('delete_name').innerText = name;
        openModal('modalDelete');
    }

    window.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            ['modalTambah', 'modalEdit', 'modalDelete'].forEach(id => {
                const m = document.getElementById(id);
                if (m && !m.classList.contains('hidden')) closeModal(id);
            });
        }
    });

    function filterTable() {
        const searchInput = document.getElementById('tableSearch').value.toLowerCase().trim();
        const rows = document.querySelectorAll('.table-row-data');
        let visibleCount = 0;

        rows.forEach(row => {
            const searchText = row.getAttribute('data-search-text') || '';
            const matchesSearch = !searchInput || searchText.includes(searchInput);

            if (matchesSearch) {
                row.classList.remove('hidden');
                row.classList.add('flex');
                visibleCount++;
            } else {
                row.classList.add('hidden');
                row.classList.remove('flex');
            }
        });

        // Show/hide empty state
        const emptyRow = document.querySelector('.empty-row-fallback');
        const noMatchesRow = document.getElementById('noMatchesRow');
        
        if (visibleCount === 0) {
            if (noMatchesRow) noMatchesRow.classList.remove('hidden');
            if (emptyRow) emptyRow.classList.add('hidden');
        } else {
            if (noMatchesRow) noMatchesRow.classList.add('hidden');
            if (emptyRow) emptyRow.classList.remove('hidden');
        }

        // Update filtered count info
        const info = document.getElementById('filteredCountInfo');
        if (info) {
            if (searchInput) {
                info.innerText = `Menampilkan ${visibleCount} dari ${rows.length} jadwal`;
            } else {
                info.innerText = `Menampilkan semua data (${rows.length} jadwal)`;
            }
        }
    }

    function resetSearch() {
        document.getElementById('tableSearch').value = '';
        filterTable();
    }
</script>
@endpush
