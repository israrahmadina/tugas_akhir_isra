@extends('layouts.app')

@section('title', 'Jadwal Pelaporan')

@section('content')

<style>
    /* Customization for FullCalendar */
    :root {
        --fc-border-color: #f3f4f6; /* gray-100 */
        --fc-daygrid-event-dot-width: 8px;
        --fc-today-bg-color: #f0fdf4; /* light green tailwind bg */
        --fc-button-bg-color: #4F6F52;
        --fc-button-border-color: #4F6F52;
        --fc-button-hover-bg-color: #1A3636;
        --fc-button-hover-border-color: #1A3636;
        --fc-button-active-bg-color: #1A3636;
        --fc-button-active-border-color: #1A3636;
    }
    
    .fc {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    
    .fc .fc-toolbar-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.25rem !important;
        font-weight: 800;
        color: #1A3636;
    }
    
    .fc .fc-button {
        padding: 0.5rem 1rem;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-radius: 0.75rem;
        transition: all 0.2s;
    }
    
    .fc .fc-button-primary:not(:disabled).fc-button-active, 
    .fc .fc-button-primary:not(:disabled):active {
        background-color: #1A3636;
        border-color: #1A3636;
    }
    
    .fc .fc-button-primary:disabled {
        background-color: #d1d5db;
        border-color: #d1d5db;
        color: #9ca3af;
    }
    
    .fc-theme-standard td, .fc-theme-standard th {
        border-color: #f3f4f6 !important;
    }
    
    .fc-col-header-cell {
        background-color: #f9fafb;
        padding: 0.75rem 0 !important;
    }
    
    .fc-col-header-cell-cushion {
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #4b5563;
        text-decoration: none !important;
    }
    
    .fc-daygrid-day-number {
        font-size: 0.875rem;
        font-weight: 600;
        color: #4b5563;
        padding: 8px !important;
        text-decoration: none !important;
    }
    
    .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
        color: #4F6F52;
        font-weight: 800;
    }
    
    .fc-event {
        cursor: pointer;
        border-radius: 0.5rem !important;
        padding: 4px 8px !important;
        font-weight: 700 !important;
        font-size: 0.75rem !important;
        border: none !important;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
        margin-top: 2px !important;
        margin-bottom: 2px !important;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    
    .fc-event:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.08);
        filter: brightness(0.95);
    }
    
    .fc-h-event .fc-event-main {
        color: #ffffff;
    }

    .fc-daygrid-event-harness {
        margin: 0 4px !important;
    }
</style>

