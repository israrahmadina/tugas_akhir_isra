<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Kelompok Usaha</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center py-6 px-4 bg-[#f0f4f0]">

<form method="POST"
      action="{{ route('register.post') }}"
      enctype="multipart/form-data"
      class="bg-white w-full max-w-6xl rounded-2xl shadow-lg overflow-hidden">
    @csrf

    <!-- HEADER -->
    <div class="px-8 py-5 flex items-center justify-between bg-[#1C3A2A]">
        <div>
            <h2 class="text-base font-semibold text-white">Registrasi Kelompok Usaha</h2>
            <p class="text-xs text-white/50 mt-0.5">Lengkapi semua informasi di bawah ini</p>
        </div>
        <a href="{{ route('login') }}" class="text-xs text-white/50 hover:text-white/80 transition-colors">
            Sudah punya akun? <span class="text-white/80 font-medium underline underline-offset-2">Masuk</span>
        </a>
    </div>

    <div class="px-8 py-6 space-y-6 overflow-y-auto max-h-[calc(100vh-140px)]">

        <!-- ERROR -->
        @if ($errors->any())
            <div class="p-3 bg-red-50 border border-red-100 text-red-600 rounded-xl text-xs">
                <ul class="space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="p-3 bg-green-50 border border-green-100 text-green-700 rounded-xl text-xs">
                {{ session('success') }}
            </div>
        @endif

        <!-- ROW 1: Akun + Foto + Info Usaha -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <!-- LEFT COLUMN: Forms (Col span 2) -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- CARD 1: AKSES AKUN KETUA -->
                <div class="bg-white border border-gray-150 rounded-xl p-5 shadow-sm space-y-4">
                    <div class="flex items-center gap-2 pb-3 border-b border-gray-100">
                        <div class="w-1 h-4 rounded-full bg-[#3B6D11]"></div>
                        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-widest">Akses Akun Ketua</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Nama Ketua</label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required placeholder="Nama Ketua Lengkap"
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] focus:ring-1 focus:ring-[#3B6D11]/20 transition-all bg-gray-50">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="email@contoh.com"
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] focus:ring-1 focus:ring-[#3B6D11]/20 transition-all bg-gray-50">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Password</label>
                            <div class="relative">
                                <input type="password" name="password" id="password" required placeholder="Minimal 6 karakter"
                                    class="w-full pl-3 pr-10 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] focus:ring-1 focus:ring-[#3B6D11]/20 transition-all bg-gray-50">
                                <button type="button" onclick="toggleRegisterPassword('password', 'eye-icon-pass')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-[#3B6D11] transition-colors">
                                    <svg id="eye-icon-pass" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Konfirmasi Password</label>
                            <div class="relative">
                                <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Ulangi password"
                                    class="w-full pl-3 pr-10 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] focus:ring-1 focus:ring-[#3B6D11]/20 transition-all bg-gray-50">
                                <button type="button" onclick="toggleRegisterPassword('password_confirmation', 'eye-icon-conf')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-[#3B6D11] transition-colors">
                                    <svg id="eye-icon-conf" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 2: INFORMASI KELOMPOK USAHA -->
                <div class="bg-white border border-gray-150 rounded-xl p-5 shadow-sm space-y-4">
                    <div class="flex items-center gap-2 pb-3 border-b border-gray-100">
                        <div class="w-1 h-4 rounded-full bg-[#3B6D11]"></div>
                        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-widest">Informasi Kelompok Usaha</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Nama Kelompok Usaha</label>
                            <input type="text" name="nama_usaha" id="nama_usaha" value="{{ old('nama_usaha') }}" required placeholder="Nama Kelompok Usaha"
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] focus:ring-1 focus:ring-[#3B6D11]/20 transition-all bg-gray-50">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Nomor SK (Legalitas)</label>
                            <input type="text" name="legalitas" id="legalitas" value="{{ old('legalitas') }}" placeholder="Contoh: SK.123/MENLHK/... (opsional)"
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] focus:ring-1 focus:ring-[#3B6D11]/20 transition-all bg-gray-50">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Tahun Berdiri</label>
                            <input type="date" name="tahun_berdiri" id="tahun_berdiri" value="{{ old('tahun_berdiri') }}" required
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] focus:ring-1 focus:ring-[#3B6D11]/20 transition-all bg-gray-50 text-gray-700">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Jenis Kelompok Binaan</label>
                            <select id="jenis_kelompok_binaan" name="jenis_kelompok_binaan" required
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] bg-gray-50 text-gray-700">
                                <option value="">-- Pilih Jenis --</option>
                                <option value="KTH (Kelompok Tani Hutan)">KTH (Kelompok Tani Hutan)</option>
                                <option value="KPS (Kelompok Perhutanan Sosial)">KPS (Kelompok Perhutanan Sosial)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Pilih Produk Usaha</label>
                            <select id="sub_produk_id" name="sub_produk_id" required
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] bg-gray-50 text-gray-700">
                                <option value="">-- Pilih Produk --</option>
                                @foreach($subProduks as $subProd)
                                    <option value="{{ $subProd->sub_produk_id }}">
                                        @if($subProd->nama_sub_produk)
                                            {{ $subProd->produk->nama_produk ?? '' }} - {{ $subProd->nama_sub_produk }} ({{ $subProd->satuan }})
                                        @else
                                            {{ $subProd->produk->nama_produk ?? '' }} ({{ $subProd->satuan }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div id="skema_wrapper" class="hidden">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Skema</label>
                            <select id="skema" name="skema"
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] bg-gray-50 text-gray-700">
                                <option value="">-- Pilih Skema --</option>
                                <option value="HN (Hutan Nagari)">HN (Hutan Nagari)</option>
                                <option value="HKm (Hutan Kemasyarakatan)">HKm (Hutan Kemasyarakatan)</option>
                                <option value="HTR (Hutan Tanaman Rakyat)">HTR (Hutan Tanaman Rakyat)</option>
                                <option value="HA (Hutan Adat)">HA (Hutan Adat)</option>
                                <option value="KK (Kemitraan Kehutanan)">KK (Kemitraan Kehutanan)</option>
                            </select>
                        </div>
                        <div id="token_wrapper" class="hidden">
                            <label id="token_label" class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Token</label>
                            <input type="text" id="token" name="token" placeholder="Masukkan Token"
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] bg-gray-50 text-gray-700 uppercase">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Deskripsi Usaha</label>
                            <textarea name="deskripsi" id="deskripsi" placeholder="Jelaskan secara singkat mengenai usaha kelompok (opsional)"
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] focus:ring-1 focus:ring-[#3B6D11]/20 resize-none h-20 transition-all bg-gray-50">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- CARD 4: ALAMAT KELOMPOK USAHA -->
                <div class="bg-white border border-gray-150 rounded-xl p-5 shadow-sm space-y-4">
                    <div class="flex items-center gap-2 pb-3 border-b border-gray-100">
                        <div class="w-1 h-4 rounded-full bg-[#3B6D11]"></div>
                        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-widest">Alamat Kelompok Usaha</h3>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Provinsi</label>
                            <select id="register_provinsi" name="provinsi" required
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] bg-gray-50 text-gray-700">
                                <option value="">Provinsi</option>
                            </select>
                            <input type="hidden" name="provinsi_nama" id="register_provinsi_nama" value="{{ old('provinsi_nama') }}">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Kabupaten</label>
                            <select id="register_kabupaten" name="kabupaten" required
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] bg-gray-50 text-gray-700">
                                <option value="">Kabupaten</option>
                            </select>
                            <input type="hidden" name="kabupaten_nama" id="register_kabupaten_nama" value="{{ old('kabupaten_nama') }}">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Kecamatan</label>
                            <select id="register_kecamatan" name="kecamatan" required
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] bg-gray-50 text-gray-700">
                                <option value="">Kecamatan</option>
                            </select>
                            <input type="hidden" name="kecamatan_nama" id="register_kecamatan_nama" value="{{ old('kecamatan_nama') }}">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Desa</label>
                            <select id="register_desa" name="desa" required
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] bg-gray-50 text-gray-700">
                                <option value="">Desa</option>
                            </select>
                            <input type="hidden" name="desa_nama" id="register_desa_nama" value="{{ old('desa_nama') }}">
                        </div>
                        <div class="col-span-2 md:col-span-4">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Detail Alamat</label>
                            <textarea name="alamat_detail" id="register_alamat_detail" placeholder="Detail alamat (jalan, RT/RW, no rumah, dll.)" required
                                class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-lg outline-none focus:border-[#3B6D11] focus:ring-1 focus:ring-[#3B6D11]/20 h-20 resize-none transition-all bg-gray-50">{{ old('alamat_detail') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Media Uploads (Col span 1) -->
            <div class="space-y-6">
                
                <!-- CARD 5: FOTO PROFIL KETUA -->
                <div class="bg-white border border-gray-150 rounded-xl p-5 shadow-sm flex flex-col items-center text-center space-y-4">
                    <div class="flex items-center gap-2 w-full pb-3 border-b border-gray-100 justify-start">
                        <div class="w-1 h-4 rounded-full bg-[#3B6D11]"></div>
                        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-widest">Foto Profil Ketua</h3>
                    </div>
                    <div class="relative group">
                        <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-gray-100 shadow-sm bg-gray-50 flex items-center justify-center">
                            <img id="previewFoto" src="https://ui-avatars.com/api/?name=Ketua&background=3B6D11&color=fff" class="w-full h-full object-cover">
                        </div>
                        <label for="foto_profile" class="absolute inset-0 rounded-full bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white cursor-pointer transition-opacity">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </label>
                    </div>
                    <div class="w-full">
                        <input type="file" id="foto_profile" name="foto_profile" accept="image/jpeg,image/png,image/webp" class="hidden">
                        <button type="button" onclick="document.getElementById('foto_profile').click()" 
                            class="w-full py-2 px-3 bg-gray-50 border border-gray-200 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-100 transition-all">
                            Pilih Foto Profil
                        </button>
                        <p class="text-[10px] text-gray-400 mt-1.5">Maksimal 2MB (JPG, PNG, WEBP)</p>
                    </div>
                </div>

                <!-- CARD 6: FOTO PRODUK KELOMPOK -->
                <div class="bg-white border border-gray-150 rounded-xl p-5 shadow-sm flex flex-col items-center text-center space-y-4">
                    <div class="flex items-center gap-2 w-full pb-3 border-b border-gray-100 justify-start">
                        <div class="w-1 h-4 rounded-full bg-[#3B6D11]"></div>
                        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-widest">Foto Produk Kelompok</h3>
                    </div>
                    <div class="w-full h-44 rounded-xl overflow-hidden border-2 border-dashed border-gray-200 bg-gray-50 flex items-center justify-center relative group">
                        <img id="previewFotoProduk" src="" class="w-full h-full object-cover hidden">
                        <div id="iconFotoProduk" class="flex flex-col items-center justify-center text-gray-400 pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-300 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H3.75A2.25 2.25 0 001.5 6.75v11.25A2.25 2.25 0 003.75 21z"/>
                            </svg>
                            <span class="text-[10px] font-medium">Belum ada foto produk</span>
                        </div>
                    </div>
                    <div class="w-full">
                        <input type="file" id="foto_produk" name="foto_produk" accept="image/jpeg,image/png,image/webp" class="hidden">
                        <button type="button" onclick="document.getElementById('foto_produk').click()" 
                            class="w-full py-2 px-3 bg-gray-50 border border-gray-200 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-100 transition-all">
                            Pilih Foto Produk
                        </button>
                        <p class="text-[10px] text-gray-400 mt-1.5">Maksimal 2MB (JPG, PNG, WEBP)</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- INFO -->
        <div class="p-3 bg-amber-50 border border-amber-100 rounded-xl text-xs text-amber-700">
            <strong>Penting:</strong> Pastikan data yang Anda masukkan adalah benar dan sesuai dengan data kelompok usaha Anda yang sebenarnya.
        </div>

    </div>

    <!-- FOOTER -->
    <div class="px-8 py-4 border-t border-gray-100 flex justify-end gap-3 bg-gray-50/60">
        <a href="{{ route('login') }}"
            class="px-5 py-2.5 text-sm rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-100 transition-colors">
            Batal
        </a>
        <button type="submit"
            class="px-5 py-2.5 text-sm rounded-lg bg-[#3B6D11] hover:bg-[#27500A] text-white font-medium transition-colors shadow-sm">
            Daftarkan Kelompok Usaha
        </button>
    </div>

</form>

<script>
    document.getElementById('foto_profile').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = ev => document.getElementById('previewFoto').src = ev.target.result;
            reader.readAsDataURL(file);
        }
    });

    document.getElementById('foto_produk').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                const img = document.getElementById('previewFotoProduk');
                const icon = document.getElementById('iconFotoProduk');
                img.src = ev.target.result;
                img.classList.remove('hidden');
                icon.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    function initRegionSelects(prefix, savedData = null) {
        const provSelect = document.getElementById(`${prefix}_provinsi`);
        const kabSelect  = document.getElementById(`${prefix}_kabupaten`);
        const kecSelect  = document.getElementById(`${prefix}_kecamatan`);
        const desSelect  = document.getElementById(`${prefix}_desa`);
        const detailTextarea = document.getElementById(`${prefix}_alamat_detail`);
        const provNamaInput  = document.getElementById(`${prefix}_provinsi_nama`);
        const kabNamaInput   = document.getElementById(`${prefix}_kabupaten_nama`);
        const kecNamaInput   = document.getElementById(`${prefix}_kecamatan_nama`);
        const desNamaInput   = document.getElementById(`${prefix}_desa_nama`);

        function resetSelect(select, placeholder) {
            select.innerHTML = `<option value="">${placeholder}</option>`;
        }

        fetch('/wilayah/provinsi')
            .then(res => res.json())
            .then(data => {
                resetSelect(provSelect, 'Provinsi');
                data.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.code; opt.textContent = p.name;
                    provSelect.appendChild(opt);
                });
                if (savedData?.provinsi?.id) {
                    provSelect.value = savedData.provinsi.id;
                    if (provNamaInput) provNamaInput.value = savedData.provinsi.nama;
                    loadKabupaten(savedData.provinsi.id, savedData.kabupaten);
                }
            });

        provSelect.onchange = function() {
            const val = this.value;
            if (provNamaInput) provNamaInput.value = val ? this.options[this.selectedIndex].text : '';
            resetSelect(kabSelect, 'Kabupaten');
            resetSelect(kecSelect, 'Kecamatan');
            resetSelect(desSelect, 'Desa');
            if (val) loadKabupaten(val);
        };

        function loadKabupaten(provId, savedKab = null) {
            fetch(`/wilayah/kabupaten/${provId}`).then(res => res.json()).then(data => {
                resetSelect(kabSelect, 'Kabupaten');
                data.forEach(k => { const o = document.createElement('option'); o.value = k.code; o.textContent = k.name; kabSelect.appendChild(o); });
                if (savedKab?.id) { kabSelect.value = savedKab.id; if (kabNamaInput) kabNamaInput.value = savedKab.nama; loadKecamatan(savedKab.id, savedData.kecamatan); }
            });
        }

        kabSelect.onchange = function() {
            const val = this.value;
            if (kabNamaInput) kabNamaInput.value = val ? this.options[this.selectedIndex].text : '';
            resetSelect(kecSelect, 'Kecamatan'); resetSelect(desSelect, 'Desa');
            if (val) loadKecamatan(val);
        };

        function loadKecamatan(kabId, savedKec = null) {
            fetch(`/wilayah/kecamatan/${kabId}`).then(res => res.json()).then(data => {
                resetSelect(kecSelect, 'Kecamatan');
                data.forEach(k => { const o = document.createElement('option'); o.value = k.code; o.textContent = k.name; kecSelect.appendChild(o); });
                if (savedKec?.id) { kecSelect.value = savedKec.id; if (kecNamaInput) kecNamaInput.value = savedKec.nama; loadDesa(savedKec.id, savedData.desa); }
            });
        }

        kecSelect.onchange = function() {
            const val = this.value;
            if (kecNamaInput) kecNamaInput.value = val ? this.options[this.selectedIndex].text : '';
            resetSelect(desSelect, 'Desa');
            if (val) loadDesa(val);
        };

        function loadDesa(kecId, savedDesa = null) {
            fetch(`/wilayah/desa/${kecId}`).then(res => res.json()).then(data => {
                resetSelect(desSelect, 'Desa');
                data.forEach(d => { const o = document.createElement('option'); o.value = d.code; o.textContent = d.name; desSelect.appendChild(o); });
                if (savedDesa?.id) { desSelect.value = savedDesa.id; if (desNamaInput) desNamaInput.value = savedDesa.nama; }
            });
        }

        desSelect.onchange = function() {
            const val = this.value;
            if (desNamaInput) desNamaInput.value = val ? this.options[this.selectedIndex].text : '';
        };

        if (savedData?.detail && detailTextarea) detailTextarea.value = savedData.detail;
    }

    function toggleRegisterPassword(fieldId, iconId) {
        const input = document.getElementById(fieldId);
        const eyeIcon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
        } else {
            input.type = 'password';
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const savedAddress = {
            provinsi:  { id: @json(old('provinsi')),  nama: @json(old('provinsi_nama'))  },
            kabupaten: { id: @json(old('kabupaten')), nama: @json(old('kabupaten_nama')) },
            kecamatan: { id: @json(old('kecamatan')), nama: @json(old('kecamatan_nama')) },
            desa:      { id: @json(old('desa')),      nama: @json(old('desa_nama'))      },
            detail: @json(old('alamat_detail'))
        };
        initRegionSelects('register', savedAddress);

        // Logic Jenis Kelompok Binaan, Skema & Token
        const jenisSelect = document.getElementById('jenis_kelompok_binaan');
        const skemaWrapper = document.getElementById('skema_wrapper');
        const tokenWrapper = document.getElementById('token_wrapper');
        const tokenLabel = document.getElementById('token_label');
        const tokenInput = document.getElementById('token');
        const skemaSelect = document.getElementById('skema');

        jenisSelect.addEventListener('change', function() {
            const val = this.value;
            if (val === 'KTH (Kelompok Tani Hutan)') {
                skemaWrapper.classList.add('hidden');
                skemaSelect.removeAttribute('required');
                skemaSelect.value = '';
                
                tokenWrapper.classList.remove('hidden');
                tokenWrapper.classList.add('md:col-span-2');
                tokenLabel.textContent = 'Token Penyuluh';
                tokenInput.placeholder = 'Contoh: PYL01';
                tokenInput.setAttribute('required', 'required');
            } else if (val === 'KPS (Kelompok Perhutanan Sosial)') {
                skemaWrapper.classList.remove('hidden');
                skemaSelect.setAttribute('required', 'required');
                
                tokenWrapper.classList.remove('hidden');
                tokenWrapper.classList.remove('md:col-span-2');
                tokenLabel.textContent = 'Token Lembaga';
                tokenInput.placeholder = 'Contoh: LBG01';
                tokenInput.setAttribute('required', 'required');
            } else {
                skemaWrapper.classList.add('hidden');
                skemaSelect.removeAttribute('required');
                skemaSelect.value = '';
                
                tokenWrapper.classList.add('hidden');
                tokenWrapper.classList.remove('md:col-span-2');
                tokenInput.removeAttribute('required');
                tokenInput.value = '';
            }
        });

        // Restore old input jika ada error validation
        const oldJenis = @json(old('jenis_kelompok_binaan'));
        const oldSkema = @json(old('skema'));
        const oldToken = @json(old('token'));
        const oldSubProduk = @json(old('sub_produk_id'));

        if (oldJenis) {
            jenisSelect.value = oldJenis;
            jenisSelect.dispatchEvent(new Event('change'));
            if (oldSkema) skemaSelect.value = oldSkema;
            if (oldToken) tokenInput.value = oldToken;
        }
        if (oldSubProduk) {
            document.getElementById('sub_produk_id').value = oldSubProduk;
        }
    });
</script>

</body>
</html>