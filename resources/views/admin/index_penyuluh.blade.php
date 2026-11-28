@extends('layouts.app')

@section('title', 'Manajemen Penyuluh')

@section('content')

<!-- Header Section -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h3 class="text-2xl font-bold text-[#1A3636]">Data Penyuluh</h3>
        <p class="text-sm text-gray-500 mt-1">Kelola akun penyuluh dan profil NIP mereka.</p>
    </div>

    <button onclick="openModal('modalTambah')"
       class="bg-[#4F6F52] text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-[#1A3636] transition-all duration-300 shadow-lg shadow-[#4F6F52]/20 flex items-center gap-2 group">
        <div class="bg-white/20 p-1 rounded-lg group-hover:bg-white/30 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
        </div>
        Tambah Penyuluh
    </button>
</div>




<!-- Search Card -->
<div class="bg-white rounded-3xl p-6 mb-8 border border-gray-100 shadow-sm transition-all duration-500 hover:shadow-md">
    <div class="relative max-w-md">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </span>
        <input type="text" id="tableSearch" oninput="filterTable()" placeholder="Cari nama penyuluh, NIP, kode, jabatan, email..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-xs text-gray-700 font-semibold shadow-sm transition-all duration-300">
    </div>
    
    <!-- Info & Reset Row -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mt-4 pt-4 border-t border-gray-50 text-[11px] text-gray-500 font-semibold px-1">
        <div class="flex items-center gap-2">
            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span id="filteredCountInfo">Menampilkan semua data ({{ count($users) }} penyuluh)</span>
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
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>No</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">Foto</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Nama</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>NIP</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Kode</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Jabatan</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Email</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>No. HP</span>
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
                <tr class="hover:bg-gray-50/80 transition-all duration-300 group table-row-data"
                    data-search-text="{{ strtolower($user->nama ?? '') }} {{ strtolower($user->penyuluh->nip_penyuluh ?? '') }} {{ strtolower($user->penyuluh->kode_penyuluh ?? '') }} {{ strtolower($user->penyuluh->jabatan ?? '') }} {{ strtolower($user->email ?? '') }} {{ strtolower($user->contact_person ?? '') }}">
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-400 font-medium text-row-index" data-original-index="{{ $index }}">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="relative w-10 h-10 rounded-full overflow-hidden border border-gray-100 shadow-sm transition-transform duration-300 hover:scale-105 hover:shadow-md">
                            <img 
                                src="{{ $user->foto_profile 
                                    ? asset('storage/' . $user->foto_profile) 
                                    : 'https://ui-avatars.com/api/?name=' . urlencode($user->nama) . '&background=4F6F52&color=fff' }}"
                                class="w-full h-full object-cover"
                                alt="Foto {{ $user->nama }}"
                            >
                        </div>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <button type="button" onclick="openDetailModal({{ json_encode($user) }}, {{ json_encode($user->penyuluh) }})" class="text-left font-bold text-gray-700 hover:text-[#4F6F52] transition-colors focus:outline-none">
                            {{ $user->nama }}
                        </button>
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-600 font-medium">{{ $user->penyuluh->nip_penyuluh ?? '-' }}</td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-600 font-medium">
                        {{ $user->penyuluh->kode_penyuluh ?? '-' }}
                    </td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-500 text-xs">{{ $user->penyuluh->jabatan ? 'Penyuluh Kehutanan ' . $user->penyuluh->jabatan : '-' }}</td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-500">{{ $user->email }}</td>
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-500">{{ $user->contact_person ?? '-' }}</td>
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex justify-center gap-2">
                            <button onclick="openDetailModal({{ json_encode($user) }}, {{ json_encode($user->penyuluh) }})"
                               class="w-9 h-9 flex items-center justify-center text-gray-500 bg-gray-50 hover:bg-gray-500 hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Lihat Detail">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                            <button onclick="openEditModal({{ json_encode($user) }}, {{ json_encode($user->penyuluh) }})"
                               class="w-9 h-9 flex items-center justify-center text-amber-600 bg-amber-50 hover:bg-amber-500 hover:text-white rounded-xl transition-all duration-300 shadow-sm border border-amber-200/60" title="Edit Data">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                            </button>
                            <button onclick="openDeleteModal('{{ $user->user_id }}', '{{ $user->nama }}')"
                               class="w-9 h-9 flex items-center justify-center text-red-600 bg-red-50 hover:bg-red-600 hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Hapus Data">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="empty-row-fallback">
                    <td colspan="9" class="text-center py-20 text-gray-400 border border-gray-200/60">Belum ada data penyuluh</td>
                </tr>
                @endforelse
                <tr id="noMatchesRow" class="hidden">
                    <td colspan="9" class="text-center py-20 text-gray-400 border border-gray-200/60 italic">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Tidak ada data penyuluh yang cocok dengan pencarian Anda.</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Container -->
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden transition-opacity duration-300 bg-black/30 backdrop-blur-[2.5px]" style="-webkit-backdrop-filter: blur(2.5px); backdrop-filter: blur(2.5px);"></div>