{{-- HEADER --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-6 bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
    <div>
        <h2 class="text-2xl font-bold text-[#1A3636]">Jadwal Pelaporan</h2>
        <p class="text-xs text-gray-500 mt-1 font-medium">Atur periode waktu pelaporan kelompok binaan.</p>
    </div>
    <button onclick="openModal('modalTambah')"
        class="flex items-center gap-2 px-5 py-3 bg-[#4F6F52] hover:bg-[#1A3636] text-white text-xs font-black uppercase tracking-widest rounded-xl transition-all shadow-md shadow-[#4F6F52]/10">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path d="M5 12h14M12 5v14"/>
        </svg>
        <span>Buat Jadwal Baru</span>
    </button>
</div>

{{-- FLASH --}}
@if(session('success'))
<div id="alert-success" class="bg-green-50 border border-green-200 text-green-700 p-4 mb-5 rounded-2xl flex items-center justify-between shadow-sm animate-in slide-in-from-top duration-300">
    <div class="flex items-center gap-2 text-sm font-bold">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
        {{ session('success') }}
    </div>
    <button onclick="document.getElementById('alert-success').remove()" class="text-green-500 hover:text-green-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>
</div>
@endif

@if($errors->any())
<div id="alert-error" class="bg-red-50 border border-red-200 text-red-700 p-5 mb-5 rounded-2xl flex items-start gap-4 shadow-sm animate-in slide-in-from-top duration-300">
    <div class="w-10 h-10 bg-red-100/50 rounded-xl flex items-center justify-center shrink-0 border border-red-200/50 text-red-600">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
    </div>
    <div class="flex-1">
        <h4 class="text-sm font-black text-red-800 uppercase tracking-wider mb-1">Gagal Menyimpan Jadwal</h4>
        <p class="text-xs text-red-600 font-medium leading-relaxed mb-2">Terjadi kesalahan saat memproses data jadwal pelaporan. Silakan periksa kembali alasan berikut:</p>
        <ul class="list-disc pl-4 text-xs font-bold text-red-800 space-y-1.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    <button onclick="document.getElementById('alert-error').remove()" class="text-red-400 hover:text-red-600 transition-colors shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>
</div>
@endif

@php
    $events = [];
    $today = now()->toDateString();
    foreach($jadwals as $jadwal) {
        $isAktif = $today >= \Carbon\Carbon::parse($jadwal->tanggal_mulai)->toDateString() && $today <= \Carbon\Carbon::parse($jadwal->tanggal_selesai)->toDateString();
        $isLewat = $today > \Carbon\Carbon::parse($jadwal->tanggal_selesai)->toDateString();
        
        $color = '#185FA5'; // Upcoming default
        if ($isAktif) {
            $color = '#4F6F52'; // Active
        } elseif ($isLewat) {
            $color = '#9CA3AF'; // Muted Gray for past schedules
        }
        
        // Prepare groups/kelompok details
        $kelompokList = $jadwal->kelompoks->map(function($k) {
            return [
                'kelompok_id' => $k->kelompok_id,
                'nama_usaha' => $k->nama_usaha
            ];
        })->toArray();
        
        $events[] = [
            'id' => $jadwal->jadwal_id,
            'title' => $jadwal->subjek ?: 'Jadwal Pelaporan',
            'start' => \Carbon\Carbon::parse($jadwal->tanggal_mulai)->toDateString(),
            // End date in FullCalendar is exclusive, so add 1 day to make the range inclusive on the UI
            'end' => \Carbon\Carbon::parse($jadwal->tanggal_selesai)->addDay()->toDateString(),
            'backgroundColor' => $color,
            'borderColor' => $color,
            'extendedProps' => [
                'subjek' => $jadwal->subjek,
                'tanggal_mulai' => \Carbon\Carbon::parse($jadwal->tanggal_mulai)->toDateString(),
                'tanggal_selesai' => \Carbon\Carbon::parse($jadwal->tanggal_selesai)->toDateString(),
                'is_semua' => $jadwal->is_semua ? 1 : 0,
                'kelompoks' => $kelompokList,
                'has_reports' => $jadwal->laporans()->exists() ? 1 : 0
            ]
        ];
    }
@endphp

{{-- CALENDAR LAYOUT --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- LEFT COLUMN: Calendar (50% width) --}}
    <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-6 h-[600px] flex flex-col min-w-0">
        {{-- Custom Calendar Navigation & Month/Year Selectors --}}
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4 shrink-0">
            <div class="flex items-center gap-1.5">
                <button id="customPrevBtn" title="Bulan Sebelumnya" class="w-8 h-8 flex items-center justify-center rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-700 border border-gray-200/50 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <button id="customNextBtn" title="Bulan Berikutnya" class="w-8 h-8 flex items-center justify-center rounded-xl bg-gray-50 hover:bg-gray-100 text-gray-700 border border-gray-200/50 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
                <button id="customTodayBtn" class="px-3 py-1.5 bg-[#4F6F52] hover:bg-[#1A3636] text-white text-[10px] font-black uppercase tracking-wider rounded-xl transition-all shadow-sm">
                    Hari Ini
                </button>
            </div>
            
            <div class="flex items-center gap-1.5">
                <select id="selectMonth" class="px-2.5 py-1.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-bold text-gray-700 outline-none focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] transition-all cursor-pointer">
                    <option value="0">Januari</option>
                    <option value="1">Februari</option>
                    <option value="2">Maret</option>
                    <option value="3">April</option>
                    <option value="4">Mei</option>
                    <option value="5">Juni</option>
                    <option value="6">Juli</option>
                    <option value="7">Agustus</option>
                    <option value="8">September</option>
                    <option value="9">Oktober</option>
                    <option value="10">November</option>
                    <option value="11">Desember</option>
                </select>
                <select id="selectYear" class="px-2.5 py-1.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-bold text-gray-700 outline-none focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] transition-all cursor-pointer">
                </select>
            </div>
        </div>
        <div id="calendar" class="flex-1"></div>
    </div>

    {{-- RIGHT COLUMN: Sidebar (50% width) --}}
    <div class="flex flex-col gap-4 h-[600px] min-w-0">
        {{-- Daftar Jadwal Card --}}
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-5 flex flex-col flex-grow overflow-hidden">
            <h3 class="text-[10px] font-black text-[#1A3636] uppercase tracking-wider mb-2.5">Daftar Jadwal</h3>
            
            {{-- Search Bar --}}
            <div class="relative mb-3 shrink-0">
                <input type="text" id="searchJadwal" placeholder="Cari berdasarkan subjek..."
                    class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-100 rounded-xl text-[10px] focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none transition-all font-medium text-gray-700">
                <div class="absolute left-3 top-2.5 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602Z" />
                    </svg>
                </div>
            </div>

            {{-- Table Container --}}
            <div class="overflow-y-auto flex-grow pr-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="pb-3 text-[9px] font-black text-gray-400 uppercase tracking-widest sticky top-0 bg-white z-10 w-8">No.</th>
                            <th class="pb-3 text-[9px] font-black text-gray-400 uppercase tracking-widest sticky top-0 bg-white z-10">Jadwal / Subjek</th>
                            <th class="pb-3 text-[9px] font-black text-gray-400 uppercase tracking-widest text-center sticky top-0 bg-white z-10">Status</th>
                            <th class="pb-3 text-[9px] font-black text-gray-400 uppercase tracking-widest text-right sticky top-0 bg-white z-10">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50/50">
                        @forelse($events as $ev)
                        @php
                            $jadwalModel = $jadwals->firstWhere('jadwal_id', $ev['id']);
                            $isPastOrActive = false;
                            if ($jadwalModel) {
                                $isPastOrActive = $today >= \Carbon\Carbon::parse($jadwalModel->tanggal_mulai)->toDateString();
                            }
                            
                            $statusText = 'Mendatang';
                            $statusClass = 'bg-blue-50 text-blue-600 border border-blue-100';
                            if ($today >= $ev['extendedProps']['tanggal_mulai'] && $today <= $ev['extendedProps']['tanggal_selesai']) {
                                $statusText = 'Aktif';
                                $statusClass = 'bg-green-50 text-green-700 border border-green-100';
                            } elseif ($today > $ev['extendedProps']['tanggal_selesai']) {
                                $statusText = 'Berakhir';
                                $statusClass = 'bg-gray-50 text-gray-400 border border-gray-100';
                            }
                        @endphp
                        <tr class="schedule-item hover:bg-gray-50/50 transition-all cursor-pointer" 
                            data-id="{{ $ev['id'] }}" 
                            data-subjek="{{ strtolower($ev['title']) }}"
                            onclick="selectSchedule('{{ $ev['id'] }}')">
                            <td class="py-2.5 pr-2 text-[10px] font-bold text-gray-500 w-8 align-middle">
                                {{ $loop->iteration }}
                            </td>
                            <td class="py-2.5 pr-2">
                                <div class="min-w-0">
                                    <h4 class="text-[11px] font-bold text-gray-800 line-clamp-1 mb-0.5">{{ $ev['title'] }}</h4>
                                    <p class="text-[9px] text-gray-400 font-medium">
                                        {{ date('d M Y', strtotime($ev['extendedProps']['tanggal_mulai'])) }} - {{ date('d M Y', strtotime($ev['extendedProps']['tanggal_selesai'])) }}
                                    </p>
                                </div>
                            </td>
                            <td class="py-2.5 px-2 text-center align-middle">
                                <span class="inline-block px-2 py-0.5 text-[8px] font-black uppercase tracking-wider rounded-full {{ $statusClass }}">
                                    {{ $statusText }}
                                </span>
                            </td>
                            <td class="py-2.5 pl-2 text-right align-middle">
                                <div class="flex items-center justify-end gap-1.5" onclick="event.stopPropagation()">
                                    <!-- View -->
                                    <button onclick="selectSchedule('{{ $ev['id'] }}')" 
                                            title="Lihat Detail" 
                                            class="w-6 h-6 flex items-center justify-center rounded-lg bg-gray-50 hover:bg-gray-100 text-gray-500 hover:text-gray-700 border border-gray-100/50 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </button>
                                    
                                    <!-- Edit -->
                                    @if ($isPastOrActive)
                                        <button disabled 
                                                title="Jadwal sudah berjalan/selesai" 
                                                class="w-6 h-6 flex items-center justify-center rounded-lg bg-gray-50 text-gray-300 cursor-not-allowed border border-gray-100/50">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.83 20.013a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                            </svg>
                                        </button>
                                    @else
                                        <button onclick="openEditModal({
                                                    jadwal_id: '{{ $ev['id'] }}',
                                                    subjek: '{{ addslashes($ev['extendedProps']['subjek']) }}',
                                                    tanggal_mulai: '{{ $ev['extendedProps']['tanggal_mulai'] }}',
                                                    tanggal_selesai: '{{ $ev['extendedProps']['tanggal_selesai'] }}',
                                                    is_semua: {{ $ev['extendedProps']['is_semua'] }},
                                                    kelompoks: {!! json_encode($ev['extendedProps']['kelompoks']) !!}
                                                })" 
                                                title="Edit Jadwal" 
                                                class="w-6 h-6 flex items-center justify-center rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white border border-blue-100 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.83 20.013a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                            </svg>
                                        </button>
                                    @endif

                                    <!-- Delete -->
                                    @if ($isPastOrActive)
                                        <button disabled 
                                                title="Jadwal sudah berjalan/selesai" 
                                                class="w-6 h-6 flex items-center justify-center rounded-lg bg-gray-50 text-gray-300 cursor-not-allowed border border-gray-100/50">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.34 9m-4.72 0-.34-9m9.03-3.03-.05 12.4c0 .85-.68 1.54-1.53 1.54H7.9a1.53 1.53 0 0 1-1.53-1.54L6.3 5.98m-1.2 0H19.2M10 11h4M9 21h6" />
                                            </svg>
                                        </button>
                                    @elseif ($ev['extendedProps']['has_reports'] === 1)
                                        <button disabled 
                                                title="Jadwal memiliki laporan terkait" 
                                                class="w-6 h-6 flex items-center justify-center rounded-lg bg-gray-50 text-gray-300 cursor-not-allowed border border-gray-100/50">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.34 9m-4.72 0-.34-9m9.03-3.03-.05 12.4c0 .85-.68 1.54-1.53 1.54H7.9a1.53 1.53 0 0 1-1.53-1.54L6.3 5.98m-1.2 0H19.2M10 11h4M9 21h6" />
                                            </svg>
                                        </button>
                                    @else
                                        <button onclick="openDeleteModal('{{ $ev['id'] }}')" 
                                                title="Hapus Jadwal" 
                                                class="w-6 h-6 flex items-center justify-center rounded-lg bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-100 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.34 9m-4.72 0-.34-9m9.03-3.03-.05 12.4c0 .85-.68 1.54-1.53 1.54H7.9a1.53 1.53 0 0 1-1.53-1.54L6.3 5.98m-1.2 0H19.2M10 11h4M9 21h6" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-[10px] text-gray-400 font-medium">
                                Belum ada jadwal pelaporan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Legend Card --}}
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-5 shrink-0 space-y-4">
            <div>
                <h3 class="text-[9.5px] font-black text-[#1A3636] uppercase tracking-wider mb-3">Legenda Status</h3>
                <div class="flex flex-wrap gap-x-4 gap-y-2">
                    <div class="flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#4F6F52] border border-[#4F6F52]/20"></div>
                        <span class="text-[10px] font-bold text-gray-600">Aktif</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#185FA5] border border-[#185FA5]/20"></div>
                        <span class="text-[10px] font-bold text-gray-600">Mendatang</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#9CA3AF] border border-[#9CA3AF]/20"></div>
                        <span class="text-[10px] font-bold text-gray-600">Berakhir</span>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-100 pt-3.5 space-y-2.5">
                <h4 class="text-[9.5px] font-black text-[#1A3636] uppercase tracking-wider">Aturan Aksi Jadwal</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-[10px] leading-relaxed">
                    <div class="bg-blue-50/40 rounded-xl p-2.5 border border-blue-100/50">
                        <span class="font-bold text-blue-800 block mb-1">📝 Edit Jadwal:</span>
                        <ul class="list-disc pl-3 text-gray-600 space-y-0.5 font-medium">
                            <li><span class="font-bold text-green-700">Bisa:</span> Hanya jika status jadwal adalah <span class="font-bold text-[#185FA5]">Mendatang</span> (belum berjalan).</li>
                            <li><span class="font-bold text-red-700">Tidak Bisa:</span> Jika status sudah <span class="font-bold text-[#4F6F52]">Aktif</span> atau <span class="font-bold text-[#9CA3AF]">Berakhir</span>.</li>
                        </ul>
                    </div>
                    <div class="bg-red-50/40 rounded-xl p-2.5 border border-red-100/50">
                        <span class="font-bold text-red-800 block mb-1">🗑️ Hapus Jadwal:</span>
                        <ul class="list-disc pl-3 text-gray-600 space-y-0.5 font-medium">
                            <li><span class="font-bold text-green-700">Bisa:</span> Hanya jika status jadwal adalah <span class="font-bold text-[#185FA5]">Mendatang</span> DAN belum memiliki laporan.</li>
                            <li><span class="font-bold text-red-700">Tidak Bisa:</span> Jika status sudah <span class="font-bold text-[#4F6F52]">Aktif</span>/<span class="font-bold text-[#9CA3AF]">Berakhir</span>, atau jika sudah ada laporan dari kelompok.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DETAIL --}}
