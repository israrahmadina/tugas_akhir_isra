@extends('layouts.app')

@section('title', 'Registrasi Kelompok Baru')

@section('content')

{{-- ===== SUCCESS POPUP ===== --}}
@if(session('success'))
<div id="successPopup" class="fixed inset-0 z-[999] flex items-center justify-center bg-black/50 backdrop-blur-sm">
    <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-sm w-full mx-4 text-center animate-in zoom-in duration-300">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <h3 class="text-xl font-extrabold text-[#1A3636] mb-2">Berhasil!</h3>
        <p class="text-gray-500 text-sm mb-6">{{ session('success') }}</p>
        <button onclick="document.getElementById('successPopup').remove()"
            class="w-full px-6 py-3 bg-[#1A3636] text-white font-bold rounded-2xl hover:bg-[#4F6F52] transition-all">
            OK, Tutup
        </button>
    </div>
</div>
@endif

<form id="mainForm" action="{{ route('kelompok.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h3 class="text-3xl font-extrabold text-[#1A3636]">Registrasi Kelompok Baru</h3>
            <p class="text-base text-gray-500 mt-1 font-medium">Daftarkan kelompok tani hutan atau kelompok perhutanan sosial baru secara langsung.</p>
        </div>
        <a href="{{ route('kelompok.index') }}" class="bg-gray-100 text-gray-600 hover:bg-gray-200 px-6 py-3 rounded-2xl text-sm font-bold transition-all border border-gray-200">Kembali</a>
    </div>

    {{-- Error Box --}}
    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-5 rounded-2xl shadow-sm">
        <div class="flex items-center gap-3 mb-2">
            <div class="bg-red-500 text-white p-1 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </div>
            <span class="text-base font-extrabold">Terjadi kesalahan pengisian data:</span>
        </div>
        <ul class="list-disc list-inside text-sm space-y-1 ml-8">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- ===== GLOBAL SELECTION CARD ===== --}}
    <div class="border border-gray-200 rounded-3xl bg-white shadow-sm overflow-hidden">
        <div class="bg-gray-50 border-b border-gray-200 px-6 py-4">
            <h5 class="font-extrabold text-base text-[#1A3636]">Jenis & Skema Kelompok</h5>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Jenis Kelompok --}}
                <div>
                    <label class="block text-sm font-extrabold text-gray-600 uppercase mb-2">Jenis Kelompok <span class="text-red-500">*</span></label>
                    <select id="jenisKelompokSelect" name="jenis_kelompok_binaan" required onchange="onJenisKelompokChange(this.value)"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none text-base text-gray-700 font-semibold shadow-sm transition-all cursor-pointer">
                        <option value="">Pilih Jenis Kelompok</option>
                        <option value="KPS (Kelompok Perhutanan Sosial)" {{ old('jenis_kelompok_binaan') === 'KPS (Kelompok Perhutanan Sosial)' ? 'selected' : '' }}>KPS (Kelompok Perhutanan Sosial)</option>
                        <option value="KTH (Kelompok Tani Hutan)" {{ old('jenis_kelompok_binaan') === 'KTH (Kelompok Tani Hutan)' ? 'selected' : '' }}>KTH (Kelompok Tani Hutan)</option>
                    </select>
                </div>

                {{-- KPS: Skema --}}
                <div id="kpsSkemaDiv" class="hidden">
                    <label class="block text-sm font-extrabold text-gray-600 uppercase mb-2">Skema <span class="text-red-500">*</span></label>
                    <select id="skemaSelect" name="skema"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none text-base text-gray-700 font-semibold shadow-sm transition-all cursor-pointer">
                        <option value="">-- Pilih Skema --</option>
                        <option value="HD/HN" {{ old('skema') === 'HD/HN' ? 'selected' : '' }}>HD/HN (Hutan Desa / Hutan Nagari)</option>
                        <option value="HKm" {{ old('skema') === 'HKm' ? 'selected' : '' }}>HKm (Hutan Kemasyarakatan)</option>
                        <option value="HTR" {{ old('skema') === 'HTR' ? 'selected' : '' }}>HTR (Hutan Tanaman Rakyat)</option>
                        <option value="HA" {{ old('skema') === 'HA' ? 'selected' : '' }}>HA (Hutan Adat)</option>
                        <option value="KK" {{ old('skema') === 'KK' ? 'selected' : '' }}>KK (Kemitraan Kehutanan)</option>
                    </select>
                </div>

                {{-- KPS: Lembaga --}}
                <div id="kpsLembagaDiv" class="hidden">
                    <label class="block text-sm font-extrabold text-gray-600 uppercase mb-2">Lembaga <span class="text-red-500">*</span></label>
                    <select id="lembagaSelect" name="kode_lembaga" onchange="onLembagaChange(this.value, this.options[this.selectedIndex].text)"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none text-base text-gray-700 font-semibold shadow-sm transition-all cursor-pointer">
                        <option value="">-- Pilih Lembaga --</option>
                        @foreach($lembagas as $lembaga)
                            <option value="{{ $lembaga->kode_lembaga }}" {{ old('kode_lembaga') === $lembaga->kode_lembaga ? 'selected' : '' }}>
                                {{ $lembaga->nama_lembaga }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- KTH: Penyuluh --}}
                <div id="kthPenyuluhDiv" class="hidden col-span-2">
                    <label class="block text-sm font-extrabold text-gray-600 uppercase mb-2">Penyuluh Pembina <span class="text-red-500">*</span></label>
                    <select id="penyuluhSelect" name="kode_penyuluh"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none text-base text-gray-700 font-semibold shadow-sm transition-all cursor-pointer">
                        <option value="">-- Pilih Penyuluh --</option>
                        @foreach($penyuluhs as $penyuluh)
                            <option value="{{ $penyuluh->kode_penyuluh }}" {{ old('kode_penyuluh') === $penyuluh->kode_penyuluh ? 'selected' : '' }}>
                                {{ $penyuluh->user->nama ?? 'Penyuluh' }} ({{ $penyuluh->kode_penyuluh }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== KELOMPOK CONTAINER ===== --}}
    <div id="kelompokContainer" class="space-y-6">
        {{-- Kelompok pertama dibuat via JS saat halaman load --}}
    </div>

    {{-- ===== TOMBOL TAMBAH KELOMPOK (muncul saat lembaga dipilih, KPS) ===== --}}
    <div id="addKelompokBtnWrapper" class="hidden">
        <button type="button" onclick="addKelompok()"
            class="w-full py-3.5 border-2 border-dashed border-[#4F6F52]/40 text-[#4F6F52] font-bold rounded-2xl hover:bg-[#4F6F52]/5 hover:border-[#4F6F52] transition-all flex items-center justify-center gap-2 text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            + Tambah Kelompok Baru untuk Lembaga yang Sama
        </button>
    </div>

    {{-- Footer --}}
    <div class="flex gap-4 pt-6 border-t border-gray-100 justify-end">
        <a href="{{ route('kelompok.index') }}" class="px-8 py-3.5 border border-red-500 text-red-500 font-extrabold rounded-2xl hover:bg-red-50 transition-all text-base text-center">Batal</a>
        <button type="submit" class="px-10 py-3.5 bg-[#1A3636] text-white font-extrabold rounded-2xl hover:bg-[#4F6F52] transition-all shadow-lg shadow-[#1A3636]/20 text-base">
            Daftarkan Kelompok
        </button>
    </div>
