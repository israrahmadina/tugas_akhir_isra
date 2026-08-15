@extends('layouts.app')

@section('title', 'Manajemen Petugas Seksi')

@section('content')

<!-- Header Section -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h3 class="text-2xl font-bold text-[#1A3636]">Data Petugas Seksi</h3>
        <p class="text-sm text-gray-500 mt-1">Kelola akun dan akses petugas Seksi dalam sistem.</p>
    </div>

    <button onclick="openModal('modalTambah')"
       class="bg-[#4F6F52] text-white px-5 py-3 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-[#1A3636] transition-all duration-300 shadow-lg shadow-[#4F6F52]/20 flex items-center gap-2 group">
        <span>+ Tambah Petugas Seksi</span>
    </button>
</div>




<!-- Table Card -->
<div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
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
                            <span>Nama Lengkap</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Email Address</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Join Date</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $index => $user)
                <tr class="hover:bg-gray-50/80 transition-all duration-300 group">
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-400 font-medium">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-3 px-4 border border-gray-200/60 font-bold text-gray-700 group-hover:text-[#4F6F52] transition-colors">{{ $user->nama }}</td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-500">{{ $user->email }}</td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-400">{{ $user->created_at->format('d M, Y') }}</td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex justify-center items-center gap-2">
                            <button onclick="openEditModal({{ json_encode($user) }})"
                               class="w-9 h-9 flex items-center justify-center text-amber-500 bg-amber-50 hover:bg-amber-500 hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Edit Data">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4Z"/>
                                </svg>
                            </button>
                            <button onclick="openDeleteModal('{{ $user->user_id }}', '{{ $user->nama }}')"
                               class="w-9 h-9 flex items-center justify-center text-red-600 bg-red-50 hover:bg-red-600 hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Hapus Data">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-20 border border-gray-200/60 text-gray-400">Data tidak ditemukan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Container (Common Background) -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden transition-opacity duration-300 bg-black/40 backdrop-blur-[2px]"></div>

<!-- Modal Tambah -->
<div id="modalTambah" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[3rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-black text-[#1A3636] uppercase tracking-wider text-sm">Tambah Petugas Seksi Baru</h3>
            <button onclick="closeModal('modalTambah')" class="w-10 h-10 flex items-center justify-center rounded-2xl hover:bg-gray-100 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('seksi.store') }}" method="POST" class="p-8 space-y-5">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Nama Lengkap</label>
                <input type="text" name="nama" required placeholder="Masukkan nama petugas seksi" class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none transition-all placeholder:text-gray-300 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Email Address</label>
                <input type="email" name="email" required placeholder="email@contoh.com" class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none transition-all placeholder:text-gray-300 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none transition-all placeholder:text-gray-300 text-sm font-semibold">
            </div>
            <div class="pt-4 flex gap-3">
                <button type="button" onclick="closeModal('modalTambah')" class="flex-1 px-6 py-3.5 border border-gray-300 text-gray-500 font-bold uppercase tracking-widest text-xs rounded-2xl hover:bg-gray-50 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-6 py-3.5 bg-[#4F6F52] text-white font-bold uppercase tracking-widest text-xs rounded-2xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[3rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-black text-[#1A3636] uppercase tracking-wider text-sm">Edit Petugas Seksi</h3>
            <button onclick="closeModal('modalEdit')" class="w-10 h-10 flex items-center justify-center rounded-2xl hover:bg-gray-100 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form id="formEdit" action="" method="POST" class="p-8 space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Nama Lengkap</label>
                <input type="text" name="nama" id="edit_nama" required class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Email Address</label>
                <input type="email" name="email" id="edit_email" required class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Password (Opsional)</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full px-5 py-3.5 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none transition-all placeholder:text-gray-300 text-sm font-semibold">
            </div>
            <div class="pt-4 flex gap-3">
                <button type="button" onclick="closeModal('modalEdit')" class="flex-1 px-6 py-3.5 border border-gray-300 text-gray-500 font-bold uppercase tracking-widest text-xs rounded-2xl hover:bg-gray-50 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-6 py-3.5 bg-[#4F6F52] text-white font-bold uppercase tracking-widest text-xs rounded-2xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Delete Confirmation -->
<div id="modalDelete" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-sm rounded-[3rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-8 text-center">
            <div class="w-16 h-16 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-red-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Hapus Petugas?</h3>
            <p class="text-xs text-gray-500 mb-6 font-medium leading-relaxed">Apakah Anda yakin ingin menghapus petugas seksi <span id="delete_name" class="font-bold text-gray-800"></span>? Tindakan ini tidak dapat dibatalkan.</p>
            
            <form id="formDelete" action="" method="POST" class="flex gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModal('modalDelete')" class="flex-1 px-6 py-3 border border-gray-300 text-gray-500 font-bold uppercase tracking-widest text-xs rounded-xl hover:bg-gray-50 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-6 py-3 bg-red-600 text-white font-bold uppercase tracking-widest text-xs rounded-xl hover:bg-red-700 transition-all shadow-lg shadow-red-600/20">Hapus</button>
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
        
        // Trigger animation
        setTimeout(() => {
            overlay.classList.add('opacity-100');
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    // Modal close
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

    function openEditModal(user) {
        const form = document.getElementById('formEdit');
        form.action = `/admin/seksi/${user.user_id}`;
        
        document.getElementById('edit_nama').value = user.nama;
        document.getElementById('edit_email').value = user.email;
        
        openModal('modalEdit');
    }

    function openDeleteModal(id, name) {
        const form = document.getElementById('formDelete');
        form.action = `/admin/seksi/${id}`;
        document.getElementById('delete_name').innerText = name;
        openModal('modalDelete');
    }

    window.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            ['modalTambah', 'modalEdit', 'modalDelete'].forEach(id => {
                if (!document.getElementById(id).classList.contains('hidden')) {
                    closeModal(id);
                }
            });
        }
    });
</script>
@endpush