<div id="modalDetail" class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[3rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content border border-gray-100">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-black text-[#1A3636] uppercase tracking-wider text-sm">Detail Jadwal Pelaporan</h3>
            <button onclick="closeModal('modalDetail')" class="w-10 h-10 flex items-center justify-center rounded-2xl hover:bg-gray-100 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-start justify-between gap-3 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                <div class="min-w-0 flex-1">
                    <h4 id="detailSubjek" class="text-sm font-black text-[#1A3636] leading-tight break-words">Subjek Jadwal</h4>
                    <p class="text-[10px] text-gray-400 font-bold uppercase mt-1 tracking-wider">Subjek / Keterangan</p>
                </div>
                <span id="detailBadge" class="shrink-0 inline-block px-2.5 py-1 text-[9px] font-black uppercase tracking-wider rounded-full bg-gray-100 text-gray-600 border border-gray-200">Status</span>
            </div>

            <div class="space-y-3 text-xs">
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Mulai Pelaporan</span>
                    <span id="detailMulai" class="font-bold text-gray-700">Tanggal Mulai</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-gray-50">
                    <span class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Batas Akhir (Selesai)</span>
                    <span id="detailSelesai" class="font-bold text-gray-700">Tanggal Selesai</span>
                </div>
                <div class="flex flex-col gap-1 py-2">
                    <span class="text-gray-400 font-bold uppercase tracking-wider text-[9px] mb-1">Penerima Jadwal</span>
                    <div id="detailPenerima" class="font-bold text-[#4F6F52] bg-[#4F6F52]/5 border border-[#4F6F52]/10 rounded-xl p-3 leading-relaxed max-h-32 overflow-y-auto break-words font-medium">
                        Semua Kelompok Binaan
                    </div>
                </div>
            </div>

            {{-- Relative Time Info Banner --}}
            <div id="detailRelativeTime" class="text-xs font-bold text-amber-700 bg-amber-50 border border-amber-100 rounded-2xl p-4 leading-relaxed text-center">
                -
            </div>

            <div class="pt-2">
                <button type="button" onclick="closeModal('modalDetail')" class="w-full py-3 border border-red-500 text-red-500 font-bold uppercase tracking-widest text-xs rounded-xl hover:bg-red-50 transition-all text-center">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- OVERLAY --}}
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden bg-black/40 backdrop-blur-[2px] transition-opacity duration-300"></div>
    </div>