</form>

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
// =====================================================
// DATA PRODUK dari Blade (diteruskan ke JS)
// =====================================================
const PRODUK_OPTIONS_HTML = [
    @foreach($produks as $produk)
        @if($produk->tipe_produk === 'satuan_tunggal' || $produk->aturan_pelaporan === 'semua_sub_produk')
            `<option value="prod_{{ $produk->produk_id }}">{{ addslashes($produk->nama_produk) }}</option>`,
        @elseif($produk->aturan_pelaporan === 'per_sub_produk')
            @foreach($produk->subProduks as $sub)
                `<option value="sub_{{ $sub->sub_produk_id }}">{{ addslashes($produk->nama_produk) }} - {{ addslashes($sub->nama_sub_produk) }}</option>`,
            @endforeach
        @endif
    @endforeach
].join('');

// =====================================================
// STATE
// =====================================================
let kelompokCount = 0;
let currentJenis  = '';
let currentLembagaKode = '';
let currentLembagaNama = '';

// =====================================================
// EVENT HANDLERS
// =====================================================
function onJenisKelompokChange(jenis) {
    currentJenis = jenis;

    // Toggle tampilan field KPS vs KTH
    const isKPS = jenis === 'KPS (Kelompok Perhutanan Sosial)';
    const isKTH = jenis === 'KTH (Kelompok Tani Hutan)';

    document.getElementById('kpsSkemaDiv').classList.toggle('hidden', !isKPS);
    document.getElementById('kpsLembagaDiv').classList.toggle('hidden', !isKPS);
    document.getElementById('kthPenyuluhDiv').classList.toggle('hidden', !isKTH);

    // Reset required
    document.getElementById('skemaSelect').required = isKPS;
    document.getElementById('lembagaSelect').required = isKPS;
    document.getElementById('penyuluhSelect').required = isKTH;

    // Update label Nama Kelompok
    document.querySelectorAll('.label-nama-usaha').forEach(el => {
        el.textContent = 'Nama Kelompok';
    });

    // Toggle tombol Tambah Produk: hanya KTH yang boleh menambah lebih dari 1 produk per kelompok
    document.querySelectorAll('.btn-add-product').forEach(btn => {
        btn.classList.toggle('hidden', !isKTH);
    });

    // Setiap kelompok binaan KPS hanya dapat mengelola 1 produk
    if (isKPS) {
        for (let i = 0; i < kelompokCount; i++) {
            const list = document.getElementById(`productList_${i}`);
            if (list) {
                while (list.children.length > 1) {
                    list.removeChild(list.lastElementChild);
                }
            }
        }
    }

    if (isKPS) {
        // Pada KPS, tombol tambah kelompok muncul hanya jika Lembaga sudah dipilih
        if (currentLembagaKode) {
            document.getElementById('addKelompokBtnWrapper').classList.remove('hidden');
        } else {
            document.getElementById('addKelompokBtnWrapper').classList.add('hidden');
        }
    } else {
        // Pada KTH, hanya ada 1 kelompok (tanpa tombol tambah kelompok ekstra)
        document.getElementById('addKelompokBtnWrapper').classList.add('hidden');
    }

    // Pastikan form kelompok 1 tetap ada di halaman
    if (kelompokCount === 0) {
        addKelompok();
    }
}

