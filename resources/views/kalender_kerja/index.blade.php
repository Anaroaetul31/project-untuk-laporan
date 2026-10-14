@extends('layouts.app')

@section('content')
<style>
    .kalender-main-flex {
        display: flex;
        flex-direction: row;
        gap: 24px;
        align-items: flex-start;
    }
    .kalender-left-col {
        width: 380px !important;
        max-width: 380px !important;
        flex-shrink: 0 !important;
    }
    .kalender-right-col {
        flex: 1 1 0% !important;
        min-width: 0 !important;
    }
    @media (max-width: 1023px) {
        .kalender-main-flex {
            flex-direction: column !important;
        }
        .kalender-left-col {
            width: 100% !important;
            max-width: 100% !important;
        }
    }
</style>

<div class="space-y-6 pb-12">
    <!-- Top Header Banner (Mirip Style Notifikasi dengan Nuansa Kalender Modern) -->
    <div class="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-start md:items-center space-x-3 sm:space-x-3.5">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100 shadow-sm">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-1.5 sm:gap-2">
                        <h1 class="text-lg sm:text-xl font-bold text-slate-800 tracking-tight leading-snug">Kalender & Agenda Kerja</h1>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-100 whitespace-nowrap">
                            Agenda Resmi Perusahaan
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Jadwal kegiatan operasional, pertemuan penting, deadline proyek, serta hari libur nasional perusahaan.
                    </p>
                </div>
            </div>

            <!-- Month Navigator -->
            <div class="flex items-center justify-between md:justify-start space-x-2 w-full md:w-auto bg-slate-50 p-1.5 rounded-xl border border-slate-200">
                <a href="{{ route('kalender.kerja', ['month' => $prevMonth->month, 'year' => $prevMonth->year]) }}" 
                   class="p-2 text-slate-500 hover:text-slate-800 hover:bg-white rounded-lg transition-all shadow-none hover:shadow-sm" 
                   title="Bulan Sebelumnya ({{ $prevMonth->locale('id')->isoFormat('MMMM Y') }})">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>

                <div class="px-3 py-1 text-center min-w-[130px] flex-1 md:flex-initial">
                    <span class="text-xs font-extrabold text-slate-800 block leading-tight">
                        {{ $currentDate->locale('id')->isoFormat('MMMM Y') }}
                    </span>
                    <span class="text-[9px] font-medium text-slate-400 block">
                        {{ $totalSemuaEvent }} Jadwal Terdaftar
                    </span>
                </div>

                <a href="{{ route('kalender.kerja', ['month' => $nextMonth->month, 'year' => $nextMonth->year]) }}" 
                   class="p-2 text-slate-500 hover:text-slate-800 hover:bg-white rounded-lg transition-all shadow-none hover:shadow-sm" 
                   title="Bulan Selanjutnya ({{ $nextMonth->locale('id')->isoFormat('MMMM Y') }})">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>

                @if($year != date('Y') || $month != date('n'))
                    <a href="{{ route('kalender.kerja') }}" 
                       class="text-[10px] font-bold text-emerald-700 bg-emerald-100 hover:bg-emerald-200 px-2.5 py-1.5 rounded-lg transition-colors ml-1 whitespace-nowrap">
                        Bulan Ini
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- 4 Summary Metric Cards (Sesuai Gaya Notifikasi & Dashboard) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
        <!-- Metric 1: Agenda Kegiatan -->
        <div class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200 shadow-sm flex items-center justify-between">
            <div class="min-w-0 pr-1 sm:pr-2">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1 truncate">Agenda & Kegiatan</span>
                <div class="flex items-baseline space-x-1.5">
                    <span class="text-xl sm:text-2xl font-black text-slate-800">{{ $totalAgendaBulanIni }}</span>
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-500">Jadwal</span>
                </div>
                <span class="text-[9px] sm:text-[10px] text-emerald-600 font-medium mt-1 block truncate">Rapat & acara kantor</span>
            </div>
            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100/60 shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
            </div>
        </div>

        <!-- Metric 2: Hari Libur & Cuti Bersama -->
        <div class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200 shadow-sm flex items-center justify-between">
            <div class="min-w-0 pr-1 sm:pr-2">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1 truncate">Libur Nasional</span>
                <div class="flex items-baseline space-x-1.5">
                    <span class="text-xl sm:text-2xl font-black text-rose-600">{{ $totalLiburBulanIni }}</span>
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-500">Hari</span>
                </div>
                <span class="text-[9px] sm:text-[10px] text-rose-500 font-medium mt-1 block truncate">Libur resmi kantor</span>
            </div>
            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center border border-rose-100/60 shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <!-- Metric 3: Agenda Terdekat -->
        <div class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200 shadow-sm flex items-center justify-between">
            <div class="min-w-0 pr-1 sm:pr-2">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1 truncate">Agenda Terdekat</span>
                <h4 class="text-xs font-bold text-slate-800 truncate" title="{{ $upcomingEvent['judul'] ?? 'Tidak ada agenda' }}">
                    {{ $upcomingEvent['judul'] ?? 'Belum ada' }}
                </h4>
                <span class="text-[9px] sm:text-[10px] text-amber-600 font-medium mt-1 block truncate">
                    @if($upcomingEvent)
                        {{ $upcomingEvent['tanggal_formatted'] }}
                    @else
                        Semua selesai
                    @endif
                </span>
            </div>
            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100/60 shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <!-- Metric 4: Jam Kerja Operasional -->
        <div class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200 shadow-sm flex items-center justify-between">
            <div class="min-w-0 pr-1 sm:pr-2">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1 truncate">Jam Kantor</span>
                <span class="text-xs sm:text-sm font-extrabold text-slate-800 block truncate">08:00 - 16:00</span>
                <span class="text-[9px] sm:text-[10px] text-slate-400 font-medium mt-1 block truncate">
                    {{ $setting ? $setting->nama_kantor : 'CV Akses Digital' }}
                </span>
            </div>
            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100/60 shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Main Section: Grid Kalender Interaktif (Kiri) & Feed Agenda (Kanan) -->
    <div class="kalender-main-flex">
        
        <!-- Kolom Kiri: Kalender Bulan Ini -->
        <div class="kalender-left-col w-full bg-white rounded-2xl p-4 sm:p-6 border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Kalender {{ $currentDate->locale('id')->isoFormat('MMMM Y') }}</h3>
                    <p class="text-[11px] text-slate-400">Klik tanggal untuk memfilter agenda</p>
                </div>
                <button type="button" onclick="filterAgendaByDate(null)" 
                        id="resetFilterBtn" 
                        class="text-[11px] font-semibold text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1 rounded-lg transition-colors whitespace-nowrap">
                    Semua Tanggal
                </button>
            </div>

            <!-- Nama Hari -->
            <div class="grid grid-cols-7 text-center text-[10px] sm:text-[11px] font-bold text-slate-400 py-1">
                <span class="text-rose-500">Min</span>
                <span>Sen</span>
                <span>Sel</span>
                <span>Rab</span>
                <span>Kam</span>
                <span>Jum</span>
                <span class="text-rose-500">Sab</span>
            </div>

            <!-- Hari Grid -->
            @php
                $startOfMonth = $currentDate->copy()->startOfMonth();
                $endOfMonth = $currentDate->copy()->endOfMonth();
                $startDayOfWeek = $startOfMonth->dayOfWeek; // 0 (Sun) - 6 (Sat)
                $daysInMonth = $currentDate->daysInMonth;
                $todayDateStr = date('Y-m-d');
            @endphp

            <div class="grid grid-cols-7 gap-1 sm:gap-1.5 text-center text-xs">
                <!-- Leading Trailing Cells from Prev Month -->
                @for($i = $startDayOfWeek; $i > 0; $i--)
                    @php
                        $prevDayNum = $currentDate->copy()->subMonth()->daysInMonth - $i + 1;
                    @endphp
                    <div class="h-9 sm:h-10 rounded-xl bg-slate-50/30 text-slate-300 flex items-center justify-center font-medium text-[11px] sm:text-xs select-none">
                        {{ $prevDayNum }}
                    </div>
                @endfor

                <!-- Days in Month -->
                @for($d = 1; $d <= $daysInMonth; $d++)
                    @php
                        $cellDate = $currentDate->copy()->day($d);
                        $dateStr = $cellDate->toDateString();
                        $isToday = ($dateStr === $todayDateStr);
                        $hasEvent = in_array($dateStr, $activeDates);
                        $isHoliday = in_array($dateStr, $holidayDates);
                        $dayOfWeek = $cellDate->dayOfWeek;
                        $isWeekend = ($dayOfWeek === 0 || $dayOfWeek === 6);
                    @endphp
                    <button type="button" 
                            data-date="{{ $dateStr }}" 
                            onclick="filterAgendaByDate('{{ $dateStr }}')"
                            class="cal-day-cell group relative h-9 sm:h-10 rounded-xl flex flex-col items-center justify-center font-bold text-[11px] sm:text-xs transition-all duration-150
                            {{ $isToday ? 'bg-emerald-600 text-white shadow-md shadow-emerald-700/20' : ($isHoliday ? 'bg-rose-50 text-rose-600 hover:bg-rose-100' : ($isWeekend ? 'bg-slate-50/70 text-rose-500 hover:bg-slate-100' : 'text-slate-700 hover:bg-slate-100')) }}
                            hover:scale-105 active:scale-95">
                        
                        <span class="leading-none select-none">{{ $d }}</span>

                        <!-- Event Dot Indicator -->
                        <div class="flex items-center space-x-0.5 mt-1 h-1.5">
                            @if($hasEvent)
                                @if($isHoliday)
                                    <span class="w-1.5 h-1.5 rounded-full {{ $isToday ? 'bg-white ring-1 ring-emerald-600' : 'bg-rose-500' }}"></span>
                                @else
                                    <span class="w-1.5 h-1.5 rounded-full {{ $isToday ? 'bg-white' : 'bg-emerald-500' }}"></span>
                                @endif
                            @endif
                        </div>
                    </button>
                @endfor

                <!-- Trailing Cells for Next Month -->
                @php
                    $totalRendered = $startDayOfWeek + $daysInMonth;
                    $trailingEmpty = (7 - ($totalRendered % 7)) % 7;
                @endphp
                @for($t = 1; $t <= $trailingEmpty; $t++)
                    <div class="h-9 sm:h-10 rounded-xl bg-slate-50/30 text-slate-300 flex items-center justify-center font-medium text-[11px] sm:text-xs select-none">
                        {{ $t }}
                    </div>
                @endfor
            </div>

            <!-- Legend Info -->
            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[10px] text-slate-500">
                <div class="flex items-center space-x-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Agenda Perusahaan</span>
                </div>
                <div class="flex items-center space-x-1.5">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span>Libur Resmi</span>
                </div>
                <div class="flex items-center space-x-1.5">
                    <span class="w-2.5 h-2.5 rounded bg-emerald-600"></span>
                    <span>Hari Ini</span>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Feed Agenda & Detail -->
        <div class="kalender-right-col w-full space-y-4">
            <!-- Filter Bar & Search -->
            <div class="bg-white rounded-2xl p-3.5 sm:p-4 border border-slate-200 shadow-sm flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                <!-- Category Tabs (Horizontal touch scrollable on mobile) -->
                <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto pb-1 md:pb-0 scrollbar-none" style="-webkit-overflow-scrolling: touch;">
                    <button type="button" onclick="setCategoryFilter('all')" class="cat-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold transition-colors bg-emerald-600 text-white whitespace-nowrap shrink-0" data-cat="all">
                        Semua
                    </button>
                    <button type="button" onclick="setCategoryFilter('rapat')" class="cat-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors whitespace-nowrap shrink-0" data-cat="rapat">
                        Rapat
                    </button>
                    <button type="button" onclick="setCategoryFilter('kegiatan')" class="cat-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors whitespace-nowrap shrink-0" data-cat="kegiatan">
                        Kegiatan
                    </button>
                    <button type="button" onclick="setCategoryFilter('libur')" class="cat-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors whitespace-nowrap shrink-0" data-cat="libur">
                        Libur Resmi
                    </button>
                    <button type="button" onclick="setCategoryFilter('deadline')" class="cat-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors whitespace-nowrap shrink-0" data-cat="deadline">
                        Deadline
                    </button>
                </div>

                <!-- Live Search Box -->
                <div class="relative w-full md:w-[220px] shrink-0">
                    <input type="text" id="searchAgendaInput" onkeyup="filterAgendas()" placeholder="Cari kegiatan..." class="w-full bg-slate-50 border border-slate-200 rounded-xl text-xs px-3 py-2 pl-8 focus:ring-emerald-500 focus:border-emerald-500 transition-all placeholder:text-slate-400">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <!-- Filter Status Indicator -->
            <div id="filterStatusBadge" class="hidden items-center justify-between bg-emerald-50 text-emerald-800 px-4 py-2 rounded-xl border border-emerald-100 text-xs">
                <span id="filterStatusText" class="font-medium">Menampilkan agenda tanggal: -</span>
                <button type="button" onclick="filterAgendaByDate(null)" class="text-xs font-bold text-emerald-700 hover:underline">Hapus Filter</button>
            </div>

            <!-- List Item Agenda Container (Sesuai Gaya Notifikasi) -->
            <div id="agendaCardsContainer" class="space-y-3">
                @forelse($items as $item)
                    @php
                        $badgeBg = 'bg-blue-50 text-blue-700 border-blue-200';
                        $accentBorder = 'border-l-blue-500';
                        $iconBg = 'bg-blue-100 text-blue-600';

                        if($item['kategori'] === 'kegiatan') {
                            $badgeBg = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                            $accentBorder = 'border-l-emerald-500';
                            $iconBg = 'bg-emerald-100 text-emerald-600';
                        } elseif($item['kategori'] === 'libur') {
                            $badgeBg = 'bg-rose-50 text-rose-700 border-rose-200';
                            $accentBorder = 'border-l-rose-500';
                            $iconBg = 'bg-rose-100 text-rose-600';
                        } elseif($item['kategori'] === 'deadline') {
                            $badgeBg = 'bg-amber-50 text-amber-700 border-amber-200';
                            $accentBorder = 'border-l-amber-500';
                            $iconBg = 'bg-amber-100 text-amber-600';
                        }
                    @endphp
                    
                    <div class="agenda-item-card bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 hover:border-emerald-300 hover:shadow-md transition-all duration-200 border-l-4 {{ $accentBorder }}"
                         data-date="{{ $item['tanggal'] }}"
                         data-category="{{ $item['kategori'] }}"
                         data-title="{{ strtolower($item['judul']) }}"
                         data-desc="{{ strtolower($item['deskripsi'] ?? '') }}">
                        
                        <div class="flex items-start justify-between gap-2.5 sm:gap-3 mb-2">
                            <div class="flex items-start space-x-2.5 sm:space-x-3 min-w-0">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl {{ $iconBg }} flex items-center justify-center shrink-0">
                                    @if($item['kategori'] === 'libur')
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @elseif($item['kategori'] === 'rapat')
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    @elseif($item['kategori'] === 'deadline')
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @else
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-xs sm:text-sm font-bold text-slate-800 leading-snug break-words">{{ $item['judul'] }}</h4>
                                    <div class="flex flex-wrap items-center gap-y-1 gap-x-2 text-[10px] sm:text-[11px] text-slate-500 mt-1">
                                        <span class="flex items-center font-semibold text-slate-700">
                                            <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 mr-1 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            {{ $item['tanggal_formatted'] }}
                                        </span>
                                        <span>&bull;</span>
                                        <span class="flex items-center text-slate-600 font-mono">
                                            <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 mr-1 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            {{ $item['waktu'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <span class="text-[9px] sm:text-[10px] font-extrabold px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full uppercase tracking-wider border whitespace-nowrap {{ $badgeBg }} shrink-0">
                                {{ $item['kategori'] }}
                            </span>
                        </div>

                        @if(!empty($item['deskripsi']))
                            <div class="mt-2 text-xs text-slate-600 bg-slate-50/60 p-2.5 sm:p-3 rounded-xl border border-slate-100">
                                {{ $item['deskripsi'] }}
                            </div>
                        @endif

                        <div class="mt-3 pt-2.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-1 text-[9px] sm:text-[10px] text-slate-400">
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Diterbitkan: <strong class="ml-1 text-slate-600 font-semibold">{{ $item['created_by'] }}</strong>
                            </span>
                            <span class="text-slate-400">Agenda Terverifikasi</span>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl p-10 border border-dashed border-slate-200 text-center">
                        <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Tidak Ada Agenda Terjadwal</h4>
                        <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Belum ada agenda resmi atau hari libur pada bulan {{ $currentDate->isoFormat('MMMM Y') }}.</p>
                    </div>
                @endforelse

                <!-- No Results State After JS Filter -->
                <div id="noResultsState" class="hidden bg-white rounded-2xl p-10 border border-dashed border-slate-200 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="text-sm font-bold text-slate-700">Tidak Ada Agenda yang Sesuai</h4>
                    <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Coba gunakan filter lain atau klik tombol "Semua Tanggal" untuk melihat seluruh jadwal.</p>
                    <button type="button" onclick="resetAllFilters()" class="mt-4 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-sm transition-all">
                        Reset Semua Filter
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
    let activeDateFilter = null;
    let activeCategoryFilter = 'all';

    function setCategoryFilter(category) {
        activeCategoryFilter = category;
        
        // Update button styles
        document.querySelectorAll('.cat-filter-btn').forEach(btn => {
            if (btn.dataset.cat === category) {
                btn.className = 'cat-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold transition-colors bg-emerald-600 text-white';
            } else {
                btn.className = 'cat-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors';
            }
        });

        filterAgendas();
    }

    function filterAgendaByDate(dateStr) {
        activeDateFilter = dateStr;

        // Update calendar grid active states
        document.querySelectorAll('.cal-day-cell').forEach(cell => {
            if (dateStr && cell.dataset.date === dateStr) {
                cell.classList.add('ring-2', 'ring-emerald-500', 'ring-offset-2');
            } else {
                cell.classList.remove('ring-2', 'ring-emerald-500', 'ring-offset-2');
            }
        });

        // Update badge filter text
        const badgeEl = document.getElementById('filterStatusBadge');
        const textEl = document.getElementById('filterStatusText');
        if (dateStr) {
            const parts = dateStr.split('-');
            badgeEl.classList.remove('hidden');
            badgeEl.classList.add('flex');
            textEl.textContent = `Menampilkan agenda untuk tanggal: ${parts[2]}/${parts[1]}/${parts[0]}`;
        } else {
            badgeEl.classList.add('hidden');
            badgeEl.classList.remove('flex');
        }

        filterAgendas();
    }

    function filterAgendas() {
        const searchQuery = (document.getElementById('searchAgendaInput')?.value || '').trim().toLowerCase();
        const cards = document.querySelectorAll('.agenda-item-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const cardDate = card.dataset.date;
            const cardCategory = card.dataset.category;
            const cardTitle = card.dataset.title;
            const cardDesc = card.dataset.desc;

            let matchesDate = true;
            if (activeDateFilter) {
                matchesDate = (cardDate === activeDateFilter);
            }

            let matchesCat = true;
            if (activeCategoryFilter !== 'all') {
                matchesCat = (cardCategory === activeCategoryFilter);
            }

            let matchesSearch = true;
            if (searchQuery) {
                matchesSearch = cardTitle.includes(searchQuery) || cardDesc.includes(searchQuery);
            }

            if (matchesDate && matchesCat && matchesSearch) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const noResults = document.getElementById('noResultsState');
        if (noResults) {
            if (visibleCount === 0 && cards.length > 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        }
    }

    function resetAllFilters() {
        activeDateFilter = null;
        activeCategoryFilter = 'all';
        if (document.getElementById('searchAgendaInput')) {
            document.getElementById('searchAgendaInput').value = '';
        }
        setCategoryFilter('all');
        filterAgendaByDate(null);
    }
</script>
@endpush
@endsection