</div>

{{-- OVERLAY --}}
<div id="modalOverlay" class="fixed inset-0 z-[60] hidden bg-black/40 backdrop-blur-[2px] transition-opacity duration-300"></div>

{{-- MODAL TAMBAH --}}
<div id="modalTambah" class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[3rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-black text-[#1A3636] uppercase tracking-wider text-sm">Buat Jadwal Baru</h3>
            <button onclick="closeModal('modalTambah')" class="w-10 h-10 flex items-center justify-center rounded-2xl hover:bg-gray-100 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('seksi.jadwal.store') }}" method="POST" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Subjek / Keterangan</label>
                <input type="text" name="subjek" placeholder="Contoh: Pelaporan Triwulan I"
                    class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-sm transition-all">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Penerima Jadwal</label>
                <div class="flex rounded-xl overflow-hidden border border-gray-200">
                    <label class="flex-1 text-center py-2 text-xs font-bold cursor-pointer transition-all tambah-semua-lbl bg-[#4F6F52] text-white">
                        <input type="radio" name="is_semua" value="1" class="hidden tambah-semua-radio" checked onchange="toggleKelompokList('tambah', this.value)"> Semua Kelompok
                    </label>
                    <label class="flex-1 text-center py-2 text-xs font-bold cursor-pointer transition-all bg-gray-50 text-gray-500">
                        <input type="radio" name="is_semua" value="0" class="hidden tambah-pilih-radio" onchange="toggleKelompokList('tambah', this.value)"> Pilih Kelompok
                    </label>
                </div>
            </div>
            <div id="tambah_kelompok_list" class="hidden space-y-1.5 max-h-36 overflow-y-auto border border-gray-100 rounded-xl p-3 bg-gray-50">
                @foreach($kelompoks as $k)
                <label class="flex items-center gap-2 text-xs cursor-pointer hover:text-[#4F6F52]">
                    <input type="checkbox" name="kelompok_ids[]" value="{{ $k->kelompok_id }}" class="rounded text-[#4F6F52]">
                    <span>{{ $k->nama_usaha }}</span>
                </label>
                @endforeach
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" required
                    class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-sm transition-all">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" required
                    class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-sm transition-all">
            </div>
            <div class="pt-2 flex gap-3">
                <button type="button" onclick="closeModal('modalTambah')" class="flex-1 py-3 border border-red-500 text-red-500 font-bold uppercase tracking-widest text-xs rounded-xl hover:bg-red-50 transition-all">Batal</button>
                <button type="submit" class="flex-1 py-3 bg-[#4F6F52] hover:bg-[#1A3636] text-white font-black uppercase tracking-widest text-xs rounded-xl transition-all shadow-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div id="modalEdit" class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[3rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-black text-[#1A3636] uppercase tracking-wider text-sm">Edit Jadwal</h3>
            <button onclick="closeModal('modalEdit')" class="w-10 h-10 flex items-center justify-center rounded-2xl hover:bg-gray-100 transition-colors text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <form id="formEdit" action="" method="POST" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Subjek / Keterangan</label>
                <input type="text" name="subjek" id="edit_subjek" placeholder="Contoh: Pelaporan Triwulan I"
                    class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-sm transition-all">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Penerima Jadwal</label>
                <div class="flex rounded-xl overflow-hidden border border-gray-200" id="edit_penerima_toggle">
                    <label id="edit_lbl_semua" class="flex-1 text-center py-2 text-xs font-bold cursor-pointer transition-all bg-[#4F6F52] text-white">
                        <input type="radio" name="is_semua" value="1" id="edit_is_semua_1" class="hidden" onchange="toggleKelompokList('edit', this.value)"> Semua Kelompok
                    </label>
                    <label id="edit_lbl_pilih" class="flex-1 text-center py-2 text-xs font-bold cursor-pointer transition-all bg-gray-50 text-gray-500">
                        <input type="radio" name="is_semua" value="0" id="edit_is_semua_0" class="hidden" onchange="toggleKelompokList('edit', this.value)"> Pilih Kelompok
                    </label>
                </div>
            </div>
            <div id="edit_kelompok_list" class="hidden space-y-1.5 max-h-36 overflow-y-auto border border-gray-100 rounded-xl p-3 bg-gray-50">
                @foreach($kelompoks as $k)
                <label class="flex items-center gap-2 text-xs cursor-pointer hover:text-[#4F6F52]">
                    <input type="checkbox" name="kelompok_ids[]" value="{{ $k->kelompok_id }}" class="edit-kelompok-cb rounded text-[#4F6F52] focus:ring-[#4F6F52]" data-kelompok-id="{{ $k->kelompok_id }}">
                    <span>{{ $k->nama_usaha }}</span>
                </label>
                @endforeach
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="edit_tanggal_mulai" required
                    class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-sm transition-all">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="edit_tanggal_selesai" required
                    class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4F6F52]/20 focus:border-[#4F6F52] outline-none text-sm transition-all">
            </div>
            <div class="pt-2 flex gap-3">
                <button type="button" onclick="closeModal('modalEdit')" class="flex-1 py-3 border border-red-500 text-red-500 font-bold uppercase tracking-widest text-xs rounded-xl hover:bg-red-50 transition-all">Batal</button>
                <button type="button" onclick="confirmEdit()" class="flex-1 py-3 bg-[#4F6F52] hover:bg-[#1A3636] text-white font-black uppercase tracking-widest text-xs rounded-xl transition-all shadow-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- OVERLAY FOR CONFIRMATION --}}
<div id="modalConfirmOverlay" class="fixed inset-0 z-[75] hidden bg-black/30 backdrop-blur-[1px] transition-opacity duration-300"></div>

{{-- MODAL CONFIRM EDIT --}}
<div id="modalConfirmEdit" class="fixed inset-0 z-[80] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-sm rounded-[2.5rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content border border-gray-100">
        <div class="p-8 text-center">
            <div class="w-16 h-16 bg-green-50 text-[#4F6F52] rounded-2xl flex items-center justify-center mx-auto mb-4 border border-green-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Ubah Data Jadwal?</h3>
            <p class="text-xs text-gray-500 mb-6 font-medium leading-relaxed">Apakah Anda yakin ingin menyimpan perubahan data jadwal pelaporan ini?</p>
            <div class="flex gap-3">
                <button type="button" onclick="closeConfirmModal()"
                    class="flex-1 py-3 border border-red-500 text-red-500 font-bold uppercase tracking-widest text-xs rounded-xl hover:bg-red-50 transition-all">Batal</button>
                <button type="button" onclick="submitEditForm()"
                    class="flex-1 py-3 bg-[#4F6F52] hover:bg-[#1A3636] text-white font-black uppercase tracking-widest text-xs rounded-xl transition-all shadow-sm">Simpan</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DELETE --}}