function onLembagaChange(kode, nama) {
    currentLembagaKode = kode;
    currentLembagaNama = nama;

    // Tampilkan tombol tambah kelompok jika KPS dan sudah pilih lembaga
    if (currentJenis === 'KPS (Kelompok Perhutanan Sosial)' && kode) {
        document.getElementById('addKelompokBtnWrapper').classList.remove('hidden');
    } else {
        document.getElementById('addKelompokBtnWrapper').classList.add('hidden');
    }

    // Update semua label badge lembaga yang sudah ada
    document.querySelectorAll('.lembaga-badge').forEach(el => {
        el.textContent = nama;
    });
}

window.previewFotoProduk = function(input, kIdx, pIdx) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewSmall = document.getElementById(`prodPreview_${kIdx}_${pIdx}`);
            const previewLarge = document.getElementById(`prodPreviewLarge_${kIdx}_${pIdx}`);
            const icon = document.getElementById(`prodIcon_${kIdx}_${pIdx}`);
            const wrap = document.getElementById(`prodPreviewWrap_${kIdx}_${pIdx}`);

            if (previewSmall) {
                previewSmall.src = e.target.result;
                previewSmall.classList.remove('hidden');
            }
            if (previewLarge) {
                previewLarge.src = e.target.result;
            }
            if (icon) {
                icon.classList.add('hidden');
            }
            if (wrap) {
                wrap.classList.remove('hidden');
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
};

