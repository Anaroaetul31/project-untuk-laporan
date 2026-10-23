@extends('layouts.app')

@section('content')
<div class="space-y-4 sm:space-y-6 pb-10">
    <!-- Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-4 sm:p-8 overflow-hidden shadow-lg mb-4 sm:mb-6">
        <!-- Animated Decorative Squares (center area, not overlapping content) -->
        <div class="banner-sq-1 absolute top-6 left-1/2 w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-2 absolute top-14 left-[55%] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-3 absolute bottom-6 left-[48%] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-4 absolute bottom-10 left-[60%] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none hidden sm:block"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <!-- Top Badge -->
        <div class="relative z-10 mb-3 sm:mb-5">
            <span class="bg-black/20 text-emerald-50 px-3 sm:px-4 py-1 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide">
                Data SDM &bull; Tahun Operasional {{ date('Y') }}
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 sm:gap-6 lg:gap-8 w-full">
            <!-- Left: Title & Description -->
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-xl sm:text-3xl lg:text-[32px] font-extrabold text-white mb-1.5 sm:mb-3 tracking-tight leading-tight">Data Pegawai</h1>
                <div class="text-emerald-50/90 text-xs sm:text-[14px] font-normal leading-relaxed max-w-xl mb-3 sm:mb-7">
                    Kelola data, posisi, dan status penempatan seluruh pegawai.
                </div>
                <div class="flex flex-wrap items-center gap-3 sm:gap-6 text-[11px] sm:text-[12px] text-emerald-100 font-medium">
                    <div class="flex items-center space-x-1.5 sm:space-x-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>{{ $employees->count() }} Pegawai Aktif</span>
                    </div>
                    <div class="flex items-center space-x-1.5 sm:space-x-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span>Terverifikasi Biometrik</span>
                    </div>
                </div>
            </div>

            <!-- Right: Stat Card + Button -->
            <div class="shrink-0 flex flex-col space-y-3 sm:space-y-4 w-full lg:w-[320px]">
                <div class="flex space-x-2.5 sm:space-x-3">
                    <a href="{{ route('pegawai.create') }}" class="flex-1 flex justify-center items-center space-x-1.5 sm:space-x-2 bg-white text-emerald-900 hover:bg-emerald-50 px-3 sm:px-4 py-2.5 sm:py-3 rounded-xl text-xs sm:text-[13px] font-bold transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Tambah Pegawai</span>
                    </a>
                    <a href="{{ route('pegawai.export') }}" class="flex-1 flex justify-center items-center space-x-1.5 sm:space-x-2 bg-black/20 text-white hover:bg-black/30 border border-white/20 px-3 sm:px-4 py-2.5 sm:py-3 rounded-xl text-xs sm:text-[13px] font-bold transition-all cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>Export Excel (.xlsx)</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Ringkasan Data Pegawai -->
    <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
        <!-- Card 1: TOTAL TALENTA AKTIF -->
        <div class="metric-card bg-white rounded-xl sm:rounded-2xl p-3 sm:p-5 border border-slate-100 shadow-sm flex flex-col justify-between hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-1 hover:border-emerald-200 transition-all duration-200 cursor-pointer">
            <div class="flex justify-between items-start mb-2 sm:mb-4">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-wider leading-tight">TOTAL TALENTA</span>
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-slate-50 text-slate-600 flex items-center justify-center shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <div class="mb-2 sm:mb-5 mt-1 sm:mt-2">
                <div class="text-2xl sm:text-4xl font-extrabold text-slate-900 leading-none mb-1.5 sm:mb-2">{{ $totalEmployees ?? $employees->total() }}</div>
                <div class="text-[9px] sm:text-[10px] font-bold bg-emerald-50 text-emerald-600 px-2 sm:px-3 py-0.5 sm:py-1 rounded-full border border-emerald-100/50 inline-block">Terdaftar</div>
            </div>
            <div class="border-t border-slate-50 pt-2 sm:pt-3 flex items-start space-x-1.5 sm:space-x-2">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                <span class="text-[10px] sm:text-[11px] text-slate-500 leading-tight">100% Terverifikasi<span class="hidden sm:inline"><br>Biometrik</span></span>
            </div>
        </div>

        <!-- Card 2: HADIR DI KANTOR (WFO) -->
        <div class="metric-card bg-white rounded-xl sm:rounded-2xl p-3 sm:p-5 border border-emerald-100 shadow-sm flex flex-col justify-between hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-1 hover:border-emerald-300 transition-all duration-200 cursor-pointer">
            <div class="flex justify-between items-start mb-2 sm:mb-4">
                <span class="text-[9px] sm:text-[10px] font-bold text-emerald-700 uppercase tracking-wider leading-tight">HADIR (WFO)</span>
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
            </div>
            <div class="flex items-end space-x-1 sm:space-x-1.5 mb-1.5 sm:mb-3 mt-1">
                <div class="text-2xl sm:text-4xl font-extrabold text-emerald-600 leading-none">{{ $totalWfo ?? 0 }}</div>
                <div class="text-[10px] sm:text-[11px] font-semibold text-slate-400 mb-0.5 sm:mb-1 truncate">/ {{ $totalEmployees ?? $employees->total() }} Pegawai</div>
            </div>
            <div class="w-full h-1 sm:h-1.5 bg-slate-100 rounded-full mb-2 sm:mb-3 overflow-hidden">
                <div class="h-full bg-emerald-600 rounded-full w-[94.5%]"></div>
            </div>
            <div class="border-t border-slate-50 pt-2 sm:pt-3 flex items-start justify-between">
                <div class="flex items-start space-x-1 sm:space-x-1.5">
                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 mt-1 shrink-0"></div>
                    <span class="text-[9px] sm:text-[10px] text-emerald-600 font-medium leading-tight">94.5% Keterisian</span>
                </div>
                <span class="text-[9px] sm:text-[10px] text-emerald-600 font-medium leading-tight text-right hidden sm:block">Menara Astra Lt.<br>28</span>
            </div>
        </div>

        <!-- Card 3: KERJA REMOTE (WFH) -->
        <div class="metric-card bg-white rounded-xl sm:rounded-2xl p-3 sm:p-5 border border-blue-100 shadow-sm flex flex-col justify-between hover:shadow-lg hover:shadow-blue-500/10 hover:-translate-y-1 hover:border-emerald-200 transition-all duration-200 cursor-pointer">
            <div class="flex justify-between items-start mb-2 sm:mb-4">
                <span class="text-[9px] sm:text-[10px] font-bold text-blue-700 uppercase tracking-wider leading-tight sm:mt-1">REMOTE (WFH)</span>
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <div class="flex items-center space-x-2 sm:space-x-3 mb-2 sm:mb-5 mt-1 sm:mt-2">
                <div class="text-2xl sm:text-4xl font-extrabold text-blue-600 leading-none">{{ $totalWfh ?? 0 }}</div>
                <div class="text-[9px] sm:text-[10px] font-bold bg-blue-50 text-blue-600 px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full border border-blue-100/50">Remote</div>
            </div>
            <div class="border-t border-slate-50 pt-2 sm:pt-3 flex items-center space-x-1.5 sm:space-x-2">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                <span class="text-[10px] sm:text-[11px] text-slate-500 leading-tight truncate">IP Aman</span>
            </div>
        </div>

        <!-- Card 4: IZIN & CUTI -->
        <div class="metric-card bg-white rounded-xl sm:rounded-2xl p-3 sm:p-5 border border-amber-100 shadow-sm flex flex-col justify-between hover:shadow-lg hover:shadow-amber-500/10 hover:-translate-y-1 hover:border-emerald-200 transition-all duration-200 cursor-pointer">
            <div class="flex justify-between items-start mb-2 sm:mb-4">
                <span class="text-[9px] sm:text-[10px] font-bold text-amber-700 uppercase tracking-wider leading-tight sm:mt-1">IZIN & CUTI</span>
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 12l4 4m0-4l-4 4"></path></svg>
                </div>
            </div>
            <div class="flex items-center space-x-2 sm:space-x-3 mb-2 sm:mb-5 mt-1 sm:mt-2">
                <div class="text-2xl sm:text-4xl font-extrabold text-amber-500 leading-none">{{ $totalCuti ?? 0 }}</div>
                <div class="text-[9px] sm:text-[10px] font-bold bg-amber-50 text-amber-600 px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full border border-amber-100/50">Cuti</div>
            </div>
            <div class="border-t border-slate-50 pt-2 sm:pt-3 flex items-center space-x-1.5 sm:space-x-2">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-14 0 9 9 0 0118 0z"></path></svg>
                <span class="text-[10px] sm:text-[11px] text-slate-500 leading-tight truncate">Dari sistem</span>
            </div>
        </div>
    </div>

    <!-- Toolbar: Pencarian, Filter, dan Pilihan Mode Tampilan -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-3.5 sm:p-4 space-y-3">
        <form id="filter-form-pegawai" action="{{ route('pegawai.index') }}" method="GET" class="space-y-3">
            <input type="hidden" name="department" id="input-department" value="{{ request('department') }}">
            <input type="hidden" name="status" id="select-status" value="{{ request('status') }}">

            <div class="flex flex-col md:flex-row justify-between items-stretch md:items-center gap-3">
                <!-- Pencarian (Server-Side: Tekan Enter untuk Mencari) -->
                <div class="relative flex-1 max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="search" name="search" id="input-search" value="{{ request('search') }}" onsearch="if(!this.value) document.getElementById('filter-form-pegawai').submit()" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block pl-10 pr-4 py-2 sm:py-2.5 placeholder-slate-400 transition-colors" placeholder="Cari nama, NIK, jabatan...">
                </div>

                <!-- Filter Status & Toggle Mode Tampilan -->
                <div class="flex items-center space-x-2.5">
                    <!-- Custom Dropdown Status (Cantik & Tidak Terpotong) -->
                    <div class="relative custom-status-dropdown flex-1 sm:flex-none">
                        <button type="button" onclick="toggleEmployeeStatusDropdown(event)" class="w-full sm:w-auto h-[38px] px-3.5 bg-white hover:bg-slate-50 border border-slate-200 hover:border-slate-300 text-slate-700 text-xs font-semibold rounded-xl flex items-center justify-between sm:justify-start space-x-2 transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20 shadow-2xs">
                            <span id="selected-employee-status-label">{{ request('status') ? request('status') : 'Semua Status' }}</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" id="employee-status-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <!-- Menu Dropdown Cantik -->
                        <div id="employee-status-menu" class="hidden absolute right-0 top-full mt-1.5 w-44 bg-white rounded-xl shadow-xl border border-slate-100 py-1.5 z-50 text-xs animation-fade-in">
                            <button type="button" onclick="selectEmployeeStatus('')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ !request('status') ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}" data-val="">
                                <span>Semua Status</span>
                                @if(!request('status'))
                                    <svg class="w-3.5 h-3.5 text-emerald-600 status-check" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                @endif
                            </button>
                            <button type="button" onclick="selectEmployeeStatus('Pegawai Tetap')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ request('status') === 'Pegawai Tetap' ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}" data-val="Pegawai Tetap">
                                <div class="flex items-center space-x-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Pegawai Tetap</span>
                                </div>
                                @if(request('status') === 'Pegawai Tetap')
                                    <svg class="w-3.5 h-3.5 text-emerald-600 status-check" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                @endif
                            </button>
                            <button type="button" onclick="selectEmployeeStatus('Pegawai Kontrak')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ request('status') === 'Pegawai Kontrak' ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}" data-val="Pegawai Kontrak">
                                <div class="flex items-center space-x-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                    <span>Pegawai Kontrak</span>
                                </div>
                                @if(request('status') === 'Pegawai Kontrak')
                                    <svg class="w-3.5 h-3.5 text-emerald-600 status-check" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                @endif
                            </button>
                            <button type="button" onclick="selectEmployeeStatus('Magang')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ request('status') === 'Magang' ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}" data-val="Magang">
                                <div class="flex items-center space-x-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                    <span>Magang</span>
                                </div>
                                @if(request('status') === 'Magang')
                                    <svg class="w-3.5 h-3.5 text-emerald-600 status-check" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                @endif
                            </button>
                            <button type="button" onclick="selectEmployeeStatus('Paruh Waktu')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ request('status') === 'Paruh Waktu' ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}" data-val="Paruh Waktu">
                                <div class="flex items-center space-x-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    <span>Paruh Waktu</span>
                                </div>
                                @if(request('status') === 'Paruh Waktu')
                                    <svg class="w-3.5 h-3.5 text-emerald-600 status-check" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                @endif
                            </button>
                        </div>
                    </div>

                    @if(request('search') || request('department') || request('status'))
                        <a href="{{ route('pegawai.index') }}" class="h-[38px] px-3 bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 rounded-xl text-xs font-semibold transition-colors shrink-0 flex items-center justify-center space-x-1" title="Reset Filter">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            <span class="hidden sm:inline">Reset</span>
                        </a>
                    @endif

                    <!-- Tombol Mode Tampilan (Kotak-kotak / Grid vs Tabel) -->
                    <div class="relative flex items-center bg-slate-100 p-1 rounded-xl border border-slate-200 shrink-0">
                        <!-- Sliding Pill -->
                        <div id="view-toggle-pill" class="absolute left-1 top-1 bottom-1 w-8 bg-white rounded-lg shadow-sm border border-slate-200/60 transition-transform duration-300 ease-out z-0"></div>
                        
                        <button type="button" id="btn-mode-table" onclick="setViewMode('table')" class="relative z-10 w-8 h-8 rounded-lg transition-colors flex items-center justify-center" title="Mode Tabel">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                        </button>
                        <button type="button" id="btn-mode-grid" onclick="setViewMode('grid')" class="relative z-10 w-8 h-8 rounded-lg transition-colors flex items-center justify-center" title="Mode Kotak-kotak (Grid)">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filter Tab Divisi -->
            @if(isset($departments) && $departments->count() > 0)
            <div class="relative border-t border-slate-100 pt-3">
                <!-- Tombol Navigasi Geser Kiri / Kanan -->
                <button type="button" onclick="scrollDeptTabs('left')" id="btn-scroll-dept-left" class="hidden absolute left-0 top-1/2 -translate-y-1/2 z-10 w-7 h-7 bg-white/95 hover:bg-white text-slate-600 rounded-full shadow-md border border-slate-200 items-center justify-center transition-all hover:scale-105" title="Geser ke kiri">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button type="button" onclick="scrollDeptTabs('right')" id="btn-scroll-dept-right" class="hidden absolute right-0 top-1/2 -translate-y-1/2 z-10 w-7 h-7 bg-white/95 hover:bg-white text-slate-600 rounded-full shadow-md border border-slate-200 items-center justify-center transition-all hover:scale-105" title="Geser ke kanan">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                </button>

                <div id="dept-tabs-container" class="flex items-center space-x-1.5 overflow-x-auto pb-2 text-xs scroll-smooth select-none cursor-grab active:cursor-grabbing px-1" style="scrollbar-width: thin; -webkit-overflow-scrolling: touch;">
                    <button type="button" onclick="filterDepartment('')" class="dept-tab px-3 py-1.5 rounded-lg font-medium transition-colors shrink-0 {{ !request('department') ? 'bg-[#0e5c2b] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">Semua Divisi</button>
                    @foreach($departments as $dept)
                        <button type="button" onclick="filterDepartment('{{ $dept }}')" class="dept-tab px-3 py-1.5 rounded-lg font-medium transition-colors shrink-0 {{ request('department') === $dept ? 'bg-[#0e5c2b] text-white font-semibold shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                            {{ $dept }}
                        </button>
                    @endforeach
                </div>
            </div>
            @endif
        </form>
    </div>

    <!-- Pesan jika hasil pencarian kosong -->
    <div id="no-results" class="hidden py-12 text-center text-slate-500 bg-white rounded-2xl border border-dashed border-slate-200">
        <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        <p class="text-sm font-semibold text-slate-700">Tidak ada data pegawai yang sesuai</p>
        <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian atau filter yang berbeda.</p>
    </div>

    <!-- 1. MODE KOTAK-KOTAK (GRID VIEW) -->
    <div id="view-grid">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-5">
            @forelse($employees as $employee)
            @php
                $fullNameLower = strtolower($employee->full_name);
                $statusLower = strtolower($employee->status);
                $posLower = strtolower($employee->position);

                $colors = ['0e5c2b', '0369a1', '6d28d9', 'b45309', '0f766e'];
                $color = $colors[$employee->id % count($colors)];
                $avatarSrc = $employee->photo ? Storage::url($employee->photo) : ('https://ui-avatars.com/api/?name=' . urlencode($employee->full_name) . '&background=' . $color . '&color=ffffff&bold=true&size=160');

                if ($employee->status === 'Cuti') {
                    $mode = 'cuti';
                } elseif ($employee->office_id == 3) {
                    $mode = 'wfh';
                } else {
                    $mode = 'wfo';
                }

                // Status Kepegawaian Badge (Top Right)
                if (str_contains(strtolower($employee->status), 'kontrak')) {
                    $badgeClass = 'bg-blue-50 text-blue-800 border-blue-100/80';
                    $badgeText = 'Kontrak';
                } elseif (str_contains(strtolower($employee->status), 'magang')) {
                    $badgeClass = 'bg-purple-50 text-purple-800 border-purple-100/80';
                    $badgeText = 'Magang';
                } else {
                    $badgeClass = 'bg-emerald-50 text-emerald-800 border-emerald-100/80';
                    $badgeText = 'Tetap';
                }

                // Pengaturan Styling sesuai mode
                if ($mode === 'wfo') {
                    $dotColor = 'bg-emerald-500';
                    $roleColor = 'text-emerald-700';
                    $cardBorder = 'border-slate-200/80';
                    $jamPresensi = '08:00';
                    $lokasiWfo = 'Kantor';
                } elseif ($mode === 'wfh') {
                    $dotColor = 'bg-blue-500';
                    $roleColor = 'text-blue-600';
                    $cardBorder = 'border-slate-200/80';
                } else {
                    $dotColor = 'bg-amber-500';
                    $roleColor = 'text-amber-700';
                    $cardBorder = 'border-amber-200/90 shadow-amber-500/5';
                }
            @endphp
            <div class="employee-item bg-white rounded-2xl border {{ $cardBorder }} shadow-xs hover:shadow-md hover:-translate-y-1 active:scale-[0.97] active:bg-emerald-50 active:border-emerald-300 transition-all duration-200 cursor-pointer p-4 sm:p-5 flex flex-col justify-between relative group"
                 data-name="{{ strtolower($employee->full_name) }}"
                 data-code="{{ strtolower($employee->employee_code) }}"
                 data-dept="{{ strtolower($employee->department) }}"
                 data-position="{{ strtolower($employee->position) }}"
                 data-status="{{ $employee->status }}">

                <div>
                    <!-- Header Kartu: Foto dengan Dot, Nama, Posisi & Status Badge -->
                    <div class="flex items-start gap-3 mb-3.5 sm:mb-4">
                        <div class="flex items-start space-x-3 sm:space-x-3.5 min-w-0 flex-1 pr-14 sm:pr-0">
                            <!-- Avatar & Indicator Dot -->
                            <div class="relative shrink-0">
                                <img src="{{ $avatarSrc }}" class="w-11 h-11 sm:w-12 sm:h-12 rounded-full object-cover border border-slate-100 shadow-2xs" style="object-fit: cover;" alt="{{ $employee->full_name }}" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($employee->full_name) }}&background={{ $color }}&color=ffffff&bold=true&size=160';">
                                <span class="absolute bottom-0 right-0 w-2.5 h-2.5 sm:w-3 sm:h-3 {{ $dotColor }} border-2 border-white rounded-full"></span>
                            </div>

                            <!-- Info Pegawai -->
                            <div class="min-w-0 flex-1 pt-0.5">
                                <h3 class="font-bold text-gray-900 text-sm sm:text-base group-hover:text-emerald-700 transition-colors truncate" title="{{ $employee->full_name }}">
                                    {{ $employee->full_name }}
                                </h3>
                                <p class="{{ $roleColor }} text-xs sm:text-sm font-semibold truncate mt-0.5">
                                    {{ $employee->position }}
                                </p>
                                <p class="text-[11px] sm:text-xs text-gray-500 font-medium mt-1 truncate">
                                    <span class="font-mono">NIK:</span> {{ $employee->employee_code }}
                                    <span class="mx-1 text-slate-300">•</span>
                                    <span>Div. {{ $employee->department }}</span>
                                </p>
                            </div>
                        </div>

                        <!-- Status Badge (Top-Right) -->
                        <div class="absolute top-3.5 sm:top-4 right-3.5 sm:right-4 text-center leading-tight px-2.5 py-1 sm:py-1.5 rounded-xl text-[10px] sm:text-[11px] font-bold border {{ $badgeClass }}">
                            {!! $badgeText !!}
                        </div>
                    </div>

                    <!-- Middle Presence Box -->
                    @if($mode === 'wfo')
                    <div class="space-y-2 mb-3 pt-2 border-t border-slate-100">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center space-x-2 text-slate-700 font-medium truncate">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                <span class="truncate">WFO - {{ $lokasiWfo }}</span>
                            </div>
                            <span class="font-bold text-slate-800 shrink-0">{{ $jamPresensi }}</span>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-500">
                            <div class="flex items-center space-x-1.5">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-14 0 9 9 0 0118 0z"></path></svg>
                                <span>Hadir (Face ID)</span>
                            </div>
                            <span>08:00 - 17:00</span>
                        </div>
                    </div>
                    @elseif($mode === 'wfh')
                    <div class="space-y-2 mb-3 pt-2 border-t border-slate-100">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center space-x-2 text-slate-700 font-medium truncate">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                <span class="truncate">WFH - Rumah</span>
                            </div>
                            <span class="font-bold text-slate-800 shrink-0">08:28</span>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-500">
                            <div class="flex items-center space-x-1.5">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                <span>Hadir (Remote)</span>
                            </div>
                            <span>Shift Fleksibel</span>
                        </div>
                    </div>
                    @else
                    <div class="space-y-2 mb-3 pt-2 border-t border-slate-100">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center space-x-2 text-slate-700 font-medium truncate">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                <span class="truncate">Cuti Tahunan</span>
                            </div>
                            <span class="font-bold text-slate-800 shrink-0">Disetujui</span>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-500">
                            <div class="flex items-center space-x-1.5">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                <span>Delegasi: Siti</span>
                            </div>
                            <span>S/d 14 Apr</span>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Footer Kartu: 4 Ikon Aksi -->
                <div class="flex items-center justify-end space-x-2.5 sm:space-x-3 pt-1 text-slate-400">
                        <a href="{{ $employee->phone_number ? 'tel:'.$employee->phone_number : '#' }}" class="hover:text-emerald-600 transition-colors p-1" title="Panggil ({{ $employee->phone_number ?: '-' }})">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </a>
                        <a href="{{ $employee->phone_number ? 'https://wa.me/'.preg_replace('/[^0-9]/', '', $employee->phone_number) : '#' }}" target="_blank" class="hover:text-emerald-600 transition-colors p-1" title="Chat WhatsApp">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        </a>
                        <a href="mailto:{{ $employee->email }}" class="hover:text-emerald-600 transition-colors p-1" title="Kirim Email ({{ $employee->email }})">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </a>

                        <!-- 3-Dots Dropdown Menu -->
                        <div class="relative dropdown-container">
                            <button type="button" onclick="toggleDropdown(this, event)" class="hover:text-slate-700 transition-colors p-1 rounded focus:outline-none" title="Pilihan Lain">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
                            </button>
                            <div class="dropdown-menu hidden absolute right-0 bottom-full mb-2 w-36 bg-white rounded-xl shadow-xl border border-slate-100 py-1.5 z-30 text-xs">
                                <a href="{{ route('pegawai.edit', $employee->id) }}" class="block w-full text-left px-3 py-1.5 text-slate-700 hover:bg-slate-50 flex items-center space-x-2 font-medium">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    <span>Ubah Data</span>
                                </a>
                                <form action="{{ route('pegawai.destroy', $employee->id) }}" method="POST" class="block w-full" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data {{ $employee->full_name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-left px-3 py-1.5 text-rose-600 hover:bg-rose-50 flex items-center space-x-2 font-medium">
                                        <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
            </div>
            @empty
            <div class="col-span-full py-12 text-center text-slate-500 bg-white rounded-2xl border border-dashed border-slate-200">
                Belum ada data pegawai. Silakan klik tombol "Tambah Pegawai".
            </div>
            @endforelse
        </div>
        <div class="mt-4 px-1 text-[11px] text-slate-500 font-medium">
            Total {{ $employees->count() }} pegawai terdaftar
        </div>
    </div>

    <!-- 2. MODE TABEL (TABLE VIEW) -->
    <div id="view-table" class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden hidden">
        <!-- Tampilan List Mobile (Rapi di Layar Ponsel & Tidak Terpotong) -->
        <div class="block md:hidden space-y-3.5 p-1">
            @forelse($employees as $employee)
            @php
                $fullNameLower = strtolower($employee->full_name);
                $statusLower = strtolower($employee->status);
                $posLower = strtolower($employee->position);

                $colors = ['0e5c2b', '0369a1', '6d28d9', 'b45309', '0f766e'];
                $color = $colors[$employee->id % count($colors)];
                $avatarSrc = $employee->photo ? Storage::url($employee->photo) : ('https://ui-avatars.com/api/?name=' . urlencode($employee->full_name) . '&background=' . $color . '&color=ffffff&bold=true&size=160');

                if (str_contains(strtolower($employee->status), 'kontrak')) {
                    $badgeClass = 'bg-blue-50 text-blue-700 border-blue-200';
                } elseif (str_contains(strtolower($employee->status), 'magang')) {
                    $badgeClass = 'bg-purple-50 text-purple-700 border-purple-200';
                } else {
                    $badgeClass = 'bg-emerald-50 text-emerald-800 border-emerald-200';
                }

                if ($employee->status === 'Cuti') {
                    $mode = 'cuti';
                    $dotColor = 'bg-amber-500';
                    $roleColor = 'text-amber-700';
                    $pillBg = 'bg-amber-50 text-amber-700 border-amber-200';
                    $pillText = 'Sedang Cuti';
                    $pillDot = 'bg-amber-500';
                } elseif ($employee->office_id == 3) {
                    $mode = 'wfh';
                    $dotColor = 'bg-blue-500';
                    $roleColor = 'text-blue-600';
                    $pillBg = 'bg-blue-50 text-blue-700 border-blue-200';
                    $pillText = 'Remote Sah';
                    $pillDot = 'bg-blue-500';
                } else {
                    $mode = 'wfo';
                    $dotColor = 'bg-emerald-500';
                    $roleColor = 'text-emerald-700';
                    $pillBg = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                    $pillText = 'Presensi Sah';
                    $pillDot = 'bg-emerald-500';
                }
            @endphp
            <div class="employee-item bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 transition-all hover:border-emerald-300"
                data-name="{{ strtolower($employee->full_name) }}"
                data-code="{{ strtolower($employee->employee_code) }}"
                data-dept="{{ strtolower($employee->department) }}"
                data-position="{{ strtolower($employee->position) }}"
                data-status="{{ $employee->status }}">
                
                <!-- 1. Header: Avatar + Nama + Status -->
                <div class="flex items-center justify-between gap-2.5 pb-3 border-b border-slate-100">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="relative shrink-0">
                            <img src="{{ $avatarSrc }}" class="w-11 h-11 rounded-full object-cover border border-slate-200 shadow-2xs" alt="{{ $employee->full_name }}" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($employee->full_name) }}&background={{ $color }}&color=ffffff&bold=true&size=160';">
                            <span class="absolute bottom-0 right-0 w-3 h-3 {{ $dotColor }} border-2 border-white rounded-full"></span>
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-bold text-slate-800 text-[14px] leading-tight truncate">{{ $employee->full_name }}</h4>
                            <div class="text-[11px] text-slate-400 truncate mt-0.5">{{ $employee->email }}</div>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badgeClass }} shrink-0">
                        {{ $employee->status }}
                    </span>
                </div>

                <!-- 2. Body Info: NIK, Divisi, Jabatan, Presensi -->
                <div class="grid grid-cols-2 gap-2.5 py-3">
                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-2.5">
                        <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block mb-1">NIK & Divisi</span>
                        <div class="font-mono text-xs font-bold text-slate-700">{{ $employee->employee_code }}</div>
                        <div class="text-xs text-slate-600 truncate mt-0.5">Div. {{ $employee->department }}</div>
                    </div>
                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-2.5">
                        <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block mb-1">Jabatan & Presensi</span>
                        <div class="font-bold text-xs {{ $roleColor }} truncate">{{ $employee->position }}</div>
                        <div class="mt-1">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-semibold {{ $pillBg }} border">
                                <span class="w-1.5 h-1.5 rounded-full {{ $pillDot }} mr-1"></span>
                                {{ $pillText }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- 3. Footer: Telepon & Tombol Aksi -->
                <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                    <a href="{{ $employee->phone_number ? 'tel:'.$employee->phone_number : '#' }}" class="inline-flex items-center space-x-1.5 text-xs text-slate-600 hover:text-emerald-700 transition-colors font-medium">
                        <div class="w-7 h-7 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <span class="font-mono">{{ $employee->phone_number ?: '-' }}</span>
                    </a>
                    
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('pegawai.edit', $employee->id) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/60 rounded-xl transition-colors">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            <span>Ubah</span>
                        </a>
                        <form action="{{ route('pegawai.destroy', $employee->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data {{ $employee->full_name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-8 h-8 text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/60 rounded-xl transition-colors flex items-center justify-center" title="Hapus">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="py-8 text-center text-slate-500">
                Belum ada data pegawai. Silakan klik tombol "Tambah Pegawai".
            </div>
            @endforelse
        </div>

        <!-- Tampilan Tabel Desktop (Tetap 100% Utuh Asli) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-[10px] uppercase tracking-wider font-bold">
                        <th class="px-5 py-3.5">Pegawai</th>
                        <th class="px-5 py-3.5">NIK & Divisi</th>
                        <th class="px-5 py-3.5">Jabatan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Presensi</th>
                        <th class="px-5 py-3.5">Kontak</th>
                        <th class="px-5 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($employees as $employee)
                    @php
                        $fullNameLower = strtolower($employee->full_name);
                        $statusLower = strtolower($employee->status);
                        $posLower = strtolower($employee->position);

                        $colors = ['0e5c2b', '0369a1', '6d28d9', 'b45309', '0f766e'];
                        $color = $colors[$employee->id % count($colors)];
                        $avatarSrc = $employee->photo ? Storage::url($employee->photo) : ('https://ui-avatars.com/api/?name=' . urlencode($employee->full_name) . '&background=' . $color . '&color=ffffff&bold=true&size=160');

                        if (str_contains(strtolower($employee->status), 'kontrak')) {
                            $badgeClass = 'bg-blue-50 text-blue-800 border-blue-100/80';
                        } elseif (str_contains(strtolower($employee->status), 'magang')) {
                            $badgeClass = 'bg-purple-50 text-purple-800 border-purple-100/80';
                        } else {
                            $badgeClass = 'bg-emerald-50 text-emerald-800 border-emerald-100/80';
                        }

                        if ($employee->status === 'Cuti') {
                            $mode = 'cuti';
                            $dotColor = 'bg-amber-500';
                            $roleColor = 'text-amber-700';
                            $pillBg = 'bg-slate-100 text-slate-700 border-slate-200';
                            $pillText = 'Sedang Cuti';
                            $pillDot = 'bg-amber-500';
                        } elseif ($employee->office_id == 3) {
                            $mode = 'wfh';
                            $dotColor = 'bg-blue-500';
                            $roleColor = 'text-blue-600';
                            $pillBg = 'bg-blue-50 text-blue-700 border-blue-200/60';
                            $pillText = 'Remote Sah';
                            $pillDot = 'bg-blue-500';
                        } else {
                            $mode = 'wfo';
                            $dotColor = 'bg-emerald-500';
                            $roleColor = 'text-emerald-700';
                            $pillBg = 'bg-emerald-50 text-emerald-700 border-emerald-200/60';
                            $pillText = 'Presensi Sah';
                            $pillDot = 'bg-emerald-500';
                        }
                    @endphp
                    <tr class="employee-item hover:bg-slate-50/80 transition-colors"
                        data-name="{{ strtolower($employee->full_name) }}"
                        data-code="{{ strtolower($employee->employee_code) }}"
                        data-dept="{{ strtolower($employee->department) }}"
                        data-position="{{ strtolower($employee->position) }}"
                        data-status="{{ $employee->status }}">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center space-x-3.5">
                                <div class="relative shrink-0">
                                    <img src="{{ $avatarSrc }}" class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0 shadow-2xs" style="width: 40px; height: 40px; object-fit: cover;" alt="{{ $employee->full_name }}" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($employee->full_name) }}&background={{ $color }}&color=ffffff&bold=true&size=160';">
                                    <span class="absolute bottom-0 right-0 w-2.5 h-2.5 {{ $dotColor }} border-2 border-white rounded-full"></span>
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800 text-[13px]">{{ $employee->full_name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $employee->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 align-middle">
                            <div class="text-slate-700 font-mono text-[11px] font-semibold">{{ $employee->employee_code }}</div>
                            <div class="text-slate-500 text-[11px]">Div. {{ $employee->department }}</div>
                        </td>
                        <td class="px-5 py-3.5 align-middle font-semibold {{ $roleColor }}">
                            {{ $employee->position }}
                        </td>
                        <td class="px-5 py-3.5 align-middle">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $badgeClass }}">
                                {{ $employee->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 align-middle">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $pillBg }} border shadow-2xs">
                                <span class="w-1.5 h-1.5 rounded-full {{ $pillDot }} mr-1.5"></span>
                                {{ $pillText }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 align-middle font-mono text-[11px] text-slate-600">
                            {{ $employee->phone_number ?: '-' }}
                        </td>
                        <td class="px-5 py-3.5 align-middle text-center">
                            <div class="flex items-center justify-center space-x-1.5">
                                <a href="{{ route('pegawai.edit', $employee->id) }}" class="h-8 px-3 text-xs font-semibold text-slate-700 hover:text-emerald-700 hover:bg-emerald-50 border border-slate-200 rounded-lg transition-colors flex items-center space-x-1 shadow-2xs" title="Ubah">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    <span>Ubah</span>
                                </a>
                                <form action="{{ route('pegawai.destroy', $employee->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data {{ $employee->full_name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-slate-200 hover:border-rose-200 rounded-lg transition-colors flex items-center justify-center shadow-2xs" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-slate-500">
                            Belum ada data pegawai. Silakan klik tombol "Tambah Pegawai".
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 font-medium">
            <span>Menampilkan <strong>{{ $employees->firstItem() ?? 0 }}</strong> - <strong>{{ $employees->lastItem() ?? 0 }}</strong> dari <strong>{{ $employees->total() }}</strong> pegawai terdaftar</span>
            <div class="flex items-center space-x-1">
                {{ $employees->links('pagination::tailwind') }}
            </div>
        </div>
    </div>

</div>

<!-- Modal Tambah / Ubah Pegawai -->
<div id="modal-pegawai" class="fixed inset-0 z-50 {{ $errors->any() ? 'flex' : 'hidden' }} items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeModalPegawai()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center px-6 py-4 border-b border-slate-100 sticky top-0 bg-white z-10">
            <div>
                <h2 id="modal-pegawai-title" class="text-[15px] font-bold text-slate-800">Tambah Pegawai Baru</h2>
                <p class="text-[11px] text-slate-500">Kolom bertanda <span class="text-red-500">*</span> wajib diisi.</p>
            </div>
            <button type="button" onclick="closeModalPegawai()" class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-lg" title="Tutup">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="form-pegawai" method="POST" action="{{ old('_edit_id') ? route('pegawai.update', old('_edit_id')) : route('pegawai.store') }}" class="p-6 space-y-5">
            @csrf
            <input type="hidden" name="_method" id="form-pegawai-method" value="{{ old('_edit_id') ? 'PUT' : 'POST' }}">
            <input type="hidden" name="_edit_id" id="form-pegawai-id" value="{{ old('_edit_id') }}">

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 text-xs px-4 py-3 rounded-xl">
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php $input = 'w-full bg-white border border-slate-200 text-slate-700 text-[13px] rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-3'; @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="full_name" class="block text-[11px] font-bold text-slate-600 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required class="{{ $input }}" placeholder="Contoh: Siti Rahmawati">
                </div>
                <div>
                    <label for="email" class="block text-[11px] font-bold text-slate-600 mb-1.5">Email <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="{{ $input }}" placeholder="nama@perusahaan.com">
                </div>
                <div>
                    <label for="phone_number" class="block text-[11px] font-bold text-slate-600 mb-1.5">Nomor Telepon</label>
                    <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" class="{{ $input }}" placeholder="08xxxxxxxxxx">
                </div>
                <div>
                    <label for="position" class="block text-[11px] font-bold text-slate-600 mb-1.5">Jabatan <span class="text-red-500">*</span></label>
                    @if(isset($jabatans) && $jabatans->count() > 0)
                        <select id="position" name="position" onchange="autoSelectModalDivisi(this)" required class="{{ $input }}">
                            <option value="" disabled selected>Pilih Jabatan</option>
                            @foreach($jabatans as $jb)
                                <option value="{{ $jb->nama_jabatan }}" data-divisi="{{ $jb->divisi }}" @selected(old('position') === $jb->nama_jabatan)>{{ $jb->nama_jabatan }} ({{ $jb->kode_jabatan }})</option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" id="position" name="position" value="{{ old('position') }}" required class="{{ $input }}" placeholder="Contoh: Staf Keuangan">
                    @endif
                </div>
                <div>
                    <label for="department" class="block text-[11px] font-bold text-slate-600 mb-1.5">Divisi <span class="text-red-500">*</span></label>
                    @if(isset($divisis) && $divisis->count() > 0)
                        <select id="department" name="department" required class="{{ $input }}">
                            <option value="" disabled selected>Pilih Divisi</option>
                            @foreach ($divisis as $div)
                                <option value="{{ $div->nama_divisi }}" @selected(old('department') === $div->nama_divisi)>{{ $div->nama_divisi }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" id="department" name="department" value="{{ old('department') }}" required class="{{ $input }}" placeholder="Contoh: Divisi Keuangan">
                    @endif
                </div>
                <div>
                    <label for="status" class="block text-[11px] font-bold text-slate-600 mb-1.5">Status Kepegawaian <span class="text-red-500">*</span></label>
                    <select id="status" name="status" required class="{{ $input }}">
                        @foreach (['Pegawai Tetap', 'Pegawai Kontrak', 'Magang', 'Paruh Waktu'] as $st)
                            <option value="{{ $st }}" @selected(old('status') === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="join_date" class="block text-[11px] font-bold text-slate-600 mb-1.5">Tanggal Bergabung</label>
                    <input type="date" id="join_date" name="join_date" value="{{ old('join_date') }}" class="{{ $input }}">
                </div>
                <div>
                    <label for="annual_leave_quota" class="block text-[11px] font-bold text-slate-600 mb-1.5">Jatah Cuti Tahunan (hari)</label>
                    <input type="number" id="annual_leave_quota" name="annual_leave_quota" min="0" max="60" value="{{ old('annual_leave_quota', 12) }}" class="{{ $input }}">
                </div>
            </div>

            <p id="info-password" class="text-[10px] text-slate-500 bg-slate-50 border border-slate-100 rounded-lg px-3 py-2">
                Kata sandi awal pegawai baru adalah <span class="font-mono font-bold text-slate-700">password123</span>.
            </p>

            <div class="flex justify-end space-x-3 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeModalPegawai()" class="px-5 py-2.5 text-[12px] font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">Batal</button>
                <button type="submit" id="btn-simpan-pegawai" class="px-6 py-2.5 text-[12px] font-bold text-white bg-[#0e5c2b] rounded-xl hover:bg-[#0a4520] transition-colors shadow-lg shadow-green-900/20">Simpan Data</button>
            </div>
        </form>
    </div>
</div>


<!-- Modal Konfirmasi Hapus -->
<div id="modal-delete" class="fixed inset-0 z-[100] hidden items-center justify-center">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity opacity-0" id="modal-delete-backdrop" onclick="closeDeleteModal()"></div>
    
    <div class="relative bg-white rounded-2xl w-full max-w-sm mx-4 shadow-2xl scale-95 opacity-0 transition-all duration-300 transform p-6 sm:p-8" id="modal-delete-content">
        <!-- Close Button -->
        <button onclick="closeDeleteModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 bg-transparent hover:bg-slate-50 p-2 rounded-full transition-colors z-10">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <div class="text-center pt-2">
            <!-- Subtle Alert Icon -->
            <div class="w-16 h-16 mx-auto bg-rose-50 rounded-full flex items-center justify-center mb-5">
                <svg class="w-8 h-8 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            
            <h3 class="text-xl font-bold text-slate-800 mb-2">Hapus Pegawai?</h3>
            <p class="text-slate-500 text-[13px] leading-relaxed mb-8">Anda akan menghapus data <span id="delete-employee-name" class="font-bold text-slate-700"></span>. Tindakan ini permanen dan tidak dapat dibatalkan.</p>
            
            <div class="flex gap-3">
                <button type="button" onclick="closeDeleteModal()" class="flex-1 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-600 font-bold text-[13px] hover:bg-slate-50 transition-colors">Batal</button>
                <button type="button" id="btn-confirm-delete" class="flex-1 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-[13px] transition-colors shadow-sm">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<style>
    .metric-card.active {
        background-color: #11763e !important;
        border-color: #11763e !important;
        color: white !important;
        box-shadow: 0 10px 15px -3px rgba(17, 118, 62, 0.3), 0 4px 6px -2px rgba(17, 118, 62, 0.15) !important;
    }
    .metric-card.active * {
        border-color: rgba(255, 255, 255, 0.2) !important;
    }
    .metric-card.active .text-slate-900,
    .metric-card.active .text-slate-800,
    .metric-card.active .text-slate-600,
    .metric-card.active .text-emerald-700,
    .metric-card.active .text-emerald-600,
    .metric-card.active .text-blue-700,
    .metric-card.active .text-blue-600,
    .metric-card.active .text-amber-700,
    .metric-card.active .text-amber-600 {
        color: white !important;
    }
    .metric-card.active .text-slate-400,
    .metric-card.active .text-slate-500 {
        color: #a7f3d0 !important;
    }
    .metric-card.active .bg-emerald-50,
    .metric-card.active .bg-slate-50,
    .metric-card.active .bg-blue-50,
    .metric-card.active .bg-amber-50 {
        background-color: rgba(255, 255, 255, 0.15) !important;
        color: white !important;
    }
</style>
<script>
    const modalPegawai = document.getElementById('modal-pegawai');
    const formPegawai = document.getElementById('form-pegawai');
    const urlStore = @json(route('pegawai.store'));
    const urlUpdate = @json(url('/pegawai')) + '/';

    // Delete Modal Logic
    let formToSubmit = null;
    const modalDelete = document.getElementById('modal-delete');
    const modalDeleteBackdrop = document.getElementById('modal-delete-backdrop');
    const modalDeleteContent = document.getElementById('modal-delete-content');

    function openDeleteModal(form, name) {
        formToSubmit = form;
        document.getElementById('delete-employee-name').textContent = name;
        
        modalDelete.classList.remove('hidden');
        modalDelete.classList.add('flex');
        
        // Trigger animation
        setTimeout(() => {
            modalDeleteBackdrop.classList.remove('opacity-0');
            modalDeleteContent.classList.remove('opacity-0', 'scale-95');
            modalDeleteContent.classList.add('opacity-100', 'scale-100');
        }, 10);
    }

    function closeDeleteModal() {
        modalDeleteBackdrop.classList.add('opacity-0');
        modalDeleteContent.classList.remove('opacity-100', 'scale-100');
        modalDeleteContent.classList.add('opacity-0', 'scale-95');
        
        setTimeout(() => {
            modalDelete.classList.add('hidden');
            modalDelete.classList.remove('flex');
            formToSubmit = null;
        }, 300);
    }

    document.getElementById('btn-confirm-delete').addEventListener('click', function() {
        if (formToSubmit) {
            formToSubmit.submit();
        }
    });

    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const name = this.dataset.name || 'pegawai ini';
            openDeleteModal(this, name);
        });
    });

    function openModalPegawai(data = null) {
        const isEdit = data && data.id;
        formPegawai.reset();
        document.getElementById('modal-pegawai-title').textContent = isEdit ? 'Ubah Data Pegawai' : 'Tambah Pegawai Baru';
        document.getElementById('btn-simpan-pegawai').textContent = isEdit ? 'Simpan Perubahan' : 'Simpan Data';
        document.getElementById('info-password').classList.toggle('hidden', !!isEdit);
        document.getElementById('form-pegawai-method').value = isEdit ? 'PUT' : 'POST';
        document.getElementById('form-pegawai-id').value = isEdit ? data.id : '';
        formPegawai.action = isEdit ? urlUpdate + data.id : urlStore;

        if (isEdit) {
            ['full_name', 'email', 'phone_number', 'position', 'department', 'status', 'office_id', 'join_date', 'annual_leave_quota']
                .forEach(f => { if (formPegawai.elements[f]) formPegawai.elements[f].value = data[f] ?? ''; });
        }

        modalPegawai.classList.remove('hidden');
        modalPegawai.classList.add('flex');
        setTimeout(() => document.getElementById('full_name').focus(), 50);
    }

    function closeModalPegawai() {
        modalPegawai.classList.add('hidden');
        modalPegawai.classList.remove('flex');
    }

    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModalPegawai(); });



    // Toggle View Mode (Kotak-kotak / Grid vs Tabel)
    const btnGrid = document.getElementById('btn-mode-grid');
    const btnTable = document.getElementById('btn-mode-table');
    const viewGrid = document.getElementById('view-grid');
    const viewTable = document.getElementById('view-table');

    function setViewMode(mode) {
        localStorage.setItem('pegawai_view_mode', mode);
        const pill = document.getElementById('view-toggle-pill');
        
        const activeView = mode === 'table' ? viewTable : viewGrid;
        const hiddenView = mode === 'table' ? viewGrid : viewTable;
        
        // Update toggle pill and button colors
        if (mode === 'table') {
            if (pill) pill.style.transform = 'translateX(0)';
            btnTable.className = 'relative z-10 w-8 h-8 rounded-lg transition-colors flex items-center justify-center text-emerald-800';
            btnGrid.className = 'relative z-10 w-8 h-8 rounded-lg transition-colors flex items-center justify-center text-slate-400 hover:text-slate-600';
        } else {
            if (pill) pill.style.transform = 'translateX(100%)';
            btnGrid.className = 'relative z-10 w-8 h-8 rounded-lg transition-colors flex items-center justify-center text-emerald-800';
            btnTable.className = 'relative z-10 w-8 h-8 rounded-lg transition-colors flex items-center justify-center text-slate-400 hover:text-slate-600';
        }

        // Smooth content transition
        if (!activeView.classList.contains('hidden')) return; // Already active

        hiddenView.classList.add('hidden');
        activeView.classList.remove('hidden');
        
        // Fade in effect
        activeView.style.opacity = '0';
        activeView.style.transition = 'opacity 0.3s ease-out';
        
        // Trigger reflow
        void activeView.offsetWidth;
        activeView.style.opacity = '1';
    }

    // Restore saved view mode or default to table
    const savedMode = localStorage.getItem('pegawai_view_mode') || 'table';
    setViewMode(savedMode);

    // Filtering logic (Search, Status, Department)
    function filterDepartment(dept) {
        const inputDept = document.getElementById('input-department');
        const form = document.getElementById('filter-form-pegawai');
        if (inputDept) inputDept.value = dept;
        if (form) form.submit();
    }

    // Scroll Navigasi Tab Divisi
    function scrollDeptTabs(direction) {
        const container = document.getElementById('dept-tabs-container');
        if (!container) return;
        const scrollAmount = 200;
        container.scrollBy({
            left: direction === 'left' ? -scrollAmount : scrollAmount,
            behavior: 'smooth'
        });
    }

    // Update visibility tombol geser kiri/kanan & drag-to-scroll
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('dept-tabs-container');
        const btnLeft = document.getElementById('btn-scroll-dept-left');
        const btnRight = document.getElementById('btn-scroll-dept-right');

        if (container) {
            function updateScrollButtons() {
                const maxScrollLeft = container.scrollWidth - container.clientWidth;
                if (maxScrollLeft > 10) {
                    if (btnLeft) {
                        if (container.scrollLeft > 10) {
                            btnLeft.classList.remove('hidden');
                            btnLeft.classList.add('flex');
                        } else {
                            btnLeft.classList.add('hidden');
                            btnLeft.classList.remove('flex');
                        }
                    }
                    if (btnRight) {
                        if (container.scrollLeft < maxScrollLeft - 10) {
                            btnRight.classList.remove('hidden');
                            btnRight.classList.add('flex');
                        } else {
                            btnRight.classList.add('hidden');
                            btnRight.classList.remove('flex');
                        }
                    }
                } else {
                    if (btnLeft) { btnLeft.classList.add('hidden'); btnLeft.classList.remove('flex'); }
                    if (btnRight) { btnRight.classList.add('hidden'); btnRight.classList.remove('flex'); }
                }
            }

            container.addEventListener('scroll', updateScrollButtons);
            window.addEventListener('resize', updateScrollButtons);
            setTimeout(updateScrollButtons, 100);

            // Geser menggunakan scroll mouse (wheel)
            container.addEventListener('wheel', function(e) {
                if (e.deltaY !== 0) {
                    e.preventDefault();
                    container.scrollLeft += e.deltaY;
                }
            }, { passive: false });

            // Geser dengan mouse drag (klik & tarik)
            let isDown = false;
            let startX;
            let scrollLeftPos;
            let hasDragged = false;

            container.addEventListener('mousedown', function(e) {
                isDown = true;
                hasDragged = false;
                startX = e.pageX - container.offsetLeft;
                scrollLeftPos = container.scrollLeft;
            });

            container.addEventListener('mouseleave', function() {
                isDown = false;
            });

            container.addEventListener('mouseup', function(e) {
                isDown = false;
            });

            container.addEventListener('mousemove', function(e) {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - container.offsetLeft;
                const walk = (x - startX) * 1.5;
                if (Math.abs(walk) > 5) {
                    hasDragged = true;
                }
                container.scrollLeft = scrollLeftPos - walk;
            });

            // Cegah klik tombol tidak sengaja jika pengguna sedang melakukan drag
            container.querySelectorAll('button').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    if (hasDragged) {
                        e.stopImmediatePropagation();
                        e.preventDefault();
                    }
                }, true);
            });

            // Otomatis scroll ke tab aktif saat halaman pertama kali dibuka
            const activeTab = container.querySelector('.bg-\\[\\#0e5c2b\\]');
            if (activeTab) {
                activeTab.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        }
    });

    // 3-Dots Dropdown menu toggle
    function toggleDropdown(button, event) {
        event.stopPropagation();
        const container = button.closest('.dropdown-container');
        const menu = container.querySelector('.dropdown-menu');
        const isHidden = menu.classList.contains('hidden');
        
        closeAllDropdowns();
        
        if (isHidden) {
            menu.classList.remove('hidden');
        }
    }

    function closeAllDropdowns() {
        document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.add('hidden'));
    }

    document.addEventListener('click', closeAllDropdowns);

    // Custom Employee Status Dropdown Logic
    function toggleEmployeeStatusDropdown(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('employee-status-menu');
        const chevron = document.getElementById('employee-status-chevron');
        if (!menu) return;

        const isHidden = menu.classList.contains('hidden');
        if (isHidden) {
            menu.classList.remove('hidden');
            if (chevron) chevron.style.transform = 'rotate(180deg)';
        } else {
            menu.classList.add('hidden');
            if (chevron) chevron.style.transform = 'rotate(0deg)';
        }
    }

    function selectEmployeeStatus(val) {
        const inputStatus = document.getElementById('select-status');
        const form = document.getElementById('filter-form-pegawai');
        if (inputStatus) inputStatus.value = val;
        document.getElementById('selected-employee-status-label').textContent = val ? val : 'Semua Status';
        
        const menu = document.getElementById('employee-status-menu');
        if (menu) menu.classList.add('hidden');
        const chevron = document.getElementById('employee-status-chevron');
        if (chevron) chevron.style.transform = 'rotate(0deg)';

        if (form) form.submit();
    }

    // Active state for metric cards
    document.querySelectorAll('.metric-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.metric-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Close on outside click
    window.addEventListener('click', function(e) {
        const statusDropdown = document.querySelector('.custom-status-dropdown');
        if (statusDropdown && !statusDropdown.contains(e.target)) {
            const menu = document.getElementById('employee-status-menu');
            const chevron = document.getElementById('employee-status-chevron');
            if (menu) menu.classList.add('hidden');
            if (chevron) chevron.style.transform = 'rotate(0deg)';
        }
    });

    function autoSelectModalDivisi(selectElem) {
        const selectedOpt = selectElem.options[selectElem.selectedIndex];
        const targetDivisi = selectedOpt ? selectedOpt.getAttribute('data-divisi') : '';
        const deptSelect = document.getElementById('department');
        if (deptSelect && targetDivisi) {
            for (let i = 0; i < deptSelect.options.length; i++) {
                if (deptSelect.options[i].value === targetDivisi) {
                    deptSelect.selectedIndex = i;
                    break;
                }
            }
        }
    }

    // Pencarian otomatis (live search) saat mengetik & reset otomatis saat dikosongkan
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('input-search');
        const form = document.getElementById('filter-form-pegawai');
        let debounceTimer = null;

        if (searchInput && form) {
            if (searchInput.value) {
                searchInput.focus();
                const len = searchInput.value.length;
                searchInput.setSelectionRange(len, len);
            }

            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                if (this.value.trim() === '') {
                    form.submit();
                    return;
                }
                debounceTimer = setTimeout(function() {
                    form.submit();
                }, 400);
            });
        }
    });
</script>
@endpush