<div id="modalDelete" class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-sm rounded-[3rem] shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="p-8 text-center">
            <div class="w-16 h-16 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-red-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 6h18M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Hapus Jadwal?</h3>
            <p class="text-xs text-gray-500 mb-6 font-medium leading-relaxed">Jadwal ini akan dihapus permanen dan tidak dapat dikembalikan.</p>
            <form id="formDelete" action="" method="POST" class="flex gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeModal('modalDelete')"
                    class="flex-1 py-3 border border-red-500 text-red-500 font-bold uppercase tracking-widest text-xs rounded-xl hover:bg-red-50 transition-all">Batal</button>
                <button type="submit"
                    class="flex-1 py-3 bg-red-600 text-white font-bold uppercase tracking-widest text-xs rounded-xl hover:bg-red-700 transition-all shadow-sm">Hapus</button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
function openModal(id) {
    const overlay = document.getElementById('modalOverlay');
    const modal   = document.getElementById(id);
    const content = modal.querySelector('.modal-content');
    overlay.classList.remove('hidden');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => {
        overlay.classList.add('opacity-100');
        content.classList.remove('scale-95','opacity-0');
        content.classList.add('scale-100','opacity-100');
    }, 10);
}

function closeModal(id) {
    const overlay = document.getElementById('modalOverlay');
    const modal   = document.getElementById(id);
    const content = modal.querySelector('.modal-content');
    content.classList.remove('scale-100','opacity-100');
    content.classList.add('scale-95','opacity-0');
    overlay.classList.remove('opacity-100');
    setTimeout(() => {
        overlay.classList.add('hidden');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 300);
}

function confirmEdit() {
    const form = document.getElementById('formEdit');
    if (form.reportValidity()) {
        const overlay = document.getElementById('modalConfirmOverlay');
        const modal   = document.getElementById('modalConfirmEdit');
        const content = modal.querySelector('.modal-content');
        
        overlay.classList.remove('hidden');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            overlay.classList.add('opacity-100');
            content.classList.remove('scale-95','opacity-0');
            content.classList.add('scale-100','opacity-100');
        }, 10);
    }
}