window.previewFotoKetua = function(input, idx) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewImg = document.getElementById(`foto_preview_${idx}`);
            if (previewImg) {
                previewImg.src = e.target.result;
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
};

// =====================================================
// ADD KELOMPOK
// =====================================================
function addKelompok() {
    const idx = kelompokCount++;
    const container = document.getElementById('kelompokContainer');

    const isKPS = currentJenis === 'KPS (Kelompok Perhutanan Sosial)';
    const lembagaLabel = currentLembagaNama ? `<span class="lembaga-badge text-[#4F6F52] font-bold">${currentLembagaNama}</span>` : '';

    const card = document.createElement('div');
    card.id = `kelompokCard_${idx}`;
    card.className = 'border border-gray-200 rounded-3xl bg-white shadow-sm overflow-hidden animate-in slide-in-from-bottom duration-300';

    card.innerHTML = `
        <div class="bg-gray-50 border-b border-gray-200 px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <h5 class="font-extrabold text-base text-[#1A3636]">Kelompok ${idx + 1}</h5>
                ${isKPS && currentLembagaNama ? `<span class="bg-[#4F6F52]/10 text-[#4F6F52] text-xs font-bold px-3 py-1 rounded-full lembaga-badge">${currentLembagaNama}</span>` : ''}
            </div>
            ${idx > 0 ? `<button type="button" onclick="removeKelompok(${idx})" class="text-red-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all" title="Hapus kelompok ini">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
            </button>` : ''}
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Col 1: Akun Ketua -->
                <div class="space-y-4">
                    <div class="flex items-center gap-4 pb-4 border-b border-gray-100">
                        <div class="relative group shrink-0" onclick="document.getElementById('foto_input_${idx}').click()">
                            <div class="w-20 h-20 rounded-full overflow-hidden border-2 border-[#4F6F52] shadow-md bg-gray-50 flex items-center justify-center cursor-pointer">
                                <img id="foto_preview_${idx}" src="https://ui-avatars.com/api/?name=Kelompok&background=4F6F52&color=fff" class="w-full h-full object-cover">
                            </div>
                            <div class="absolute inset-0 rounded-full flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            </div>
                        </div>
                        <div>
                            <button type="button" onclick="document.getElementById('foto_input_${idx}').click()" class="block text-sm font-bold text-gray-600 hover:text-[#4F6F52] uppercase text-left transition-colors">
                                Foto Ketua
                            </button>
                            <span class="text-[10px] text-gray-400 font-semibold block mt-0.5">Klik untuk pilih foto</span>
                        </div>
                        <input type="file" id="foto_input_${idx}" name="kelompok[${idx}][foto_profile]"
                            accept="image/jpg,image/jpeg,image/png,image/webp" class="hidden"
                            onchange="previewFotoKetua(this, ${idx})">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-500 uppercase mb-1">Nama Ketua <span class="text-red-500">*</span></label>
                        <input type="text" name="kelompok[${idx}][nama]" required autocomplete="off"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-base font-semibold">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-500 uppercase mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="kelompok[${idx}][email]" required autocomplete="new-password"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-base font-semibold">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-500 uppercase mb-1">Password <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="password" id="pwd_${idx}" name="kelompok[${idx}][password]" required autocomplete="new-password" minlength="6"
                                class="w-full pl-4 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-base font-semibold">
                            <button type="button" onclick="togglePwd('pwd_${idx}')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-500 uppercase mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="password" id="pwd_conf_${idx}" name="kelompok[${idx}][password_confirmation]" required autocomplete="new-password" minlength="6"
                                class="w-full pl-4 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-base font-semibold"
                                oninput="checkPasswordMatch(${idx})">
                            <button type="button" onclick="togglePwd('pwd_conf_${idx}')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                        <p id="pwdMatchMsg_${idx}" class="text-xs text-red-500 mt-1 font-bold hidden">Password tidak cocok.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-500 uppercase mb-1">Contact Person / No HP <span class="text-red-500">*</span></label>
                        <input type="text" name="kelompok[${idx}][contact_person]" required placeholder="Contoh: 081234567890"
                            maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-base font-semibold">
                    </div>
                </div>

                <!-- Col 2: Info Kelompok -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-500 uppercase mb-1"><span class="label-nama-usaha">Nama Kelompok</span> <span class="text-red-500">*</span></label>
                        <input type="text" name="kelompok[${idx}][nama_usaha]" required
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-base font-semibold">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-500 uppercase mb-1">Nomor SK <span class="text-red-500">*</span></label>
                        <input type="text" name="kelompok[${idx}][legalitas_perizinan]" required
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-base font-semibold">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-500 uppercase mb-1">Tahun Berdiri <span class="text-red-500">*</span></label>
                        <input type="date" name="kelompok[${idx}][tahun_berdiri]" required
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-base font-semibold text-gray-700">
                    </div>

                    <!-- Produk -->
                    <div class="space-y-3 border-t border-gray-100 pt-4 mt-4">
                        <div class="flex justify-between items-center mb-1">
                            <label class="block text-sm font-bold text-gray-500 uppercase tracking-wider">Produk Kelolaan <span class="text-red-500">*</span></label>
                            <button type="button" id="btnAddProduct_${idx}" onclick="addProduct(${idx})"
                                class="btn-add-product text-xs bg-[#4F6F52]/10 hover:bg-[#4F6F52]/20 text-[#4F6F52] font-black px-3 py-1.5 rounded-lg transition-all ${currentJenis === 'KTH (Kelompok Tani Hutan)' ? '' : 'hidden'}">+ Tambah</button>
                        </div>
                        <div id="productList_${idx}" class="space-y-3 max-h-48 overflow-y-auto pr-1">
                            ${buildProductRow(idx, 0)}
                        </div>
                    </div>
                </div>

                <!-- Col 3: Alamat -->
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Provinsi <span class="text-red-500">*</span></label>
                            <select id="prov_${idx}" name="kelompok[${idx}][provinsi]" required onchange="loadKabupaten(${idx}, this.value, this.options[this.selectedIndex].text)"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 outline-none text-sm font-semibold cursor-pointer">
                                <option value="">Pilih</option>
                            </select>
                            <input type="hidden" name="kelompok[${idx}][provinsi_nama]" id="prov_n_${idx}">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kabupaten <span class="text-red-500">*</span></label>
                            <select id="kab_${idx}" name="kelompok[${idx}][kabupaten]" required onchange="loadKecamatan(${idx}, this.value, this.options[this.selectedIndex].text)"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 outline-none text-sm font-semibold cursor-pointer">
                                <option value="">Pilih</option>
                            </select>
                            <input type="hidden" name="kelompok[${idx}][kabupaten_nama]" id="kab_n_${idx}">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kecamatan <span class="text-red-500">*</span></label>
                            <select id="kec_${idx}" name="kelompok[${idx}][kecamatan]" required onchange="loadDesa(${idx}, this.value, this.options[this.selectedIndex].text)"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 outline-none text-sm font-semibold cursor-pointer">
                                <option value="">Pilih</option>
                            </select>
                            <input type="hidden" name="kelompok[${idx}][kecamatan_nama]" id="kec_n_${idx}">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Desa <span class="text-red-500">*</span></label>
                            <select id="des_${idx}" name="kelompok[${idx}][desa]" required onchange="document.getElementById('des_n_${idx}').value = this.options[this.selectedIndex].text"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 outline-none text-sm font-semibold cursor-pointer">
                                <option value="">Pilih</option>
                            </select>
                            <input type="hidden" name="kelompok[${idx}][desa_nama]" id="des_n_${idx}">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-500 uppercase mb-1">Detail Alamat <span class="text-red-500">*</span></label>
                        <textarea name="kelompok[${idx}][alamat_detail]" required rows="3"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 outline-none text-base font-semibold resize-none"
                            placeholder="Nama jalan, nomor rumah, RT/RW..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-500 uppercase mb-1">Deskripsi Kelompok</label>
                        <textarea name="kelompok[${idx}][deskripsi]" rows="3"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 outline-none text-base font-semibold resize-none"
                            placeholder="Masukkan deskripsi kelompok..."></textarea>
                    </div>
                </div>
            </div>
        </div>
    `;

    container.appendChild(card);

    // Load provinsi untuk kelompok baru ini
    loadProvinsi(idx);
}

