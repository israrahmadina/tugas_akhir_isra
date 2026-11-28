@extends('layouts.app')

@section('title', 'Manajemen Kategori Produk')

@section('content')

<!-- Header Section -->
<div class="mb-8">
    <h3 class="text-2xl font-bold text-[#1A3636]">Kelola Kategori Produk</h3>
    <p class="text-sm text-gray-500 mt-1">Kelola daftar kategori untuk pengelompokan produk hasil hutan.</p>
</div>




<!-- Controls Section (Search & Add Kategori) -->
<div class="bg-white rounded-3xl p-6 mb-8 border border-gray-100 shadow-sm transition-all duration-500 hover:shadow-md">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Search Input & Sort Dropdown -->
        <div class="flex-1 flex flex-col sm:flex-row items-center gap-3 max-w-2xl">
            <!-- Search -->
            <div class="relative flex-1 w-full">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text" id="tableSearch" oninput="filterTable()" placeholder="Cari nama kategori..." 
                    class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:bg-white focus:border-[#4F6F52] focus:ring-4 focus:ring-[#4F6F52]/10 outline-none text-sm text-gray-700 font-medium placeholder-gray-400 shadow-sm transition-all duration-300">
            </div>

            <!-- Sort Dropdown -->
            <div class="relative shrink-0 w-full sm:w-60">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12" />
                    </svg>
                </span>
                <select id="sortSelect" onchange="sortTable(this.value)" 
                    class="w-full pl-11 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:bg-white focus:border-[#4F6F52] focus:ring-4 focus:ring-[#4F6F52]/10 outline-none text-sm text-gray-700 font-bold appearance-none cursor-pointer shadow-sm transition-all duration-300">
                    <option value="terbaru">Paling Akhir Ditambahkan</option>
                    <option value="terlama">Paling Awal Ditambahkan</option>
                </select>
                <span class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </span>
            </div>
        </div>

        <!-- Add Button -->
        <button onclick="openModal('modalTambah')"
           class="bg-[#4F6F52] text-white px-6 py-3 rounded-2xl text-sm font-bold hover:bg-[#1A3636] transition-all duration-300 shadow-lg shadow-[#4F6F52]/20 flex items-center justify-center gap-2 group shrink-0 w-full md:w-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white group-hover:scale-110 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Tambah Kategori
        </button>
    </div>
    
    <!-- Info & Reset Row -->
    <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100 text-xs text-gray-500 font-semibold px-1">
        <div class="flex items-center gap-2">
            <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span id="filteredCountInfo" class="text-gray-600">Menampilkan semua data ({{ count($kategori) }} kategori)</span>
        </div>
        <button onclick="resetSearch()" class="text-[#4F6F52] hover:text-[#1A3636] font-bold transition-colors flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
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
                <tr class="bg-gray-50 text-gray-950 font-black uppercase tracking-wider text-[11px]">
                    <th class="py-3 px-4 border border-gray-200/80 w-16">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>No</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Nama Kategori</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-center w-32">
                        <div class="flex items-center gap-1.5 justify-center">
                            <span>Jumlah Produk</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-center w-28">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($kategori as $index => $item)
                <tr class="hover:bg-gray-50/80 transition-all duration-300 group table-row-data"
                    data-search-text="{{ strtolower($item->nama_kategori ?? '') }}"
                    data-id="{{ $item->kategori_id }}">
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-400 font-medium text-row-index" data-original-index="{{ $index }}">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <span class="font-bold text-gray-700 group-hover:text-[#4F6F52] transition-colors">{{ $item->nama_kategori }}</span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-center">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $item->produks_count > 0 ? 'bg-blue-50 text-blue-600 border border-blue-100' : 'bg-gray-100 text-gray-400' }}">
                            {{ $item->produks_count }} Produk
                        </span>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex justify-center gap-2">
                            <button onclick="openEditModal({{ json_encode(['kategori_id' => $item->kategori_id, 'nama_kategori' => $item->nama_kategori]) }}, false)"
                               class="w-9 h-9 flex items-center justify-center text-[#4F6F52] bg-[#4F6F52]/10 hover:bg-[#4F6F52] hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Lihat Detail Kategori">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                            <button onclick="openEditModal({{ json_encode(['kategori_id' => $item->kategori_id, 'nama_kategori' => $item->nama_kategori]) }}, true)"
                               class="w-9 h-9 flex items-center justify-center text-amber-600 bg-amber-50 hover:bg-amber-500 hover:text-white rounded-xl transition-all duration-300 shadow-sm border border-amber-200/60" title="Edit Kategori">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                            </button>
                            <button onclick="openDeleteModal('{{ $item->kategori_id }}', '{{ $item->nama_kategori }}')"
                               class="w-9 h-9 flex items-center justify-center text-red-600 bg-red-50 hover:bg-red-600 hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Hapus Kategori">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="empty-row-fallback">
                    <td colspan="4" class="text-center py-20 text-gray-400 border border-gray-200/60">Belum ada data kategori produk</td>
                </tr>
                @endforelse
                <tr id="noMatchesRow" class="hidden">
                    <td colspan="4" class="text-center py-20 text-gray-400 border border-gray-200/60 italic">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Tidak ada data kategori yang cocok dengan pencarian Anda.</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Overlay -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden transition-opacity duration-300 bg-black/40 backdrop-blur-[2px]"></div>

<!-- Modal Tambah -->
<div id="modalTambah" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-[#1A3636]">Tambah Kategori Produk</h3>
            <button onclick="closeModal('modalTambah')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form id="formTambah" action="{{ route('kategori-produk.store') }}" method="POST" class="p-8 space-y-5">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Nama Kategori</label>
                <input type="text" name="nama_kategori" required placeholder="Contoh: HHBK (Hasil Hutan Bukan Kayu)"
                    class="w-full px-5 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
            </div>
            <div class="pt-4 flex gap-3">
                <button type="button" onclick="closeModal('modalTambah')" class="flex-1 px-6 py-3 border border-red-500 text-red-500 hover:bg-red-50 font-bold rounded-2xl transition-all">Batal</button>
                <button type="button" onclick="submitTambahKategori()" class="flex-1 px-6 py-3 bg-[#4F6F52] text-white font-bold rounded-2xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal View & Edit -->
<div id="modalEdit" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h3 id="modalKategoriTitle" class="font-bold text-[#1A3636]">Detail Kategori Produk</h3>
                <p id="modalKategoriSubtitle" class="text-xs text-gray-400 font-medium">Informasi data kategori produk</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" id="btnToggleEditKategori" onclick="enableKategoriEditMode()" class="px-3 py-1.5 bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm border border-amber-200/60">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                    <span>Edit Data</span>
                </button>
                <button onclick="closeModal('modalEdit')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
        </div>
        <form id="formEdit" action="" method="POST" class="p-8 space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Nama Kategori</label>
                <input type="text" name="nama_kategori" id="edit_nama_kategori" required readonly
                    class="w-full px-5 py-3 bg-gray-100 border border-gray-200 rounded-2xl outline-none transition-all text-sm font-medium text-gray-800">
            </div>
            <div id="kategoriEditActions" class="pt-4 flex gap-3 hidden">
                <button type="button" onclick="closeModal('modalEdit')" class="flex-1 px-6 py-3 border border-red-500 text-red-500 hover:bg-red-50 font-bold rounded-2xl transition-all">Batal</button>
                <button type="submit" class="flex-1 px-6 py-3 bg-[#4F6F52] text-white font-bold rounded-2xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20">Update</button>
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
            <h3 class="text-xl font-bold text-gray-800 mb-2">Hapus Kategori?</h3>
            <p class="text-gray-500 text-sm mb-8 px-4">Anda akan menghapus kategori <span id="delete_name" class="font-bold text-gray-800"></span>. Kategori yang masih digunakan oleh produk tidak dapat dihapus.</p>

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
            <h3 class="text-xl font-bold text-gray-800 mb-2">Simpan Kategori?</h3>
            <p id="confirmMessage" class="text-gray-500 text-sm mb-6 px-4">Apakah Anda yakin ingin menyimpan kategori baru ini?</p>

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

    function submitTambahKategori() {
        const form = document.getElementById('formTambah');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }
        showConfirmModal('Apakah Anda yakin ingin menyimpan kategori baru ini?', function() {
            form.submit();
        });
    }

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

        setTimeout(() => {
            overlay.classList.add('hidden');
            modal.classList.add('hidden');
        }, 300);
    }

    function openEditModal(item, startInEditMode = false) {
        const form = document.getElementById('formEdit');
        form.action = `/admin/kategori-produk/${item.kategori_id}`;
        
        const input = document.getElementById('edit_nama_kategori');
        input.value = item.nama_kategori;
        
        if (startInEditMode) {
            enableKategoriEditMode();
        } else {
            input.readOnly = true;
            input.className = "w-full px-5 py-3 bg-gray-100 border border-gray-200 rounded-2xl outline-none transition-all text-sm font-medium text-gray-800";
            document.getElementById('modalKategoriTitle').innerText = "Detail Kategori Produk";
            document.getElementById('modalKategoriSubtitle').innerText = "Informasi data kategori produk";
            document.getElementById('btnToggleEditKategori').classList.remove('hidden');
            document.getElementById('kategoriEditActions').classList.add('hidden');
        }
        
        openModal('modalEdit');
    }

    function enableKategoriEditMode() {
        const input = document.getElementById('edit_nama_kategori');
        input.readOnly = false;
        input.className = "w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 outline-none transition-all text-sm font-medium text-gray-800";
        input.focus();
        
        document.getElementById('modalKategoriTitle').innerText = "Edit Kategori Produk";
        document.getElementById('modalKategoriSubtitle').innerText = "Ubah informasi nama kategori produk";
        document.getElementById('btnToggleEditKategori').classList.add('hidden');
        document.getElementById('kategoriEditActions').classList.remove('hidden');
    }

    function openDeleteModal(id, name) {
        const form = document.getElementById('formDelete');
        form.action = `/admin/kategori-produk/${id}`;
        document.getElementById('delete_name').innerText = name;
        openModal('modalDelete');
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

        // Update row numbers dynamically
        let currentIndex = 1;
        rows.forEach(row => {
            if (!row.classList.contains('hidden')) {
                const indexCell = row.querySelector('.text-row-index');
                if (indexCell) {
                    indexCell.innerText = String(currentIndex++).padStart(2, '0');
                }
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
                info.innerText = `Menampilkan ${visibleCount} dari ${rows.length} kategori`;
            } else {
                info.innerText = `Menampilkan semua data (${rows.length} kategori)`;
            }
        }
    }

    function sortTable(order) {
        const tbody = document.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('.table-row-data'));
        
        rows.sort((a, b) => {
            const idA = a.getAttribute('data-id') || '';
            const idB = b.getAttribute('data-id') || '';
            if (order === 'terbaru') {
                return idB.localeCompare(idA);
            } else {
                return idA.localeCompare(idB);
            }
        });
        
        // Append rows in sorted order
        rows.forEach(row => tbody.appendChild(row));
        
        // Re-index and apply search filter
        filterTable();
    }

    function resetSearch() {
        document.getElementById('tableSearch').value = '';
        const sortSelect = document.getElementById('sortSelect');
        if (sortSelect) {
            sortSelect.value = 'terbaru';
            sortTable('terbaru');
        } else {
            filterTable();
        }
    }
</script>
@endpush