function closeConfirmModal() {
    const overlay = document.getElementById('modalConfirmOverlay');
    const modal   = document.getElementById('modalConfirmEdit');
    const content = modal.querySelector('.modal-content');
    
    content.classList.remove('scale-100','opacity-100');
    content.classList.add('scale-95','opacity-0');
    overlay.classList.remove('opacity-100');
    setTimeout(() => {
        overlay.classList.add('hidden');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 300);
}

function submitEditForm() {
    document.getElementById('formEdit').submit();
}

function toggleKelompokList(prefix, val) {
    const list = document.getElementById(prefix + '_kelompok_list');
    if (val === '0') { list.classList.remove('hidden'); }
    else { list.classList.add('hidden'); }
    if (prefix === 'edit') {
        document.getElementById('edit_lbl_semua').className = val === '1'
            ? 'flex-1 text-center py-2 text-xs font-bold cursor-pointer transition-all bg-[#4F6F52] text-white'
            : 'flex-1 text-center py-2 text-xs font-bold cursor-pointer transition-all bg-gray-50 text-gray-500';
        document.getElementById('edit_lbl_pilih').className = val === '0'
            ? 'flex-1 text-center py-2 text-xs font-bold cursor-pointer transition-all bg-[#4F6F52] text-white'
            : 'flex-1 text-center py-2 text-xs font-bold cursor-pointer transition-all bg-gray-50 text-gray-500';
    }
}

function openEditModal(jadwal) {
    document.getElementById('formEdit').action = `/seksi/jadwal/${jadwal.jadwal_id}`;
    document.getElementById('edit_subjek').value         = jadwal.subjek || '';
    document.getElementById('edit_tanggal_mulai').value   = jadwal.tanggal_mulai;
    document.getElementById('edit_tanggal_selesai').value = jadwal.tanggal_selesai;
    // Set is_semua
    const isSemua = jadwal.is_semua ? '1' : '0';
    document.getElementById(isSemua === '1' ? 'edit_is_semua_1' : 'edit_is_semua_0').checked = true;
    toggleKelompokList('edit', isSemua);
    // Set selected kelompoks
    document.querySelectorAll('.edit-kelompok-cb').forEach(cb => cb.checked = false);
    const kelompokIds = (jadwal.kelompoks || []).map(k => k.kelompok_id);
    kelompokIds.forEach(id => {
        const cb = document.querySelector(`.edit-kelompok-cb[data-kelompok-id="${id}"]`);
        if (cb) cb.checked = true;
    });
    openModal('modalEdit');
}

function openDeleteModal(id) {
    document.getElementById('formDelete').action = `/seksi/jadwal/${id}`;
    openModal('modalDelete');
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        ['modalTambah','modalEdit','modalDelete','modalDetail'].forEach(id => {
            const m = document.getElementById(id);
            if (m && !m.classList.contains('hidden')) closeModal(id);
        });
        const mConfirm = document.getElementById('modalConfirmEdit');
        if (mConfirm && !mConfirm.classList.contains('hidden')) closeConfirmModal();
    }
});