function removeKelompok(idx) {
    const card = document.getElementById(`kelompokCard_${idx}`);
    if (card) card.remove();
}

// =====================================================
// PRODUK
// =====================================================
function buildProductRow(kIdx, pIdx) {
    return `
    <div id="prod_${kIdx}_${pIdx}" class="bg-white p-3 rounded-2xl border border-gray-200 shadow-sm transition-all">
        <div class="flex items-center gap-2">
            <div class="flex-1">
                <select name="kelompok[${kIdx}][products][${pIdx}][sub_produk_id]" required
                    class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 outline-none text-sm font-semibold cursor-pointer">
                    <option value="">Pilih Produk</option>
                    ${PRODUK_OPTIONS_HTML}
                </select>
            </div>
            <div>
                <label id="prodLabel_${kIdx}_${pIdx}" title="Pilih Foto Produk" class="cursor-pointer bg-gray-50 hover:bg-[#4F6F52]/10 border border-gray-200 hover:border-[#4F6F52] w-10 h-10 rounded-xl flex items-center justify-center text-gray-500 shadow-sm transition-all overflow-hidden relative">
                    <svg id="prodIcon_${kIdx}_${pIdx}" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <img id="prodPreview_${kIdx}_${pIdx}" class="hidden w-full h-full object-cover rounded-xl">
                    <input type="file" name="kelompok[${kIdx}][products][${pIdx}][foto_produk]"
                        class="hidden" accept="image/jpg,image/jpeg,image/png,image/webp"
                        onchange="previewFotoProduk(this, '${kIdx}', '${pIdx}')">
                </label>
            </div>
            <button type="button" onclick="removeProduct('prod_${kIdx}_${pIdx}')"
                class="text-red-400 hover:text-red-600 p-2.5 bg-red-50 hover:bg-red-100 rounded-xl shadow-sm transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div id="prodPreviewWrap_${kIdx}_${pIdx}" class="hidden mt-2 flex items-center gap-2 pt-2 border-t border-gray-100">
            <img id="prodPreviewLarge_${kIdx}_${pIdx}" class="w-12 h-12 object-cover rounded-xl shadow-sm border border-gray-200">
            <div>
                <span class="text-xs text-emerald-700 font-extrabold block">✓ Foto Berhasil Ditambahkan</span>
                <span class="text-[10px] text-gray-400 font-semibold block">Klik tombol gambar untuk mengganti</span>
            </div>
        </div>
    </div>`;
}

