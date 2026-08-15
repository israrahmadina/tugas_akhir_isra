@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')

<!-- Header -->
<div class="mb-8 flex items-center gap-4">
    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#1A3636] to-[#4F6F52] flex items-center justify-center shadow-lg flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
    </div>
    <div>
        <h1 class="text-2xl font-bold text-[#1A3636] leading-tight">Notifikasi</h1>
        <p class="text-sm text-gray-500 mt-0.5 font-medium">Daftar lengkap notifikasi status laporan Anda.</p>
    </div>
</div>

@if($notifikasis->isEmpty())
    <div class="bg-gray-50 border border-gray-150 rounded-[2rem] p-12 text-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto text-gray-200 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        <p class="text-sm text-gray-400 font-bold uppercase tracking-widest">Tidak ada notifikasi</p>
    </div>
@else
    <!-- Mark All as Read Button -->
    @if($notifikasis->where('is_read', false)->count() > 0)
        <div class="mb-6">
            <form action="{{ route('kelompok.notifikasi.mark-all-read') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="px-5 py-3 bg-[#4F6F52] hover:bg-[#1A3636] text-white font-black uppercase tracking-widest text-xs rounded-xl shadow-lg shadow-[#4F6F52]/10 transition-all duration-300">
                    Tandai Semua Dibaca
                </button>
            </form>
        </div>
    @endif

    <!-- Notifikasi List -->
    <div class="space-y-4">
        @foreach($notifikasis as $notif)
            <div class="bg-white rounded-[2rem] border {{ $notif->is_read ? 'border-gray-100' : 'border-[#4F6F52]/20 bg-[#4F6F52]/5' }} p-6 md:p-8 shadow-sm hover:shadow-md transition-shadow duration-300">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex-1">
                        <!-- Status Indicator -->
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-2 h-2 rounded-full {{ $notif->is_read ? 'bg-gray-300' : 'bg-[#4F6F52]' }}"></div>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                                {{ $notif->created_at->format('d/m/Y H:i') }} WIB
                            </span>
                        </div>

                        <!-- Message -->
                        <p class="text-sm {{ $notif->is_read ? 'text-gray-600' : 'text-[#1A3636] font-bold' }} leading-relaxed">
                            {{ $notif->pesan }}
                        </p>

                        <!-- Laporan Reference -->
                        @if($notif->riwayatVerifikasi && $notif->riwayatVerifikasi->pelaporan)
                            <div class="mt-3 pt-3 border-t border-gray-100">
                                <p class="text-xs text-gray-500 font-semibold">
                                    <span class="text-gray-400">Laporan:</span> 
                                    {{ $notif->riwayatVerifikasi->pelaporan->jadwal->periode_nama ?? 'N/A' }}
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- Action Button -->
                    @if(!$notif->is_read)
                        <form action="{{ route('kelompok.notifikasi.mark-read', $notif->notifikasi_id) }}" method="POST" style="display:inline;" class="shrink-0">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-[#4F6F52] hover:bg-[#1A3636] text-white text-[10px] font-black uppercase tracking-widest rounded-xl transition-all shadow-sm">
                                Tandai Dibaca
                            </button>
                        </form>
                    @else
                        <span class="px-4 py-2 bg-gray-100 text-gray-400 text-[10px] font-black uppercase tracking-widest rounded-xl shrink-0">
                            Sudah Dibaca
                        </span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($notifikasis->hasPages())
        <div class="mt-8 flex justify-center">
            {{ $notifikasis->links() }}
        </div>
    @endif
@endif

@endsection