function getRelativeTimeDesc(mulaiStr, selesaiStr) {
    const todayVal = new Date();
    todayVal.setHours(0, 0, 0, 0);
    
    const start = new Date(mulaiStr);
    start.setHours(0, 0, 0, 0);
    
    const end = new Date(selesaiStr);
    end.setHours(0, 0, 0, 0);
    
    const diffTimeStart = start - todayVal;
    const diffDaysStart = Math.ceil(diffTimeStart / (1000 * 60 * 60 * 24));
    
    const diffTimeEnd = todayVal - end;
    const diffDaysEnd = Math.ceil(diffTimeEnd / (1000 * 60 * 60 * 24));
    
    if (todayVal >= start && todayVal <= end) {
        const diffTimeActive = end - todayVal;
        const diffDaysActive = Math.ceil(diffTimeActive / (1000 * 60 * 60 * 24));
        if (diffDaysActive === 0) {
            return "Sedang berlangsung (Berakhir hari ini)";
        }
        return `Sedang berlangsung (Berakhir dalam ${diffDaysActive} hari lagi)`;
    } else if (todayVal > end) {
        if (diffDaysEnd === 1) {
            return "Berakhir kemarin";
        } else if (diffDaysEnd < 30) {
            return `Berakhir ${diffDaysEnd} hari yang lalu`;
        } else {
            const months = Math.floor(diffDaysEnd / 30);
            if (months < 12) {
                return `Berakhir ${months} bulan yang lalu`;
            } else {
                const years = Math.floor(months / 12);
                return `Berakhir ${years} tahun yang lalu`;
            }
        }
    } else {
        if (diffDaysStart === 1) {
            return "Mulai besok";
        } else if (diffDaysStart < 30) {
            return `Mulai dalam ${diffDaysStart} hari lagi`;
        } else {
            const months = Math.floor(diffDaysStart / 30);
            return `Mulai dalam ${months} bulan lagi`;
        }
    }
}

// Global events reference for list/calendar interaction
var eventsList = {!! json_encode($events) !!};

function selectSchedule(id, openPopup = true) {
    const ev = eventsList.find(e => e.id === id);
    if (!ev) return;
    
    // Highlight list item
    document.querySelectorAll('.schedule-item').forEach(item => {
        item.classList.remove('bg-gray-50/70', 'font-medium');
    });
    const selectedItem = document.querySelector(`.schedule-item[data-id="${id}"]`);
    if (selectedItem) {
        selectedItem.classList.add('bg-gray-50/70', 'font-medium');
    }
    
    // Update modal content
    const props = ev.extendedProps;
    document.getElementById('detailSubjek').textContent = props.subjek || 'Jadwal Pelaporan';
    document.getElementById('detailMulai').textContent = formatDateStr(props.tanggal_mulai);
    document.getElementById('detailSelesai').textContent = formatDateStr(props.tanggal_selesai);
    
    // Badge status
    const badge = document.getElementById('detailBadge');
    const todayVal = new Date();
    const year = todayVal.getFullYear();
    const month = String(todayVal.getMonth() + 1).padStart(2, '0');
    const day = String(todayVal.getDate()).padStart(2, '0');
    const today = `${year}-${month}-${day}`;
    
    if (today >= props.tanggal_mulai && today <= props.tanggal_selesai) {
        badge.textContent = 'Aktif';
        badge.className = 'shrink-0 inline-block px-2.5 py-1 text-[9px] font-black uppercase tracking-wider rounded-full bg-green-50 text-green-700 border border-green-100';
    } else if (today > props.tanggal_selesai) {
        badge.textContent = 'Berakhir';
        badge.className = 'shrink-0 inline-block px-2.5 py-1 text-[9px] font-black uppercase tracking-wider rounded-full bg-gray-50 text-gray-400 border border-gray-100';
    } else {
        badge.textContent = 'Mendatang';
        badge.className = 'shrink-0 inline-block px-2.5 py-1 text-[9px] font-black uppercase tracking-wider rounded-full bg-blue-50 text-blue-600 border border-blue-100';
    }
    
    // Relative time description
    const relativeText = getRelativeTimeDesc(props.tanggal_mulai, props.tanggal_selesai);
    const relativeEl = document.getElementById('detailRelativeTime');
    relativeEl.textContent = relativeText;
    
    if (today >= props.tanggal_mulai && today <= props.tanggal_selesai) {
        relativeEl.className = 'text-xs font-bold text-green-700 bg-green-50 border border-green-100 rounded-2xl p-4 leading-relaxed text-center';
    } else if (today > props.tanggal_selesai) {
        relativeEl.className = 'text-xs font-bold text-gray-500 bg-gray-50 border border-gray-100 rounded-2xl p-4 leading-relaxed text-center';
    } else {
        relativeEl.className = 'text-xs font-bold text-blue-700 bg-blue-50 border border-blue-100 rounded-2xl p-4 leading-relaxed text-center';
    }
    
    // Penerima
    let penerimaText = 'Semua Kelompok Binaan';
    if (props.is_semua === 0 && props.kelompoks && props.kelompoks.length > 0) {
        penerimaText = props.kelompoks.map(k => k.nama_usaha).join(', ');
    }
    document.getElementById('detailPenerima').textContent = penerimaText;
    
    // Open modal if clicked by user (not initial auto-select on page load)
    if (openPopup) {
        openModal('modalDetail');
    }
    
    // Navigate calendar
    if (window.globalCalendar) {
        window.globalCalendar.gotoDate(props.tanggal_mulai);
    }
}