let productCounters = {};

function addProduct(kIdx) {
    if (!productCounters[kIdx]) productCounters[kIdx] = 1;
    const pIdx = productCounters[kIdx]++;
    const list = document.getElementById(`productList_${kIdx}`);
    const wrapper = document.createElement('div');
    wrapper.innerHTML = buildProductRow(kIdx, pIdx);
    list.appendChild(wrapper.firstElementChild);
}

function removeProduct(rowId) {
    const el = document.getElementById(rowId);
    if (el) {
        const list = el.parentElement;
        if (list.children.length > 1) el.remove();
    }
}

// =====================================================
// WILAYAH
// =====================================================
function loadProvinsi(idx) {
    fetch('/wilayah/provinsi')
        .then(r => r.json())
        .then(data => {
            const sel = document.getElementById(`prov_${idx}`);
            data.forEach(p => {
                const o = document.createElement('option');
                o.value = p.code; o.textContent = p.name;
                sel.appendChild(o);
            });
        });
}

function loadKabupaten(idx, provCode, provName) {
    document.getElementById(`prov_n_${idx}`).value = provName;
    const kabSel = document.getElementById(`kab_${idx}`);
    kabSel.innerHTML = '<option value="">Pilih</option>';
    document.getElementById(`kec_${idx}`).innerHTML = '<option value="">Pilih</option>';
    document.getElementById(`des_${idx}`).innerHTML = '<option value="">Pilih</option>';
    if (!provCode) return;
    fetch(`/wilayah/kabupaten/${provCode}`)
        .then(r => r.json())
        .then(data => data.forEach(k => {
            const o = document.createElement('option');
            o.value = k.code; o.textContent = k.name;
            kabSel.appendChild(o);
        }));
}

