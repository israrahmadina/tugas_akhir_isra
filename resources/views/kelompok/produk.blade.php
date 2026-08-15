@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')
 
<!-- SUCCESS MESSAGE -->
@if(session('success'))
    <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-2xl border border-green-200">
        {{ session('success') }}
    </div>
@endif

 <!-- HEADER -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h3 class="text-2xl font-bold text-[#1A3636]">Data Produk</h3>
        <p class="text-sm text-gray-500 mt-1">Kelola produk kelompok binaan.</p>
    </div>

    <a href="{{ route('kelompok.produk.create') }}"
   class="bg-[#4F6F52] hover:bg-[#1A3636] text-white text-xs font-black uppercase tracking-widest px-5 py-3 rounded-xl border border-[#4F6F52] shadow-lg shadow-[#4F6F52]/10 hover:shadow-[#1A3636]/20 transition-all duration-300">
   + Tambah Produk
</a>
</div>

<!-- TABLE -->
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
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Gambar</th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Nama Produk</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Deskripsi</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold">
                        <div class="flex items-center gap-1.5 justify-start">
                            <span>Tipe</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5.83L15.17 9l1.41-1.41L12 3 7.41 7.59 8.83 9 12 5.83zm0 12.34L8.83 15l-1.41 1.41L12 21l4.59-4.59-1.41-1.41-3.18 3.17z"/>
                            </svg>
                        </div>
                    </th>
                    <th class="py-3 px-4 border border-gray-200/80 text-gray-600 font-extrabold text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse($produks as $index => $produk)
                <tr class="hover:bg-gray-50/80 transition-all duration-300 group">
                    <!-- NO -->
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-500 font-medium">
                        {{ $index + 1 }}
                    </td>

                    <!-- GAMBAR -->
                    <td class="py-3 px-4 border border-gray-200/60 text-center">
                        <div class="flex justify-center">
                            @if($produk->foto_produk)
                                <img src="{{ asset('storage/' . $produk->foto_produk) }}"
                                    class="w-14 h-14 object-cover rounded-lg shadow-sm border border-gray-200/60">
                            @else
                                <div class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center text-xs text-gray-400 border border-gray-200/40">
                                    No Img
                                </div>
                            @endif
                        </div>
                    </td>

                    <!-- NAMA -->
                    <td class="py-3 px-4 border border-gray-200/60 font-semibold text-gray-700 group-hover:text-[#4F6F52] transition-colors">
                        <div class="flex flex-col">
                            <span>{{ $produk->nama_usaha }}</span>
                            @if($produk->produk)
                                <span class="text-xs text-gray-400 font-normal">Produk Utama: {{ $produk->produk->nama_produk }}</span>
                            @endif
                        </div>
                    </td>

                    <!-- DESKRIPSI -->
                    <td class="py-3 px-4 border border-gray-200/60 text-gray-500 font-medium">
                        {{ \Illuminate\Support\Str::limit($produk->deskripsi, 50) }}
                    </td>

                    <!-- TIPE (JENIS PRODUK) -->
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex flex-col">
                            <span class="font-bold text-gray-700">{{ $produk->produk->nama_produk ?? '-' }}</span>
                            <span class="text-[10px] text-gray-400 uppercase tracking-widest">{{ $produk->produk->kategoriProduk->nama_kategori ?? '' }}</span>
                        </div>
                    </td>

                    <!-- AKSI -->
                    <td class="py-3 px-4 border border-gray-200/60">
                        <div class="flex justify-center items-center gap-2">
                            <!-- EDIT -->
                            <a href="{{ route('kelompok.produk.edit', $produk->kelompok_id) }}"
                                class="w-9 h-9 flex items-center justify-center text-amber-500 bg-amber-50 hover:bg-amber-500 hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Edit Produk">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4Z"/>
                                </svg>
                            </a>

                            <!-- DELETE -->
                            <form action="{{ route('kelompok.produk.destroy', $produk->kelompok_id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-9 h-9 flex items-center justify-center text-red-600 bg-red-50 hover:bg-red-600 hover:text-white rounded-xl transition-all duration-300 shadow-sm" title="Hapus Produk">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-10 text-gray-400 border border-gray-200/60 font-medium">
                        Belum ada produk
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection