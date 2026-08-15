@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="max-w-3xl mx-auto">

    <!-- HEADER -->
    <div class="mb-8 flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#1A3636] to-[#4F6F52] flex items-center justify-center shadow-lg flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-[#1A3636] leading-tight">Edit Produk</h1>
            <p class="text-sm text-gray-500 mt-0.5 font-medium">Perbarui formulir di bawah ini untuk mengubah data produk/usaha kelompok Anda.</p>
        </div>
    </div>

    <!-- FORM -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-8 md:p-10">
       <form action="{{ route('kelompok.produk.update', $produk->kelompok_id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- NAMA PRODUK -->
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2.5 ml-1">Nama Produk / Usaha</label>
                <input type="text" name="nama_usaha" value="{{ old('nama_usaha', $produk->nama_usaha) }}"
                    class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none transition-all placeholder:text-gray-300 text-sm font-semibold"
                    placeholder="Masukkan nama produk/usaha" required>
            </div>

            <!-- PRODUK YANG DIKELOLA -->
            <div class="space-y-3">
                <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Produk yang Dikelola</label>
                    <button type="button" onclick="addProductRow()" class="text-xs bg-[#4F6F52]/10 hover:bg-[#4F6F52]/20 text-[#4F6F52] font-black px-3 py-1 rounded-xl transition-all">+ Tambah Produk</button>
                </div>
                <div id="products_container" class="space-y-3">
                    <!-- Injected dynamically -->
                </div>
            </div>

            <!-- DESKRIPSI -->
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2.5 ml-1">Deskripsi Produk</label>
                <textarea name="deskripsi" rows="4"
                    class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold text-gray-700 placeholder:text-gray-300 resize-none"
                    placeholder="Tulis deskripsi produk secara rinci...">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            </div>

            <!-- ALAMAT (API WILAYAH) -->
            <div class="border-t border-gray-100 pt-8 mt-8">
                <h3 class="text-sm font-semibold text-[#1A3636] mb-6">Alamat Usaha / Lokasi Produksi</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2.5 ml-1">Provinsi</label>
                        <select id="produk_provinsi" name="provinsi" required
                            class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold text-gray-700">
                            <option value="">Pilih Provinsi</option>
                        </select>
                        <input type="hidden" name="provinsi_nama" id="produk_provinsi_nama">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2.5 ml-1">Kabupaten</label>
                        <select id="produk_kabupaten" name="kabupaten" required
                            class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold text-gray-700">
                            <option value="">Pilih Kabupaten</option>
                        </select>
                        <input type="hidden" name="kabupaten_nama" id="produk_kabupaten_nama">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2.5 ml-1">Kecamatan</label>
                        <select id="produk_kecamatan" name="kecamatan" required
                            class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold text-gray-700">
                            <option value="">Pilih Kecamatan</option>
                        </select>
                        <input type="hidden" name="kecamatan_nama" id="produk_kecamatan_nama">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2.5 ml-1">Desa / Kelurahan</label>
                        <select id="produk_desa" name="desa" required
                            class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold text-gray-700">
                            <option value="">Pilih Desa</option>
                        </select>
                        <input type="hidden" name="desa_nama" id="produk_desa_nama">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2.5 ml-1">Detail Alamat</label>
                    <textarea name="alamat_detail" id="produk_alamat_detail" rows="3" required
                        class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none transition-all text-sm font-semibold text-gray-700 placeholder:text-gray-300 resize-none"
                        placeholder="Nama jalan, nomor rumah, RT/RW, patokan detail..."></textarea>
                </div>
            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 pt-6 border-t border-gray-100">
                <a href="{{ route('kelompok.produk') }}"
                   class="px-8 py-4 border border-gray-300 text-gray-500 font-bold uppercase tracking-widest text-xs rounded-2xl hover:bg-gray-50 transition-all">
                   Batal
                </a>

                <button type="submit"
                    class="px-8 py-4 bg-[#4F6F52] text-white font-black uppercase tracking-widest text-xs rounded-2xl hover:bg-[#1A3636] transition-all shadow-xl shadow-[#4F6F52]/20">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

</div>

