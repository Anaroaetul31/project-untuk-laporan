@extends('layouts.app')

@section('content')
@php
    $exportParams = http_build_query(array_filter([
        'start_date' => $startDate,
        'end_date' => $endDate,
        'search' => request('search'),
        'status' => request('status'),
        'department' => request('department'),
    ]));

    $todayStr = \Carbon\Carbon::today()->toDateString();
    $startOfWeekStr = \Carbon\Carbon::now()->startOfWeek()->toDateString();
    $endOfWeekStr = \Carbon\Carbon::now()->endOfWeek()->toDateString();
    $startOfMonthStr = \Carbon\Carbon::now()->startOfMonth()->toDateString();
    $endOfMonthStr = \Carbon\Carbon::now()->endOfMonth()->toDateString();

    $isToday = ($startDate === $todayStr && $endDate === $todayStr);
    $isThisWeek = ($startDate === $startOfWeekStr && $endDate === $endOfWeekStr);
    $isThisMonth = ($startDate === $startOfMonthStr && $endDate === $endOfMonthStr);
    $hasActiveFilter = request('search') || request('department') || request('status') || ($startDate !== $startOfMonthStr || $endDate !== $endOfMonthStr);
@endphp
<div class="space-y-4 sm:space-y-6 pb-24 sm:pb-10">
    <!-- Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-4 sm:p-8 overflow-hidden shadow-lg mb-4 sm:mb-6">
        <!-- Animated Decorative Squares -->
        <div class="banner-sq-1 absolute top-6 left-1/2 w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-2 absolute top-14 left-[55%] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-3 absolute bottom-6 left-[48%] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-4 absolute bottom-10 left-[60%] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none hidden sm:block"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <div class="relative z-10 mb-2 sm:mb-4">
            <span class="bg-black/20 text-emerald-50 px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide inline-flex items-center">
                Modul Administrasi HRD &bull; Laporan Presensi
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 sm:gap-6 w-full">
            <div class="w-full lg:max-w-xl">
                <h1 class="text-xl sm:text-3xl font-extrabold text-white mb-1.5 sm:mb-2 tracking-tight leading-snug">
                    Rekap & Laporan Absensi
                </h1>
                <p class="hidden sm:block text-emerald-50/90 text-xs sm:text-[13px] font-normal leading-relaxed mb-3 sm:mb-4">
                    Pantau kehadiran karyawan harian atau periodik, validasi catatan biometrik, serta ekspor data ke Excel dan PDF untuk payroll.
                </p>
                <div class="inline-flex flex-col sm:flex-row items-start sm:items-center gap-1.5 sm:gap-3 text-[10px] sm:text-[11px] text-emerald-100 font-medium bg-black/15 px-3 py-2 rounded-xl border border-white/10 w-full sm:w-auto">
                    <span class="flex items-center space-x-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Periode: <strong class="text-white">{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong></span>
                    </span>
                    <span class="text-white/30 hidden sm:inline">&bull;</span>
                    <span class="flex items-center space-x-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span><strong class="text-white">{{ $totalPegawai }}</strong> Pegawai Aktif</span>
                    </span>
                </div>
            </div>

            <!-- Tombol Aksi Ekspor Excel & Cetak PDF -->
            <div class="flex flex-row items-center gap-2 sm:gap-2.5 shrink-0 w-full lg:w-auto">
                <a href="{{ route('hrd.rekap-absensi.export-excel', request()->all()) }}" class="flex-1 lg:flex-none inline-flex items-center justify-center space-x-2 px-3.5 sm:px-4 py-2.5 bg-white hover:bg-emerald-50 active:scale-95 text-emerald-900 rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-950/20 border border-white/20 cursor-pointer" title="Unduh File Excel Format Matriks Rekap Kehadiran">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span class="whitespace-nowrap">Unduh Excel</span>
                </a>
                <a href="{{ route('hrd.rekap-absensi.export-pdf', request()->all()) }}" target="_blank" class="flex-1 lg:flex-none inline-flex items-center justify-center space-x-2 px-3.5 sm:px-4 py-2.5 bg-emerald-800/80 hover:bg-emerald-900 active:scale-95 text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-950/20 border border-white/10 cursor-pointer" title="Cetak Dokumen Resmi atau Simpan PDF">
                    <svg class="w-4 h-4 text-emerald-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    <span class="whitespace-nowrap">Cetak PDF</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Ringkasan Statistik Presensi & Kedisiplinan -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 sm:gap-3">
        <!-- Card 1: Pegawai Aktif -->
        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center space-x-3">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider truncate">Pegawai</div>
                <div class="text-base sm:text-xl font-black text-slate-800 leading-tight mt-0.5 truncate">{{ $totalPegawai }} <span class="text-[10px] font-semibold text-slate-400">Org</span></div>
            </div>
        </div>

        <!-- Card 2: Tepat Waktu -->
        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center space-x-3">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider truncate">Tepat Waktu</div>
                <div class="text-base sm:text-xl font-black text-emerald-700 leading-tight mt-0.5 truncate">{{ $totalHadir }} <span class="text-[10px] font-semibold text-emerald-600">Kali</span></div>
            </div>
        </div>

        <!-- Card 3: Terlambat -->
        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center space-x-3">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider truncate">Terlambat</div>
                <div class="text-base sm:text-xl font-black text-amber-600 leading-tight mt-0.5 truncate">{{ $totalTerlambat }} <span class="text-[10px] font-semibold text-amber-500">Kali</span></div>
            </div>
        </div>

        <!-- Card 4: Izin & Cuti -->
        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center space-x-3">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider truncate">Izin / Cuti</div>
                <div class="text-base sm:text-xl font-black text-purple-700 leading-tight mt-0.5 truncate">{{ $totalIzinCuti ?? 0 }} <span class="text-[10px] font-semibold text-purple-500">Hari</span></div>
            </div>
        </div>

        <!-- Card 5: Alpa (Bolos) -->
        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center space-x-3 {{ ($totalAlpa ?? 0) > 0 ? 'bg-rose-50/40 border-rose-200' : '' }}">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl {{ ($totalAlpa ?? 0) > 0 ? 'bg-rose-100 text-rose-700' : 'bg-rose-50 text-rose-500' }} flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider truncate">Alpa (Bolos)</div>
                <div class="text-base sm:text-xl font-black {{ ($totalAlpa ?? 0) > 0 ? 'text-rose-700' : 'text-slate-700' }} leading-tight mt-0.5 truncate">{{ $totalAlpa ?? 0 }} <span class="text-[10px] font-semibold {{ ($totalAlpa ?? 0) > 0 ? 'text-rose-500' : 'text-slate-400' }}">Hari</span></div>
            </div>
        </div>

        <!-- Card 6: Belum Absen / Kedisiplinan -->
        @if(($totalBelumAbsen ?? 0) > 0)
            <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center space-x-3 bg-amber-50/30 border-amber-200">
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider truncate">Belum Absen</div>
                    <div class="text-base sm:text-xl font-black text-amber-700 leading-tight mt-0.5 truncate">{{ $totalBelumAbsen }} <span class="text-[10px] font-semibold text-amber-500">Org</span></div>
                </div>
            </div>
        @else
            <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center space-x-3">
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider truncate">Kedisiplinan</div>
                    <div class="text-base sm:text-xl font-black text-indigo-700 leading-tight mt-0.5 truncate">
                        {{ $totalPresensi > 0 ? round(($totalHadir / $totalPresensi) * 100) : 0 }}%
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Filter Bar & Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-3.5 sm:p-6 border-b border-slate-100 bg-slate-50/50">
            <form action="{{ route('hrd.rekap-absensi') }}" method="GET" class="space-y-3 sm:space-y-4" id="form-rekap-filter">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center space-x-2">
                            <h2 class="text-sm sm:text-lg font-bold text-slate-800 leading-tight">Filter Data Kehadiran</h2>
                            @if($hasActiveFilter)
                                <span class="sm:hidden px-2 py-0.5 bg-emerald-100 text-emerald-800 text-[10px] font-bold rounded-full border border-emerald-200">
                                    Filter Aktif
                                </span>
                            @endif
                        </div>
                        <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5 hidden sm:block">Tentukan rentang tanggal dan parameter filter untuk menyaring data.</p>
                    </div>

                    <!-- Mobile Filter Toggle Button -->
                    <button type="button" onclick="toggleMobileFilter()" id="btn-toggle-mobile-filter" class="sm:hidden inline-flex items-center space-x-1 px-2.5 py-1.5 bg-white border border-slate-200 text-slate-600 rounded-lg text-[11px] font-semibold shadow-2xs active:bg-slate-50 cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        <span id="text-toggle-filter">Tutup</span>
                        <svg class="w-3 h-3 text-slate-400 transition-transform duration-200 transform rotate-180" id="icon-toggle-filter" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <!-- Quick Range Presets (Desktop) -->
                    <div class="hidden sm:flex items-center space-x-1.5 sm:space-x-2">
                        <button type="button" onclick="setPreset('today')" class="px-3 py-1.5 border rounded-lg text-xs font-semibold transition-colors whitespace-nowrap shadow-2xs {{ $isToday ? 'bg-emerald-50 border-emerald-500 text-emerald-700 font-bold' : 'bg-white border-slate-200 text-slate-600 hover:border-emerald-500 hover:text-emerald-700' }}">Hari Ini</button>
                        <button type="button" onclick="setPreset('this_week')" class="px-3 py-1.5 border rounded-lg text-xs font-semibold transition-colors whitespace-nowrap shadow-2xs {{ $isThisWeek ? 'bg-emerald-50 border-emerald-500 text-emerald-700 font-bold' : 'bg-white border-slate-200 text-slate-600 hover:border-emerald-500 hover:text-emerald-700' }}">Minggu Ini</button>
                        <button type="button" onclick="setPreset('this_month')" class="px-3 py-1.5 border rounded-lg text-xs font-semibold transition-colors whitespace-nowrap shadow-2xs {{ $isThisMonth ? 'bg-emerald-50 border-emerald-500 text-emerald-700 font-bold' : 'bg-white border-slate-200 text-slate-600 hover:border-emerald-500 hover:text-emerald-700' }}">Bulan Ini</button>
                    </div>
                </div>

                <div id="filter-form-content" class="pt-1">
                    <div class="flex flex-col md:flex-row md:items-center gap-2.5">
                        <!-- Search Input -->
                        <div class="relative flex-1 min-w-[200px]">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="search" name="search" id="input-search-rekap" value="{{ request('search') }}" onsearch="if(!this.value) this.form.submit()" placeholder="Cari nama atau ID pegawai..." class="w-full bg-white border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 block pl-9 pr-3 py-2 transition-colors">
                        </div>

                        <!-- Divisi & Status Dropdowns -->
                        <div class="flex items-center gap-2">
                            <!-- Custom Divisi Dropdown -->
                            <div class="relative custom-rekap-divisi w-36 sm:w-40 shrink-0">
                                <input type="hidden" name="department" id="input-rekap-department" value="{{ request('department') }}">
                                <button type="button" onclick="toggleRekapDivisi(event)" class="w-full h-[38px] px-3 bg-white border border-slate-200 hover:border-slate-300 text-slate-700 text-xs font-medium rounded-xl flex items-center justify-between transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                    <span id="label-rekap-department" class="truncate pr-1">
                                        {{ request('department') ?: 'Semua Divisi' }}
                                    </span>
                                    <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200 shrink-0" id="chevron-rekap-department" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                
                                <div id="menu-rekap-department" class="hidden absolute left-0 right-0 top-full mt-1 bg-white rounded-xl shadow-xl border border-slate-100 py-1.5 z-50 text-xs max-h-56 overflow-y-auto">
                                    <button type="button" onclick="selectRekapDepartment('')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ !request('department') ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}">
                                        <span>Semua Divisi</span>
                                        @if(!request('department'))
                                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                        @endif
                                    </button>
                                    @foreach($departments as $dept)
                                        <button type="button" onclick="selectRekapDepartment('{{ $dept }}')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ request('department') === $dept ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}">
                                            <span class="truncate pr-2">{{ $dept }}</span>
                                            @if(request('department') === $dept)
                                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Custom Status Dropdown -->
                            <div class="relative custom-rekap-status w-32 sm:w-36 shrink-0">
                                <input type="hidden" name="status" id="input-rekap-status" value="{{ request('status') }}">
                                <button type="button" onclick="toggleRekapStatus(event)" class="w-full h-[38px] px-3 bg-white border border-slate-200 hover:border-slate-300 text-slate-700 text-xs font-medium rounded-xl flex items-center justify-between transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                    <span id="label-rekap-status" class="capitalize truncate pr-1">
                                        @if(request('status') === 'hadir') Hadir 
                                        @elseif(request('status') === 'terlambat') Terlambat 
                                        @elseif(request('status') === 'alpa') Alpa (Bolos)
                                        @elseif(request('status') === 'belum_absen') Belum Absen
                                        @elseif(request('status') === 'izin') Izin / Cuti
                                        @else Semua Status @endif
                                    </span>
                                    <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200 shrink-0" id="chevron-rekap-status" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                
                                <div id="menu-rekap-status" class="hidden absolute left-0 right-0 top-full mt-1 bg-white rounded-xl shadow-xl border border-slate-100 py-1.5 z-50 text-xs">
                                    <button type="button" onclick="selectRekapStatus('')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ !request('status') ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}">
                                        <span>Semua Status</span>
                                        @if(!request('status'))
                                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                        @endif
                                    </button>
                                    <button type="button" onclick="selectRekapStatus('hadir')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ request('status') === 'hadir' ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}">
                                        <div class="flex items-center space-x-2">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                            <span>Hadir</span>
                                        </div>
                                        @if(request('status') === 'hadir')
                                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                        @endif
                                    </button>
                                    <button type="button" onclick="selectRekapStatus('terlambat')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ request('status') === 'terlambat' ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}">
                                        <div class="flex items-center space-x-2">
                                            <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                                            <span>Terlambat</span>
                                        </div>
                                        @if(request('status') === 'terlambat')
                                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                        @endif
                                    </button>
                                    <button type="button" onclick="selectRekapStatus('alpa')" class="w-full text-left px-3.5 py-2 hover:bg-rose-50 hover:text-rose-800 flex items-center justify-between {{ request('status') === 'alpa' ? 'font-bold text-rose-700 bg-rose-50/60' : 'text-slate-700' }}">
                                        <div class="flex items-center space-x-2">
                                            <span class="w-2 h-2 rounded-full bg-rose-500 shrink-0"></span>
                                            <span>Alpa (Bolos)</span>
                                        </div>
                                        @if(request('status') === 'alpa')
                                            <svg class="w-3.5 h-3.5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                        @endif
                                    </button>
                                    <button type="button" onclick="selectRekapStatus('belum_absen')" class="w-full text-left px-3.5 py-2 hover:bg-amber-50 hover:text-amber-800 flex items-center justify-between {{ request('status') === 'belum_absen' ? 'font-bold text-amber-700 bg-amber-50/60' : 'text-slate-700' }}">
                                        <div class="flex items-center space-x-2">
                                            <span class="w-2 h-2 rounded-full bg-amber-400 shrink-0"></span>
                                            <span>Belum Presensi</span>
                                        </div>
                                        @if(request('status') === 'belum_absen')
                                            <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                        @endif
                                    </button>
                                    <button type="button" onclick="selectRekapStatus('izin')" class="w-full text-left px-3.5 py-2 hover:bg-purple-50 hover:text-purple-800 flex items-center justify-between {{ request('status') === 'izin' ? 'font-bold text-purple-700 bg-purple-50/60' : 'text-slate-700' }}">
                                        <div class="flex items-center space-x-2">
                                            <span class="w-2 h-2 rounded-full bg-purple-500 shrink-0"></span>
                                            <span>Izin / Cuti</span>
                                        </div>
                                        @if(request('status') === 'izin')
                                            <svg class="w-3.5 h-3.5 text-purple-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                        @endif
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Date Range: Start & End -->
                        <div class="flex items-center gap-1.5 shrink-0">
                            <input type="date" id="input-start-date" name="start_date" value="{{ $startDate }}" class="w-32 sm:w-36 h-[38px] bg-white border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-2.5 py-1.5" title="Tanggal Mulai">
                            <span class="text-slate-400 text-xs">–</span>
                            <input type="date" id="input-end-date" name="end_date" value="{{ $endDate }}" class="w-32 sm:w-36 h-[38px] bg-white border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-2.5 py-1.5" title="Tanggal Selesai">
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-1.5 shrink-0 self-end md:self-auto">
                            @if($hasActiveFilter)
                                <a href="{{ route('hrd.rekap-absensi') }}" class="text-center bg-slate-100 hover:bg-slate-200 text-slate-600 px-3 h-[38px] flex items-center rounded-xl text-xs font-bold transition-colors">
                                    Reset
                                </a>
                            @endif
                            <button type="submit" class="bg-[#11763e] hover:bg-[#0a4520] text-white px-4 h-[38px] rounded-xl text-xs font-bold transition-colors shadow-xs cursor-pointer flex items-center justify-center space-x-1.5">
                                <svg class="w-3.5 h-3.5 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                                <span>Filter</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Mobile Card List View (Khusus Tampilan Layar HP: Rapi, Jelas, & Nyaman Tanpa Terpotong) -->
        <div class="block md:hidden p-3 sm:p-4 space-y-3 bg-slate-50/50">
            @forelse($attendances as $absen)
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 transition-all">
                    <!-- 1. Header: Profil Karyawan & Status Badge -->
                    <div class="flex items-start justify-between gap-2.5 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-full bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                                <img src="{{ ($absen->employee && $absen->employee->photo) ? Storage::url($absen->employee->photo) : ('https://ui-avatars.com/api/?name=' . urlencode($absen->employee->full_name ?? 'User') . '&background=E2E8F0&color=475569') }}" class="w-full h-full object-cover">
                            </div>
                            <div class="min-w-0">
                                <div class="font-bold text-slate-800 text-[13px] leading-tight truncate">{{ $absen->employee->full_name ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400 font-mono mt-0.5">{{ $absen->employee->employee_code ?? '-' }}</div>
                                <div class="text-[11px] text-slate-500 flex flex-wrap items-center gap-x-1.5 gap-y-0.5 mt-0.5">
                                    <span class="font-medium text-slate-600">{{ $absen->employee->position ?? '-' }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="text-slate-400">{{ $absen->employee->department ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="shrink-0">
                            @if($absen->status === 'hadir')
                                <span class="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-full border border-emerald-200/80 inline-flex items-center gap-1 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hadir
                                </span>
                            @elseif($absen->status === 'terlambat')
                                <span class="bg-amber-50 text-amber-700 text-[10px] font-bold px-2.5 py-1 rounded-full border border-amber-200/80 inline-flex items-center gap-1 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Terlambat
                                </span>
                            @elseif($absen->status === 'alpa')
                                <span class="bg-rose-50 text-rose-700 text-[10px] font-bold px-2.5 py-1 rounded-full border border-rose-200/80 inline-flex items-center gap-1 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Alpa (Bolos)
                                </span>
                            @elseif($absen->status === 'belum_absen')
                                <span class="bg-amber-50 text-amber-700 text-[10px] font-bold px-2.5 py-1 rounded-full border border-amber-200/80 inline-flex items-center gap-1 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Belum Presensi
                                </span>
                            @elseif(in_array($absen->status, ['sakit', 'tahunan', 'menikah', 'izin', 'cuti']))
                                <span class="bg-purple-50 text-purple-700 text-[10px] font-bold px-2.5 py-1 rounded-full border border-purple-200/80 inline-flex items-center gap-1 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span> {{ ucfirst($absen->status) }}
                                </span>
                            @else
                                <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2.5 py-1 rounded-full inline-flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> {{ ucfirst($absen->status) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- 2. Detail Tanggal & Waktu Presensi -->
                    <div class="py-3 border-b border-slate-100 space-y-2.5 text-xs">
                        <div class="flex items-center text-slate-700 font-semibold text-[11px]">
                            <svg class="w-3.5 h-3.5 text-emerald-600 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span>{{ \Carbon\Carbon::parse($absen->date)->locale('id')->translatedFormat('l, d F Y') }}</span>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-2">
                            <!-- Jam Masuk -->
                            <div class="bg-slate-50/80 rounded-xl p-2.5 border border-slate-100 flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Jam Masuk</span>
                                    @if($absen->clock_in_time)
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    @elseif($absen->status === 'alpa')
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    @elseif($absen->status === 'belum_absen')
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                    @endif
                                </div>
                                @if($absen->clock_in_time)
                                    <div class="font-bold text-slate-800 text-xs font-mono">{{ substr($absen->clock_in_time, 0, 5) }} <span class="text-[10px] font-normal text-slate-400">WIB</span></div>
                                    @if($absen->clock_in_distance)
                                        <div class="text-[10px] text-slate-500 flex items-center mt-1">
                                            <svg class="w-3 h-3 mr-0.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                            <span>{{ round($absen->clock_in_distance) }}m dari kantor</span>
                                        </div>
                                    @endif
                                @elseif($absen->status === 'alpa')
                                    <span class="text-rose-600 font-bold text-[11px]">Tidak Hadir (Alpa)</span>
                                @elseif($absen->status === 'belum_absen')
                                    <span class="text-amber-600 font-semibold text-[11px]">Belum Presensi</span>
                                @elseif(in_array($absen->status, ['sakit', 'tahunan', 'menikah', 'izin', 'cuti']))
                                    <span class="text-purple-700 font-bold text-[11px] truncate" title="{{ $absen->keterangan }}">{{ $absen->keterangan ?? ucfirst($absen->status) }}</span>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">-</span>
                                @endif
                            </div>

                            <!-- Jam Pulang -->
                            <div class="bg-slate-50/80 rounded-xl p-2.5 border border-slate-100 flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Jam Pulang</span>
                                    @if($absen->clock_out_time)
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                    @endif
                                </div>
                                @if($absen->clock_out_time)
                                    <div class="font-bold text-slate-800 text-xs font-mono">{{ substr($absen->clock_out_time, 0, 5) }} <span class="text-[10px] font-normal text-slate-400">WIB</span></div>
                                    @if($absen->clock_out_distance)
                                        <div class="text-[10px] text-slate-500 flex items-center mt-1">
                                            <svg class="w-3 h-3 mr-0.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                            <span>{{ round($absen->clock_out_distance) }}m dari kantor</span>
                                        </div>
                                    @endif
                                @elseif($absen->clock_in_time)
                                    <div class="text-slate-400 italic text-[11px] flex items-center space-x-1 mt-0.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                        <span>Belum checkout</span>
                                    </div>
                                @elseif($absen->status === 'alpa')
                                    <span class="text-slate-400 italic text-[11px]">-</span>
                                @elseif($absen->status === 'belum_absen')
                                    <span class="text-slate-400 italic text-[11px]">Menunggu Masuk</span>
                                @elseif(in_array($absen->status, ['sakit', 'tahunan', 'menikah', 'izin', 'cuti']))
                                    <span class="text-purple-600 text-[11px]">Disetujui HRD</span>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">-</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- 3. Footer: Tombol Aksi Excel -->
                    <div class="pt-3">
                        @if($absen->employee)
                            @php
                                $absenMonthStart = \Carbon\Carbon::parse($absen->date)->startOfMonth()->toDateString();
                                $absenMonthEnd = \Carbon\Carbon::parse($absen->date)->endOfMonth()->toDateString();
                            @endphp
                            <a href="{{ route('hrd.rekap-absensi.export-excel', [
                                'employee_id' => $absen->employee_id,
                                'start_date' => $absenMonthStart,
                                'end_date' => $absenMonthEnd
                            ]) }}" 
                               class="w-full inline-flex items-center justify-center space-x-2 px-3 py-2 bg-emerald-50 hover:bg-[#11763e] active:bg-[#0c6a46] text-emerald-800 hover:text-white active:text-white rounded-xl text-xs font-bold transition-all border border-emerald-200/90 shadow-2xs group cursor-pointer"
                               title="Unduh Rekap Bulanan Excel {{ $absen->employee->full_name }}">
                                <svg class="w-4 h-4 text-emerald-600 group-hover:text-white transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                <span>Unduh Rekap Bulanan Excel</span>
                            </a>
                        @else
                            <span class="text-slate-300 text-xs block text-center py-1">-</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-10 text-center bg-white rounded-2xl border border-slate-200/80 p-6">
                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xs font-bold text-slate-700">Tidak ada data presensi pada periode ini</h3>
                    <p class="text-[11px] text-slate-400 mt-1">Silakan sesuaikan tanggal mulai dan tanggal selesai pada form filter di atas.</p>
                </div>
            @endforelse
        </div>

        <!-- Table (Tampilan Desktop: 100% Utuh dan Terjaga) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50 text-[10px] uppercase text-slate-400 font-bold border-b border-slate-100 tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Karyawan</th>
                        <th class="px-6 py-4">Divisi & Jabatan</th>
                        <th class="px-6 py-4">Tanggal Presensi</th>
                        <th class="px-6 py-4">Jam Masuk</th>
                        <th class="px-6 py-4">Jam Pulang</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($attendances as $absen)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                                        <img src="{{ ($absen->employee && $absen->employee->photo) ? Storage::url($absen->employee->photo) : ('https://ui-avatars.com/api/?name=' . urlencode($absen->employee->full_name ?? 'User') . '&background=E2E8F0&color=475569') }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800 text-[13px]">{{ $absen->employee->full_name ?? '-' }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">{{ $absen->employee->employee_code ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-700">{{ $absen->employee->position ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $absen->employee->department ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-700">
                                {{ \Carbon\Carbon::parse($absen->date)->locale('id')->translatedFormat('l, d M Y') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($absen->clock_in_time)
                                    <div class="font-bold text-slate-800 font-mono">{{ substr($absen->clock_in_time, 0, 5) }} WIB</div>
                                    @if($absen->clock_in_distance)
                                        <div class="text-[10px] text-slate-400 flex items-center mt-0.5">
                                            <svg class="w-3 h-3 mr-0.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                            {{ round($absen->clock_in_distance) }}m dari kantor
                                        </div>
                                    @endif
                                @elseif($absen->status === 'alpa')
                                    <span class="text-rose-600 font-semibold text-xs flex items-center">
                                        <svg class="w-3.5 h-3.5 mr-1 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Tidak Hadir (Alpa)
                                    </span>
                                @elseif($absen->status === 'belum_absen')
                                    <span class="text-amber-600 font-medium italic text-xs">Belum Absen Masuk</span>
                                @elseif(in_array($absen->status, ['sakit', 'tahunan', 'menikah', 'izin', 'cuti']))
                                    <span class="text-purple-700 font-semibold text-xs block max-w-xs truncate" title="{{ $absen->keterangan }}">
                                        {{ $absen->keterangan ?? ucfirst($absen->status) }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($absen->clock_out_time)
                                    <div class="font-bold text-slate-800 font-mono">{{ substr($absen->clock_out_time, 0, 5) }} WIB</div>
                                    @if($absen->clock_out_distance)
                                        <div class="text-[10px] text-slate-400 flex items-center mt-0.5">
                                            <svg class="w-3 h-3 mr-0.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                            {{ round($absen->clock_out_distance) }}m dari kantor
                                        </div>
                                    @endif
                                @elseif($absen->clock_in_time)
                                    <span class="text-slate-400 italic">Belum checkout</span>
                                @elseif($absen->status === 'alpa')
                                    <span class="text-slate-400 italic">-</span>
                                @elseif($absen->status === 'belum_absen')
                                    <span class="text-slate-400 italic">Menunggu</span>
                                @elseif(in_array($absen->status, ['sakit', 'tahunan', 'menikah', 'izin', 'cuti']))
                                    <span class="text-purple-500 text-xs italic">Cuti/Izin Resmi</span>
                                @else
                                    <span class="text-slate-400 italic">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($absen->status === 'hadir')
                                    <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-3 py-1 rounded-full border border-emerald-200">
                                        Hadir Tepat Waktu
                                    </span>
                                @elseif($absen->status === 'terlambat')
                                    <span class="bg-amber-100 text-amber-800 text-[10px] font-bold px-3 py-1 rounded-full border border-amber-200">
                                        Terlambat
                                    </span>
                                @elseif($absen->status === 'alpa')
                                    <span class="bg-rose-100 text-rose-800 text-[10px] font-bold px-3 py-1 rounded-full border border-rose-200">
                                        Alpa (Bolos)
                                    </span>
                                @elseif($absen->status === 'belum_absen')
                                    <span class="bg-amber-50 text-amber-700 text-[10px] font-bold px-3 py-1 rounded-full border border-amber-200">
                                        Belum Presensi
                                    </span>
                                @elseif(in_array($absen->status, ['sakit', 'tahunan', 'menikah', 'izin', 'cuti']))
                                    <span class="bg-purple-100 text-purple-800 text-[10px] font-bold px-3 py-1 rounded-full border border-purple-200">
                                        {{ ucfirst($absen->status) }}
                                    </span>
                                @else
                                    <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-3 py-1 rounded-full">
                                        {{ ucfirst($absen->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($absen->employee)
                                    @php
                                        $absenMonthStart = \Carbon\Carbon::parse($absen->date)->startOfMonth()->toDateString();
                                        $absenMonthEnd = \Carbon\Carbon::parse($absen->date)->endOfMonth()->toDateString();
                                    @endphp
                                    <a href="{{ route('hrd.rekap-absensi.export-excel', [
                                        'employee_id' => $absen->employee_id,
                                        'start_date' => $absenMonthStart,
                                        'end_date' => $absenMonthEnd
                                    ]) }}" 
                                       class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-[#11763e] text-emerald-700 hover:text-white rounded-lg text-[11px] font-bold transition-all border border-emerald-200/80 hover:border-emerald-700 shadow-xs group cursor-pointer"
                                       title="Unduh Rekap Excel 1 Bulan ({{ \Carbon\Carbon::parse($absen->date)->translatedFormat('F Y') }}) - {{ $absen->employee->full_name }}">
                                        <svg class="w-3.5 h-3.5 text-emerald-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                        </svg>
                                        <span>Unduh Excel</span>
                                    </a>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-700">Tidak ada data presensi pada periode ini</h3>
                                    <p class="text-xs text-slate-400 mt-1">Silakan sesuaikan tanggal mulai dan tanggal selesai pada form filter di atas.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-3.5 sm:p-4 border-t border-slate-100 bg-slate-50/50 flex flex-col md:flex-row items-center justify-between gap-3 text-xs text-slate-500 font-medium">
            <span class="text-[11px] sm:text-xs text-center md:text-left">Menampilkan <strong>{{ $attendances->firstItem() ?? 0 }}</strong> - <strong>{{ $attendances->lastItem() ?? 0 }}</strong> dari <strong>{{ $attendances->total() }}</strong> catatan presensi pada periode terpilih.</span>
            <div class="flex items-center space-x-1">
                {{ $attendances->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleMobileFilter() {
        const content = document.getElementById('filter-form-content');
        const text = document.getElementById('text-toggle-filter');
        const icon = document.getElementById('icon-toggle-filter');
        
        if (content) {
            const isHidden = content.classList.contains('hidden');
            if (isHidden) {
                content.classList.remove('hidden');
                if (text) text.textContent = 'Tutup';
                if (icon) icon.classList.add('rotate-180');
            } else {
                content.classList.add('hidden');
                if (text) text.textContent = 'Filter';
                if (icon) icon.classList.remove('rotate-180');
            }
        }
    }

    function setPreset(range) {
        const startInput = document.getElementById('input-start-date');
        const endInput = document.getElementById('input-end-date');
        const now = new Date();

        const formatDate = (date) => {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        };

        if (range === 'today') {
            startInput.value = formatDate(now);
            endInput.value = formatDate(now);
        } else if (range === 'this_week') {
            const firstDay = new Date(now.setDate(now.getDate() - now.getDay() + (now.getDay() === 0 ? -6 : 1))); // Senin
            const lastDay = new Date(firstDay);
            lastDay.setDate(lastDay.getDate() + 6); // Minggu
            startInput.value = formatDate(firstDay);
            endInput.value = formatDate(lastDay);
        } else if (range === 'this_month') {
            const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
            const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);
            startInput.value = formatDate(firstDay);
            endInput.value = formatDate(lastDay);
        }

        // Auto submit form
        startInput.closest('form').submit();
    }

    // Custom Dropdown Divisi Logic
    function toggleRekapDivisi(event) {
        event.stopPropagation();
        const menu = document.getElementById('menu-rekap-department');
        const chevron = document.getElementById('chevron-rekap-department');
        const statusMenu = document.getElementById('menu-rekap-status');
        const statusChevron = document.getElementById('chevron-rekap-status');
        
        if (statusMenu && !statusMenu.classList.contains('hidden')) {
            statusMenu.classList.add('hidden');
            if (statusChevron) statusChevron.classList.remove('rotate-180');
        }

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

    function selectRekapDepartment(dept) {
        const input = document.getElementById('input-rekap-department');
        const label = document.getElementById('label-rekap-department');
        const menu = document.getElementById('menu-rekap-department');
        const chevron = document.getElementById('chevron-rekap-department');

        if (input) input.value = dept;
        if (label) label.textContent = dept || 'Semua Divisi';
        if (menu) menu.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');
    }

    // Custom Dropdown Status Logic
    function toggleRekapStatus(event) {
        event.stopPropagation();
        const menu = document.getElementById('menu-rekap-status');
        const chevron = document.getElementById('chevron-rekap-status');
        const divMenu = document.getElementById('menu-rekap-department');
        const divChevron = document.getElementById('chevron-rekap-department');

        if (divMenu && !divMenu.classList.contains('hidden')) {
            divMenu.classList.add('hidden');
            if (divChevron) divChevron.classList.remove('rotate-180');
        }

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

    function selectRekapStatus(status) {
        const input = document.getElementById('input-rekap-status');
        const label = document.getElementById('label-rekap-status');
        const menu = document.getElementById('menu-rekap-status');
        const chevron = document.getElementById('chevron-rekap-status');

        if (input) input.value = status;
        if (label) {
            if (status === 'hadir') label.textContent = 'Hadir';
            else if (status === 'terlambat') label.textContent = 'Terlambat';
            else if (status === 'alpa') label.textContent = 'Alpa (Bolos)';
            else if (status === 'belum_absen') label.textContent = 'Belum Presensi';
            else if (status === 'izin') label.textContent = 'Izin / Cuti';
            else label.textContent = 'Semua Status';
        }
        if (menu) menu.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');
    }

    // Outside click listener
    document.addEventListener('click', function(e) {
        const divContainer = document.querySelector('.custom-rekap-divisi');
        const divMenu = document.getElementById('menu-rekap-department');
        const divChevron = document.getElementById('chevron-rekap-department');

        if (divContainer && !divContainer.contains(e.target) && divMenu && !divMenu.classList.contains('hidden')) {
            divMenu.classList.add('hidden');
            if (divChevron) divChevron.classList.remove('rotate-180');
        }

        const statusContainer = document.querySelector('.custom-rekap-status');
        const statusMenu = document.getElementById('menu-rekap-status');
        const statusChevron = document.getElementById('chevron-rekap-status');

        if (statusContainer && !statusContainer.contains(e.target) && statusMenu && !statusMenu.classList.contains('hidden')) {
            statusMenu.classList.add('hidden');
            if (statusChevron) statusChevron.classList.remove('rotate-180');
        }
    });

    // Pencarian otomatis (live search) saat mengetik & reset otomatis saat dikosongkan
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('input-search-rekap');
        let debounceTimer = null;

        if (searchInput && searchInput.form) {
            if (searchInput.value) {
                searchInput.focus();
                const len = searchInput.value.length;
                searchInput.setSelectionRange(len, len);
            }

            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                if (this.value.trim() === '') {
                    this.form.submit();
                    return;
                }
                const form = this.form;
                debounceTimer = setTimeout(function() {
                    form.submit();
                }, 400);
            });
        }
    });
</script>
@endpush
@endsection
