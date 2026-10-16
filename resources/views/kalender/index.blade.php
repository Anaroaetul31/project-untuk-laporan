@extends('layouts.app')

@section('content')
<div class="space-y-4 sm:space-y-6">
    <!-- Welcome Banner (Matched with Dashboard) -->
    <div class="relative bg-[#11763e] rounded-2xl p-4 sm:p-8 overflow-hidden shadow-lg mb-4 sm:mb-6">
        <!-- Animated Decorative Squares (Desktop only to prevent awkward overlaps on mobile) -->
        <div class="banner-sq-1 hidden sm:block absolute top-6 right-[340px] w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-2 hidden sm:block absolute top-14 right-[240px] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-3 hidden sm:block absolute bottom-6 right-[420px] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-4 hidden sm:block absolute bottom-10 right-[180px] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-40 -right-24 w-[600px] h-[600px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="hidden sm:block absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none"></div>
        <div class="banner-circle-pulse absolute -bottom-56 left-1/4 w-[560px] h-[560px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>
        <div class="sm:hidden absolute -top-12 -right-12 w-44 h-44 rounded-full bg-white/10 blur-xl pointer-events-none"></div>

        <!-- Top Badge -->
        <div class="relative z-10 mb-2.5 sm:mb-5">
            <span class="bg-black/25 text-emerald-50 px-2.5 py-0.5 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide inline-flex items-center whitespace-nowrap">
                <span class="sm:hidden">Semester {{ now()->month <= 6 ? 1 : 2 }} &bull; Th {{ now()->year }}</span>
                <span class="hidden sm:inline">Tahun Operasional {{ now()->year }} &bull; Periode Semester {{ now()->month <= 6 ? 1 : 2 }}</span>
            </span>
        </div>

        <div class="relative z-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-4 w-full">
            <!-- Left Side -->
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-xl sm:text-3xl lg:text-[32px] font-extrabold text-white mb-1.5 sm:mb-2 tracking-tight leading-tight">Kalender & Jadwal Kerja</h1>
                <div class="text-emerald-50/90 text-xs sm:text-[13px] font-normal leading-relaxed max-w-xl">
                    Pantau agenda, cuti, hari libur nasional, dan sinkronkan jadwal kerja efektif periode {{ $now->locale('id')->translatedFormat('F Y') }}.
                </div>
            </div>

            <!-- Right Side: Action Buttons -->
            <div class="shrink-0 flex items-center space-x-2 w-full sm:w-auto mt-1 sm:mt-0">
                <button type="button" onclick="openSyncModal()" class="flex-1 sm:flex-initial inline-flex items-center justify-center space-x-1.5 sm:space-x-2 bg-white/15 hover:bg-white/25 active:bg-white/30 text-white border border-white/20 px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl text-xs font-bold transition-all shadow-sm cursor-pointer group">
                    <svg class="w-3.5 h-3.5 text-emerald-200 group-hover:rotate-180 transition-transform duration-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span>Sinkron Jadwal</span>
                </button>
                <button type="button" onclick="openManagerAgendaModal()" class="flex-1 sm:flex-initial px-3 sm:px-4 py-2 sm:py-2.5 bg-white text-[#11763e] hover:bg-emerald-50 active:bg-emerald-100 font-bold text-xs rounded-xl inline-flex items-center justify-center space-x-1.5 sm:space-x-2 transition-all shadow-md group border border-white/20 cursor-pointer">
                    <svg class="w-4 h-4 text-[#11763e] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Tambah Agenda</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 4 Info Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
        <!-- Card 1 -->
        <div class="bg-white rounded-2xl p-3 sm:p-5 border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="flex justify-between items-start mb-2 sm:mb-4">
                <div class="min-w-0 pr-1">
                    <h3 class="text-[9px] sm:text-xs font-bold tracking-wider sm:tracking-widest text-slate-400 uppercase mb-0.5 truncate">Sedang Cuti</h3>
                    <div class="flex items-baseline space-x-1">
                        <span class="text-xl sm:text-3xl font-extrabold text-slate-800 leading-none">{{ $totalCutiIzin }}</span>
                        <span class="text-[10px] sm:text-sm font-semibold text-slate-500">Orang</span>
                    </div>
                </div>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center border border-amber-100/50 shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="flex items-center justify-between text-[9px] sm:text-[11px] font-medium pt-1.5 sm:pt-2 border-t border-slate-50">
                <span class="text-slate-500 truncate mr-1">{{ $totalCutiIzin > 0 ? $cutiTahunanCount . ' Cuti' : 'Semua hadir' }}</span>
                <span class="px-1.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-bold shrink-0 text-[8px] sm:text-[10px]">{{ $totalCutiIzin > 0 ? 'Cuti' : 'Aman' }}</span>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-2xl p-3 sm:p-5 border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="flex justify-between items-start mb-2 sm:mb-4">
                <div class="min-w-0 pr-1">
                    <h3 class="text-[9px] sm:text-xs font-bold tracking-wider sm:tracking-widest text-slate-400 uppercase mb-0.5 truncate">Hari Libur</h3>
                    <div class="flex items-baseline space-x-1">
                        <span class="text-xl sm:text-3xl font-extrabold text-slate-800 leading-none">{{ $liburCount }}</span>
                        <span class="text-[10px] sm:text-sm font-semibold text-slate-500">Hari</span>
                    </div>
                </div>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center border border-rose-100/50 shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <div class="flex items-center justify-between text-[9px] sm:text-[11px] font-medium pt-1.5 sm:pt-2 border-t border-slate-50">
                <span class="text-slate-500 truncate mr-1">{{ $upcomingHolidays->first()->shift_name ?? 'Tidak ada libur' }}</span>
                <span class="px-1.5 py-0.5 rounded-md bg-rose-50 text-rose-600 font-bold shrink-0 text-[8px] sm:text-[10px]">{{ $upcomingHolidays->count() > 0 ? 'Libur' : '-' }}</span>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-2xl p-3 sm:p-5 border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="flex justify-between items-start mb-2 sm:mb-4">
                <div class="min-w-0 pr-1">
                    <h3 class="text-[9px] sm:text-xs font-bold tracking-wider sm:tracking-widest text-slate-400 uppercase mb-0.5 truncate">Tugas Khusus</h3>
                    <div class="flex items-baseline space-x-1">
                        <span class="text-xl sm:text-3xl font-extrabold text-slate-800 leading-none">{{ $shiftCount }}</span>
                        <span class="text-[10px] sm:text-sm font-semibold text-slate-500">Staf</span>
                    </div>
                </div>
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center border border-blue-100/50 shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
            </div>
            <div class="flex items-center justify-between text-[9px] sm:text-[11px] font-medium pt-1.5 sm:pt-2 border-t border-slate-50">
                <span class="text-slate-500 truncate mr-1">{{ $shiftCount > 0 ? 'Ada jadwal' : 'Tidak ada' }}</span>
                <span class="px-1.5 py-0.5 rounded-md bg-blue-50 text-blue-600 font-bold shrink-0 text-[8px] sm:text-[10px]">{{ $shiftCount > 0 ? 'Aktif' : '-' }}</span>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-2xl p-3 sm:p-5 border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="flex justify-between items-start mb-2 sm:mb-4">
                <div class="min-w-0 pr-1">
                    <h3 class="text-[9px] sm:text-xs font-bold tracking-wider sm:tracking-widest text-slate-400 uppercase mb-0.5 truncate">Sisa Cuti</h3>
                    <div class="flex items-baseline space-x-1">
                        <span class="text-xl sm:text-3xl font-extrabold text-slate-800 leading-none">{{ $sisaCuti }}</span>
                        <span class="text-[10px] sm:text-sm font-semibold text-slate-500">/ {{ $totalCuti }} H</span>
                    </div>
                </div>
                <div class="relative w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center shrink-0">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                        <path class="text-slate-100" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        <path class="text-emerald-500" stroke-width="3" stroke-dasharray="{{ $persenCuti }}, 100" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                    </svg>
                    <span class="absolute text-[8px] sm:text-[9px] font-bold text-slate-700">{{ $persenCuti }}%</span>
                </div>
            </div>
            <div class="flex items-center justify-between text-[9px] sm:text-[11px] font-medium pt-1.5 sm:pt-2 border-t border-slate-50">
                <span class="text-slate-500 truncate mr-1">Tahun {{ date('Y') }}</span>
                <a href="{{ route('cuti.index') }}" class="px-1.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-bold shrink-0 text-[8px] sm:text-[10px] hover:bg-emerald-100 transition-colors flex items-center gap-0.5">Ajukan &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Main Content Area: Calendar (Left) & Sidebars (Right) -->
    <div class="flex flex-col lg:flex-row gap-4 sm:gap-6">
        
        <!-- Left: Calendar Section -->
        <div class="lg:w-[70%] bg-white rounded-2xl sm:rounded-[24px] border border-slate-100 shadow-sm p-3.5 sm:p-6 overflow-hidden flex flex-col">
            
            <!-- Calendar Header Tools -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-5 sm:mb-6 gap-3.5 sm:gap-4">
                <div class="flex items-center space-x-3 sm:space-x-4">
                    @php
                        $prevMonth = $now->copy()->subMonth();
                        $nextMonth = $now->copy()->addMonth();
                    @endphp
                    <div class="flex border border-slate-200 rounded-lg overflow-hidden shrink-0 shadow-2xs">
                        <a href="{{ route('kalender', ['month' => $prevMonth->month, 'year' => $prevMonth->year]) }}" class="px-2.5 sm:px-3 py-1.5 bg-slate-50 hover:bg-slate-100 text-slate-500 transition-colors flex items-center justify-center" title="Bulan Sebelumnya">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </a>
                        <a href="{{ route('kalender', ['month' => $nextMonth->month, 'year' => $nextMonth->year]) }}" class="px-2.5 sm:px-3 py-1.5 bg-slate-50 hover:bg-slate-100 text-slate-500 border-l border-slate-200 transition-colors flex items-center justify-center" title="Bulan Selanjutnya">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-xl font-bold text-slate-800 leading-tight">{{ $now->locale('id')->translatedFormat('F Y') }}</h2>
                        <p class="text-[10px] sm:text-xs text-slate-500 leading-tight">Tersinkronisasi Database Jadwal</p>
                    </div>
                </div>

                <!-- 4 View Tabs -->
                <div class="grid grid-cols-4 sm:flex bg-slate-100 p-1 rounded-xl text-xs sm:text-sm font-semibold w-full sm:w-auto gap-1">
                    <button id="tab-bulan" onclick="switchTab('bulan')" class="tab-btn px-2 sm:px-4 py-1.5 bg-white text-emerald-700 rounded-lg shadow-sm font-bold text-center">Bulan</button>
                    <button id="tab-minggu" onclick="switchTab('minggu')" class="tab-btn px-2 sm:px-4 py-1.5 text-slate-500 hover:text-slate-700 rounded-lg text-center">Minggu</button>
                    <button id="tab-agenda" onclick="switchTab('agenda')" class="tab-btn px-2 sm:px-4 py-1.5 text-slate-500 hover:text-slate-700 rounded-lg text-center">Agenda</button>
                    <button id="tab-hari-ini" onclick="switchTab('hari-ini')" class="tab-btn px-2 sm:px-4 py-1.5 border border-slate-200 text-slate-700 bg-white rounded-lg text-center">Hari Ini</button>
                </div>
            </div>

            <!-- Category Filters -->
            <div class="flex items-center space-x-2 sm:space-x-2.5 mb-4 sm:mb-6 overflow-x-auto pb-1.5 sm:pb-2 scrollbar-hide text-xs font-bold" id="category-filter-bar">
                <span class="text-slate-400 mr-2 tracking-wider text-[11px] font-extrabold uppercase select-none shrink-0">FILTER KATEGORI:</span>
                
                <button type="button" onclick="filterCategory('semua')" id="btn-cat-semua" class="cat-pill bg-slate-800 text-white border-slate-800 shadow-sm shrink-0">
                    Semua ({{ $filterSemua }})
                </button>
                
                <button type="button" onclick="filterCategory('cuti-tahunan')" id="btn-cat-cuti-tahunan" class="cat-pill bg-emerald-50/70 text-emerald-700 border-emerald-200/80 hover:bg-emerald-100/60 shrink-0">
                    <span class="cat-dot bg-emerald-500"></span>
                    <span>Cuti Tahunan ({{ $filterCutiTahunan }})</span>
                </button>
                
                <button type="button" onclick="filterCategory('izin-sakit')" id="btn-cat-izin-sakit" class="cat-pill bg-amber-50/70 text-amber-700 border-amber-200/80 hover:bg-amber-100/60 shrink-0">
                    <span class="cat-dot bg-amber-500"></span>
                    <span>Izin Sakit ({{ $filterIzinSakit }})</span>
                </button>
                
                <button type="button" onclick="filterCategory('libur-nasional')" id="btn-cat-libur-nasional" class="cat-pill bg-rose-50/70 text-rose-700 border-rose-200/80 hover:bg-rose-100/60 shrink-0">
                    <span class="cat-dot bg-rose-500"></span>
                    <span>Libur Nasional ({{ $filterLibur }})</span>
                </button>

                @if($filterCutiLainnya > 0)
                <button type="button" onclick="filterCategory('cuti-lainnya')" id="btn-cat-cuti-lainnya" class="cat-pill bg-sky-50/70 text-sky-700 border-sky-200/80 hover:bg-sky-100/60 shrink-0">
                    <span class="cat-dot bg-sky-500"></span>
                    <span>Lainnya ({{ $filterCutiLainnya }})</span>
                </button>
                @endif
            </div>

            <!-- Calendar Grid (Bulan) -->
            <div id="view-bulan" class="cal-view flex-1 flex flex-col border border-slate-200 rounded-xl overflow-hidden text-sm w-full bg-white">
                <!-- Days Header -->
                <div class="grid grid-cols-7 bg-slate-50 border-b border-slate-200 text-center font-bold text-[9px] sm:text-[10px] tracking-wider sm:tracking-widest uppercase py-2 sm:py-3 text-slate-500">
                    <div class="text-rose-500">MIN</div>
                    <div>SEN</div>
                    <div>SEL</div>
                    <div>RAB</div>
                    <div>KAM</div>
                    <div>JUM</div>
                    <div class="text-rose-500">SAB</div>
                </div>

                <!-- Grid Cells -->
                <div class="grid grid-cols-7 flex-1 bg-slate-200 gap-px">
                    @foreach($calendar as $day)
                    @php
                        $isToday = $day['is_today'];
                        $isCurrentMonth = $day['is_current_month'];
                        $bgColor = $isCurrentMonth ? 'bg-white' : 'bg-slate-50';
                        $textColor = $isCurrentMonth ? 'text-slate-700' : 'text-slate-400';
                        if ($day['date']->isSunday()) {
                            $textColor = $isCurrentMonth ? 'text-rose-500' : 'text-rose-300';
                        }
                        if ($day['holidays']->count() > 0) {
                            $bgColor = 'bg-rose-50/30';
                        }
                        if ($isToday) {
                            $bgColor = 'bg-emerald-50/40 ring-1 sm:ring-2 ring-emerald-500 relative z-10 shadow-xs';
                        }
                    @endphp
                    <div class="cal-day-cell {{ $bgColor }} min-h-[48px] sm:min-h-[96px] p-1 sm:p-2 flex flex-col justify-between sm:justify-start transition-all cursor-pointer select-none"
                         data-date="{{ $day['date']->toDateString() }}"
                         data-date-title="{{ $day['date']->locale('id')->translatedFormat('l, d F Y') }}"
                         data-is-today="{{ $isToday ? '1' : '0' }}"
                         onclick="handleDayClick(this)">
                        
                        <div class="flex items-center justify-between">
                            <span class="{{ $textColor }} font-bold text-[11px] sm:text-xs {{ $isToday ? 'w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px] mx-auto sm:mx-0 sm:w-auto sm:h-auto sm:bg-transparent sm:text-emerald-700 sm:font-bold' : 'w-full text-center sm:text-left' }}">
                                {{ $day['date']->format('j') }}
                            </span>
                            @if($isToday)
                                <span class="text-[8px] bg-[#11763e] text-white px-1.5 py-0.5 rounded font-bold uppercase tracking-wider hidden sm:inline-block">HARI INI</span>
                            @endif
                        </div>
                        
                        <!-- Mobile Event Indicator Dots (< sm) -->
                        <div class="flex sm:hidden items-center justify-center gap-0.5 mt-1 flex-wrap">
                            @if(!empty($day['agendas']))
                                @foreach($day['agendas'] as $agenda)
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0" title="{{ $agenda->judul }}"></span>
                                @endforeach
                            @endif

                            @foreach($day['holidays'] as $holiday)
                            <span class="calendar-event-item w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0" 
                                  data-category="libur-nasional" 
                                  title="{{ $holiday->shift_name ?? 'Libur' }}"></span>
                            @endforeach
                            
                            @foreach($day['leaves'] as $leave)
                            @php
                                $mCatSlug = match($leave->jenis_cuti) {
                                    'tahunan' => 'cuti-tahunan',
                                    'sakit' => 'izin-sakit',
                                    default => 'cuti-lainnya',
                                };
                                $mDotColor = match($leave->jenis_cuti) {
                                    'tahunan' => 'bg-emerald-500',
                                    'sakit' => 'bg-amber-500',
                                    default => 'bg-sky-500',
                                };
                            @endphp
                            <span class="calendar-event-item w-1.5 h-1.5 rounded-full {{ $mDotColor }} shrink-0" 
                                  data-category="{{ $mCatSlug }}" 
                                  title="{{ $leave->employee->full_name ?? 'Karyawan' }}"></span>
                            @endforeach
                        </div>

                        <!-- Desktop Event Pills (>= sm, 100% Intact Desktop View) -->
                        <div class="hidden sm:block space-y-1 mt-1">
                            @if(!empty($day['agendas']))
                                @foreach($day['agendas'] as $agenda)
                                <div class="bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] font-bold p-1 rounded mt-1 leading-tight text-center truncate" title="{{ $agenda->judul }} ({{ $agenda->kategori }})">
                                    📅 {{ $agenda->judul }}
                                </div>
                                @endforeach
                            @endif

                            @foreach($day['holidays'] as $holiday)
                            <div class="calendar-event-item bg-rose-50 text-rose-700 border border-rose-200/80 text-[10px] font-bold p-1 rounded mt-1 leading-tight text-center truncate shadow-2xs transition-all" 
                                 data-category="libur-nasional" 
                                 title="{{ $holiday->shift_name ?? 'Libur' }}">
                                {{ $holiday->shift_name ?? 'Libur' }}
                            </div>
                            @endforeach
                            
                            @foreach($day['leaves'] as $leave)
                            @php
                                $catSlug = match($leave->jenis_cuti) {
                                    'tahunan' => 'cuti-tahunan',
                                    'sakit' => 'izin-sakit',
                                    default => 'cuti-lainnya',
                                };
                                $catColor = match($leave->jenis_cuti) {
                                    'tahunan' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                    'sakit' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                    default => 'bg-sky-50 text-sky-700 border-sky-200/80',
                                };
                            @endphp
                            <div class="calendar-event-item {{ $catColor }} border text-[10px] font-semibold p-1 rounded truncate mt-1 shadow-2xs transition-all" 
                                 data-category="{{ $catSlug }}" 
                                 title="{{ $leave->employee->full_name ?? 'Karyawan' }} ({{ $leave->jenis_label }})">
                                • {{ substr($leave->employee->full_name ?? 'Karyawan', 0, 10) }}... ({{ $leave->jenis_label }})
                            </div>
                            @endforeach
                        </div>

                        <!-- Hidden Event Data for Mobile Click -->
                        <div class="cal-day-events-data hidden">
                            @if(!empty($day['agendas']))
                                @foreach($day['agendas'] as $agenda)
                                <div data-type="agenda" 
                                     data-title="{{ $agenda->judul }}" 
                                     data-time="{{ $agenda->waktu_mulai ? substr($agenda->waktu_mulai, 0, 5) . ($agenda->waktu_selesai ? ' - ' . substr($agenda->waktu_selesai, 0, 5) : '') : 'Sepanjang Hari' }}" 
                                     data-badge="{{ $agenda->kategori ?? 'Agenda' }}" 
                                     data-desc="{{ $agenda->deskripsi ?? '' }}"></div>
                                @endforeach
                            @endif
                            @foreach($day['holidays'] as $holiday)
                            <div data-type="holiday" 
                                 data-title="{{ $holiday->shift_name ?? 'Hari Libur' }}" 
                                 data-badge="Libur" 
                                 data-desc="Hari Libur Resmi / Operasional"></div>
                            @endforeach
                            @foreach($day['leaves'] as $leave)
                            <div data-type="leave" 
                                 data-title="{{ $leave->employee->full_name ?? 'Karyawan' }}" 
                                 data-badge="{{ $leave->jenis_label }}" 
                                 data-kind="{{ $leave->jenis_cuti }}"
                                 data-desc="{{ $leave->employee->department ?? 'Staf' }}"></div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Detail Acara Tanggal Terpilih (Khusus Layar Mobile agar Rapi & Terbaca) -->
            <div id="mobile-day-detail-panel" class="sm:hidden mt-3 bg-slate-50 border border-slate-200/80 rounded-xl p-3 shadow-2xs">
                <div class="flex items-center justify-between pb-2 mb-2 border-b border-slate-200/80">
                    <div class="flex items-center space-x-1.5 min-w-0 pr-2">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-xs font-bold text-slate-800 truncate" id="mobile-detail-date">Agenda Hari Ini</span>
                    </div>
                    <span class="text-[10px] text-slate-400 font-medium shrink-0">Klik tanggal untuk cek detail</span>
                </div>
                <div id="mobile-detail-list" class="space-y-1.5">
                    <!-- Populated dynamically via JS -->
                </div>
            </div>

            <!-- View Minggu -->
            <div id="view-minggu" class="cal-view hidden flex-1 flex flex-col border border-slate-200 rounded-xl overflow-hidden text-sm w-full bg-white">
                <div class="grid grid-cols-7 bg-slate-50 border-b border-slate-200 text-center font-bold text-[9px] sm:text-[10px] tracking-wider sm:tracking-widest uppercase py-2 sm:py-3 text-slate-500">
                    <div class="text-rose-500">MIN</div><div>SEN</div><div>SEL</div><div>RAB</div><div>KAM</div><div>JUM</div><div class="text-rose-500">SAB</div>
                </div>
                <div class="grid grid-cols-7 flex-1 bg-slate-200 gap-px min-h-[120px] sm:min-h-[300px]">
                    @php 
                        $todayIndex = collect($calendar)->search(fn($day) => $day['is_today']);
                        if($todayIndex === false) { $todayIndex = 0; }
                        $startIndex = $todayIndex - ($todayIndex % 7);
                        $weekDays = array_slice($calendar, $startIndex, 7); 
                    @endphp
                    @foreach($weekDays as $day)
                    @php
                        $isToday = $day['is_today'];
                        $bgColor = $isToday ? 'bg-emerald-50/30 border-2 border-emerald-400 relative z-10 shadow-sm' : 'bg-white';
                    @endphp
                    <div class="{{ $bgColor }} p-1 sm:p-2 flex flex-col">
                        <div class="flex items-center justify-between mb-1 sm:mb-2">
                            <span class="text-slate-700 font-bold text-[11px] sm:text-sm {{ $isToday ? 'w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px] mx-auto sm:mx-0 sm:w-auto sm:h-auto sm:bg-transparent sm:text-emerald-700' : 'w-full text-center sm:text-left' }}">
                                {{ $day['date']->format('j') }}
                            </span>
                            @if($isToday)
                                <span class="text-[8px] bg-emerald-600 text-white px-1.5 py-0.5 rounded uppercase tracking-wider font-bold hidden sm:inline-block">HARI INI</span>
                            @endif
                        </div>

                        <!-- Mobile Indicator Dots in Week View (< sm) -->
                        <div class="flex sm:hidden items-center justify-center gap-0.5 mt-0.5 flex-wrap">
                            @if(!empty($day['agendas']))
                                @foreach($day['agendas'] as $agenda)
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0" title="{{ $agenda->judul }}"></span>
                                @endforeach
                            @endif
                            @foreach($day['holidays'] as $holiday)
                            <span class="calendar-event-item w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0" data-category="libur-nasional" title="{{ $holiday->shift_name ?? 'Libur' }}"></span>
                            @endforeach
                            @foreach($day['leaves'] as $leave)
                            @php
                                $mCatSlug = match($leave->jenis_cuti) {
                                    'tahunan' => 'cuti-tahunan',
                                    'sakit' => 'izin-sakit',
                                    default => 'cuti-lainnya',
                                };
                                $mDotColor = match($leave->jenis_cuti) {
                                    'tahunan' => 'bg-emerald-500',
                                    'sakit' => 'bg-amber-500',
                                    default => 'bg-sky-500',
                                };
                            @endphp
                            <span class="calendar-event-item w-1.5 h-1.5 rounded-full {{ $mDotColor }} shrink-0" data-category="{{ $mCatSlug }}" title="{{ $leave->employee->full_name ?? 'Karyawan' }}"></span>
                            @endforeach
                        </div>

                        <!-- Desktop Event Pills in Week View (>= sm) -->
                        <div class="hidden sm:block space-y-1">
                            @if(!empty($day['agendas']))
                                @foreach($day['agendas'] as $agenda)
                                <div class="bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] font-bold p-1 rounded mb-1 truncate" title="{{ $agenda->judul }} ({{ $agenda->kategori }})">📅 {{ $agenda->judul }}</div>
                                @endforeach
                            @endif
                            @foreach($day['holidays'] as $holiday)
                            <div class="calendar-event-item bg-rose-50 text-rose-700 border border-rose-200/80 text-[10px] font-bold p-1 rounded mb-1 truncate shadow-2xs transition-all" 
                                 data-category="libur-nasional" 
                                 title="{{ $holiday->shift_name ?? 'Libur' }}">
                                {{ $holiday->shift_name ?? 'Libur' }}
                            </div>
                            @endforeach
                            @foreach($day['leaves'] as $leave)
                            @php
                                $catSlug = match($leave->jenis_cuti) {
                                    'tahunan' => 'cuti-tahunan',
                                    'sakit' => 'izin-sakit',
                                    default => 'cuti-lainnya',
                                };
                                $catColor = match($leave->jenis_cuti) {
                                    'tahunan' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                    'sakit' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                    default => 'bg-sky-50 text-sky-700 border-sky-200/80',
                                };
                            @endphp
                            <div class="calendar-event-item {{ $catColor }} border text-[9px] font-semibold p-1 rounded mb-1 truncate shadow-2xs transition-all" 
                                 data-category="{{ $catSlug }}" 
                                 title="{{ $leave->employee->full_name }} ({{ $leave->jenis_label }})">
                                • {{ substr($leave->employee->full_name, 0, 10) }}... ({{ $leave->jenis_label }})
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- View Agenda -->
            <div id="view-agenda" class="cal-view hidden flex-1 flex flex-col bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                <!-- Header -->
                <div class="bg-gradient-to-r from-slate-900 to-slate-800 p-6 text-white flex justify-between items-center relative overflow-hidden">
                    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 20px 20px;"></div>
                    <div class="relative z-10">
                        <h3 class="font-bold text-lg mb-1">Agenda Mendatang</h3>
                        <p class="text-slate-300 text-sm flex items-center">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Jadwal Hari Libur Nasional & Acara
                        </p>
                    </div>
                </div>
                
                <div class="p-6 overflow-y-auto">
                    <div class="space-y-4">
                        @if(isset($upcomingAgendas) && $upcomingAgendas->count() > 0)
                            @foreach($upcomingAgendas as $agenda)
                            <div class="group flex items-center p-4 bg-white border border-emerald-100 hover:border-emerald-300 rounded-2xl transition-all hover:shadow-lg hover:shadow-emerald-500/10 relative overflow-hidden">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-emerald-600 rounded-l-2xl"></div>
                                
                                <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-3 text-center min-w-[70px] mr-5 shadow-sm">
                                    <div class="text-xs text-emerald-600 font-bold uppercase">{{ $agenda->tanggal ? $agenda->tanggal->translatedFormat('M') : 'AGENDA' }}</div>
                                    <div class="text-2xl font-black text-emerald-800 leading-none mt-1">{{ $agenda->tanggal ? $agenda->tanggal->format('d') : '--' }}</div>
                                </div>
                                
                                <div class="flex-1">
                                    <h4 class="font-bold text-slate-800 text-base">{{ $agenda->judul }}</h4>
                                    <p class="text-xs text-slate-500 mt-1 flex items-center">
                                        <svg class="w-3.5 h-3.5 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        {{ $agenda->waktu_mulai ? substr($agenda->waktu_mulai, 0, 5) . ($agenda->waktu_selesai ? ' - ' . substr($agenda->waktu_selesai, 0, 5) : '') . ' WIB' : 'Sepanjang Hari' }} &bull; Oleh: {{ $agenda->created_by ?? 'Manajer' }}
                                    </p>
                                    @if($agenda->deskripsi)
                                        <p class="text-xs text-slate-400 mt-1 line-clamp-1">{{ $agenda->deskripsi }}</p>
                                    @endif
                                </div>
                                
                                <div>
                                    <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">{{ $agenda->kategori }}</span>
                                </div>
                            </div>
                            @endforeach
                        @endif

                        @forelse($upcomingHolidays as $holiday)
                        <div class="agenda-event-item group flex items-center p-4 bg-white border border-slate-200 hover:border-slate-300 rounded-2xl transition-all hover:shadow-lg hover:shadow-slate-200/50 relative overflow-hidden" 
                             data-category="libur-nasional">
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-rose-500 rounded-l-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            
                            <div class="bg-rose-50 border border-rose-100 rounded-xl p-3 text-center min-w-[70px] mr-5 shadow-sm">
                                <div class="text-xs text-rose-500 font-bold uppercase">{{ \Carbon\Carbon::parse($holiday->date)->translatedFormat('M') }}</div>
                                <div class="text-2xl font-black text-rose-700 leading-none mt-1">{{ \Carbon\Carbon::parse($holiday->date)->format('d') }}</div>
                            </div>
                            
                            <div class="flex-1">
                                <h4 class="font-bold text-slate-800 text-base">{{ $holiday->shift_name }}</h4>
                                <p class="text-xs text-slate-500 mt-1 flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Libur Nasional
                                </p>
                            </div>
                            
                            <div>
                                <span class="bg-rose-100 text-rose-600 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Libur</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12 px-4">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <h4 class="font-bold text-slate-700 mb-1">Belum Ada Agenda</h4>
                            <p class="text-slate-500 text-sm">Tidak ada jadwal libur atau acara mendatang.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- View Hari Ini -->
            <div id="view-hari-ini" class="cal-view hidden flex-1 flex flex-col bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                <!-- Header -->
                <div class="bg-gradient-to-r from-emerald-900 to-emerald-800 p-6 text-white flex justify-between items-center relative overflow-hidden">
                    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 20px 20px;"></div>
                    <div class="relative z-10">
                        <h3 class="font-bold text-lg mb-1">Agenda Hari Ini</h3>
                        <p class="text-emerald-100/80 text-sm flex items-center">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ now()->translatedFormat('l, d F Y') }}
                        </p>
                    </div>
                </div>

                <div class="p-6 overflow-y-auto">
                    <div class="space-y-4">
                        @forelse($cutiHariIni as $cuti)
                        <div class="group flex items-center justify-between p-4 bg-white border border-slate-200 hover:border-emerald-300 rounded-2xl transition-all hover:shadow-lg hover:shadow-emerald-500/10 relative overflow-hidden">
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-emerald-500 rounded-l-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            
                            <div class="flex items-center space-x-4">
                                @php
                                    $initials = collect(explode(' ', $cuti->employee->full_name))->map(fn($w) => substr($w,0,1))->take(2)->join('');
                                @endphp
                                <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-sm border border-emerald-100 shadow-sm uppercase tracking-wider">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 text-base">{{ $cuti->employee->full_name }}</h4>
                                    <p class="text-xs text-slate-500 mt-1 flex items-center">
                                        <svg class="w-3.5 h-3.5 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        {{ $cuti->employee->department ?? 'Staf Internal' }}
                                    </p>
                                </div>
                            </div>
                            
                            <div class="text-right">
                                @if($cuti->jenis_cuti == 'tahunan')
                                <span class="inline-flex items-center bg-emerald-50 text-emerald-700 border border-emerald-200/60 text-[10px] font-bold px-3 py-1.5 rounded-full shadow-sm">
                                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></div> {{ $cuti->jenis_label }}
                                </span>
                                @elseif($cuti->jenis_cuti == 'sakit')
                                <span class="inline-flex items-center bg-amber-50 text-amber-700 border border-amber-200/60 text-[10px] font-bold px-3 py-1.5 rounded-full shadow-sm">
                                    <div class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-2"></div> {{ $cuti->jenis_label }}
                                </span>
                                @else
                                <span class="inline-flex items-center bg-purple-50 text-purple-700 border border-purple-200/60 text-[10px] font-bold px-3 py-1.5 rounded-full shadow-sm">
                                    <div class="w-1.5 h-1.5 rounded-full bg-purple-500 mr-2"></div> {{ $cuti->jenis_label }}
                                </span>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12 px-4">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                                <svg class="w-8 h-8 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <h4 class="font-bold text-slate-700 mb-1">Semua Hadir!</h4>
                            <p class="text-slate-500 text-sm">Tidak ada staf yang sedang mengambil cuti atau izin hari ini.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Calendar Legend -->
            <div class="mt-4 flex flex-wrap items-center gap-4 text-[11px] font-medium text-slate-500">
                <div class="flex items-center"><div class="w-2.5 h-2.5 rounded-full bg-emerald-500 mr-2"></div> Cuti Terjadwal</div>
                <div class="flex items-center"><div class="w-2.5 h-2.5 rounded-full bg-amber-500 mr-2"></div> Izin Sakit</div>
                <div class="flex items-center"><div class="w-2.5 h-2.5 rounded-full bg-rose-500 mr-2"></div> Libur Resmi</div>
                <div class="flex items-center"><div class="w-2.5 h-2.5 rounded-full bg-blue-500 mr-2"></div> Kerja Remote / WFH</div>
                <div class="flex items-center"><div class="w-2.5 h-2.5 rounded-full bg-purple-500 mr-2"></div> On-Call DevOps</div>
                <div class="w-full mt-2 pt-2 border-t border-slate-100 text-slate-400">Pembaruan otomatis tiap 15 menit via Service Worker</div>
            </div>
        </div>

        <!-- Right: Sidebars -->
        <div class="lg:w-[30%] space-y-6">
            
            <!-- Karyawan Cuti Hari Ini -->
            <div class="bg-white rounded-[24px] border border-slate-100 shadow-sm p-5 relative overflow-hidden">
                <!-- Background Decoration -->
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-50 rounded-full opacity-50 blur-xl"></div>
                
                <div class="flex items-center justify-between mb-5 relative z-10">
                    <h3 class="font-bold text-slate-800 flex items-center">
                        <svg class="w-4 h-4 mr-1.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Karyawan Cuti Hari Ini
                    </h3>
                    <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $cutiHariIni->count() }} Personel</span>
                </div>

                <div class="space-y-4 relative z-10">
                    @forelse($cutiHariIni->take(3) as $cuti)
                    <div class="flex items-start">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0 mr-3 mt-0.5 border border-emerald-200">
                            {{ substr($cuti->employee->full_name ?? 'U', 0, 1) }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-start justify-between">
                                <h4 class="text-sm font-bold text-slate-800 leading-tight">{{ $cuti->employee->full_name ?? 'Karyawan' }}</h4>
                                <span class="bg-emerald-50 text-emerald-600 border border-emerald-100 text-[9px] font-bold px-1.5 py-0.5 rounded whitespace-nowrap ml-2">{{ $cuti->jenis_label }}</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mb-1">{{ $cuti->employee->position ?? 'Staff' }} • {{ $cuti->employee->department ?? '-' }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 border border-dashed border-slate-200 rounded-lg">
                        <p class="text-xs text-slate-500">Tidak ada karyawan cuti hari ini.</p>
                    </div>
                    @endforelse
                </div>

                @if($cutiHariIni->count() > 3)
                <button onclick="switchTab('hari-ini')" class="w-full mt-5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-colors">
                    Lihat {{ $cutiHariIni->count() - 3 }} Personel Lainnya &rarr;
                </button>
                @endif
            </div>

            <!-- Libur & Agenda Mendatang -->
            <div class="bg-white rounded-[24px] border border-slate-100 shadow-sm p-5 relative overflow-hidden">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-bold text-slate-800 flex items-center">
                        <svg class="w-4 h-4 mr-1.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Libur & Agenda Mendatang
                    </h3>
                </div>

                <div class="space-y-4">
                    @forelse($upcomingHolidays as $libur)
                    @php $liburDate = \Carbon\Carbon::parse($libur->date); @endphp
                    <div class="flex items-center gap-3">
                        <div class="flex flex-col items-center justify-center w-12 h-12 bg-rose-50 rounded-xl border border-rose-100 shrink-0">
                            <span class="text-[9px] font-bold text-rose-400 uppercase">{{ $liburDate->translatedFormat('M') }}</span>
                            <span class="text-lg font-extrabold text-rose-600 leading-none">{{ $liburDate->format('d') }}</span>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-xs font-bold text-slate-800">{{ $libur->shift_name ?? 'Libur Nasional' }}</h4>
                            <p class="text-[10px] text-slate-500">{{ $liburDate->translatedFormat('l') }} • {{ $now->diffInDays($liburDate, false) > 0 ? $now->diffInDays($liburDate).' Hari Lagi' : 'Hari Ini' }}</p>
                        </div>
                        <span class="bg-rose-100 text-rose-700 text-[9px] font-bold px-1.5 py-0.5 rounded uppercase">Libur</span>
                    </div>
                    @empty
                    <div class="text-center py-4 border border-dashed border-slate-200 rounded-lg">
                        <p class="text-xs text-slate-500">Belum ada jadwal libur mendatang.</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Radar Kesiapan Tim Hari Ini (Smart Operational Card) -->
            <div class="bg-gradient-to-br from-slate-900 via-slate-900 to-emerald-950 rounded-[24px] p-6 text-white relative overflow-hidden border border-slate-700/80 shadow-xl">
                <!-- Decorative glow background -->
                <div class="absolute -top-12 -right-12 w-36 h-36 bg-emerald-500/20 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute -bottom-8 -left-8 w-28 h-28 bg-teal-500/10 rounded-full blur-xl pointer-events-none"></div>

                <div class="relative z-10">
                    <!-- Header Widget -->
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-2">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                            </span>
                            <span class="text-[10px] font-extrabold tracking-widest text-emerald-400 uppercase">RADAR TIM HARI INI</span>
                        </div>
                        <span class="text-[10px] text-slate-400 bg-white/10 px-2.5 py-0.5 rounded-full font-semibold border border-white/10">
                            {{ now()->locale('id')->translatedFormat('d M Y') }}
                        </span>
                    </div>

                    <h3 class="text-base font-bold text-white mb-1">Kesiapan Operasional Tim</h3>
                    <p class="text-[11px] text-slate-300 mb-4 leading-relaxed">
                        @if($cutiHariIni->isEmpty())
                            Kekuatan tim optimal, seluruh staf aktif & tidak ada yang berhalangan hadir.
                        @else
                            Terdapat {{ $cutiHariIni->count() }} orang staf sedang berhalangan hadir / izin hari ini.
                        @endif
                    </p>

                    <!-- Meter Kesiapan Tim -->
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-3.5 mb-4 backdrop-blur-xs">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs text-slate-300 font-medium">Tingkat Kekuatan Tim</span>
                            <span class="text-sm font-black text-emerald-400">{{ $teamReadyPercent }}%</span>
                        </div>
                        <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden">
                            <div class="bg-gradient-to-r from-emerald-500 to-teal-400 h-2 rounded-full transition-all duration-500" style="width: {{ $teamReadyPercent }}%"></div>
                        </div>
                        <div class="flex items-center justify-between mt-2.5 text-[10px] text-slate-400">
                            <span class="flex items-center">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1.5"></span>
                                <strong class="text-slate-200 mr-1">{{ $teamReadyCount }}</strong> Hadir / Siap
                            </span>
                            <span class="flex items-center">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-400 mr-1.5"></span>
                                <strong class="text-slate-200 mr-1">{{ $totalCutiIzin }}</strong> Cuti / Izin
                            </span>
                        </div>
                    </div>

                    <!-- Mini Daftar Staf Cuti / Sakit Hari Ini -->
                    @if($cutiHariIni->isNotEmpty())
                    <div class="mb-4">
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Staf Berhalangan Hari Ini:</div>
                        <div class="space-y-1.5 max-h-32 overflow-y-auto pr-1">
                            @foreach($cutiHariIni->take(3) as $c)
                            <div class="flex items-center justify-between bg-white/5 hover:bg-white/10 border border-white/5 rounded-xl px-2.5 py-1.5 text-xs transition-colors">
                                <div class="flex items-center space-x-2 min-w-0 pr-2">
                                    <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-bold flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($c->employee->full_name ?? ($c->employee->nama ?? 'S'), 0, 1)) }}
                                    </span>
                                    <span class="text-[11px] font-semibold text-slate-200 truncate">{{ $c->employee->full_name ?? ($c->employee->nama ?? 'Staf') }}</span>
                                </div>
                                <span class="shrink-0 text-[9px] font-bold px-2 py-0.5 rounded-full {{ $c->jenis_cuti == 'sakit' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }}">
                                    {{ $c->jenis_label }}
                                </span>
                            </div>
                            @endforeach
                            @if($cutiHariIni->count() > 3)
                            <div class="text-[10px] text-center text-slate-400 italic pt-1">
                                + {{ $cutiHariIni->count() - 3 }} staf lainnya
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Aksi Cepat / Quick Actions -->
                    <div class="space-y-2">
                        @php
                            // Susun teks draf WhatsApp rapi & profesional
                            $garis = "━━━━━━━━━━━━━━━━━━━━━";
                            $waTeks = "*RINGKASAN OPERASIONAL & JADWAL TIM*\n";
                            $waTeks .= "PT Akses Digital Nusantara\n";
                            $waTeks .= "Hari/Tgl: " . now()->locale('id')->translatedFormat('l, d F Y') . "\n";
                            $waTeks .= "{$garis}\n\n";

                            $waTeks .= "*STATUS KESIAPAN TIM:*\n";
                            $waTeks .= "• Total Pegawai: {$totalEmployeesCount} Orang\n";
                            $waTeks .= "• Staf Siap / Hadir: {$teamReadyCount} Orang ({$teamReadyPercent}%)\n";
                            $waTeks .= "• Izin / Cuti Hari Ini: {$cutiHariIni->count()} Orang\n\n";

                            if($cutiHariIni->isNotEmpty()) {
                                $waTeks .= "*DAFTAR STAF BERHALANGAN:*\n";
                                foreach($cutiHariIni as $ci) {
                                    $namaEmp = $ci->employee->full_name ?? ($ci->employee->nama ?? 'Staf');
                                    $waTeks .= "- {$namaEmp} [{$ci->jenis_label}]\n";
                                }
                                $waTeks .= "\n";
                            } else {
                                $waTeks .= "*STATUS STAF:* Semua pegawai aktif hadir & beroperasi normal.\n\n";
                            }

                            if($upcomingAgendas->isNotEmpty()) {
                                $waTeks .= "*AGENDA TERDEKAT:*\n";
                                $agDekat = $upcomingAgendas->first();
                                $tglAgenda = Carbon\Carbon::parse($agDekat->tanggal)->locale('id')->translatedFormat('d F Y');
                                $waTeks .= "• {$agDekat->judul} ({$tglAgenda})\n\n";
                            }

                            $waTeks .= "{$garis}\n";
                            $waTeks .= "_Dikirim otomatis melalui Sistem HRIS Presensi_";
                            $waUrl = "https://wa.me/?text=" . rawurlencode($waTeks);
                        @endphp

                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white text-[11px] font-bold py-2.5 px-4 rounded-xl transition-all flex items-center justify-center cursor-pointer shadow-lg shadow-emerald-950/40 hover:scale-[1.01] active:scale-[0.99]">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            <span>Bagikan Rekap ke WhatsApp</span>
                        </a>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('kalender.cetak', ['year' => $now->year, 'month' => $now->month]) }}" target="_blank" class="w-full bg-white/10 hover:bg-white/20 border border-white/15 rounded-xl text-slate-200 hover:text-white text-xs font-semibold py-2.5 px-4 transition-all flex items-center justify-center cursor-pointer shadow-xs hover:border-white/30" title="Cetak Dokumen Resmi Kalender A4">
                                <svg class="w-4 h-4 mr-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                <span>Cetak Jadwal Resmi (A4)</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bottom Section: Recap Table -->
    <div class="bg-white rounded-[24px] border border-slate-100 shadow-sm p-4 sm:p-6 overflow-hidden">
        
        <!-- Table Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <h3 class="font-bold text-slate-800 text-sm flex items-center">
                <div class="w-2 h-2 bg-emerald-500 rounded-full mr-2 shrink-0"></div>
                Rekapitulasi Izin, Cuti & Penugasan Staf ({{ $now->locale('id')->translatedFormat('F Y') }})
            </h3>
            <form action="{{ route('kalender') }}" method="GET" class="flex flex-wrap items-center gap-2.5 sm:gap-3 m-0" id="form-rekap-filter">
                <input type="hidden" name="month" value="{{ $now->month }}">
                <input type="hidden" name="year" value="{{ $now->year }}">
                <input type="hidden" name="status" id="rekap_status_input" value="{{ request('status', '') }}">

                <div class="relative flex-1 sm:flex-initial">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIP, divisi..." class="w-full sm:w-64 pl-9 pr-4 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none text-slate-600 transition-all">
                </div>

                <!-- Custom Filter Status Dropdown -->
                <div class="relative" id="filter-status-container">
                    @php
                        $curStatus = request('status', '');
                        $statusLabels = [
                            '' => 'Filter Status',
                            'semua' => 'Semua Status',
                            'menunggu' => 'Menunggu Atasan',
                            'disetujui' => 'Disetujui',
                            'ditolak' => 'Ditolak'
                        ];
                        $statusColors = [
                            '' => 'text-slate-600 border-slate-200 bg-white hover:bg-slate-50',
                            'semua' => 'text-slate-700 border-slate-300 bg-slate-50',
                            'menunggu' => 'text-amber-700 border-amber-200 bg-amber-50',
                            'disetujui' => 'text-emerald-700 border-emerald-200 bg-emerald-50',
                            'ditolak' => 'text-rose-700 border-rose-200 bg-rose-50'
                        ];
                        $btnStyle = $statusColors[$curStatus] ?? $statusColors[''];
                    @endphp
                    <button type="button" onclick="toggleStatusDropdown(event)" id="btn-filter-status" class="border {{ $btnStyle }} px-3 py-2 rounded-xl text-xs font-bold flex items-center justify-between transition-colors shadow-sm cursor-pointer whitespace-nowrap gap-1.5">
                        <span class="flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                            <span>{{ $statusLabels[$curStatus] ?? 'Filter Status' }}</span>
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 ml-1 transition-transform" id="status-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="status-dropdown-menu" class="hidden absolute right-0 mt-1.5 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 py-1.5 z-50 animate-in fade-in slide-in-from-top-2 duration-150">
                        <button type="button" onclick="selectStatusFilter('')" class="w-full text-left px-3.5 py-2 text-xs font-bold flex items-center justify-between hover:bg-slate-50 transition-colors {{ $curStatus === '' ? 'text-emerald-600 bg-emerald-50/50' : 'text-slate-700' }}">
                            <span class="flex items-center">
                                <span class="w-2 h-2 rounded-full bg-slate-400 mr-2 shrink-0"></span>
                                Semua Status
                            </span>
                            @if($curStatus === '' || $curStatus === 'semua')
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            @endif
                        </button>
                        <button type="button" onclick="selectStatusFilter('menunggu')" class="w-full text-left px-3.5 py-2 text-xs font-bold flex items-center justify-between hover:bg-amber-50/50 transition-colors {{ $curStatus === 'menunggu' ? 'text-amber-700 bg-amber-50' : 'text-slate-700' }}">
                            <span class="flex items-center">
                                <span class="w-2 h-2 rounded-full bg-amber-400 mr-2 shrink-0"></span>
                                Menunggu Atasan
                            </span>
                            @if($curStatus === 'menunggu')
                                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            @endif
                        </button>
                        <button type="button" onclick="selectStatusFilter('disetujui')" class="w-full text-left px-3.5 py-2 text-xs font-bold flex items-center justify-between hover:bg-emerald-50/50 transition-colors {{ $curStatus === 'disetujui' ? 'text-emerald-700 bg-emerald-50' : 'text-slate-700' }}">
                            <span class="flex items-center">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 shrink-0"></span>
                                Disetujui
                            </span>
                            @if($curStatus === 'disetujui')
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            @endif
                        </button>
                        <button type="button" onclick="selectStatusFilter('ditolak')" class="w-full text-left px-3.5 py-2 text-xs font-bold flex items-center justify-between hover:bg-rose-50/50 transition-colors {{ $curStatus === 'ditolak' ? 'text-rose-700 bg-rose-50' : 'text-slate-700' }}">
                            <span class="flex items-center">
                                <span class="w-2 h-2 rounded-full bg-rose-500 mr-2 shrink-0"></span>
                                Ditolak
                            </span>
                            @if($curStatus === 'ditolak')
                                <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            @endif
                        </button>
                    </div>
                </div>

                @if(request('status') || request('search'))
                <a href="{{ route('kalender', ['month' => $now->month, 'year' => $now->year]) }}" class="px-2.5 py-2 text-xs font-bold text-slate-400 hover:text-rose-500 transition-colors" title="Reset Filter">
                    Reset
                </a>
                @endif

                <a href="{{ route('kalender.cetak', ['year' => $now->year, 'month' => $now->month]) }}" target="_blank" class="bg-[#0b2b1e] hover:bg-emerald-900 text-emerald-400 px-3.5 sm:px-4 py-2 rounded-xl text-xs font-bold flex items-center transition-colors shadow-sm border border-emerald-800 cursor-pointer">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak Berkas
                </a>
            </form>
        </div>

        <!-- Table Data -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="text-[10px] font-bold text-slate-400 uppercase tracking-wider border-y border-slate-100 bg-slate-50/50">
                    <tr>
                        <th class="py-4 px-4 font-bold">Karyawan & Divisi</th>
                        <th class="py-4 px-4 font-bold">Jenis Pengajuan</th>
                        <th class="py-4 px-4 font-bold">Rentang Tanggal</th>
                        <th class="py-4 px-4 font-bold text-center">Durasi</th>
                        <th class="py-4 px-4 font-bold">Alasan & Delegasi</th>
                        <th class="py-4 px-4 font-bold">Lampiran</th>
                        <th class="py-4 px-4 font-bold text-center">Status HRIS</th>
                        <th class="py-4 px-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($rekapPengajuan as $pengajuan)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                @php
                                    $initials = collect(explode(' ', $pengajuan->employee->full_name))->map(fn($w) => substr($w,0,1))->take(2)->join('');
                                @endphp
                                <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs shrink-0 border border-slate-200 uppercase">{{ $initials }}</div>
                                <div>
                                    <div class="font-bold text-slate-800 text-xs">{{ $pengajuan->employee->full_name }}</div>
                                    <div class="text-[10px] text-slate-400">NIP: {{ $pengajuan->employee->nip ?? '-' }} &bull; {{ $pengajuan->employee->department ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            @if($pengajuan->jenis_cuti == 'tahunan')
                            <span class="inline-flex items-center bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-bold px-2 py-1 rounded-full">
                                <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></div> Cuti Tahunan
                            </span>
                            @elseif($pengajuan->jenis_cuti == 'sakit')
                            <span class="inline-flex items-center bg-amber-50 text-amber-700 border border-amber-100 text-[10px] font-bold px-2 py-1 rounded-full">
                                <div class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></div> Izin Sakit
                            </span>
                            @else
                            <span class="inline-flex items-center bg-purple-50 text-purple-700 border border-purple-100 text-[10px] font-bold px-2 py-1 rounded-full">
                                <div class="w-1.5 h-1.5 rounded-full bg-purple-500 mr-1.5"></div> {{ ucfirst($pengajuan->jenis_cuti) }}
                            </span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <div class="text-xs font-bold text-slate-800">{{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->format('d M Y') }}</div>
                            <div class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->translatedFormat('l') }} - {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->translatedFormat('l') }}</div>
                        </td>
                        <td class="py-4 px-4 text-center font-bold text-slate-800 text-xs">
                            {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->diffInDays(\Carbon\Carbon::parse($pengajuan->tanggal_selesai)) + 1 }} Hari
                        </td>
                        <td class="py-4 px-4">
                            <div class="text-xs text-slate-700">{{ $pengajuan->alasan }}</div>
                            <div class="text-[10px] text-slate-400">Delegasi: {{ $pengajuan->delegation ?? '-' }}</div>
                        </td>
                        <td class="py-4 px-4 text-center">
                            @if($pengajuan->lampiran)
                            <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-800 hover:underline text-[11px] font-bold">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                Lampiran
                            </a>
                            @else
                            <span class="text-slate-300 text-xs">-</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center">
                            @if($pengajuan->status == 'menunggu')
                            <span class="inline-flex items-center text-amber-600 bg-amber-50 border border-amber-200/60 text-[10px] font-bold px-2.5 py-1 rounded-md">
                                <svg class="w-3 h-3 mr-1 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Menunggu Atasan
                            </span>
                            @elseif($pengajuan->status == 'disetujui')
                            <span class="inline-flex items-center text-emerald-600 bg-emerald-50 border border-emerald-100 text-[10px] font-bold px-2.5 py-1 rounded-md">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Disetujui
                            </span>
                            @elseif($pengajuan->status == 'ditolak')
                            <span class="inline-flex items-center text-rose-600 bg-rose-50 border border-rose-100 text-[10px] font-bold px-2.5 py-1 rounded-md">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                Ditolak
                            </span>
                            @else
                            <span class="inline-flex items-center text-slate-500 bg-slate-100 border border-slate-200 text-[10px] font-bold px-2.5 py-1 rounded-md">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                {{ ucfirst($pengajuan->status) }}
                            </span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                @if($pengajuan->status == 'menunggu')
                                <form action="{{ route('cuti.approve', $pengajuan->id) }}" method="POST" class="inline-block m-0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-8 h-8 rounded-lg bg-emerald-500 text-white hover:bg-emerald-600 flex items-center justify-center transition-all shadow-sm shadow-emerald-500/30" title="Setujui">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </button>
                                </form>
                                @endif
                                <button class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-blue-600 hover:border-blue-300 hover:bg-blue-50 flex items-center justify-center transition-all shadow-sm" title="Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-slate-500 text-sm">Tidak ada pengajuan aktif.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[11px] text-slate-500">Menampilkan <strong>{{ $rekapPengajuan->count() }}</strong> dari <strong>{{ $rekapPengajuan->total() }}</strong> data pengajuan</span>
            <div class="flex items-center space-x-1">
                {{ $rekapPengajuan->links('pagination::tailwind') }}
            </div>
        </div>
        </div>

    </div>