function loadKecamatan(idx, kabCode, kabName) {
    document.getElementById(`kab_n_${idx}`).value = kabName;
    const kecSel = document.getElementById(`kec_${idx}`);
    kecSel.innerHTML = '<option value="">Pilih</option>';
    document.getElementById(`des_${idx}`).innerHTML = '<option value="">Pilih</option>';
    if (!kabCode) return;
    fetch(`/wilayah/kecamatan/${kabCode}`)
        .then(r => r.json())
        .then(data => data.forEach(k => {
            const o = document.createElement('option');
            o.value = k.code; o.textContent = k.name;
            kecSel.appendChild(o);
        }));
}

function loadDesa(idx, kecCode, kecName) {
    document.getElementById(`kec_n_${idx}`).value = kecName;
    const desSel = document.getElementById(`des_${idx}`);
    desSel.innerHTML = '<option value="">Pilih</option>';
    if (!kecCode) return;
    fetch(`/wilayah/desa/${kecCode}`)
        .then(r => r.json())
        .then(data => data.forEach(d => {
            const o = document.createElement('option');
            o.value = d.code; o.textContent = d.name;
            desSel.appendChild(o);
        }));
}

// =====================================================
// UTILS
// =====================================================
function togglePwd(id) {
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
}

function checkPasswordMatch(idx) {
    const pwd  = document.getElementById(`pwd_${idx}`).value;
    const conf = document.getElementById(`pwd_conf_${idx}`).value;
    const msg  = document.getElementById(`pwdMatchMsg_${idx}`);
    if (conf && pwd !== conf) {
        msg.classList.remove('hidden');
    } else {
        msg.classList.add('hidden');
    }
}

