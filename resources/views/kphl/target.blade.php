@extends('layouts.app')

@section('title', 'Manajemen Target Produksi')

@section('content')

<!-- HEADER -->
<div class="mb-5">
    <h2 class="text-lg font-medium text-gray-800">Manajemen Target Produksi</h2>
</div>

<!-- PAGE WRAPPER & CONTENT -->
<div class="space-y-6" x-data="{ openModal: false, showConfirm: false, editId: '', editName: '', editProduct: '', editTarget: '', editSatuan: '' }">

    <!-- TITLE BANNER -->
    <div class="mb-2">
        <h3 class="text-xl font-bold text-[#1A3636]">Target Produksi</h3>
        <p class="text-xs text-gray-400 mt-1">Kelola target produksi per produk untuk setiap kelompok binaan. Target yang telah ditetapkan berlaku selama 1 tahun dan tidak dapat diubah kembali.</p>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-bold flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-100 text-rose-700 text-xs font-bold flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @forelse($targetData as $produkGroup)
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
            <!-- HEADER CARD WITH PRODUCT NAME -->
            <div class="p-6 border-b border-gray-50 flex flex-wrap justify-between items-center bg-gray-50/30 gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-[#1A3636] flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#97c27b]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-[10px] font-black text-[#4F6F52] uppercase tracking-[0.15em] block">{{ $produkGroup['kategori'] }}</span>
                        <h4 class="text-sm font-extrabold text-[#1A3636] uppercase tracking-wide">{{ $produkGroup['nama_produk'] }}</h4>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-[11px] font-bold border border-gray-200/60">
                    {{ count($produkGroup['kelompoks']) }} kelompok
                </span>
            </div>

            <!-- TABLE CONTAINER -->
            <div class="p-6 overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse border border-gray-200/80 rounded-2xl overflow-hidden shadow-sm">
                    <thead>
                        <tr class="bg-gray-50 text-gray-700 font-bold uppercase tracking-wider text-xs">
                            <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center w-16">NO</th>
                            <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">KELOMPOK BINAAN</th>
                            <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">SUB PRODUK</th>
                            <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">TARGET TERPASANG</th>
                            <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center w-40">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($produkGroup['kelompoks'] as $i => $row)
                            <tr class="hover:bg-gray-50/80 transition-all duration-300 group">
                                <td class="py-3.5 px-4 border border-gray-200/60 text-center text-gray-400 font-medium text-xs">
                                    {{ $i + 1 }}
                                </td>
                                <td class="py-3.5 px-4 border border-gray-200/60">
                                    <span class="font-bold text-gray-800">
                                        {{ $row['nama_usaha'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 border border-gray-200/60 text-center">
                                    <span class="text-xs font-semibold text-gray-700">
                                        {{ $row['nama_sub_produk'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 border border-gray-200/60 text-center">
                                    @if($row['target'] > 0)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                            </svg>
                                            {{ number_format($row['target'], 0, ',', '.') }} {{ $row['satuan'] }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-bold">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            Belum diatur
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 border border-gray-200/60 text-center">
                                    @if($row['target'] > 0)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-gray-100 text-gray-500 text-xs font-medium border border-gray-200 cursor-not-allowed select-none" title="Target telah ditetapkan dan terkunci">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                            </svg>
                                            Target Ditetapkan
                                        </span>
                                    @else
                                        <button @click="openModal = true;
                                                        showConfirm = false;
                                                        editId = '{{ $row['kelompok_sub_id'] }}';
                                                        editName = '{{ addslashes($row['nama_usaha']) }}';
                                                        editProduct = '{{ addslashes($produkGroup['nama_produk']) }} — {{ addslashes($row['nama_sub_produk']) }}';
                                                        editTarget = '';
                                                        editSatuan = '{{ $row['satuan'] }}'"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#3B6D11] hover:bg-[#27500A] text-white text-xs font-semibold transition-all duration-200 shadow-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                            </svg>
                                            Atur Target
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm p-16 text-center">
            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-gray-800">Belum ada produk dengan target</h3>
            <p class="text-xs text-gray-400 mt-1">Tambahkan produk dengan indikator pelaporan "Target Produksi" terlebih dahulu.</p>
        </div>
    @endforelse

    {{-- Modal Atur Target & Konfirmasi (Alpine.js) --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-show="openModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-cloak>

        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-md" @click="openModal = false; showConfirm = false"></div>

        {{-- Modal Box --}}
        <div class="bg-white w-full max-w-md rounded-[2rem] shadow-2xl border border-gray-100 relative z-10 overflow-hidden"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">

            {{-- Header --}}
            <div class="px-6 py-5 bg-[#1A3636] text-white flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-[#97c27b] block mb-0.5">Penetapan Target Produksi</span>
                    <h3 class="text-base font-bold" x-text="showConfirm ? 'Konfirmasi Penetapan Target' : 'Atur Target Per Produk'"></h3>
                </div>
                <button @click="openModal = false; showConfirm = false" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center transition-all text-white/80 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form :action="'/kphl/target/' + editId" method="POST" class="p-6 space-y-4" @submit="if(!showConfirm) { $event.preventDefault(); showConfirm = true; }">
                @csrf
                @method('PUT')

                {{-- Hidden input for target so it is always present during form submission --}}
                <input type="hidden" name="target" :value="editTarget">

                {{-- STEP 1: FORM INPUT TARGET --}}
                <template x-if="!showConfirm">
                    <div class="space-y-4">
                        {{-- Info Produk --}}
                        <div class="bg-[#4F6F52]/5 border border-[#4F6F52]/15 rounded-xl p-4 space-y-3">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Produk / Sub Produk</label>
                                <div class="text-sm font-bold text-[#4F6F52]" x-text="editProduct"></div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Kelompok Binaan</label>
                                <div class="text-sm font-semibold text-gray-800" x-text="editName"></div>
                            </div>
                        </div>

                        {{-- Input Target --}}
                        <div>
                            <label for="target_input" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                                Nilai Target Produksi Tahunan
                                <span class="text-[#4F6F52] ml-1 normal-case font-semibold">(<span x-text="editSatuan"></span>)</span>
                            </label>
                            <input type="number"
                                   id="target_input"
                                   x-model="editTarget"
                                   step="0.01"
                                   min="0.01"
                                   @keydown.enter.prevent="if(editTarget && editTarget > 0) { showConfirm = true; }"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-[#3B6D11] focus:ring-2 focus:ring-[#3B6D11]/15 transition-all text-[#1A3636] font-black text-xl"
                                   placeholder="Masukkan angka target..." />
                        </div>

                        <div class="pt-3 flex items-center justify-end gap-2 border-t border-gray-50">
                            <button type="button" @click="openModal = false"
                                    class="px-4 py-2.5 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-600 text-xs font-bold transition-all">
                                Batal
                            </button>
                            <button type="button" @click="if(editTarget && editTarget > 0) { showConfirm = true; }"
                                    class="px-5 py-2.5 rounded-xl bg-[#3B6D11] hover:bg-[#27500A] text-white text-xs font-bold transition-all shadow-md">
                                Lanjutkan & Konfirmasi
                            </button>
                        </div>
                    </div>
                </template>

                {{-- STEP 2: KONFIRMASI TARGET --}}
                <template x-if="showConfirm">
                    <div class="space-y-4">
                        <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl flex items-start gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <div class="text-xs text-amber-900 space-y-1">
                                <p class="font-bold text-sm">Peringatan Kunci Target</p>
                                <p>Target produksi yang telah dikonfirmasi akan berlaku sebagai acuan selama 1 tahun dan <strong>tidak dapat diubah atau diedit kembali</strong>.</p>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl space-y-2 border border-gray-100 text-xs">
                            <div class="flex justify-between">
                                <span class="text-gray-500 font-semibold">Kelompok Binaan:</span>
                                <span class="font-bold text-gray-800" x-text="editName"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500 font-semibold">Produk:</span>
                                <span class="font-bold text-gray-800" x-text="editProduct"></span>
                            </div>
                            <div class="flex justify-between border-t border-gray-200 pt-2 mt-1">
                                <span class="text-gray-700 font-bold">Target Ditetapkan:</span>
                                <span class="font-black text-[#3B6D11] text-sm"><span x-text="Number(editTarget).toLocaleString('id-ID')"></span> <span x-text="editSatuan"></span></span>
                            </div>
                        </div>

                        <div class="pt-3 flex items-center justify-end gap-2 border-t border-gray-50">
                            <button type="button" @click="showConfirm = false"
                                    class="px-4 py-2.5 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-600 text-xs font-bold transition-all">
                                Kembali Edit
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl bg-[#3B6D11] hover:bg-[#27500A] text-white text-xs font-bold transition-all shadow-md flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                Ya, Tetapkan & Simpan
                            </button>
                        </div>
                    </div>
                </template>
            </form>
        </div>
    </div>
</div>
@endsection