<!-- Modal Tambah -->
<div id="modalTambah" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4 bg-black/30 backdrop-blur-[2.5px]" style="-webkit-backdrop-filter: blur(2.5px); backdrop-filter: blur(2.5px);">
    <div class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-[#1A3636]">Tambah Penyuluh Baru</h3>
            <button onclick="closeModal('modalTambah')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('penyuluh.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4" autocomplete="off">
            @csrf
            
            <!-- Dummy inputs to prevent browser password manager autofill -->
            <input type="text" class="hidden" name="prevent_autofill_email" tabindex="-1" autocomplete="off" />
            <input type="password" class="hidden" name="prevent_autofill_password" tabindex="-1" autocomplete="off" />

            <div class="flex flex-col md:flex-row gap-6">
                <!-- Left Side: Foto Profil -->
                <div class="flex flex-col items-center justify-center md:border-r md:border-gray-100 md:pr-6 pb-4 md:pb-0">
                    <div class="relative group">
                        <div class="w-28 h-28 rounded-full overflow-hidden border-4 border-[#4F6F52]/20 shadow-md">
                            <img id="tambah-foto-preview" src="https://ui-avatars.com/api/?name=Penyuluh&background=4F6F52&color=fff" alt="Foto Profil" class="w-full h-full object-cover">
                        </div>
                        <label for="tambah_foto_profil_input" class="absolute inset-0 rounded-full flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                            </svg>
                        </label>
                    </div>
                    <input type="file" id="tambah_foto_profil_input" name="foto_profile" accept="image/jpg,image/jpeg,image/png,image/webp" class="hidden">
                    <span class="text-[9px] text-gray-400 mt-3 text-center max-w-[150px]">Klik foto untuk upload (JPG, PNG, WEBP, maks 2MB)</span>
                </div>

                <!-- Right Side: Inputs Grid -->
                <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" required placeholder="Nama lengkap penyuluh" autocomplete="name" class="w-full px-4 py-2 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">NIP (Nomor Induk Pegawai)</label>
                        <input type="text" name="nip_penyuluh" required placeholder="Masukkan NIP" minlength="18" maxlength="18" oninput="this.value = this.value.replace(/[^0-9]/g, '')" autocomplete="off" class="w-full px-4 py-2 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                        <span class="text-[9px] text-gray-400 mt-0.5 block">* Hanya angka (18 digit)</span>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Kode Penyuluh</label>
                        <input type="text" name="kode_penyuluh" required placeholder="Contoh: P0001" maxlength="5" autocomplete="off" class="w-full px-4 py-2 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm font-mono uppercase">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Jabatan</label>
                        <select name="jabatan" required class="w-full px-4 py-2 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                            <option value="" disabled selected>-- Pilih Jabatan --</option>
                            <option value="Pemula">Penyuluh Kehutanan Pemula</option>
                            <option value="Terampil">Penyuluh Kehutanan Terampil</option>
                            <option value="Mahir">Penyuluh Kehutanan Mahir</option>
                            <option value="Penyelia">Penyuluh Kehutanan Penyelia</option>
                            <option value="Ahli Pertama">Penyuluh Kehutanan Ahli Pertama</option>
                            <option value="Ahli Muda">Penyuluh Kehutanan Ahli Muda</option>
                            <option value="Ahli Madya">Penyuluh Kehutanan Ahli Madya</option>
                            <option value="Ahli Utama">Penyuluh Kehutanan Ahli Utama</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nomor HP / Contact Person</label>
                        <input type="tel" name="contact_person" placeholder="Contoh: 081234567890" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '')" autocomplete="tel" class="w-full px-4 py-2 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                        <span class="text-[9px] text-gray-400 mt-0.5 block">* Hanya angka (maks 15 digit)</span>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Email Address</label>
                        <input type="email" name="email" required autocomplete="email" placeholder="email@contoh.com" class="w-full px-4 py-2 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Masukkan password" class="w-full px-4 py-2 pr-12 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                            <button type="button" onclick="togglePassword('password','iconPassword')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                                <svg id="iconPassword" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        <span class="text-[9px] text-gray-400 mt-1 block">* Minimal 8 karakter.</span>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Konfirmasi Password</label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Konfirmasi password" class="w-full px-4 py-2 pr-12 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                            <button type="button" onclick="togglePassword('password_confirmation','iconConfirm')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                                <svg id="iconConfirm" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                <button type="button" onclick="closeModal('modalTambah')" class="px-5 py-2.5 border-2 border-red-500 text-red-500 hover:bg-red-50 font-bold rounded-xl transition-all text-xs">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#4F6F52] text-white font-bold rounded-xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20 text-xs">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Detail -->