<template id="product-row-template">
    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 bg-gray-50 p-4 rounded-2xl border border-gray-100 relative group product-row">
        <!-- Select Product -->
        <div class="flex-1 w-full">
            <label class="block text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-1.5 ml-1">Pilih Produk</label>
            <select name="products[INDEX][sub_produk_id]" required class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-4 focus:ring-[#4F6F52]/10 focus:border-[#4F6F52] outline-none text-sm font-semibold text-gray-700 sub-produk-select">
                <option value="">-- Pilih Produk --</option>
                @foreach($subProduks as $subProd)
                    @if(!$subProd->produk || $subProd->produk->aturan_pelaporan !== 'semua_sub_produk')
                        <option value="sub_{{ $subProd->sub_produk_id }}">
                            @if($subProd->nama_sub_produk)
                                {{ $subProd->produk->nama_produk ?? '' }} - {{ $subProd->nama_sub_produk }}
                            @else
                                {{ $subProd->produk->nama_produk ?? '' }}
                            @endif
                        </option>
                    @endif
                @endforeach
                @foreach($produks as $prod)
                    @if($prod->aturan_pelaporan === 'semua_sub_produk' && $prod->subProduks->count() > 0)
                        <option value="prod_{{ $prod->produk_id }}">{{ $prod->nama_produk }}</option>
                    @endif
                @endforeach
            </select>
        </div>

        <!-- File Upload with Thumbnail -->
        <div class="w-full sm:w-auto shrink-0 flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl overflow-hidden border border-gray-200 bg-white shrink-0 flex items-center justify-center shadow-sm">
                <img class="w-full h-full object-cover row-preview-img" src="https://ui-avatars.com/api/?name=P&background=4F6F52&color=fff">
            </div>
            <div class="flex-1 sm:w-48">
                <label class="block text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-1.5 ml-1">Foto Produk</label>
                <input type="file" name="products[INDEX][foto_produk]" accept="image/*" class="row-file-input text-xs text-gray-500 file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:bg-[#4F6F52]/10 file:text-[#4F6F52] hover:file:bg-[#4F6F52]/20 file:font-semibold w-full overflow-hidden">
            </div>
        </div>

        <!-- Remove Button -->
        <button type="button" onclick="removeProductRow(this)" class="text-red-400 hover:text-red-600 self-end sm:self-center p-2 font-bold text-sm bg-red-50 hover:bg-red-100 rounded-xl transition-all sm:mt-5" title="Hapus Produk">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>
</template>

@endsection

@push('scripts')
<script>
    let rowCounter = 0;

    function addProductRow(key = '', imageUrl = '') {
        const container = document.getElementById('products_container');
        if (!container) return;

        const template = document.getElementById('product-row-template');
        if (!template) return;

        const clone = template.content.cloneNode(true);
        const row = clone.querySelector('.product-row');
        
        const index = rowCounter++;
        row.dataset.index = index;

        const select = row.querySelector('.sub-produk-select');
        select.name = `products[${index}][sub_produk_id]`;
        
        const fileInput = row.querySelector('.row-file-input');
        fileInput.name = `products[${index}][foto_produk]`;

        const previewImg = row.querySelector('.row-preview-img');
        if (imageUrl) {
            previewImg.src = imageUrl;
        } else {
            previewImg.src = `https://ui-avatars.com/api/?name=P&background=4F6F52&color=fff`;
        }

        if (key) {
            select.value = key;
        }

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        container.appendChild(row);
        return row;
    }

    function removeProductRow(button) {
        const row = button.closest('.product-row');
        const container = row.parentNode;
        
        if (container.querySelectorAll('.product-row').length <= 1) {
            alert('Minimal satu produk harus didaftarkan.');
            return;
        }

        row.remove();
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Populate existing products
        const existingSubProduks = @json($produk->subProduks);
        
        if (existingSubProduks && existingSubProduks.length > 0) {
            const addedKeys = new Set();
            existingSubProduks.forEach(sp => {
                const key = (sp.produk && sp.produk.aturan_pelaporan === 'semua_sub_produk') 
                    ? `prod_${sp.produk_id}` 
                    : `sub_${sp.sub_produk_id}`;
                
                if (addedKeys.has(key)) return;
                addedKeys.add(key);

                const imageUrl = sp.pivot && sp.pivot.foto_produk ? `/storage/${sp.pivot.foto_produk}` : '';
                addProductRow(key, imageUrl);
            });
        } else {
            addProductRow();
        }

        const savedAddress = @json(auth()->user()->kelompokBinaan->alamat_detail) || { detail: @json(auth()->user()->kelompokBinaan->alamat_lengkap) };
        initRegionSelects('produk', savedAddress);
    });

    function initRegionSelects(prefix, savedData = null) {
        const provSelect = document.getElementById(`${prefix}_provinsi`);
        const kabSelect = document.getElementById(`${prefix}_kabupaten`);
        const kecSelect = document.getElementById(`${prefix}_kecamatan`);
        const desSelect = document.getElementById(`${prefix}_desa`);
        const detailTextarea = document.getElementById(`${prefix}_alamat_detail`);
        
        const provNamaInput = document.getElementById(`${prefix}_provinsi_nama`);
        const kabNamaInput = document.getElementById(`${prefix}_kabupaten_nama`);
        const kecNamaInput = document.getElementById(`${prefix}_kecamatan_nama`);
        const desNamaInput = document.getElementById(`${prefix}_desa_nama`);

        function resetSelect(select, placeholder) {
            select.innerHTML = `<option value="">${placeholder}</option>`;
        }

        // Load Provinsi
        fetch('/wilayah/provinsi')
            .then(res => res.json())
            .then(data => {
                resetSelect(provSelect, 'Pilih Provinsi');
                data.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.code;
                    opt.textContent = p.name;
                    provSelect.appendChild(opt);
                });

                if (savedData && savedData.provinsi) {
                    provSelect.value = savedData.provinsi.id;
                    if (provNamaInput) provNamaInput.value = savedData.provinsi.nama;
                    loadKabupaten(savedData.provinsi.id, savedData.kabupaten);
                }
            })
            .catch(err => console.error('Gagal mengambil data provinsi:', err));

        provSelect.onchange = function() {
            const val = this.value;
            const txt = this.options[this.selectedIndex].text;
            if (provNamaInput) provNamaInput.value = val ? txt : '';

            resetSelect(kabSelect, 'Pilih Kabupaten');
            resetSelect(kecSelect, 'Pilih Kecamatan');
            resetSelect(desSelect, 'Pilih Desa');
            if (val) {
                loadKabupaten(val);
            }
        };

        function loadKabupaten(provId, savedKab = null) {
            fetch(`/wilayah/kabupaten/${provId}`)
                .then(res => res.json())
                .then(data => {
                    resetSelect(kabSelect, 'Pilih Kabupaten');
                    data.forEach(k => {
                        const opt = document.createElement('option');
                        opt.value = k.code;
                        opt.textContent = k.name;
                        kabSelect.appendChild(opt);
                    });

                    if (savedKab) {
                        kabSelect.value = savedKab.id;
                        if (kabNamaInput) kabNamaInput.value = savedKab.nama;
                        loadKecamatan(savedKab.id, savedData.kecamatan);
                    }
                })
                .catch(err => console.error('Gagal mengambil data kabupaten:', err));
        }

        kabSelect.onchange = function() {
            const val = this.value;
            const txt = this.options[this.selectedIndex].text;
            if (kabNamaInput) kabNamaInput.value = val ? txt : '';

            resetSelect(kecSelect, 'Pilih Kecamatan');
            resetSelect(desSelect, 'Pilih Desa');
            if (val) {
                loadKecamatan(val);
            }
        };

        function loadKecamatan(kabId, savedKec = null) {
            fetch(`/wilayah/kecamatan/${kabId}`)
                .then(res => res.json())
                .then(data => {
                    resetSelect(kecSelect, 'Pilih Kecamatan');
                    data.forEach(k => {
                        const opt = document.createElement('option');
                        opt.value = k.code;
                        opt.textContent = k.name;
                        kecSelect.appendChild(opt);
                    });

                    if (savedKec) {
                        kecSelect.value = savedKec.id;
                        if (kecNamaInput) kecNamaInput.value = savedKec.nama;
                        loadDesa(savedKec.id, savedData.desa);
                    }
                })
                .catch(err => console.error('Gagal mengambil data kecamatan:', err));
        }

        kecSelect.onchange = function() {
            const val = this.value;
            const txt = this.options[this.selectedIndex].text;
            if (kecNamaInput) kecNamaInput.value = val ? txt : '';

            resetSelect(desSelect, 'Pilih Desa');
            if (val) {
                loadDesa(val);
            }
        };

        function loadDesa(kecId, savedDesa = null) {
            fetch(`/wilayah/desa/${kecId}`)
                .then(res => res.json())
                .then(data => {
                    resetSelect(desSelect, 'Pilih Desa');
                    data.forEach(d => {
                        const opt = document.createElement('option');
                        opt.value = d.code;
                        opt.textContent = d.name;
                        desSelect.appendChild(opt);
                    });

                    if (savedDesa) {
                        desSelect.value = savedDesa.id;
                        if (desNamaInput) desNamaInput.value = savedDesa.nama;
                    }
                })
                .catch(err => console.error('Gagal mengambil data desa:', err));
        }

        desSelect.onchange = function() {
            const val = this.value;
            const txt = this.options[this.selectedIndex].text;
            if (desNamaInput) desNamaInput.value = val ? txt : '';
        };

        if (savedData && savedData.detail && detailTextarea) {
            detailTextarea.value = savedData.detail;
        } else if (detailTextarea) {
            detailTextarea.value = '';
        }
    }
</script>
@endpush