// =====================================================
// INIT: Restore state saat ada validasi error (old input) & Auto Focus Invalid
// =====================================================
document.addEventListener('DOMContentLoaded', () => {
    const oldJenis = '{{ old("jenis_kelompok_binaan") }}';
    const oldKelompok = @json(old('kelompok', []));

    // Selalu tampilkan form kelompok 1 langsung di satu halaman
    if (kelompokCount === 0) {
        addKelompok();
    }

    if (oldJenis) {
        const sel = document.getElementById('jenisKelompokSelect');
        sel.value = oldJenis;
        onJenisKelompokChange(oldJenis);

        const oldLembaga = '{{ old("kode_lembaga") }}';
        if (oldLembaga) {
            const lSel = document.getElementById('lembagaSelect');
            if (lSel) {
                lSel.value = oldLembaga;
                const lName = lSel.options[lSel.selectedIndex]?.text ?? '';
                onLembagaChange(oldLembaga, lName);
            }
        }

        const oldPenyuluh = '{{ old("kode_penyuluh") }}';
        if (oldPenyuluh) {
            const pSel = document.getElementById('penyuluhSelect');
            if (pSel) pSel.value = oldPenyuluh;
        }

        // Restore dynamic kelompok cards & fields if old inputs exist
        if (Array.isArray(oldKelompok) && oldKelompok.length > 0) {
            kelompokCount = 0;
            document.getElementById('kelompokContainer').innerHTML = '';

            oldKelompok.forEach((kData, kIdx) => {
                addKelompok(); // Creates kelompokCard_kIdx

                // Fill inputs for this kelompok
                const card = document.getElementById(`kelompokCard_${kIdx}`);
                if (!card) return;

                if (kData.nama) {
                    const el = card.querySelector(`[name="kelompok[${kIdx}][nama]"]`);
                    if (el) el.value = kData.nama;
                }
                if (kData.email) {
                    const el = card.querySelector(`[name="kelompok[${kIdx}][email]"]`);
                    if (el) el.value = kData.email;
                }
                if (kData.contact_person) {
                    const el = card.querySelector(`[name="kelompok[${kIdx}][contact_person]"]`);
                    if (el) el.value = kData.contact_person;
                }
                if (kData.nama_usaha) {
                    const el = card.querySelector(`[name="kelompok[${kIdx}][nama_usaha]"]`);
                    if (el) el.value = kData.nama_usaha;
                }
                if (kData.legalitas_perizinan) {
                    const el = card.querySelector(`[name="kelompok[${kIdx}][legalitas_perizinan]"]`);
                    if (el) el.value = kData.legalitas_perizinan;
                }
                if (kData.tahun_berdiri) {
                    const el = card.querySelector(`[name="kelompok[${kIdx}][tahun_berdiri]"]`);
                    if (el) el.value = kData.tahun_berdiri;
                }
                if (kData.alamat_detail) {
                    const el = card.querySelector(`[name="kelompok[${kIdx}][alamat_detail]"]`);
                    if (el) el.value = kData.alamat_detail;
                }
                if (kData.deskripsi) {
                    const el = card.querySelector(`[name="kelompok[${kIdx}][deskripsi]"]`);
                    if (el) el.value = kData.deskripsi;
                }

                // Restore products if present
                if (kData.products && Array.isArray(kData.products) && kData.products.length > 0) {
                    const prodList = document.getElementById(`productList_${kIdx}`);
                    if (prodList) {
                        prodList.innerHTML = '';
                        kData.products.forEach((pData, pIdx) => {
                            const wrapper = document.createElement('div');
                            wrapper.innerHTML = buildProductRow(kIdx, pIdx);
                            const row = wrapper.firstElementChild;
                            const pSel = row.querySelector(`[name="kelompok[${kIdx}][products][${pIdx}][sub_produk_id]"]`);
                            if (pSel && pData.sub_produk_id) pSel.value = pData.sub_produk_id;
                            prodList.appendChild(row);
                        });
                        productCounters[kIdx] = kData.products.length;
                    }
                }

                // Restore Wilayah Dropdowns (Prov, Kab, Kec, Des)
                if (kData.provinsi) {
                    setTimeout(() => {
                        const provSel = document.getElementById(`prov_${kIdx}`);
                        if (provSel) {
                            provSel.value = kData.provinsi;
                            loadKabupaten(kIdx, kData.provinsi, kData.provinsi_nama || '');
                            if (kData.kabupaten) {
                                setTimeout(() => {
                                    const kabSel = document.getElementById(`kab_${kIdx}`);
                                    if (kabSel) {
                                        kabSel.value = kData.kabupaten;
                                        loadKecamatan(kIdx, kData.kabupaten, kData.kabupaten_nama || '');
                                        if (kData.kecamatan) {
                                            setTimeout(() => {
                                                const kecSel = document.getElementById(`kec_${kIdx}`);
                                                if (kecSel) {
                                                    kecSel.value = kData.kecamatan;
                                                    loadDesa(kIdx, kData.kecamatan, kData.kecamatan_nama || '');
                                                    if (kData.desa) {
                                                        setTimeout(() => {
                                                            const desSel = document.getElementById(`des_${kIdx}`);
                                                            if (desSel) desSel.value = kData.desa;
                                                        }, 300);
                                                    }
                                                }
                                            }, 300);
                                        }
                                    }
                                }, 300);
                            }
                        }
                    }, 300);
                }
            });
        }
    }

    // Auto focus & scroll to first invalid input field if validation error present
    setTimeout(() => {
        const errorBox = document.querySelector('.bg-red-50');
        const invalidInput = document.querySelector('input:invalid, select:invalid, textarea:invalid, .border-red-500');
        if (invalidInput) {
            invalidInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            invalidInput.focus({ preventScroll: true });
        } else if (errorBox) {
            errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }, 400);

    // Auto close success popup after 5s
    const popup = document.getElementById('successPopup');
    if (popup) {
        setTimeout(() => popup.remove(), 5000);
    }
});
</script>
@endpush
@endsection
