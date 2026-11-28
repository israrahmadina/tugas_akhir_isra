@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
@php
    $role = auth()->user()->role->role_name;
    $kelompok = auth()->user()->kelompokBinaan ?? null;
    $penyuluh = auth()->user()->penyuluh ?? null;
@endphp

<div class="max-w-7xl mx-auto space-y-8 px-4">

    {{-- HEADER --}}
    <div class="flex items-center gap-4">
        <div>
            <h1 class="text-4xl font-black text-[#1A3636]">Edit Profil</h1>
           <p class="text-base text-gray-500 mt-2">Perbarui informasi akun dan foto profil Anda.</p>
        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div id="alert-success" class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-xl shadow-sm flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="bg-green-500 text-white p-1 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <span class="text-sm font-bold">{{ session('success') }}</span>
            </div>
            <button onclick="document.getElementById('alert-success').remove()" class="text-green-500 hover:text-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl shadow-sm">
            <div class="flex items-center gap-3 mb-2">
                <div class="bg-red-500 text-white p-1 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </div>
                <span class="text-sm font-bold">Terjadi kesalahan:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-1 ml-7">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="profileForm" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" onsubmit="enableInputsBeforeSubmit()">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- KOLOM KIRI: FOTO PROFIL & FOTO PRODUK --}}
            <div class="lg:col-span-1 space-y-5">
                {{-- CARD 1: FOTO PROFIL --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col items-center text-center space-y-4">
                    <h3 class="text-sm font-black text-[#4F6F52] uppercase tracking-[0.2em] self-start">Foto Profil</h3>

                    {{-- Preview Foto --}}
                    <div class="relative group">
                        <div id="foto-preview-container" class="w-52 h-52 rounded-full overflow-hidden border-4 border-[#4F6F52]/20 shadow-lg">
                            @if($user->foto_profile)
                                <img id="foto-preview" src="{{ asset('storage/' . $user->foto_profile) }}"
                                     alt="Foto Profil"
                                     class="w-full h-full object-cover">
                            @else
                                <div id="foto-initial" class="w-full h-full bg-gradient-to-br from-[#4F6F52] to-[#1A3636] flex items-center justify-center text-white font-black text-4xl">
                                    {{ strtoupper(substr($user->nama, 0, 1)) }}
                                </div>
                                <img id="foto-preview" src="" alt="Foto Profil" class="w-full h-full object-cover hidden">
                            @endif
                        </div>

                        {{-- Overlay kamera --}}
                        <label id="kamera-overlay" for="foto_profil_input" class="absolute inset-0 rounded-full flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                            </svg>
                        </label>
                    </div>

                    <input type="file" id="foto_profil_input" name="foto_profile" accept="image/jpg,image/jpeg,image/png,image/webp" class="hidden">
                    <input type="hidden" name="hapus_foto" id="hapus_foto_input" value="0">

                    <p id="foto-help-text" class="text-[11px] text-gray-400">Klik foto untuk ganti gambar.<br>Format: JPG, PNG, WEBP · Maks: 2MB</p>

                    {{-- Nama & Role Badge --}}
                    <div class="pt-2 border-t border-gray-50 w-full">
                        <p class="font-bold text-gray-800 text-xl">{{ $user->nama }}</p>
                        <span class="mt-1 inline-block px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-wider
                            @if($role === 'Penyuluh') bg-blue-50 text-blue-600 border border-blue-100
                            @elseif($role === 'Kelompok Binaan' || $role === 'Kelompok Usaha') bg-[#4F6F52]/10 text-[#4F6F52] border border-[#4F6F52]/20
                            @else bg-gray-100 text-gray-500 border border-gray-200 @endif">
                            {{ $role === 'Kelompok Usaha' ? 'Kelompok Binaan' : $role }}
                        </span>
                    </div>

                    @if($user->foto_profile)
                        <button type="button" id="btn-hapus-foto"
                            class="text-xs text-red-500 hover:text-red-700 font-semibold flex items-center gap-1.5 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                            Hapus Foto
                        </button>
                    @else
                        <button type="button" id="btn-hapus-foto" class="hidden text-xs text-red-500 hover:text-red-700 font-semibold flex items-center gap-1.5 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                            Hapus Foto
                        </button>
                    @endif
                </div>

                {{-- CARD 2: FOTO PRODUK KELOMPOK --}}
                @if(($role === 'Kelompok Binaan' || $role === 'Kelompok Usaha') && $kelompok)
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 flex flex-col items-center text-center space-y-4">
                    <h3 class="text-sm font-black text-[#4F6F52] uppercase tracking-[0.2em] self-start">Foto Produk</h3>

                    {{-- Preview Foto Produk --}}
                    <div class="relative group">
                        <div id="foto-produk-preview-container" class="w-52 h-52 rounded-3xl overflow-hidden border-4 border-[#4F6F52]/20 shadow-lg bg-gray-50 flex items-center justify-center">
                            @if($kelompok->foto_produk)
                                <img id="foto-produk-preview" src="{{ asset('storage/' . $kelompok->foto_produk) }}"
                                     alt="Foto Produk"
                                     class="w-full h-full object-cover">
                            @else
                                <div id="foto-produk-placeholder" class="text-gray-300 flex flex-col items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375 0 11-.75 0 .375 0 01.75 0z" />
                                    </svg>
                                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-2">Tidak Ada Foto</span>
                                </div>
                                <img id="foto-produk-preview" src="" alt="Foto Produk" class="w-full h-full object-cover hidden">
                            @endif
                        </div>

                        {{-- Overlay Kamera Foto Produk --}}
                        <label id="kamera-produk-overlay" for="foto_produk_input" class="absolute inset-0 rounded-3xl flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer hidden">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                            </svg>
                        </label>
                    </div>

                    <input type="file" id="foto_produk_input" name="foto_produk" accept="image/jpg,image/jpeg,image/png,image/webp" class="hidden">
                    <input type="hidden" name="hapus_foto_produk" id="hapus_foto_produk_input" value="0">

                    <p id="foto-produk-help-text" class="text-[11px] text-gray-400 hidden">Klik foto untuk ganti gambar.<br>Format: JPG, PNG, WEBP · Maks: 2MB</p>

                    @if($kelompok->foto_produk)
                        <button type="button" id="btn-hapus-foto-produk"
                            class="hidden text-xs text-red-500 hover:text-red-700 font-semibold flex items-center gap-1.5 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                            Hapus Foto Produk
                        </button>
                    @else
                        <button type="button" id="btn-hapus-foto-produk" class="hidden text-xs text-red-500 hover:text-red-700 font-semibold flex items-center gap-1.5 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                            Hapus Foto Produk
                        </button>
                    @endif
                </div>
                @endif

                {{-- CARD 3: KEAMANAN AKUN (UBAH PASSWORD) --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 space-y-4">
                    <div class="space-y-2">
                        <h3 class="text-sm font-black text-[#4F6F52] uppercase tracking-[0.2em]">Keamanan Akun</h3>
                        <p class="text-xs text-gray-400 leading-relaxed">Gunakan password yang kuat dan unik demi keamanan akun Anda.</p>
                    </div>

                    <button type="button" id="btn-ubah-password" onclick="enablePasswordEdit()"
                        class="w-full py-3 text-xs font-bold text-white bg-[#4F6F52] hover:bg-[#1A3636] rounded-xl transition shadow-sm flex items-center justify-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        Ubah Password
                    </button>

                    {{-- Form inputs for changing password --}}
                    <div id="password-inputs-section" class="hidden space-y-4 pt-4 border-t border-gray-50">
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1.5">Password Lama</label>
                                <div class="relative">
                                    <input type="password" name="old_password" id="old_password_input" autocomplete="current-password" placeholder="Masukkan password lama" disabled
                                        class="w-full pl-4 pr-10 py-3 bg-white border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-sm transition">
                                    <button type="button" onclick="togglePasswordVisibility('old_password_input', 'old_password_eye_icon')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-[#4F6F52] focus:outline-none">
                                        <svg id="old_password_eye_icon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            <path class="eye-closed hidden" stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1.5">Password Baru</label>
                                <div class="relative">
                                    <input type="password" name="password" id="password_input" autocomplete="new-password" placeholder="Masukkan password baru" disabled
                                        class="w-full pl-4 pr-10 py-3 bg-white border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-sm transition">
                                    <button type="button" onclick="togglePasswordVisibility('password_input', 'password_eye_icon')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-[#4F6F52] focus:outline-none">
                                        <svg id="password_eye_icon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            <path class="eye-closed hidden" stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1.5">Konfirmasi Password Baru</label>
                                <div class="relative">
                                    <input type="password" name="password_confirmation" id="password_confirmation_input" autocomplete="new-password" placeholder="Ulangi password baru" disabled
                                        class="w-full pl-4 pr-10 py-3 bg-white border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-sm transition">
                                    <button type="button" onclick="togglePasswordVisibility('password_confirmation_input', 'password_confirmation_eye_icon')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-[#4F6F52] focus:outline-none">
                                        <svg id="password_confirmation_eye_icon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            <path class="eye-closed hidden" stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2 pt-2">
                            <button type="button" onclick="disablePasswordEdit()"
                                class="flex-1 py-2.5 text-xs font-bold text-gray-500 bg-gray-100 hover:bg-gray-200 rounded-xl transition text-center">
                                Batal
                            </button>
                            <button type="submit"
                                class="flex-1 py-2.5 text-xs font-bold text-white bg-[#4F6F52] hover:bg-[#1A3636] rounded-xl transition shadow-sm text-center">
                                Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: FORM --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- INFORMASI AKUN --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 space-y-4">
                    <h3 class="text-sm font-black text-[#4F6F52] uppercase tracking-[0.2em]">Informasi Akun</h3>

                    <div>
                        <label class="block text-sm font-bold text-gray-400 uppercase mb-1.5">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required disabled
                            class="profile-input w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-sm transition">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-400 uppercase mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required disabled
                            class="profile-input w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-sm transition">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-400 uppercase mb-1.5">Nomor HP / Contact Person</label>
                        <input type="text" name="contact_person" value="{{ old('contact_person', $user->contact_person) }}" disabled
                            placeholder="Contoh: 081234567890" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            class="profile-input w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-sm transition">
                    </div>
                </div>



                {{-- INFO TAMBAHAN: KELOMPOK BINAAN --}}
                @if(($role === 'Kelompok Binaan' || $role === 'Kelompok Usaha') && $kelompok)
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-black text-[#4F6F52] uppercase tracking-[0.2em]">Informasi Kelompok</h3>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-400 uppercase mb-1.5">Nama Kelompok <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_usaha" value="{{ old('nama_usaha', $kelompok->nama_usaha) }}" required disabled
                                class="profile-input w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-sm transition">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-400 uppercase mb-1.5">Penyuluh Pendamping</label>
                            <div class="w-full px-4 py-2.5 bg-gray-50/60 border border-gray-100 rounded-xl text-sm text-gray-600 font-medium">
                                {{ $kelompok->penyuluh->user->nama ?? '-' }}
                            </div>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-gray-400 uppercase mb-1.5">Jenis Kelompok</label>
                            <div class="w-full px-4 py-2.5 bg-gray-50/60 border border-gray-100 rounded-xl text-sm text-gray-600 font-medium">
                                {{ $kelompok->jenis_kelompok_binaan ?? '-' }} @if($kelompok->skema) ({{ $kelompok->skema }}) @endif
                            </div>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-gray-400 uppercase mb-1.5">Deskripsi Kelompok / Usaha</label>
                            <textarea name="deskripsi" disabled placeholder="Deskripsikan produk, usaha, atau kelompok Anda..." rows="3"
                                class="profile-input w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-sm transition resize-none">{{ old('deskripsi', $kelompok->deskripsi) }}</textarea>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-gray-400 uppercase mb-1.5">Legalitas Perizinan</label>
                            <input type="text" name="legalitas_perizinan" value="{{ old('legalitas_perizinan', $kelompok->legalitas_perizinan) }}" disabled placeholder="Contoh: NIB, PIRT, Halal"
                                class="profile-input w-full px-4 py-2.5 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4F6F52] outline-none text-sm transition">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-gray-400 uppercase mb-1.5">Alamat Lengkap</label>
                            <div class="w-full px-4 py-2.5 bg-gray-50/60 border border-gray-100 rounded-xl text-sm text-gray-600 font-medium leading-relaxed">
                                {{ $kelompok->formatted_alamat }}
                            </div>
                        </div>
                        

                    </div>
                    <p class="text-sm text-gray-400 italic">Beberapa informasi di atas dikunci secara resmi dan hanya dapat diubah oleh Admin / Penyuluh Pendamping.</p>
                </div>
                @endif

                {{-- INFO TAMBAHAN: PENYULUH --}}
                @if($role === 'Penyuluh' && $penyuluh)
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-black text-blue-600 uppercase tracking-[0.2em]">Informasi Penyuluh</h3>
                        <span class="text-[9px] font-bold text-gray-400 bg-gray-50 px-2 py-1 rounded-lg border border-gray-100 uppercase tracking-wider">Hanya Baca</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-400 uppercase mb-1.5">NIP</label>
                            <div class="w-full px-4 py-2.5 bg-gray-50/60 border border-gray-100 rounded-xl text-sm text-gray-600 font-medium font-mono">
                                {{ $penyuluh->nip_penyuluh ?? '-' }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-400 uppercase mb-1.5">Token Penyuluh</label>
                            <div class="w-full px-4 py-2.5 bg-gray-50/60 border border-gray-100 rounded-xl text-sm text-gray-600 font-mono tracking-widest">
                                {{ $penyuluh->kode_penyuluh ?? '-' }}
                            </div>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-gray-400 uppercase mb-1.5">Jumlah Kelompok Binaan</label>
                            <div class="w-full px-4 py-2.5 bg-gray-50/60 border border-gray-100 rounded-xl text-sm text-gray-600 font-medium">
                                {{ $penyuluh->kelompokBinaans->count() ?? 0 }} Kelompok
                            </div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-400 italic">Untuk mengubah data penyuluh, hubungi Admin.</p>
                </div>
                @endif

                {{-- TOMBOL EDIT / SIMPAN --}}
                <div id="edit-button-container" class="flex justify-end">
                    <button type="button" onclick="enableEditMode()"
                        class="px-8 py-3 bg-[#4F6F52] hover:bg-[#1A3636] text-white font-bold rounded-2xl transition-all shadow-lg shadow-[#4F6F52]/20 text-sm flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        Edit Profil
                    </button>
                </div>

                <div id="action-buttons" class="hidden flex justify-end gap-3">
                    <button type="button" onclick="disableEditMode()"
                        class="px-6 py-3 border border-gray-200 text-gray-500 font-bold rounded-2xl hover:bg-gray-50 transition-all text-sm">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-8 py-3 bg-[#4F6F52] text-white font-bold rounded-2xl hover:bg-[#1A3636] transition-all shadow-lg shadow-[#4F6F52]/20 text-sm flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        Simpan Perubahan
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    const fotoInput = document.getElementById('foto_profil_input');
    const fotoPreview = document.getElementById('foto-preview');
    const fotoInitial = document.getElementById('foto-initial');
    const hapusFotoInput = document.getElementById('hapus_foto_input');
    const btnHapusFoto = document.getElementById('btn-hapus-foto');

    const fotoProdukInput = document.getElementById('foto_produk_input');
    const fotoProdukPreview = document.getElementById('foto-produk-preview');
    const fotoProdukPlaceholder = document.getElementById('foto-produk-placeholder');
    const hapusFotoProdukInput = document.getElementById('hapus_foto_produk_input');
    const btnHapusFotoProduk = document.getElementById('btn-hapus-foto-produk');
    const kameraProdukOverlay = document.getElementById('kamera-produk-overlay');
    const fotoProdukHelpText = document.getElementById('foto-produk-help-text');

    // Preview saat file dipilih
    fotoInput?.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            fotoPreview.src = e.target.result;
            fotoPreview.classList.remove('hidden');
            if (fotoInitial) fotoInitial.classList.add('hidden');
            btnHapusFoto.classList.remove('hidden');
            hapusFotoInput.value = '0'; // Batalkan hapus jika ada foto baru
        };
        reader.readAsDataURL(file);
    });

    // Hapus foto
    btnHapusFoto?.addEventListener('click', function () {
        if (!confirm('Yakin ingin menghapus foto profil?')) return;

        fotoPreview.src = '';
        fotoPreview.classList.add('hidden');
        if (fotoInitial) fotoInitial.classList.remove('hidden');
        fotoInput.value = '';
        hapusFotoInput.value = '1';
        btnHapusFoto.classList.add('hidden');
    });

    // Preview saat file produk dipilih
    fotoProdukInput?.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            fotoProdukPreview.src = e.target.result;
            fotoProdukPreview.classList.remove('hidden');
            if (fotoProdukPlaceholder) fotoProdukPlaceholder.classList.add('hidden');
            btnHapusFotoProduk.classList.remove('hidden');
            hapusFotoProdukInput.value = '0';
        };
        reader.readAsDataURL(file);
    });

    // Hapus foto produk
    btnHapusFotoProduk?.addEventListener('click', function () {
        if (!confirm('Yakin ingin menghapus foto produk?')) return;

        fotoProdukPreview.src = '';
        fotoProdukPreview.classList.add('hidden');
        if (fotoProdukPlaceholder) fotoProdukPlaceholder.classList.remove('hidden');
        fotoProdukInput.value = '';
        hapusFotoProdukInput.value = '1';
        btnHapusFotoProduk.classList.add('hidden');
    });

    // ── Edit Mode Logic ──────────────────────────────────────────
    const profileInputs = document.querySelectorAll('.profile-input');
    const actionButtons = document.getElementById('action-buttons');
    const editBtnContainer = document.getElementById('edit-button-container');
    
    const kameraOverlay = document.getElementById('kamera-overlay');
    const fotoHelpText = document.getElementById('foto-help-text');

    // Ubah Password elements
    const passwordInputsSection = document.getElementById('password-inputs-section');
    const btnUbahPassword = document.getElementById('btn-ubah-password');
    const oldPasswordInput = document.getElementById('old_password_input');
    const passwordInput = document.getElementById('password_input');
    const passwordConfirmationInput = document.getElementById('password_confirmation_input');

    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const iconSvg = document.getElementById(iconId);
        if (!input || !iconSvg) return;

        const openPaths = iconSvg.querySelectorAll('.eye-open');
        const closedPaths = iconSvg.querySelectorAll('.eye-closed');

        if (input.type === 'password') {
            input.type = 'text';
            openPaths.forEach(p => p.classList.add('hidden'));
            closedPaths.forEach(p => p.classList.remove('hidden'));
        } else {
            input.type = 'password';
            openPaths.forEach(p => p.classList.remove('hidden'));
            closedPaths.forEach(p => p.classList.add('hidden'));
        }
    }

    function resetPasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const iconSvg = document.getElementById(iconId);
        if (!input || !iconSvg) return;

        input.type = 'password';
        const openPaths = iconSvg.querySelectorAll('.eye-open');
        const closedPaths = iconSvg.querySelectorAll('.eye-closed');
        openPaths.forEach(p => p.classList.remove('hidden'));
        closedPaths.forEach(p => p.classList.add('hidden'));
    }

    function enablePasswordEdit() {
        // Disable profile edit mode if it's active
        disableEditMode();

        // Show password inputs section and enable inputs
        if (passwordInputsSection) passwordInputsSection.classList.remove('hidden');
        if (btnUbahPassword) btnUbahPassword.classList.add('hidden');
        if (oldPasswordInput) {
            oldPasswordInput.disabled = false;
            oldPasswordInput.focus();
        }
        if (passwordInput) {
            passwordInput.disabled = false;
        }
        if (passwordConfirmationInput) passwordConfirmationInput.disabled = false;
    }

    function disablePasswordEdit() {
        // Hide password inputs section and disable/clear inputs
        if (passwordInputsSection) passwordInputsSection.classList.add('hidden');
        if (btnUbahPassword) btnUbahPassword.classList.remove('hidden');
        
        resetPasswordVisibility('old_password_input', 'old_password_eye_icon');
        resetPasswordVisibility('password_input', 'password_eye_icon');
        resetPasswordVisibility('password_confirmation_input', 'password_confirmation_eye_icon');

        if (oldPasswordInput) {
            oldPasswordInput.disabled = true;
            oldPasswordInput.value = '';
        }
        if (passwordInput) {
            passwordInput.disabled = true;
            passwordInput.value = '';
        }
        if (passwordConfirmationInput) {
            passwordConfirmationInput.disabled = true;
            passwordConfirmationInput.value = '';
        }
    }

    // Keep track of initial photo state to revert on cancel
    const initialPhotoSrc = fotoPreview ? fotoPreview.src : '';
    const initialPhotoHidden = fotoPreview ? fotoPreview.classList.contains('hidden') : true;
    const initialInitialHidden = fotoInitial ? fotoInitial.classList.contains('hidden') : false;

    const initialProdukPhotoSrc = fotoProdukPreview ? fotoProdukPreview.src : '';
    const initialProdukPhotoHidden = fotoProdukPreview ? fotoProdukPreview.classList.contains('hidden') : true;
    const initialProdukPlaceholderHidden = fotoProdukPlaceholder ? fotoProdukPlaceholder.classList.contains('hidden') : false;

    function enableEditMode() {
        disablePasswordEdit(); // Disable password edit mode when profile edit starts
        
        profileInputs.forEach(input => {
            input.disabled = false;
            // Focus style helper
            input.classList.remove('bg-gray-50');
            input.classList.add('bg-white');
        });
        
        actionButtons.classList.remove('hidden');
        editBtnContainer.classList.add('hidden');
        if (kameraOverlay) kameraOverlay.classList.remove('hidden');
        if (fotoHelpText) fotoHelpText.classList.remove('hidden');
        
        // Show delete button only if there is a preview currently
        if (fotoPreview && !fotoPreview.classList.contains('hidden') && btnHapusFoto) {
            btnHapusFoto.classList.remove('hidden');
        }

        if (kameraProdukOverlay) kameraProdukOverlay.classList.remove('hidden');
        if (fotoProdukHelpText) fotoProdukHelpText.classList.remove('hidden');
        if (fotoProdukPreview && !fotoProdukPreview.classList.contains('hidden') && btnHapusFotoProduk) {
            btnHapusFotoProduk.classList.remove('hidden');
        }
    }

    function disableEditMode() {
        document.getElementById('profileForm').reset();
        
        // Revert photo state
        if (fotoPreview) {
            fotoPreview.src = initialPhotoSrc;
            if (initialPhotoHidden) {
                fotoPreview.classList.add('hidden');
            } else {
                fotoPreview.classList.remove('hidden');
            }
        }
        if (fotoInitial) {
            if (initialInitialHidden) {
                fotoInitial.classList.add('hidden');
            } else {
                fotoInitial.classList.remove('hidden');
            }
        }
        if (hapusFotoInput) hapusFotoInput.value = '0';
        if (fotoInput) fotoInput.value = '';

        // Revert foto produk state
        if (fotoProdukPreview) {
            fotoProdukPreview.src = initialProdukPhotoSrc;
            if (initialProdukPhotoHidden) {
                fotoProdukPreview.classList.add('hidden');
            } else {
                fotoProdukPreview.classList.remove('hidden');
            }
        }
        if (fotoProdukPlaceholder) {
            if (initialProdukPlaceholderHidden) {
                fotoProdukPlaceholder.classList.add('hidden');
            } else {
                fotoProdukPlaceholder.classList.remove('hidden');
            }
        }
        if (hapusFotoProdukInput) hapusFotoProdukInput.value = '0';
        if (fotoProdukInput) fotoProdukInput.value = '';

        profileInputs.forEach(input => {
            input.disabled = true;
            input.classList.add('bg-gray-50');
            input.classList.remove('bg-white');
        });

        actionButtons.classList.add('hidden');
        editBtnContainer.classList.remove('hidden');
        if (kameraOverlay) kameraOverlay.classList.add('hidden');
        if (fotoHelpText) fotoHelpText.classList.add('hidden');
        if (btnHapusFoto) btnHapusFoto.classList.add('hidden');

        if (kameraProdukOverlay) kameraProdukOverlay.classList.add('hidden');
        if (fotoProdukHelpText) fotoProdukHelpText.classList.add('hidden');
        if (btnHapusFotoProduk) btnHapusFotoProduk.classList.add('hidden');
    }

    function enableInputsBeforeSubmit() {
        profileInputs.forEach(input => input.disabled = false);
        if (oldPasswordInput) oldPasswordInput.disabled = false;
        if (passwordInput) passwordInput.disabled = false;
        if (passwordConfirmationInput) passwordConfirmationInput.disabled = false;
    }

    // Auto-enable if there are validation errors
    document.addEventListener('DOMContentLoaded', function() {
        @if($errors->has('password') || $errors->has('password_confirmation') || $errors->has('old_password'))
            enablePasswordEdit();
        @elseif($errors->any())
            enableEditMode();
        @else
            // Set initial disabled state on load
            profileInputs.forEach(input => {
                input.disabled = true;
                input.classList.add('bg-gray-50');
            });
            if (kameraOverlay) kameraOverlay.classList.add('hidden');
            if (fotoHelpText) fotoHelpText.classList.add('hidden');
            if (btnHapusFoto) btnHapusFoto.classList.add('hidden');

            if (kameraProdukOverlay) kameraProdukOverlay.classList.add('hidden');
            if (fotoProdukHelpText) fotoProdukHelpText.classList.add('hidden');
            if (btnHapusFotoProduk) btnHapusFotoProduk.classList.add('hidden');

            disablePasswordEdit();
        @endif
    });
</script>
@endpush

@endsection
