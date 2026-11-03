@extends('layouts.app')

@section('content')
<div class="space-y-4 sm:space-y-6 pb-12">
    <!-- Header Banner Persis Halaman Manajemen Shift & Jadwal -->
    <div class="relative bg-[#11763e] rounded-2xl p-4 sm:p-8 overflow-hidden shadow-lg">
        <div class="absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none"></div>

        <div class="relative z-10 mb-2.5 sm:mb-4">
            <span class="bg-black/20 text-emerald-50 px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide inline-flex items-center">
                <span class="hidden sm:inline">Administrasi HRD &bull; Pengaturan Jam Operasional & Shift</span>
                <span class="sm:hidden">Administrasi HRD &bull; Jam Operasional & Shift</span>
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 sm:gap-6 w-full">
            <div class="max-w-2xl">
                <h1 class="text-xl sm:text-3xl font-extrabold text-white mb-1.5 sm:mb-2 tracking-tight">Manajemen Shift & Jadwal</h1>
                <p class="text-emerald-50/90 text-xs sm:text-sm leading-relaxed mb-3 sm:mb-4">
                    Kelola master shift, toleransi keterlambatan khusus per shift, dukungan shift malam lintas hari, dan penugasan jadwal kerja pegawai.
                </p>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 sm:gap-4 text-[11px] sm:text-xs text-emerald-100 font-medium">
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 shrink-0"></span>
                        <span class="hidden sm:inline">{{ $totalShifts ?? 0 }} Master Shift Aktif</span>
                        <span class="sm:hidden">{{ $totalShifts ?? 0 }} Shift Aktif</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-300 shrink-0"></span>
                        <span class="hidden sm:inline">{{ $nightShiftCount ?? 0 }} Shift Lintas Hari</span>
                        <span class="sm:hidden">{{ $nightShiftCount ?? 0 }} Shift Malam</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-blue-300 shrink-0"></span>
                        <span class="hidden sm:inline">{{ $totalSchedulesThisMonth ?? 0 }} Jadwal Terplot Bulan Ini</span>
                        <span class="sm:hidden">{{ $totalSchedulesThisMonth ?? 0 }} Terplot Bulan Ini</span>
                    </div>
                </div>
            </div>

            <!-- Right: Action Buttons (Banner) -->
            <div class="shrink-0 flex items-center gap-2.5 sm:gap-3 w-full lg:w-auto">
                <a href="{{ route('hrd.shift.index') }}" class="flex-1 lg:flex-initial flex items-center justify-center space-x-2 bg-white text-emerald-950 hover:bg-emerald-50 px-4 py-2.5 rounded-xl text-xs sm:text-[13px] font-bold shadow-sm hover:shadow transition-all cursor-pointer whitespace-nowrap active:scale-95">
                    <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Shift</span>
                </a>

                <a href="{{ route('hrd.shift.export-excel', request()->all()) }}" class="flex-1 lg:flex-initial flex items-center justify-center space-x-2 bg-black/20 hover:bg-black/30 text-white border border-white/20 px-4 py-2.5 rounded-xl text-xs sm:text-[13px] font-bold transition-all cursor-pointer whitespace-nowrap active:scale-95">
                    <svg class="w-4 h-4 text-emerald-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    <span>Export Excel</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 sm:py-3.5 rounded-xl text-xs font-semibold flex items-center space-x-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-xl text-xs space-y-1 shadow-sm">
            <div class="font-bold">Periksa input Anda:</div>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- TAB NAVIGATOR & TOMBOL AKSI JADWAL -->
    <div class="flex flex-wrap items-center gap-2.5 sm:border-b sm:border-slate-200 sm:pb-3">
        <!-- 1. Tab Jadwal Kerja & Master Shift -->
        <a href="{{ route('hrd.shift.index', ['tab' => 'jadwal']) }}"
           class="group inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 whitespace-nowrap bg-white hover:bg-[#11763e] text-slate-700 hover:text-white border border-slate-200 hover:border-[#11763e] active:bg-[#0d5c30]">
            <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110 duration-200 text-emerald-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            <span>Jadwal Kerja & Master Shift</span>
        </a>

        <!-- 2. Tab Tukar Shift Pegawai -->
        <a href="{{ route('hrd.shift.index', ['tab' => 'tukar_shift']) }}"
           class="group inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 whitespace-nowrap bg-white hover:bg-[#11763e] text-slate-700 hover:text-white border border-slate-200 hover:border-[#11763e] active:bg-[#0d5c30]">
            <svg class="w-4 h-4 shrink-0 transition-transform group-hover:rotate-180 duration-300 text-emerald-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
            <span>Tukar Shift Pegawai</span>
            @if(($pendingHrdSwapCount ?? 0) > 0)
                <span class="bg-rose-500 text-white text-[10px] font-extrabold px-1.5 py-0.5 rounded-full animate-pulse ml-1 shrink-0">
                    {{ $pendingHrdSwapCount }}
                </span>
            @endif
        </a>

        <!-- 3. Tombol Buat Jadwal Otomatis (Sedang Aktif: Hijau Emerald) -->
        <a href="{{ route('hrd.shift.auto-generate.page') }}" 
           class="group inline-flex items-center space-x-2 bg-[#11763e] text-white shadow-xs px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 whitespace-nowrap">
            <svg class="w-4 h-4 text-emerald-200 shrink-0 transition-transform group-hover:scale-125 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
            <span>Buat Jadwal Otomatis</span>
        </a>

        <!-- 4. Tombol Atur Jadwal Pegawai (Normal: Putih) -->
        <a href="{{ route('hrd.shift.assign.page') }}" 
           class="group inline-flex items-center space-x-2 bg-white hover:bg-[#11763e] text-slate-700 hover:text-white border border-slate-200 hover:border-[#11763e] active:bg-[#0d5c30] px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-xs hover:shadow-md transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0 active:scale-95 cursor-pointer whitespace-nowrap">
            <svg class="w-4 h-4 text-emerald-600 group-hover:text-white shrink-0 transition-transform group-hover:scale-125 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <span>Atur Jadwal Pegawai</span>
        </a>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <!-- Sub Header -->
        <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-800">Buat Jadwal Shift Otomatis 1 Bulan</h2>
                    <p class="text-xs text-slate-500">Bantu buatkan jadwal kerja bergilir untuk seluruh karyawan secara adil, rapi, dan seimbang.</p>
                </div>
            </div>
            <a href="{{ route('hrd.shift.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
                ✕ Tutup
            </a>
        </div>

        <form action="{{ route('hrd.shift.auto-generate') }}" method="POST">
            @csrf

            <!-- Konten Utama: 2 Kolom Seimbang (Kiri: Pengaturan, Kanan: Pilih Karyawan) -->
            <div class="p-6 sm:p-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    
                    <!-- KOLOM KIRI: PENGATURAN SHIFT & ATURAN (5 Kolom) -->
                    <div class="lg:col-span-5 space-y-4.5">
                        
                        <!-- 1. Periode Waktu -->
                        <div class="bg-slate-50/80 border border-slate-200/90 rounded-2xl p-4.5 shadow-2xs">
                            <div class="flex items-center gap-2 mb-3.5 text-slate-800 font-bold text-sm">
                                <span class="w-6 h-6 rounded-lg bg-emerald-100 text-[#11763e] flex items-center justify-center text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </span>
                                <span>Periode Bulan & Tahun</span>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Bulan</label>
                                    <select name="month" required class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-slate-800 font-semibold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                                        @for($m = 1; $m <= 12; $m++)
                                            <option value="{{ $m }}" {{ ($selectedMonth ?? now()->month) == $m ? 'selected' : '' }}>
                                                {{ \Carbon\Carbon::createFromDate(null, $m, 1)->locale('id')->translatedFormat('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tahun</label>
                                    <select name="year" required class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-slate-800 font-semibold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                                        @for($y = date('Y'); $y <= date('Y') + 1; $y++)
                                            <option value="{{ $y }}" {{ ($selectedYear ?? now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Pengaturan Hari Libur & Shift -->
                        <div class="bg-slate-50/80 border border-slate-200/90 rounded-2xl p-4.5 shadow-2xs space-y-4">
                            <div class="flex items-center gap-2 text-slate-800 font-bold text-sm">
                                <span class="w-6 h-6 rounded-lg bg-emerald-100 text-[#11763e] flex items-center justify-center text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </span>
                                <span>Aturan Shift & Libur</span>
                            </div>

                            <!-- Pola Libur -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Hari Libur Mingguan</label>
                                <select name="off_pattern" required class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-slate-800 font-semibold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                                    <option value="weekend">Libur Akhir Pekan (Sabtu & Minggu Libur - 5 Hari Kerja)</option>
                                    <option value="rotasi_1_hari">Libur Bergantian 1 Hari per Minggu (6 Hari Kerja)</option>
                                    <option value="rotasi_2_hari">Libur Bergantian 2 Hari per Minggu (5 Hari Kerja)</option>
                                    <option value="none">Masuk Setiap Hari (Tanpa Libur Mingguan)</option>
                                </select>
                            </div>

                            <!-- Pilihan Shift -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label class="block text-xs font-semibold text-slate-600">Shift yang Diikutsertakan</label>
                                    <span class="text-[11px] text-slate-400 font-medium">Centang shift aktif</span>
                                </div>
                                <div class="space-y-2">
                                    @foreach($shifts as $s)
                                        <label class="flex items-center justify-between p-2.5 sm:p-3 bg-white hover:bg-emerald-50/60 rounded-xl border border-slate-200 hover:border-emerald-300 cursor-pointer transition-all select-none shadow-2xs">
                                            <div class="flex items-center space-x-2.5 min-w-0">
                                                <input type="checkbox" name="shift_ids[]" value="{{ $s->id }}" checked class="auto-shift-checkbox rounded text-[#11763e] focus:ring-emerald-500 h-4.5 w-4.5 cursor-pointer">
                                                <span class="text-xs sm:text-sm font-bold text-slate-800 truncate">{{ $s->nama_shift }}</span>
                                            </div>
                                            <span class="text-xs font-mono font-medium text-emerald-800 bg-emerald-50 border border-emerald-200/80 px-2.5 py-1 rounded-lg shrink-0">
                                                {{ substr($s->jam_masuk,0,5) }} - {{ substr($s->jam_pulang,0,5) }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Checkbox Timpa Jadwal Lama -->
                            <label class="flex items-start space-x-3 p-3 bg-white border border-slate-200 rounded-xl cursor-pointer select-none hover:bg-emerald-50/40 transition-colors">
                                <input type="checkbox" name="overwrite" id="auto_overwrite" value="1" checked class="rounded text-[#11763e] focus:ring-emerald-500 h-4.5 w-4.5 mt-0.5 shrink-0 cursor-pointer">
                                <div class="min-w-0 flex-1">
                                    <span class="text-xs font-bold text-slate-800 block">Perbarui Jadwal Lama</span>
                                    <span class="text-[11px] text-slate-500 leading-tight block mt-0.5">Otomatis timpa jika karyawan sudah memiliki jadwal pada bulan tersebut.</span>
                                </div>
                            </label>
                        </div>

                        <!-- 3. Tips Info Pembagian -->
                        <input type="hidden" name="pattern_mode" value="rotasi">
                        <div class="bg-emerald-50/60 border border-emerald-200 rounded-2xl p-4 flex items-start space-x-3 shadow-2xs">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-[#11763e] flex items-center justify-center shrink-0 border border-emerald-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="text-xs text-slate-700 leading-relaxed min-w-0">
                                <strong class="text-slate-900 block mb-0.5 font-bold">Sistem Pembagian Adil & Merata</strong>
                                Shift kerja digilir secara teratur (Pagi &rarr; Siang &rarr; Malam &rarr; Libur) agar beban kerja karyawan seimbang. Anda tetap bisa <strong>Tukar Shift</strong> jika berhalangan.
                            </div>
                        </div>

                    </div>

                    <!-- KOLOM KANAN: DAFTAR KARYAWAN TARGET (7 Kolom - LEGA & LUAS) -->
                    <div class="lg:col-span-7 flex flex-col bg-slate-50/80 border border-slate-200/90 rounded-2xl p-4.5 shadow-2xs">
                        
                        <!-- Header Karyawan -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 mb-3.5">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-emerald-100 text-[#11763e] flex items-center justify-center text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </span>
                                <h4 class="text-sm font-bold text-slate-800">Pilih Karyawan Target</h4>
                                <span id="autoSelectedEmpBadge" class="bg-emerald-100 text-[#11763e] text-xs font-bold px-3 py-0.5 rounded-full border border-emerald-300">
                                    0 Terpilih
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="autoSelectAllEmployees(true)" class="text-xs font-bold text-[#11763e] hover:text-[#0a4520] bg-emerald-100/70 hover:bg-emerald-200/80 px-3.5 py-1.5 rounded-xl transition-colors cursor-pointer border border-emerald-300">
                                    Pilih Semua
                                </button>
                                <button type="button" onclick="autoSelectAllEmployees(false)" class="text-xs font-semibold text-slate-600 hover:text-slate-800 bg-white hover:bg-slate-100 px-3.5 py-1.5 rounded-xl transition-colors cursor-pointer border border-slate-300">
                                    Batal Pilih
                                </button>
                            </div>
                        </div>

                        <!-- Toolbar Pencarian & Filter Divisi -->
                        <div class="flex flex-col sm:flex-row gap-2.5 mb-3.5">
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                                <input type="text" id="autoSearchEmpInput" onkeyup="filterAutoEmployeeList()" placeholder="Ketik nama karyawan atau divisi untuk mencari..." class="w-full bg-white border border-slate-300 rounded-xl pl-9.5 pr-3.5 py-2.5 text-xs sm:text-sm text-slate-800 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                            </div>
                            @php
                                $deptListAuto = $employees->pluck('department')->unique()->filter()->values();
                            @endphp
                            @if($deptListAuto->count() > 0)
                                <div class="flex items-center gap-2 shrink-0">
                                    <select id="autoFilterDeptSelect" onchange="filterAutoEmployeeList()" class="bg-white border border-slate-300 text-slate-800 text-xs sm:text-sm rounded-xl px-3 py-2.5 font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 max-w-[150px] truncate cursor-pointer">
                                        <option value="">Semua Divisi</option>
                                        @foreach($deptListAuto as $dept)
                                            <option value="{{ strtolower($dept) }}">{{ $dept }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" onclick="autoSelectFilteredDepartment()" title="Pilih Semua Karyawan di Divisi Ini" class="bg-[#11763e] hover:bg-[#0a4520] text-white text-xs font-bold px-3 py-2.5 rounded-xl transition-colors cursor-pointer whitespace-nowrap shadow-xs">
                                        + Divisi
                                    </button>
                                </div>
                            @endif
                        </div>

                        <!-- Daftar Karyawan Server-Side Container -->
                        <div id="autoEmpListContainer" class="hidden max-h-[360px] overflow-y-auto border border-slate-200 rounded-xl p-2 bg-white" style="columns: 2; column-gap: 6px;">
                            <!-- Data Karyawan Dirender Secara Dinamis Sesuai Ketikan Pencarian / Filter Server-Side -->
                        </div>
                        <div id="autoLoadingIndicator" class="hidden text-center py-6 text-xs text-emerald-700 bg-emerald-50/50 rounded-xl border border-emerald-100">
                            <svg class="animate-spin h-5 w-5 mx-auto mb-1 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            Mencari data pegawai...
                        </div>
                        <div id="autoNoEmpMatchNotice" class="hidden text-center py-4 text-xs text-slate-400 bg-slate-50 border border-dashed border-slate-200 rounded-xl mt-1">
                            Tidak ada karyawan yang cocok dengan pencarian.
                        </div>
                        <div id="autoEmpEmptySearchHint" class="text-center py-10 text-xs text-slate-400 bg-white border border-dashed border-slate-200 rounded-xl">
                            <svg class="w-7 h-7 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            Ketik nama karyawan pada kotak pencarian atau pilih divisi untuk memunculkan daftar pegawai.
                        </div>

                    </div>

                </div>
            </div>

            <!-- Footer Pinned -->
            <div class="px-6 sm:px-8 py-4 bg-slate-50/90 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                <span class="text-xs text-slate-500 flex items-center gap-2 hidden sm:flex">
                    <svg class="w-4 h-4 text-[#11763e] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Jadwal otomatis dapat diubah atau ditukar kapan saja jika diperlukan.</span>
                </span>
                <div class="flex items-center space-x-3 w-full sm:w-auto justify-end">
                    <a href="{{ route('hrd.shift.index') }}" class="px-5 py-2.5 text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-800 hover:bg-slate-200/70 rounded-xl transition-colors">
                        Batal
                    </a>
                    <button type="submit" onclick="return validateAutoGenerateForm()" class="px-6 py-2.5 bg-gradient-to-r from-[#11763e] to-[#0a4520] hover:from-[#0e6234] hover:to-[#083518] text-white text-xs sm:text-sm font-bold rounded-xl shadow-md hover:shadow-lg transition-all cursor-pointer inline-flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Buat Jadwal Sekarang</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // State penyimpanan ID pegawai yang telah dicentang (agar tidak hilang saat berganti pencarian)
    const selectedEmployeeMap = new Map();
    let searchDebounceTimer = null;

    function filterAutoEmployeeList() {
        clearTimeout(searchDebounceTimer);
        searchDebounceTimer = setTimeout(() => {
            fetchEmployeesServerSide();
        }, 300);
    }

    function fetchEmployeesServerSide() {
        const searchVal = (document.getElementById('autoSearchEmpInput')?.value || '').trim();
        const deptVal = (document.getElementById('autoFilterDeptSelect')?.value || '').trim();
        const container = document.getElementById('autoEmpListContainer');
        const emptyHint = document.getElementById('autoEmpEmptySearchHint');
        const notice = document.getElementById('autoNoEmpMatchNotice');
        const loader = document.getElementById('autoLoadingIndicator');

        // Jika tidak ada kata kunci pencarian dan divisi tidak dipilih, sembunyikan daftar
        if (!searchVal && !deptVal) {
            container.classList.add('hidden');
            container.innerHTML = '';
            if (emptyHint) emptyHint.classList.remove('hidden');
            if (notice) notice.classList.add('hidden');
            if (loader) loader.classList.add('hidden');
            return;
        }

        if (emptyHint) emptyHint.classList.add('hidden');
        if (notice) notice.classList.add('hidden');
        if (loader) loader.classList.remove('hidden');

        const params = new URLSearchParams({
            q: searchVal,
            dept: deptVal
        });

        fetch(`{{ route('hrd.shift.search-employees') }}?${params.toString()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(res => {
            if (loader) loader.classList.add('hidden');

            if (!res.success || !res.data || res.data.length === 0) {
                container.classList.add('hidden');
                container.innerHTML = '';
                if (notice) notice.classList.remove('hidden');
                return;
            }

            container.classList.remove('hidden');
            if (notice) notice.classList.add('hidden');

            let html = '';
            res.data.forEach(emp => {
                const isChecked = selectedEmployeeMap.has(String(emp.id)) ? 'checked' : '';
                const initials = emp.full_name
                    .split(' ')
                    .map(w => w.charAt(0).toUpperCase())
                    .slice(0, 2)
                    .join('') || 'K';

                html += `
                    <label class="auto-emp-item-card flex items-center space-x-2 p-2 mb-1.5 bg-slate-50/70 hover:bg-emerald-50/70 rounded-lg border border-slate-200 hover:border-emerald-400 transition-all cursor-pointer select-none"
                           style="break-inside: avoid; display: flex;"
                           data-id="${emp.id}"
                           data-dept="${(emp.department || '').toLowerCase()}">
                        <input type="checkbox" 
                               name="employee_ids[]" 
                               value="${emp.id}" 
                               ${isChecked}
                               onchange="handleAutoEmpCheckbox(this, '${escapeHtml(emp.full_name)}', '${escapeHtml(emp.employee_code || '')}', '${escapeHtml(emp.department || '')}')" 
                               class="auto-emp-checkbox rounded text-[#11763e] focus:ring-emerald-500 h-3.5 w-3.5 shrink-0 cursor-pointer">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 text-[#11763e] flex items-center justify-center font-bold text-[10px] shrink-0 border border-emerald-200">
                            ${initials}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-semibold text-slate-800 text-xs truncate">${escapeHtml(emp.full_name)}</div>
                            <div class="text-[10px] text-slate-500 truncate">
                                ${escapeHtml(emp.employee_code || '-')} &bull; <span class="text-slate-600">${escapeHtml(emp.department || 'Umum')}</span>
                            </div>
                        </div>
                    </label>
                `;
            });

            container.innerHTML = html;
        })
        .catch(err => {
            console.error(err);
            if (loader) loader.classList.add('hidden');
        });
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function(m) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[m];
        });
    }

    function handleAutoEmpCheckbox(cb, name, code, dept) {
        if (cb.checked) {
            selectedEmployeeMap.set(String(cb.value), { id: cb.value, name, code, dept });
        } else {
            selectedEmployeeMap.delete(String(cb.value));
        }
        updateAutoSelectedCount();
    }

    function autoSelectAllEmployees(status) {
        const cbs = document.querySelectorAll('.auto-emp-checkbox');
        cbs.forEach(cb => {
            cb.checked = status;
            const parent = cb.closest('.auto-emp-item-card');
            const empId = String(cb.value);
            if (status) {
                const name = parent.querySelector('.font-semibold')?.innerText || '';
                selectedEmployeeMap.set(empId, { id: empId, name });
            } else {
                selectedEmployeeMap.delete(empId);
            }
        });
        if (!status) {
            selectedEmployeeMap.clear();
        }
        updateAutoSelectedCount();
    }

    function autoSelectFilteredDepartment() {
        const selectElem = document.getElementById('autoFilterDeptSelect');
        const deptVal = (selectElem?.value || '').trim();
        const deptText = selectElem && selectElem.selectedIndex >= 0 ? selectElem.options[selectElem.selectedIndex].text : '';

        if (!deptVal) {
            autoSelectAllEmployees(true);
            return;
        }

        // Jalankan fetch khusus divisi tersebut lalu centang semua
        fetch(`{{ route('hrd.shift.search-employees') }}?dept=${encodeURIComponent(deptVal)}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(res => {
            if (res.success && res.data) {
                res.data.forEach(emp => {
                    selectedEmployeeMap.set(String(emp.id), emp);
                });
                fetchEmployeesServerSide();
                updateAutoSelectedCount();

                Swal.fire({
                    title: 'Divisi ' + deptText + ' Terpilih!',
                    text: `${res.data.length} pegawai dari divisi ${deptText} berhasil dicentang.`,
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false,
                    customClass: { popup: 'rounded-2xl' }
                });
            }
        });
    }

    function updateAutoSelectedCount() {
        const badge = document.getElementById('autoSelectedEmpBadge');
        const count = selectedEmployeeMap.size;
        if (badge) {
            badge.innerText = count + ' Terpilih';
            if (count > 0) {
                badge.className = 'bg-emerald-100 text-[#11763e] text-[11px] font-bold px-2.5 py-0.5 rounded-full border border-emerald-300';
            } else {
                badge.className = 'bg-slate-100 text-slate-500 text-[11px] font-medium px-2.5 py-0.5 rounded-full border border-slate-200';
            }
        }
    }

    function validateAutoGenerateForm() {
        // Pastikan input hidden untuk seluruh selectedEmployeeMap dimasukkan ke form
        const form = document.querySelector('form[action="{{ route('hrd.shift.auto-generate') }}"]');
        
        // Hapus input hidden employee_ids yang lama di luar container
        document.querySelectorAll('.server-selected-hidden-emp').forEach(el => el.remove());

        if (selectedEmployeeMap.size === 0) {
            Swal.fire({
                title: 'Pilih Pegawai',
                text: 'Harap cari dan pilih minimal 1 pegawai untuk dibuatkan jadwal shift otomatis.',
                icon: 'warning',
                confirmButtonColor: '#11763e',
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs'
                }
            });
            return false;
        }

        // Sisipkan input hidden untuk setiap pegawai terpilih
        selectedEmployeeMap.forEach((emp, id) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'employee_ids[]';
            input.value = id;
            input.className = 'server-selected-hidden-emp';
            form.appendChild(input);
        });

        const checkedShifts = document.querySelectorAll('.auto-shift-checkbox:checked').length;
        if (checkedShifts === 0) {
            Swal.fire({
                title: 'Pilih Master Shift',
                text: 'Harap centang minimal 1 master shift yang akan diikutsertakan dalam pola pembagian shift.',
                icon: 'warning',
                confirmButtonColor: '#11763e',
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs'
                }
            });
            return false;
        }

        return true;
    }
</script>
@endsection