</div>

<!-- Modal Konfirmasi Sinkronisasi Jadwal -->
<div id="sync-confirm-modal" class="fixed inset-0 z-[999] opacity-0 pointer-events-none transition-opacity duration-200" style="background-color: rgba(15, 23, 42, 0.55); backdrop-filter: blur(5px); display: flex; align-items: center; justify-content: center; padding: 24px;">
    <div id="sync-confirm-content" class="bg-white rounded-3xl shadow-2xl relative border border-slate-100/80 transform scale-95 transition-transform duration-200" style="width: 100%; max-width: 490px; padding: 34px 30px; box-sizing: border-box; text-align: center;">
        <!-- Close Button (X) -->
        <button type="button" onclick="closeSyncModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-2 rounded-xl hover:bg-slate-100 transition-colors" style="line-height: 1;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <!-- Icon -->
        <div class="mx-auto w-16 h-16 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-5 border border-emerald-100/80 shadow-sm shadow-emerald-500/10">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
        </div>

        <h3 class="text-xl font-extrabold text-slate-800 mb-2.5 leading-snug tracking-tight">Sinkronkan Jadwal Kerja?</h3>
        <p class="text-sm text-slate-500 mb-7 leading-relaxed px-1">
            Sistem akan menyinkronkan hari kerja efektif, shift reguler, akhir pekan, dan hari libur nasional untuk periode <strong>{{ $now->locale('id')->translatedFormat('F Y') }}</strong> ke database.
        </p>

        <form action="{{ route('kalender.sync') }}" method="POST" style="margin: 0;">
            @csrf
            <input type="hidden" name="month" value="{{ $now->month }}">
            <input type="hidden" name="year" value="{{ $now->year }}">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <button type="button" onclick="closeSyncModal()" class="py-3 px-5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="py-3 px-5 bg-[#11763e] hover:bg-[#0c592e] text-white text-sm font-bold rounded-xl transition-all shadow-md shadow-emerald-900/20 cursor-pointer">
                    Ya, Sinkronkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH AGENDA -->
<div id="managerAgendaModal" style="display: none; position: fixed; inset: 0; z-index: 99999;" class="fixed inset-0 z-[99999] flex items-center justify-center p-4">
    <!-- Standalone Backdrop Overlay -->
    <div class="fixed inset-0" style="position: fixed; inset: 0; background-color: rgba(15, 23, 42, 0.75); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); z-index: 99999;" onclick="closeManagerAgendaModal()"></div>

    <!-- Modal Card Box (Solid White, Isolated Stacking Context) -->
    <div class="relative bg-white rounded-2xl p-6 shadow-2xl border border-slate-100 w-full max-w-md mx-auto my-auto" style="background-color: #ffffff !important; position: relative; z-index: 100000; isolation: isolate;">
        <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100 bg-white">
            <h3 class="text-sm font-bold text-slate-800 flex items-center bg-white">
                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mr-2 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </span>
                <span class="text-slate-800 font-bold leading-none">Tambah Agenda</span>
            </h3>
            <button type="button" onclick="closeManagerAgendaModal()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="managerAgendaForm" onsubmit="submitManagerAgenda(event)" class="space-y-3.5">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Agenda <span class="text-rose-500">*</span></label>
                <input type="text" id="m_judul" required placeholder="Contoh: Rapat Koordinasi Akhir Kuartal" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-3.5 py-2.5 outline-none transition-colors">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal <span class="text-rose-500">*</span></label>
                    <input type="date" id="m_tanggal" required value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-3 py-2.5 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                    <select id="m_kategori" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-3 py-2.5 outline-none transition-colors cursor-pointer">
                        <option value="rapat">Rapat Divisi / Manajemen</option>
                        <option value="kegiatan">Kegiatan Kantor</option>
                        <option value="deadline">Batas Waktu (Deadline)</option>
                        <option value="libur">Libur / Cuti Bersama</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jam Mulai</label>
                    <input type="time" id="m_waktu_mulai" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-3 py-2.5 outline-none transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jam Selesai</label>
                    <input type="time" id="m_waktu_selesai" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-3 py-2.5 outline-none transition-colors">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Tambahan</label>
                <textarea id="m_deskripsi" rows="2" placeholder="Catatan singkat agenda..." class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 p-3 outline-none transition-colors resize-none"></textarea>
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center justify-end space-x-2">
                <button type="button" onclick="closeManagerAgendaModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors">Batal</button>
                <button type="submit" id="m_submit_btn" class="px-5 py-2 bg-[#11763e] hover:bg-emerald-800 text-white font-bold text-xs rounded-xl transition-colors shadow-sm">Simpan Agenda</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Pesan Hasil (Success/Error) dengan Animasi Ceklis -->
@if(session('success') || session('error'))
<div id="sync-result-modal" class="fixed inset-0 z-[9999] transition-opacity duration-200" style="background-color: rgba(15, 23, 42, 0.55); backdrop-filter: blur(5px); display: flex; align-items: center; justify-content: center; padding: 24px;">
    <div class="bg-white rounded-3xl shadow-2xl relative border border-slate-100/80 animate-popup" style="width: 100%; max-width: 490px; padding: 36px 30px; box-sizing: border-box; text-align: center;">
        <!-- Close Button (X) -->
        <button type="button" onclick="closeResultModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-2 rounded-xl hover:bg-slate-100 transition-colors" style="line-height: 1;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        @if(session('success'))
            <!-- Animated Checkmark Container -->
            <div class="checkmark-wrapper mx-auto mb-5 flex items-center justify-center relative" style="width: 80px; height: 80px;">
                <!-- Pulsing Glow Halo -->
                <div class="checkmark-pulse absolute inset-0 rounded-full bg-emerald-400/25"></div>
                <!-- Circle & Checkmark SVG -->
                <div class="relative w-20 h-20 rounded-full bg-emerald-50/90 border border-emerald-100 flex items-center justify-center shadow-lg shadow-emerald-500/10 z-10">
                    <svg class="checkmark-svg" viewBox="0 0 52 52" style="width: 52px; height: 52px;">
                        <circle class="checkmark-circle" cx="26" cy="26" r="23" fill="none" stroke="#10b981" stroke-width="3" stroke-linecap="round"/>
                        <path class="checkmark-check" fill="none" stroke="#059669" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                    </svg>
                </div>
            </div>
            <h3 class="text-2xl font-black text-slate-800 mb-2.5 tracking-tight">Berhasil Disinkronkan!</h3>
            <p class="text-sm text-slate-500 mb-7 leading-relaxed px-2">{{ session('success') }}</p>
        @else
            <div class="mx-auto w-20 h-20 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center mb-5 border border-rose-100 shadow-lg shadow-rose-500/10">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-black text-slate-800 mb-2.5 tracking-tight">Gagal Sinkronisasi</h3>
            <p class="text-sm text-slate-500 mb-7 leading-relaxed px-2">{{ session('error') }}</p>
        @endif

        <button type="button" onclick="closeResultModal()" class="w-full py-3 px-5 bg-[#11763e] hover:bg-[#0c592e] text-white text-sm font-bold rounded-xl transition-all shadow-md shadow-emerald-900/20 cursor-pointer">
            Tutup
        </button>
    </div>
</div>
@endif

<style>
    /* Styling Tombol Filter Kategori (Presisi, Rapi & Elegan) */
    .cat-pill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        padding: 6px 16px !important;
        height: 34px !important;
        border-radius: 9999px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        white-space: nowrap !important;
        cursor: pointer !important;
        transition: all 0.15s ease !important;
        border-width: 1.5px !important;
        border-style: solid !important;
        box-sizing: border-box !important;
        line-height: 1 !important;
    }
    .cat-pill .cat-dot {
        width: 7px !important;
        height: 7px !important;
        border-radius: 9999px !important;
        flex-shrink: 0 !important;
        display: inline-block !important;
    }

    /* Animasi Pop-up Modal */
    @keyframes modalPopIn {
        0% { transform: scale(0.92); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }
    .animate-popup {
        animation: modalPopIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    /* Animasi Wrapper Centang (Pop In Bounce) */
    .checkmark-wrapper {
        animation: checkmarkPop 0.45s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    /* Animasi Halo Glow di Belakang Lingkaran */
    .checkmark-pulse {
        animation: pulseHalo 1.8s cubic-bezier(0.24, 0, 0.38, 1) infinite;
    }

    /* Animasi Lingkaran SVG */
    .checkmark-circle {
        stroke-dasharray: 166;
        stroke-dashoffset: 166;
        animation: strokeCircle 0.65s cubic-bezier(0.65, 0, 0.45, 1) forwards;
    }

    /* Animasi Garis Centang SVG (Dimulai setelah lingkaran terbentuk) */
    .checkmark-check {
        transform-origin: 50% 50%;
        stroke-dasharray: 48;
        stroke-dashoffset: 48;
        animation: strokeCheck 0.4s cubic-bezier(0.65, 0, 0.45, 1) 0.45s forwards;
    }

    @keyframes strokeCircle {
        0% { stroke-dashoffset: 166; }
        100% { stroke-dashoffset: 0; }
    }

    @keyframes strokeCheck {
        0% { stroke-dashoffset: 48; }
        100% { stroke-dashoffset: 0; }
    }

    @keyframes checkmarkPop {
        0% { transform: scale(0.5); opacity: 0; }
        70% { transform: scale(1.08); opacity: 1; }
        100% { transform: scale(1); opacity: 1; }
    }

    @keyframes pulseHalo {
        0% { transform: scale(0.85); opacity: 0.8; }
        60% { transform: scale(1.45); opacity: 0; }
        100% { transform: scale(1.45); opacity: 0; }
    }
</style>
@push('scripts')
<script>
    function openSyncModal() {
        const modal = document.getElementById('sync-confirm-modal');
        const content = document.getElementById('sync-confirm-content');
        if (modal && content) {
            modal.classList.remove('opacity-0', 'pointer-events-none');
            content.classList.remove('scale-95');
        }
    }

    function closeSyncModal() {
        const modal = document.getElementById('sync-confirm-modal');
        const content = document.getElementById('sync-confirm-content');
        if (modal && content) {
            modal.classList.add('opacity-0', 'pointer-events-none');
            content.classList.add('scale-95');
        }
    }

    function closeResultModal() {
        const modal = document.getElementById('sync-result-modal');
        if (modal) {
            modal.style.opacity = '0';
            setTimeout(() => {
                modal.remove();
            }, 250);
        }
    }

    // Filter Status Dropdown Logic
    function toggleStatusDropdown(event) {
        event.stopPropagation();
        const menu = document.getElementById('status-dropdown-menu');
        const chevron = document.getElementById('status-chevron');
        if (menu) {
            const isHidden = menu.classList.contains('hidden');
            if (isHidden) {
                menu.classList.remove('hidden');
                if (chevron) chevron.classList.add('rotate-180');
            } else {
                menu.classList.add('hidden');
                if (chevron) chevron.classList.remove('rotate-180');
            }
        }
    }

    function selectStatusFilter(statusVal) {
        const input = document.getElementById('rekap_status_input');
        const form = document.getElementById('form-rekap-filter');
        if (input && form) {
            input.value = statusVal;
            form.submit();
        }
    }

    // Close status dropdown on outside click
    document.addEventListener('click', function(e) {
        const container = document.getElementById('filter-status-container');
        const menu = document.getElementById('status-dropdown-menu');
        const chevron = document.getElementById('status-chevron');
        if (container && !container.contains(e.target) && menu && !menu.classList.contains('hidden')) {
            menu.classList.add('hidden');
            if (chevron) chevron.classList.remove('rotate-180');
        }
    });

    let currentCategoryFilter = 'semua';

    function filterCategory(category) {
        currentCategoryFilter = category;

        const catConfigs = {
            'semua': {
                btn: document.getElementById('btn-cat-semua'),
                activeClass: 'cat-pill bg-slate-800 text-white border-slate-800 shadow-sm',
                inactiveClass: 'cat-pill bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200/70'
            },
            'cuti-tahunan': {
                btn: document.getElementById('btn-cat-cuti-tahunan'),
                activeClass: 'cat-pill bg-emerald-100 text-emerald-900 border-emerald-600 shadow-sm',
                inactiveClass: 'cat-pill bg-emerald-50/70 text-emerald-700 border-emerald-200 hover:bg-emerald-100/60',
                dotActive: 'cat-dot bg-emerald-600',
                dotInactive: 'cat-dot bg-emerald-500'
            },
            'izin-sakit': {
                btn: document.getElementById('btn-cat-izin-sakit'),
                activeClass: 'cat-pill bg-amber-100 text-amber-900 border-amber-500 shadow-sm',
                inactiveClass: 'cat-pill bg-amber-50/70 text-amber-700 border-amber-200 hover:bg-amber-100/60',
                dotActive: 'cat-dot bg-amber-600',
                dotInactive: 'cat-dot bg-amber-500'
            },
            'libur-nasional': {
                btn: document.getElementById('btn-cat-libur-nasional'),
                activeClass: 'cat-pill bg-rose-100 text-rose-900 border-rose-500 shadow-sm',
                inactiveClass: 'cat-pill bg-rose-50/70 text-rose-700 border-rose-200 hover:bg-rose-100/60',
                dotActive: 'cat-dot bg-rose-600',
                dotInactive: 'cat-dot bg-rose-500'
            },
            'cuti-lainnya': {
                btn: document.getElementById('btn-cat-cuti-lainnya'),
                activeClass: 'cat-pill bg-sky-100 text-sky-900 border-sky-600 shadow-sm',
                inactiveClass: 'cat-pill bg-sky-50/70 text-sky-700 border-sky-200 hover:bg-sky-100/60',
                dotActive: 'cat-dot bg-sky-600',
                dotInactive: 'cat-dot bg-sky-500'
            }
        };

        for (const [key, item] of Object.entries(catConfigs)) {
            if (item.btn) {
                const dot = item.btn.querySelector('.cat-dot');
                if (key === category) {
                    item.btn.className = item.activeClass;
                    if (dot && item.dotActive) dot.className = item.dotActive;
                } else {
                    item.btn.className = item.inactiveClass;
                    if (dot && item.dotInactive) dot.className = item.dotInactive;
                }
            }
        }

        // Filter event badges on calendar grid (Bulan & Minggu)
        const eventItems = document.querySelectorAll('.calendar-event-item, .agenda-event-item');
        eventItems.forEach(el => {
            const itemCat = el.getAttribute('data-category');
            if (category === 'semua' || itemCat === category) {
                el.style.display = '';
            } else {
                el.style.display = 'none';
            }
        });
    }

    function switchTab(tabId) {
        // Hide all views
        document.querySelectorAll('.cal-view').forEach(el => {
            el.classList.add('hidden');
        });
        
        // Reset all tabs
        document.querySelectorAll('.tab-btn').forEach(el => {
            el.className = 'tab-btn px-2 sm:px-4 py-1.5 text-slate-500 hover:text-slate-700 rounded-lg text-center transition-all';
            if(el.id === 'tab-hari-ini') {
                el.className = 'tab-btn px-2 sm:px-4 py-1.5 border border-slate-200/80 text-slate-700 bg-white rounded-lg text-center hover:bg-slate-50 transition-all';
            }
        });
        
        // Show selected view
        document.getElementById('view-' + tabId).classList.remove('hidden');
        
        // Highlight selected tab
        const activeTab = document.getElementById('tab-' + tabId);
        if(tabId === 'hari-ini') {
            activeTab.className = 'tab-btn px-2 sm:px-4 py-1.5 border-2 border-emerald-500 text-emerald-700 bg-emerald-50 rounded-lg font-bold text-center transition-all';
        } else {
            activeTab.className = 'tab-btn px-2 sm:px-4 py-1.5 bg-white text-emerald-700 rounded-lg shadow-2xs font-bold text-center transition-all';
        }

        // Re-apply current category filter to new view
        if (currentCategoryFilter !== 'semua') {
            filterCategory(currentCategoryFilter);
        }
    }

    // MANAGER AGENDA MODAL
    function openManagerAgendaModal() {
        const modal = document.getElementById('managerAgendaModal');
        if (modal) {
            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }
            modal.style.display = 'flex';
        }
    }

    function closeManagerAgendaModal() {
        const modal = document.getElementById('managerAgendaModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    function handleDayClick(cell) {
        if (!cell) return;

        // Highlight selected cell on mobile
        document.querySelectorAll('.cal-day-cell').forEach(c => {
            c.classList.remove('ring-2', 'ring-emerald-500', 'bg-emerald-50/70', 'z-20');
        });
        cell.classList.add('ring-2', 'ring-emerald-500', 'bg-emerald-50/70', 'z-20');

        const dateTitle = cell.getAttribute('data-date-title') || 'Agenda Tanggal';
        const dateLabel = document.getElementById('mobile-detail-date');
        if (dateLabel) dateLabel.textContent = dateTitle;

        const eventsContainer = cell.querySelector('.cal-day-events-data');
        const listContainer = document.getElementById('mobile-detail-list');
        if (!listContainer) return;

        listContainer.innerHTML = '';

        if (!eventsContainer || eventsContainer.children.length === 0) {
            listContainer.innerHTML = `
                <div class="text-center py-2.5 text-slate-400 text-xs">
                    <span>Tidak ada agenda, libur, atau cuti pada tanggal ini.</span>
                </div>
            `;
            return;
        }

        Array.from(eventsContainer.children).forEach(item => {
            const type = item.getAttribute('data-type');
            const title = item.getAttribute('data-title');
            const badge = item.getAttribute('data-badge');
            const time = item.getAttribute('data-time') || '';
            const desc = item.getAttribute('data-desc') || '';
            const kind = item.getAttribute('data-kind') || '';

            let badgeBg = 'bg-slate-100 text-slate-700 border-slate-200';
            let iconSvg = '<svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>';

            if (type === 'agenda') {
                badgeBg = 'bg-emerald-100 text-emerald-800 border-emerald-200';
                iconSvg = '<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
            } else if (type === 'holiday') {
                badgeBg = 'bg-rose-100 text-rose-800 border-rose-200';
                iconSvg = '<svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>';
            } else if (type === 'leave') {
                if (kind === 'sakit') {
                    badgeBg = 'bg-amber-100 text-amber-800 border-amber-200';
                    iconSvg = '<svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
                } else {
                    badgeBg = 'bg-emerald-100 text-emerald-800 border-emerald-200';
                    iconSvg = '<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>';
                }
            }

            const div = document.createElement('div');
            div.className = 'flex items-center justify-between p-2 rounded-lg bg-white border border-slate-200/70 shadow-2xs text-xs';
            div.innerHTML = `
                <div class="flex items-center space-x-2 min-w-0 pr-2">
                    <span class="shrink-0">${iconSvg}</span>
                    <div class="min-w-0">
                        <div class="font-bold text-slate-800 truncate">${title}</div>
                        ${desc || time ? `<div class="text-[10px] text-slate-500 truncate">${time ? time + (desc ? ' • ' + desc : '') : desc}</div>` : ''}
                    </div>
                </div>
                <span class="shrink-0 text-[9px] font-bold px-2 py-0.5 rounded-full border ${badgeBg}">${badge}</span>
            `;
            listContainer.appendChild(div);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('managerAgendaModal');
        if (modal && modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }

        // Auto-select today on mobile
        const todayCell = document.querySelector('.cal-day-cell[data-is-today="1"]') || document.querySelector('.cal-day-cell');
        if (todayCell) {
            handleDayClick(todayCell);
        }
    });

    function submitManagerAgenda(e) {
        e.preventDefault();
        const submitBtn = document.getElementById('m_submit_btn');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';

        const payload = {
            _token: '{{ csrf_token() }}',
            judul: document.getElementById('m_judul').value,
            tanggal: document.getElementById('m_tanggal').value,
            kategori: document.getElementById('m_kategori').value,
            waktu_mulai: document.getElementById('m_waktu_mulai').value,
            waktu_selesai: document.getElementById('m_waktu_selesai').value,
            deskripsi: document.getElementById('m_deskripsi').value,
        };

        fetch('{{ route("agenda.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Simpan Agenda';
            if (data.success) {
                closeManagerAgendaModal();
                Swal.fire({
                    title: 'Berhasil!',
                    text: data.message || 'Agenda berhasil ditambahkan.',
                    icon: 'success',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Tutup',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    title: 'Gagal!',
                    text: data.message || 'Gagal menyimpan agenda.',
                    icon: 'error',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Tutup',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
            }
        })
        .catch(err => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Simpan Agenda';
            console.error(err);
            Swal.fire({
                title: 'Error!',
                text: 'Terjadi kesalahan saat menyimpan agenda.',
                icon: 'error',
                confirmButtonColor: '#11763e',
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                }
            });
        });
    }

    window.addEventListener('click', function(e) {
        const modal = document.getElementById('managerAgendaModal');
        if (modal && e.target === modal) {
            closeManagerAgendaModal();
        }
    });

</script>
@endpush

@endsection