<div id="modalDetail" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4 bg-black/30 backdrop-blur-[2.5px]" style="-webkit-backdrop-filter: blur(2.5px); backdrop-filter: blur(2.5px);">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-[#1A3636]">Detail Profil Penyuluh</h3>
            <button onclick="closeModal('modalDetail')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <div class="p-8 space-y-5 text-sm text-gray-600 flex flex-col items-center">
            {{-- Foto Profil Preview --}}
            <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-[#4F6F52]/20 shadow-md">
                <img id="detail_foto" src="" alt="Foto Profil" class="w-full h-full object-cover">
            </div>
            
            <div class="w-full space-y-4">
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Nama</p>
                    <p id="detail_nama" class="font-bold text-gray-800 mt-0.5"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Email</p>
                    <p id="detail_email" class="font-medium text-gray-700 mt-0.5"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">NIP</p>
                    <p id="detail_nip" class="font-medium text-gray-700 mt-0.5"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Kode Penyuluh</p>
                    <p id="detail_kode_penyuluh" class="font-medium text-gray-700 mt-0.5"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">Jabatan</p>
                    <p id="detail_jabatan" class="font-medium text-gray-700 mt-0.5"></p>
                </div>
                <div>
                    <p class="text-[10px] uppercase font-bold tracking-[0.2em] text-gray-400">No. HP / Contact Person</p>
                    <p id="detail_contact_person" class="font-medium text-gray-700 mt-0.5"></p>
                </div>
            </div>
            <div class="flex gap-3 pt-4 w-full justify-end">
                <button type="button" onclick="closeModal('modalDetail')" class="flex-1 px-6 py-3 border-2 border-red-500 text-red-500 font-bold rounded-2xl hover:bg-red-50 transition-all text-xs">Tutup</button>
                <button type="button" onclick="closeModal('modalDetail'); openEditModal(window.detailUser, window.detailPenyuluh);" class="flex-1 px-6 py-3 bg-[#4F6F52] text-white font-bold rounded-2xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20 text-xs">Edit Profil</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4 bg-black/30 backdrop-blur-[2.5px]" style="-webkit-backdrop-filter: blur(2.5px); backdrop-filter: blur(2.5px);">
    <div class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-bold text-[#1A3636]">Edit Data Penyuluh</h3>
            <button onclick="closeModal('modalEdit')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form id="formEdit" action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-4" autocomplete="off">
            @csrf
            @method('PUT')

            <!-- Dummy inputs to prevent browser password manager autofill -->
            <input type="text" class="hidden" name="prevent_autofill_email" tabindex="-1" autocomplete="off" />
            <input type="password" class="hidden" name="prevent_autofill_password" tabindex="-1" autocomplete="off" />

            <div class="flex flex-col md:flex-row gap-6">
                <!-- Left Side: Foto Profil Edit -->
                <div class="flex flex-col items-center justify-center md:border-r md:border-gray-100 md:pr-6 pb-4 md:pb-0">
                    <div class="relative group">
                        <div class="w-28 h-28 rounded-full overflow-hidden border-4 border-[#4F6F52]/20 shadow-md">
                            <img id="edit-foto-preview" src="https://ui-avatars.com/api/?name=Penyuluh&background=4F6F52&color=fff" alt="Foto Profil" class="w-full h-full object-cover">
                        </div>
                        <label for="edit_foto_profil_input" class="absolute inset-0 rounded-full flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                            </svg>
                        </label>
                    </div>
                    <input type="file" id="edit_foto_profil_input" name="foto_profile" accept="image/jpg,image/jpeg,image/png,image/webp" class="hidden">
                    <input type="hidden" name="hapus_foto" id="edit_hapus_foto_input" value="0">
                    <div class="flex flex-col items-center gap-1 mt-2">
                        <span class="text-[9px] text-gray-400 text-center">Klik foto untuk ganti</span>
                        <button type="button" id="btn-hapus-foto-edit" class="text-[9px] text-red-500 hover:text-red-700 font-semibold hidden">Hapus Foto</button>
                    </div>
                </div>

                <!-- Right Side: Inputs Grid -->
                <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" id="edit_nama" required class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Email Address</label>
                        <input type="email" name="email" id="edit_email" required autocomplete="off" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">NIP</label>
                        <input type="text" name="nip_penyuluh" id="edit_nip" required minlength="18" maxlength="18" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                        <span class="text-[9px] text-gray-400 mt-0.5 block">* Hanya angka (18 digit)</span>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Kode Penyuluh</label>
                        <input type="text" name="kode_penyuluh" id="edit_kode_penyuluh" required maxlength="5" placeholder="Contoh: P0001" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm font-mono uppercase">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Jabatan</label>
                        <select name="jabatan" id="edit_jabatan" required class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                            <option value="" disabled>-- Pilih Jabatan --</option>
                            <option value="Pemula">Penyuluh Kehutanan Pemula</option>
                            <option value="Terampil">Penyuluh Kehutanan Terampil</option>
                            <option value="Mahir">Penyuluh Kehutanan Mahir</option>
                            <option value="Penyelia">Penyuluh Kehutanan Penyelia</option>
                            <option value="Ahli Pertama">Penyuluh Kehutanan Ahli Pertama</option>
                            <option value="Ahli Muda">Penyuluh Kehutanan Ahli Muda</option>
                            <option value="Ahli Madya">Penyuluh Kehutanan Ahli Madya</option>
                            <option value="Ahli Utama">Penyuluh Kehutanan Ahli Utama</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nomor HP / Contact Person</label>
                        <input type="text" name="contact_person" id="edit_contact_person" placeholder="Contoh: 081234567890" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                        <span class="text-[9px] text-gray-400 mt-0.5 block">* Hanya angka (maks 15 digit)</span>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Password Baru (Opsional)</label>
                        <input type="password" name="password" id="edit_password" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 outline-none transition-all text-sm">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                <button type="button" onclick="closeModal('modalEdit')" class="px-5 py-2.5 border-2 border-red-500 text-red-500 hover:bg-red-50 font-bold rounded-xl transition-all text-xs">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#4F6F52] text-white font-bold rounded-xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20 text-xs">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Delete -->
<div id="modalDelete" class="fixed inset-0 z-[70] hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-sm rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-8 text-center">
            <div class="w-20 h-20 bg-red-50 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Hapus Penyuluh?</h3>
            <p class="text-gray-500 text-sm mb-8 px-4">Anda akan menghapus data <span id="delete_name" class="font-bold text-gray-800"></span> secara permanen.</p>
            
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
    // Preview upload foto pada modal Tambah
    const tambahFotoInput = document.getElementById('tambah_foto_profil_input');
    const tambahFotoPreview = document.getElementById('tambah-foto-preview');
    tambahFotoInput?.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                tambahFotoPreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Preview upload foto pada modal Edit
    const editFotoInput = document.getElementById('edit_foto_profil_input');
    const editFotoPreview = document.getElementById('edit-foto-preview');
    const editHapusFotoInput = document.getElementById('edit_hapus_foto_input');
    const btnHapusFotoEdit = document.getElementById('btn-hapus-foto-edit');

    editFotoInput?.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                editFotoPreview.src = e.target.result;
                editHapusFotoInput.value = '0';
                btnHapusFotoEdit.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    btnHapusFotoEdit?.addEventListener('click', function () {
        if (confirm('Yakin ingin menghapus foto profil penyuluh ini?')) {
            const nama = document.getElementById('edit_nama').value;
            editFotoPreview.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(nama)}&background=2563eb&color=fff`;
            editFotoInput.value = '';
            editHapusFotoInput.value = '1';
            btnHapusFotoEdit.classList.add('hidden');
        }
    });

    function openModal(id) {
    const overlay = document.getElementById('modalOverlay');
    const modal = document.getElementById(id);
    const content = modal.querySelector('.modal-content');

    // Reset form ketika membuka modal tambah
    if (id === 'modalTambah') {
        const form = modal.querySelector('form');
        form.reset();

        setTimeout(() => {
            const emailInput = form.querySelector('input[name="email"]');
            const passInput = form.querySelector('input[name="password"]');
            const passConfirm = form.querySelector('input[name="password_confirmation"]');
            if (emailInput) emailInput.value = '';
            if (passInput) passInput.value = '';
            if (passConfirm) passConfirm.value = '';
        }, 50);

        // Reset preview foto
        document.getElementById('tambah-foto-preview').src =
            'https://ui-avatars.com/api/?name=Penyuluh&background=4F6F52&color=fff';
    }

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

    function openDetailModal(user, penyuluh) {
        window.detailUser = user;
        window.detailPenyuluh = penyuluh;

        document.getElementById('detail_nama').innerText = user.nama;
        document.getElementById('detail_email').innerText = user.email;
        document.getElementById('detail_nip').innerText = penyuluh?.nip_penyuluh ?? '-';
        document.getElementById('detail_kode_penyuluh').innerText = penyuluh?.kode_penyuluh ?? '-';
        document.getElementById('detail_jabatan').innerText = penyuluh?.jabatan ? 'Penyuluh Kehutanan ' + penyuluh.jabatan : '-';
        document.getElementById('detail_contact_person').innerText = user?.contact_person ?? '-';

        const detailFoto = document.getElementById('detail_foto');
        if (user.foto_profile) {
            detailFoto.src = `/storage/${user.foto_profile}`;
        } else {
            detailFoto.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(user.nama)}&background=4F6F52&color=fff`;
        }

        openModal('modalDetail');
    }

    function openEditModal(user, penyuluh) {
        const form = document.getElementById('formEdit');
        form.action = `/admin/penyuluh/${user.user_id}`;
        
        document.getElementById('edit_nama').value = user.nama;
        document.getElementById('edit_email').value = user.email;
        document.getElementById('edit_contact_person').value = user.contact_person || '';
        document.getElementById('edit_jabatan').value = penyuluh?.jabatan || '';
        
        // Reset file input dan hapus_foto state
        editFotoInput.value = '';
        editHapusFotoInput.value = '0';
        
        // Atur preview foto
        if (user.foto_profile) {
            editFotoPreview.src = `/storage/${user.foto_profile}`;
            btnHapusFotoEdit.classList.remove('hidden');
        } else {
            editFotoPreview.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(user.nama)}&background=4F6F52&color=fff`;
            btnHapusFotoEdit.classList.add('hidden');
        }
        
        if (penyuluh) {
            document.getElementById('edit_nip').value = penyuluh.nip_penyuluh;
            document.getElementById('edit_kode_penyuluh').value = penyuluh.kode_penyuluh || '';
        }

        const editPass = document.getElementById('edit_password');
        if (editPass) {
            editPass.value = '';
        }
        
        openModal('modalEdit');
    }

    function openDeleteModal(id, name) {
        const form = document.getElementById('formDelete');
        form.action = `/admin/penyuluh/${id}`;
        document.getElementById('delete_name').innerText = name;
        openModal('modalDelete');
    }

    window.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            ['modalTambah', 'modalEdit', 'modalDelete', 'modalDetail'].forEach(id => {
                const modal = document.getElementById(id);
                if (modal && !modal.classList.contains('hidden')) {
                    closeModal(id);
                }
            });
        }
    });

    document.getElementById('modalOverlay').addEventListener('click', function () {
        ['modalTambah', 'modalEdit', 'modalDelete', 'modalDetail'].forEach(id => {
            const modal = document.getElementById(id);
            if (modal && !modal.classList.contains('hidden')) {
                closeModal(id);
            }
        });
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
                info.innerText = `Menampilkan ${visibleCount} dari ${rows.length} penyuluh`;
            } else {
                info.innerText = `Menampilkan semua data (${rows.length} penyuluh)`;
            }
        }
    }

    function resetSearch() {
        document.getElementById('tableSearch').value = '';
        filterTable();
    }

    function togglePassword(inputId, iconId) {

    const input = document.getElementById(inputId);

    if (input.type === "password") {
        input.type = "text";
    } else {
        input.type = "password";
    }
}
</script>
@endpush
