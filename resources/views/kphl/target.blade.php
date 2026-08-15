@extends('layouts.app')

@section('title', 'Manajemen Target Produksi')

@section('content')

<!-- HEADER -->
<div class="mb-5">
    <h2 class="text-lg font-medium text-gray-800">Manajemen Target Produksi</h2>
</div>

<!-- PAGE WRAPPER & CONTENT -->
<div class="space-y-6" x-data="{ openModal: false, editId: '', editName: '', editProduct: '', editTarget: '', editSatuan: '' }">

    <!-- TITLE BANNER -->
    <div class="mb-2">
        <h3 class="text-xl font-bold text-[#1A3636]">Target Produksi</h3>
        <p class="text-xs text-gray-400 mt-1">Kelola target produksi per produk untuk setiap kelompok binaan yang terdaftar.</p>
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
                        <tr class="bg-gray-50 text-gray-700 font-bold uppercase tracking-wider text-[10px]">
                            <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center w-16">NO</th>
                            <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">KELOMPOK USAHA</th>
                            <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">SUB PRODUK</th>
                            <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">TARGET TERPASANG</th>
                            <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center w-36">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($produkGroup['kelompoks'] as $i => $row)
                            <tr class="hover:bg-gray-50/80 transition-all duration-300 group">
                                <td class="py-3.5 px-4 border border-gray-200/60 text-center text-gray-400 font-medium text-xs">
                                    {{ $i + 1 }}
                                </td>
                                <td class="py-3.5 px-4 border border-gray-200/60">
                                    <span class="font-bold text-gray-700 group-hover:text-[#4F6F52] transition-colors">
                                        {{ $row['nama_usaha'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 border border-gray-200/60 text-center">
                                    <span class="text-xs font-extrabold text-[#4F6F52]">
                                        {{ $row['nama_sub_produk'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 border border-gray-200/60 text-center">
                                    @if($row['target'] > 0)
                                        <span class="font-black text-[#1A3636] text-sm">
                                            {{ number_format($row['target'], 0, ',', '.') }}
                                        </span>
                                        <span class="text-[10px] text-gray-400 font-bold ml-1 uppercase">{{ $row['satuan'] }}</span>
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
                                    <button @click="openModal = true;
                                                    editId = '{{ $row['kelompok_sub_id'] }}';
                                                    editName = '{{ addslashes($row['nama_usaha']) }}';
                                                    editProduct = '{{ addslashes($produkGroup['nama_produk']) }} — {{ addslashes($row['nama_sub_produk']) }}';
                                                    editTarget = '{{ $row['target'] }}';
                                                    editSatuan = '{{ $row['satuan'] }}'"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-[#4F6F52] text-gray-600 hover:text-white text-xs font-bold transition-all duration-200 shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                        Atur Target
                                    </button>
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

    {{-- Modal Atur Target (Alpine.js) --}}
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
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-md" @click="openModal = false"></div>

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
                    <span class="text-[10px] font-black uppercase tracking-widest text-[#97c27b] block mb-0.5">Target Produksi</span>
                    <h3 class="text-base font-bold">Atur Target Per Produk</h3>
                </div>
                <button @click="openModal = false" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center transition-all text-white/80 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form :action="'/kphl/target/' + editId" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                {{-- Info Produk --}}
                <div class="bg-[#4F6F52]/5 border border-[#4F6F52]/15 rounded-xl p-4 space-y-3">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Produk / Sub Produk</label>
                        <div class="text-sm font-bold text-[#4F6F52]" x-text="editProduct"></div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Kelompok Usaha</label>
                        <div class="text-sm font-semibold text-gray-800" x-text="editName"></div>
                    </div>
                </div>

                {{-- Input Target --}}
                <div>
                    <label for="target_input" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                        Nilai Target Produksi
                        <span class="text-[#4F6F52] ml-1 normal-case font-semibold">(<span x-text="editSatuan"></span>)</span>
                    </label>
                    <input type="number"
                           name="target"
                           id="target_input"
                           x-model="editTarget"
                           step="0.01"
                           min="0"
                           required
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-[#4F6F52] focus:ring-2 focus:ring-[#4F6F52]/15 transition-all text-[#1A3636] font-extrabold text-xl"
                           placeholder="0" />
                </div>

                <div class="pt-3 flex items-center justify-end gap-2 border-t border-gray-50">
                    <button type="button" @click="openModal = false"
                            class="px-4 py-2.5 rounded-xl border border-gray-200 hover:bg-gray-50 text-gray-600 text-xs font-bold transition-all">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#1A3636] hover:bg-[#4F6F52] text-white text-xs font-bold transition-all shadow-md shadow-green-900/10">
                        Simpan Target
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