function formatDateStr(dateStr) {
    const d = new Date(dateStr);
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    return `${days[d.getDay()]}, ${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
}

document.addEventListener('DOMContentLoaded', function() {
    // Setup Search Filter
    const searchInput = document.getElementById('searchJadwal');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const q = e.target.value.toLowerCase().trim();
            document.querySelectorAll('.schedule-item').forEach(item => {
                const subjek = item.getAttribute('data-subjek');
                if (subjek.includes(q)) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        });
    }

    // Populate Year Dropdown dynamically
    const selectYear = document.getElementById('selectYear');
    if (selectYear) {
        const currentYear = new Date().getFullYear();
        for (let y = currentYear - 5; y <= currentYear + 5; y++) {
            const opt = document.createElement('option');
            opt.value = y;
            opt.textContent = y;
            selectYear.appendChild(opt);
        }
    }

    var calendarEl = document.getElementById('calendar');
    var eventsData = {!! json_encode($events) !!};
    
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'id',
        height: '100%',
        headerToolbar: false, // Hide native toolbar
        events: eventsData,
        selectable: true,
        selectMirror: true,
        datesSet: function(info) {
            const date = calendar.getDate();
            const currentMonth = date.getMonth();
            const currentYear = date.getFullYear();
            
            const monthSelect = document.getElementById('selectMonth');
            const yearSelect = document.getElementById('selectYear');
            if (monthSelect) monthSelect.value = currentMonth;
            if (yearSelect) yearSelect.value = currentYear;
        },
        select: function(info) {
            openModal('modalTambah');
            
            // Set start date
            document.querySelector('#modalTambah input[name="tanggal_mulai"]').value = info.startStr;
            
            // End date is exclusive in selection, subtract 1 day to make it inclusive for HTML date input.
            let endDate = new Date(info.endStr);
            endDate.setDate(endDate.getDate() - 1);
            
            // Format to YYYY-MM-DD
            let year = endDate.getFullYear();
            let month = String(endDate.getMonth() + 1).padStart(2, '0');
            let day = String(endDate.getDate()).padStart(2, '0');
            let endDateStr = `${year}-${month}-${day}`;
            
            document.querySelector('#modalTambah input[name="tanggal_selesai"]').value = endDateStr;
            
            calendar.unselect();
        },
        eventClick: function(info) {
            info.jsEvent.preventDefault();
            info.jsEvent.stopPropagation();
            
            const props = info.event.extendedProps || {};
            const jadwalObj = {
                jadwal_id: info.event.id,
                subjek: props.subjek || info.event.title || '',
                tanggal_mulai: props.tanggal_mulai || '',
                tanggal_selesai: props.tanggal_selesai || '',
                is_semua: props.is_semua !== undefined ? props.is_semua : 1,
                kelompoks: props.kelompoks || []
            };
            
            openEditModal(jadwalObj);
        }
    });
    
    window.globalCalendar = calendar;
    calendar.render();

    // Custom Navigation Button Listeners
    const prevBtn = document.getElementById('customPrevBtn');
    const nextBtn = document.getElementById('customNextBtn');
    const todayBtn = document.getElementById('customTodayBtn');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            calendar.prev();
        });
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            calendar.next();
        });
    }
    if (todayBtn) {
        todayBtn.addEventListener('click', function() {
            calendar.today();
        });
    }

    // Dropdown change listeners
    function updateCalendarDate() {
        const m = parseInt(document.getElementById('selectMonth').value);
        const y = parseInt(document.getElementById('selectYear').value);
        calendar.gotoDate(new Date(y, m, 1));
    }

    const selectMonth = document.getElementById('selectMonth');
    if (selectMonth) {
        selectMonth.addEventListener('change', updateCalendarDate);
    }
    if (selectYear) {
        selectYear.addEventListener('change', updateCalendarDate);
    }

    // Auto-select the first schedule on page load without showing popup modal
    if (eventsList && eventsList.length > 0) {
        selectSchedule(eventsList[0].id, false);
    }
});
</script>
@endpush
