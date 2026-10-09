@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Top Header Banner -->
    <div class="bg-[#0b2b1e] rounded-[24px] p-8 text-white relative overflow-hidden shadow-lg border border-emerald-800/50">
        <!-- Background Pattern (Subtle) -->
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;"></div>
        
        <div class="relative z-10 flex flex-col xl:flex-row xl:items-start justify-between gap-8">
            <div class="xl:w-2/3">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="flex items-center space-x-2 text-[10px] font-bold tracking-widest text-emerald-400 bg-emerald-900/30 px-3 py-1.5 rounded-full border border-emerald-700/50">
                        <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                        <span>KALENDER OPERASIONAL & PENJADWALAN SDM TERPADU</span>
                    </div>
                    <div class="flex items-center space-x-2 text-[10px] font-bold tracking-widest text-emerald-300 bg-emerald-900/30 px-3 py-1.5 rounded-full border border-emerald-700/50">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <span>SHA256: 141B...9E21</span>
                    </div>
                    <div class="text-[10px] font-bold tracking-widest text-emerald-200 border border-emerald-700/50 px-3 py-1.5 rounded-full">
                        Sinkronisasi Realtime HRIS
                    </div>
                </div>

                <div class="flex items-center gap-4 mb-3">
                    <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-white leading-tight">96.4% Kesiapan Tim <br> Operasional</h1>
                    <div class="bg-emerald-500/20 text-emerald-300 text-xs font-bold px-3 py-2 rounded-lg border border-emerald-500/30 flex flex-col justify-center items-center mt-2">
                        <span>Normal</span>
                        <span>Peak</span>
                    </div>
                </div>
                
                <p class="text-emerald-100/70 text-sm mb-8 font-medium max-w-2xl leading-relaxed">
                    <strong class="text-white">138 dari 143 Karyawan Aktif Bertugas</strong> • Maret 2025 (Periode Kerja Aktif Semester I). Semua data presensi diverifikasi biometrik geofence terenkripsi.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <button class="bg-emerald-500 hover:bg-emerald-400 text-[#0b2b1e] text-sm font-bold px-5 py-2.5 rounded-full transition-all shadow-[0_0_15px_rgba(16,185,129,0.3)] flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                        Ajukan Cuti & Izin
                    </button>
                    <button class="bg-emerald-900/40 hover:bg-emerald-800/60 border border-emerald-700/50 text-emerald-100 text-sm font-semibold px-5 py-2.5 rounded-full transition-all flex items-center backdrop-blur-md">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Ekspor Jadwal (CSV/Excel)
                    </button>
                    <button class="bg-emerald-900/40 hover:bg-emerald-800/60 border border-emerald-700/50 text-emerald-100 text-sm font-semibold px-5 py-2.5 rounded-full transition-all flex items-center backdrop-blur-md">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        Sinkron Kalender
                    </button>
                </div>
            </div>

            <!-- Stats Right Box -->
            <div class="xl:w-1/3 bg-black/20 backdrop-blur-md border border-white/5 rounded-[20px] p-5">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center space-x-2 text-emerald-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-xs font-bold tracking-wider">Distribusi Personel Hari Ini</span>
                    </div>
                    <span class="text-[10px] text-emerald-500 font-mono">13 Mar 2025</span>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-white/5">
                        <div class="flex items-center space-x-3 text-sm">
                            <div class="w-2 h-2 rounded-full bg-blue-400"></div>
                            <span class="text-slate-300">WFH / Remote Terdaftar</span>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold">12</div>
                            <div class="text-[9px] text-slate-400">Karyawan</div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between pb-3 border-b border-white/5">
                        <div class="flex items-center space-x-3 text-sm">
                            <div class="w-2 h-2 rounded-full bg-amber-400"></div>
                            <span class="text-slate-300">Sedang Cuti / Izin Sakit</span>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-amber-400">5</div>
                            <div class="text-[9px] text-slate-400">Orang (3 Cuti, 2 Sakit)</div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3 text-sm">
                            <div class="w-2 h-2 rounded-full bg-purple-400"></div>
                            <span class="text-slate-300">Lembur & Piket On-Call</span>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-purple-400">4</div>
                            <div class="text-[9px] text-slate-400">DevOps & SecOps</div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-white/5 flex items-center justify-between text-xs">
                    <span class="text-emerald-400/80">Tingkat Kepatuhan SLA: 99.8%</span>
                    <a href="#" class="text-emerald-300 hover:text-white underline decoration-emerald-500/50 underline-offset-4 transition-colors">Periksa Detail &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1 -->
        <div class="bg-white rounded-[20px] p-5 border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-xs font-bold tracking-widest text-slate-400 uppercase mb-1">Sedang Cuti & Izin</h3>
                    <div class="flex items-end space-x-2">
                        <span class="text-3xl font-extrabold text-slate-800 leading-none">5</span>
                        <span class="text-sm font-semibold text-slate-500 mb-0.5">Orang</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center border border-amber-100/50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="flex items-center justify-between text-[11px] font-medium">
                <span class="text-slate-500">3 Cuti Tahunan, 2 Izin Sakit</span>
                <span class="text-emerald-600 font-bold">96.4% Hadir</span>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-[20px] p-5 border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-xs font-bold tracking-widest text-slate-400 uppercase mb-1">Libur & Cuti Bersama</h3>
                    <div class="flex items-end space-x-2">
                        <span class="text-3xl font-extrabold text-slate-800 leading-none">4</span>
                        <span class="text-sm font-semibold text-slate-500 mb-0.5">Hari</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center border border-rose-100/50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <div class="flex items-center justify-between text-[11px] font-medium">
                <span class="text-slate-500">Nyepi & Idul Fitri 1446 H</span>
                <span class="text-rose-600 font-bold">Bulan ini</span>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-[20px] p-5 border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-xs font-bold tracking-widest text-slate-400 uppercase mb-1">Shift & Tugas Khusus</h3>
                    <div class="flex items-end space-x-2">
                        <span class="text-3xl font-extrabold text-slate-800 leading-none">16</span>
                        <span class="text-sm font-semibold text-slate-500 mb-0.5">Staf</span>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center border border-blue-100/50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
            </div>
            <div class="flex items-center justify-between text-[11px] font-medium">
                <span class="text-slate-500">12 WFH, 4 On-Call DevOps</span>
                <span class="text-blue-600 font-bold">Terverifikasi</span>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-[20px] p-5 border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-xs font-bold tracking-widest text-slate-400 uppercase mb-1">Sisa Kuota Cuti Pribadi</h3>
                    <div class="flex items-end space-x-2">
                        <span class="text-3xl font-extrabold text-slate-800 leading-none">9</span>
                        <span class="text-sm font-semibold text-slate-500 mb-0.5">/ 12 Hari</span>
                    </div>
                </div>
                <div class="relative w-10 h-10 flex items-center justify-center">
                    <svg class="w-10 h-10 transform -rotate-90" viewBox="0 0 36 36">
                        <path class="text-slate-100" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        <path class="text-emerald-500" stroke-width="3" stroke-dasharray="75, 100" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                    </svg>
                    <span class="absolute text-[9px] font-bold text-slate-700">75%</span>
                </div>
            </div>
            <div class="flex items-center justify-between text-[11px] font-medium">
                <span class="text-slate-500">Hangus per 31 Des 2025</span>
                <a href="#" class="text-emerald-600 font-bold hover:underline">Ajukan &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Main Content Area: Calendar (Left) & Sidebars (Right) -->
    <div class="flex flex-col lg:flex-row gap-6">
        
        <!-- Left: Calendar Section -->
        <div class="lg:w-[70%] bg-white rounded-[24px] border border-slate-100 shadow-sm p-6 overflow-hidden flex flex-col">
            
            <!-- Calendar Header Tools -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div class="flex items-center space-x-4">
                    <div class="flex border border-slate-200 rounded-lg overflow-hidden">
                        <button class="px-3 py-1.5 bg-slate-50 hover:bg-slate-100 text-slate-500 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button class="px-3 py-1.5 bg-slate-50 hover:bg-slate-100 text-slate-500 border-l border-slate-200 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">Maret 2025</h2>
                        <p class="text-xs text-slate-500">21 Hari Kerja Efektif • 4 Hari Libur Nasional & Cuti Bersama</p>
                    </div>
                </div>

                <div class="flex bg-slate-100 p-1 rounded-lg text-sm font-semibold">
                    <button class="px-4 py-1.5 bg-white text-emerald-700 rounded shadow-sm">Bulan</button>
                    <button class="px-4 py-1.5 text-slate-500 hover:text-slate-700">Minggu</button>
                    <button class="px-4 py-1.5 text-slate-500 hover:text-slate-700">Agenda</button>
                    <button class="px-4 py-1.5 ml-2 border border-slate-200 text-slate-700 bg-white rounded">Hari Ini</button>
                </div>
            </div>

            <!-- Category Filters -->
            <div class="flex items-center space-x-2 mb-6 overflow-x-auto pb-2 scrollbar-hide text-xs font-bold">
                <span class="text-slate-400 mr-2 tracking-wider">FILTER KATEGORI:</span>
                <button class="px-3 py-1.5 bg-slate-800 text-white rounded-full whitespace-nowrap">Semua (27)</button>
                <button class="px-3 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-full whitespace-nowrap hover:bg-emerald-100 transition-colors flex items-center">
                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></div> Cuti Tahunan (13)
                </button>
                <button class="px-3 py-1.5 bg-amber-50 text-amber-700 border border-amber-100 rounded-full whitespace-nowrap hover:bg-amber-100 transition-colors flex items-center">
                    <div class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></div> Izin Sakit (4)
                </button>
                <button class="px-3 py-1.5 bg-rose-50 text-rose-700 border border-rose-100 rounded-full whitespace-nowrap hover:bg-rose-100 transition-colors flex items-center">
                    <div class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-1.5"></div> Libur Nasional (4)
                </button>
                <button class="px-2 py-1.5 text-slate-400 hover:text-slate-600 transition-colors">+</button>
            </div>

            <!-- Calendar Grid -->
            <div class="flex-1 flex flex-col border border-slate-200 rounded-xl overflow-hidden text-sm">
                <!-- Days Header -->
                <div class="grid grid-cols-7 bg-slate-50 border-b border-slate-200 text-center font-bold text-[10px] tracking-widest uppercase py-3 text-slate-500">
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
                    
                    <!-- Week 1 -->
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-300 font-medium m-1">23</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-300 font-medium m-1">24</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-300 font-medium m-1">25</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-300 font-medium m-1">26</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-300 font-medium m-1">27</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-300 font-medium m-1">28</span></div>
                    <div class="bg-rose-50/30 min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-rose-500 font-bold m-1 flex justify-between">1 <span class="text-[8px] bg-rose-100 text-rose-600 px-1 rounded uppercase tracking-wider">Libur</span></span>
                        <div class="bg-rose-100 text-rose-700 text-[9px] font-bold p-1 rounded mt-1 leading-tight text-center">Tahun Baru Hijriah</div>
                    </div>

                    <!-- Week 2 -->
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-rose-500 font-medium m-1">2</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-slate-700 font-medium m-1">3</span>
                        <div class="bg-emerald-50 text-emerald-700 border border-emerald-100 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • Dimas (Cuti)
                        </div>
                    </div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-slate-700 font-medium m-1">4</span>
                        <div class="bg-blue-50 text-blue-700 border border-blue-100 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • QA WFH S...
                        </div>
                    </div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-slate-700 font-medium m-1">5</span>
                    </div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-slate-700 font-medium m-1">6</span>
                        <div class="bg-amber-50 text-amber-700 border border-amber-100 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • Shifa (Sakit)
                        </div>
                    </div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-slate-700 font-medium m-1">7</span>
                        <div class="bg-purple-50 text-purple-700 border border-purple-100 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • Piket Infra ...
                        </div>
                    </div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-rose-500 font-medium m-1">8</span></div>

                    <!-- Week 3 -->
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-rose-500 font-medium m-1">9</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-slate-700 font-medium m-1">10</span>
                        <div class="bg-emerald-50 text-emerald-700 border border-emerald-100 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • Bayu Prat...
                        </div>
                    </div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-slate-700 font-medium m-1">11</span>
                        <div class="bg-emerald-50 text-emerald-700 border border-emerald-100 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • Bayu Prat...
                        </div>
                    </div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-slate-700 font-medium m-1">12</span>
                        <div class="bg-blue-50 text-blue-700 border border-blue-100 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • S/W Eng W...
                        </div>
                    </div>
                    <div class="bg-emerald-50/30 border-2 border-emerald-400 min-h-[90px] p-1.5 flex flex-col relative z-10 shadow-sm">
                        <span class="text-emerald-700 font-bold m-1 flex justify-between">13 <span class="text-[8px] bg-emerald-600 text-white px-1.5 py-0.5 rounded uppercase tracking-wider">HARI INI</span></span>
                        <div class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • Andi P. (Cuti)
                        </div>
                        <div class="bg-amber-50 text-amber-700 border border-amber-200 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • 2 Sakit (May...
                        </div>
                        <div class="bg-blue-50 text-blue-700 border border-blue-200 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • 12 WFH Terv...
                        </div>
                    </div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-slate-700 font-medium m-1">14</span>
                        <div class="bg-purple-50 text-purple-700 border border-purple-100 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • Standby R...
                        </div>
                    </div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-rose-500 font-medium m-1">15</span></div>

                    <!-- Week 4 -->
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-rose-500 font-medium m-1">16</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-slate-700 font-medium m-1">17</span>
                        <div class="bg-emerald-50 text-emerald-700 border border-emerald-100 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • Kevin (Cuti...
                        </div>
                    </div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-slate-700 font-medium m-1">18</span>
                        <div class="bg-emerald-50 text-emerald-700 border border-emerald-100 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • Kevin (Cuti...
                        </div>
                    </div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-700 font-medium m-1">19</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-700 font-medium m-1">20</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-slate-700 font-medium m-1">21</span>
                        <div class="bg-blue-50 text-blue-700 border border-blue-100 text-[9px] font-semibold p-1 rounded truncate mb-1">
                            • Townhall Q...
                        </div>
                    </div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-rose-500 font-medium m-1">22</span></div>

                    <!-- Week 5 -->
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-rose-500 font-medium m-1">23</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-700 font-medium m-1">24</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-700 font-medium m-1">25</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-700 font-medium m-1">26</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-700 font-medium m-1">27</span></div>
                    <div class="bg-rose-50/30 min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-rose-500 font-bold m-1 flex justify-between">28 <span class="text-[8px] bg-rose-100 text-rose-600 px-1 rounded uppercase tracking-wider">Cuti Bersama</span></span>
                        <div class="bg-rose-100 text-rose-700 text-[9px] font-bold p-1 rounded mt-1 leading-tight text-center">Cuti Bersama Nyepi</div>
                    </div>
                    <div class="bg-rose-50/30 min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-rose-500 font-bold m-1 flex justify-between">29 <span class="text-[8px] bg-rose-100 text-rose-600 px-1 rounded uppercase tracking-wider">Libur Nasional</span></span>
                        <div class="bg-rose-100 text-rose-700 text-[9px] font-bold p-1 rounded mt-1 leading-tight text-center">Hari Suci Nyepi (Tahun Baru Saka 1947)</div>
                    </div>

                    <!-- Week 6 (Spillover) -->
                    <div class="bg-rose-50/30 min-h-[90px] p-1.5 flex flex-col">
                        <span class="text-rose-500 font-bold m-1 flex justify-between">30 <span class="text-[8px] bg-rose-100 text-rose-600 px-1 rounded uppercase tracking-wider">31 LIBUR NASIONAL</span></span>
                        <div class="bg-rose-100 text-rose-700 text-[9px] font-bold p-1 rounded mt-1 leading-tight text-center">Hari Raya Idul Fitri 1446 H</div>
                    </div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-300 font-medium m-1">1 Apr</span><div class="bg-rose-100 text-rose-700 text-[9px] font-bold p-1 rounded mt-1 leading-tight text-center">Idul Fitri Hari K...</div></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-300 font-medium m-1">2 Apr</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-300 font-medium m-1">3 Apr</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-300 font-medium m-1">4 Apr</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-300 font-medium m-1">5 Apr</span></div>
                    <div class="bg-white min-h-[90px] p-1.5 flex flex-col"><span class="text-slate-300 font-medium m-1">6 Apr</span></div>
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
                    <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-full">5 Personel</span>
                </div>

                <div class="space-y-4 relative z-10">
                    <!-- Item 1 -->
                    <div class="flex items-start">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0 mr-3 mt-0.5 border border-emerald-200">AP</div>
                        <div class="flex-1">
                            <div class="flex items-start justify-between">
                                <h4 class="text-sm font-bold text-slate-800 leading-tight">Andi Pratama, S.Kom</h4>
                                <span class="bg-emerald-50 text-emerald-600 border border-emerald-100 text-[9px] font-bold px-1.5 py-0.5 rounded whitespace-nowrap ml-2">Cuti Tahunan</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mb-1">Lead Fullstack Eng • Div. Core Tech</p>
                            <p class="text-[10px] text-slate-400 flex items-center bg-slate-50 inline-flex px-1.5 py-0.5 rounded border border-slate-100">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                Delegasi: <span class="font-semibold text-slate-600 ml-1">Reza F. (DevOps)</span>
                            </p>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="flex items-start">
                        <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-xs shrink-0 mr-3 mt-0.5 border border-amber-200">MS</div>
                        <div class="flex-1">
                            <div class="flex items-start justify-between">
                                <h4 class="text-sm font-bold text-slate-800 leading-tight">Maya Safitri, M.M</h4>
                                <span class="bg-amber-50 text-amber-600 border border-amber-100 text-[9px] font-bold px-1.5 py-0.5 rounded whitespace-nowrap ml-2">Izin Sakit</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mb-1">Product Manager • Digital Banking</p>
                            <p class="text-[10px] text-slate-400 flex items-center bg-slate-50 inline-flex px-1.5 py-0.5 rounded border border-slate-100">
                                <svg class="w-3 h-3 mr-1 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Surat Dokter Terlampir • Rawat Jalan
                            </p>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="flex items-start">
                        <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-xs shrink-0 mr-3 mt-0.5 border border-amber-200">RH</div>
                        <div class="flex-1">
                            <div class="flex items-start justify-between">
                                <h4 class="text-sm font-bold text-slate-800 leading-tight">Budi Haryanto</h4>
                                <span class="bg-amber-50 text-amber-600 border border-amber-100 text-[9px] font-bold px-1.5 py-0.5 rounded whitespace-nowrap ml-2">Izin Sakit</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mb-1">QA Automation Engineer</p>
                            <p class="text-[10px] text-slate-400 flex items-center bg-slate-50 inline-flex px-1.5 py-0.5 rounded border border-slate-100">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                Delegasi: <span class="font-semibold text-slate-600 ml-1">Nadya K.</span>
                            </p>
                        </div>
                    </div>
                </div>

                <button class="w-full mt-5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-colors">
                    Lihat 2 Personel Lainnya &rarr;
                </button>
            </div>

            <!-- Libur & Agenda Mendatang -->
            <div class="bg-white rounded-[24px] border border-slate-100 shadow-sm p-5 relative overflow-hidden">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-bold text-slate-800 flex items-center">
                        <svg class="w-4 h-4 mr-1.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Libur & Agenda Mendatang
                    </h3>
                    <div class="text-[10px] text-slate-400 text-right leading-tight">SKB 3<br>Menteri</div>
                </div>

                <div class="space-y-4">
                    <!-- Item 1 -->
                    <div class="flex items-center gap-3">
                        <div class="flex flex-col items-center justify-center w-12 h-12 bg-rose-50 rounded-xl border border-rose-100 shrink-0">
                            <span class="text-[9px] font-bold text-rose-400 uppercase">Mar</span>
                            <span class="text-lg font-extrabold text-rose-600 leading-none">28</span>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-xs font-bold text-slate-800">Cuti Bersama Hari Suci Nyepi</h4>
                            <p class="text-[10px] text-slate-500">Jumat • 15 Hari Lagi</p>
                        </div>
                        <span class="bg-rose-100 text-rose-700 text-[9px] font-bold px-1.5 py-0.5 rounded uppercase">Off</span>
                    </div>

                    <!-- Item 2 -->
                    <div class="flex items-center gap-3">
                        <div class="flex flex-col items-center justify-center w-12 h-12 bg-rose-50 rounded-xl border border-rose-100 shrink-0">
                            <span class="text-[9px] font-bold text-rose-400 uppercase">Mar</span>
                            <span class="text-lg font-extrabold text-rose-600 leading-none">29</span>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-xs font-bold text-slate-800">Hari Suci Nyepi (Saka 1947)</h4>
                            <p class="text-[10px] text-slate-500">Sabtu • Libur Nasional</p>
                        </div>
                        <span class="bg-rose-100 text-rose-700 text-[9px] font-bold px-1.5 py-0.5 rounded uppercase">Nasional</span>
                    </div>

                    <!-- Item 3 -->
                    <div class="flex items-center gap-3">
                        <div class="flex flex-col items-center justify-center w-12 h-12 bg-emerald-50 rounded-xl border border-emerald-100 shrink-0">
                            <span class="text-[9px] font-bold text-emerald-600 uppercase">Mar</span>
                            <span class="text-lg font-extrabold text-emerald-700 leading-none">31</span>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-xs font-bold text-slate-800">Hari Raya Idul Fitri 1446 H</h4>
                            <p class="text-[10px] text-slate-500">Senin • Libur Nasional Keagamaan</p>
                        </div>
                        <span class="bg-emerald-100 text-emerald-700 text-[9px] font-bold px-1.5 py-0.5 rounded uppercase">Nasional</span>
                    </div>
                </div>
            </div>

            <!-- Integrasi Kalender Box -->
            <div class="bg-slate-900 rounded-[24px] p-6 text-white relative overflow-hidden border border-slate-700 shadow-lg">
                <!-- Abstract waves -->
                <svg class="absolute bottom-0 right-0 opacity-20" width="150" height="150" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#10B981" d="M44.7,-76.4C58.8,-69.2,71.8,-59.1,81.1,-46.3C90.4,-33.5,95.9,-18.1,96.5,-2.4C97.1,13.3,92.8,29.3,84.1,43.4C75.4,57.5,62.3,69.7,47.4,78.2C32.5,86.7,16.2,91.5,0.2,91.2C-15.8,90.9,-31.6,85.5,-45.6,76.5C-59.6,67.5,-71.8,54.9,-80.6,40.3C-89.4,25.7,-94.8,9.1,-93.8,-7C-92.8,-23.1,-85.4,-38.7,-74.6,-51.1C-63.8,-63.5,-49.6,-72.7,-35.1,-79.3C-20.6,-85.9,-5.8,-89.9,8.5,-89.6C22.8,-89.3,30.6,-83.6,44.7,-76.4Z" transform="translate(100 100)" />
                </svg>

                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-2 text-emerald-400">
                        <span class="text-[10px] font-bold tracking-widest uppercase">INTEGRASI KALENDER</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                    </div>
                    <h3 class="text-sm font-bold mb-2">Sinkronkan Jadwal ke Kalender Pribadi</h3>
                    <p class="text-[11px] text-slate-400 mb-5 leading-relaxed">Jadwal cuti divisi, on-call standby, dan libur resmi terupdate otomatis ke kalender eksekutif Anda.</p>
                    
                    <div class="flex gap-2">
                        <button class="flex-1 bg-white/10 hover:bg-white/20 border border-white/20 text-white text-[11px] font-bold py-2 rounded-lg transition-colors flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 mr-1.5 text-blue-400" viewBox="0 0 24 24" fill="currentColor"><path d="M22.5 12.187H15V19.687H22.5V12.187Z"/><path d="M11.25 19.687H3.75V12.187H11.25V19.687Z"/><path d="M22.5 4.6875H15V12.187H22.5V4.6875Z"/><path d="M11.25 4.6875H3.75V12.187H11.25V4.6875Z"/></svg>
                            Outlook 365
                        </button>
                        <button class="flex-1 bg-white/10 hover:bg-white/20 border border-white/20 text-white text-[11px] font-bold py-2 rounded-lg transition-colors flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 mr-1.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Google Cal
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bottom Section: Recap Table -->
    <div class="bg-white rounded-[24px] border border-slate-100 shadow-sm p-6 overflow-hidden">
        
        <!-- Table Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <h3 class="font-bold text-slate-800 text-sm flex items-center">
                <div class="w-2 h-2 bg-emerald-500 rounded-full mr-2"></div>
                Rekapitulasi Izin, Cuti & Penugasan Staf (Maret 2025)
                <span class="ml-2 font-normal text-slate-500 text-xs hidden md:inline-block">Daftar permohonan aktif yang telah diverifikasi berjenjang oleh Departemen SDM & Atasan Divisi</span>
            </h3>
            <div class="flex items-center space-x-3">
                <div class="relative">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="Cari nama, NIP, divisi..." class="pl-9 pr-4 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none w-64 text-slate-600 transition-all">
                </div>
                <button class="border border-slate-200 text-slate-600 bg-white hover:bg-slate-50 px-3 py-2 rounded-xl text-xs font-bold flex items-center transition-colors shadow-sm">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter Status
                </button>
                <button class="bg-[#0b2b1e] hover:bg-emerald-900 text-emerald-400 px-4 py-2 rounded-xl text-xs font-bold flex items-center transition-colors shadow-sm border border-emerald-800">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak Berkas
                </button>
            </div>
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
                    
                    <!-- Row 1 -->
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0 border border-emerald-200">AP</div>
                                <div>
                                    <div class="font-bold text-slate-800 text-xs">Andi Pratama, S.Kom</div>
                                    <div class="text-[10px] text-slate-400">NIP: 2021-ADN-039 • Core Tech</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-bold px-2 py-1 rounded-full">
                                <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></div> Cuti Tahunan
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="text-xs font-bold text-slate-800">13 Mar - 14 Mar 2025</div>
                            <div class="text-[10px] text-slate-400">Kamis - Jumat</div>
                        </td>
                        <td class="py-4 px-4 text-center font-bold text-slate-800 text-xs">2 Hari</td>
                        <td class="py-4 px-4">
                            <div class="text-xs text-slate-700">Acara Keluarga di Luar Kota</div>
                            <div class="text-[10px] text-slate-400">Delegasi: Reza F. (DevOps)</div>
                        </td>
                        <td class="py-4 px-4 text-slate-300 text-xs text-center">-</td>
                        <td class="py-4 px-4 text-center">
                            <span class="inline-flex items-center text-emerald-600 bg-emerald-50 border border-emerald-100 text-[10px] font-bold px-2.5 py-1 rounded-md">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Disetujui HRD
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <button class="text-slate-400 hover:text-emerald-600 transition-colors p-1.5 rounded-lg hover:bg-emerald-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </td>
                    </tr>

                    <!-- Row 2 -->
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-xs shrink-0 border border-amber-200">MS</div>
                                <div>
                                    <div class="font-bold text-slate-800 text-xs">Maya Safitri, M.M</div>
                                    <div class="text-[10px] text-slate-400">NIP: 2019-ADN-014 • Digital Banking</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center bg-amber-50 text-amber-700 border border-amber-100 text-[10px] font-bold px-2 py-1 rounded-full">
                                <div class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></div> Izin Sakit
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="text-xs font-bold text-slate-800">12 Mar - 13 Mar 2025</div>
                            <div class="text-[10px] text-slate-400">Rabu - Kamis</div>
                        </td>
                        <td class="py-4 px-4 text-center font-bold text-slate-800 text-xs">2 Hari</td>
                        <td class="py-4 px-4">
                            <div class="text-xs text-slate-700">Demam & Observasi Klinik</div>
                            <div class="text-[10px] text-slate-400">RS Pondok Indah Puri</div>
                        </td>
                        <td class="py-4 px-4">
                            <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-800 hover:underline text-[11px] font-bold">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                SKD.pdf
                            </a>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <span class="inline-flex items-center text-emerald-600 bg-emerald-50 border border-emerald-100 text-[10px] font-bold px-2.5 py-1 rounded-md">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Disetujui HRD
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <button class="text-slate-400 hover:text-emerald-600 transition-colors p-1.5 rounded-lg hover:bg-emerald-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </td>
                    </tr>

                    <!-- Row 3 -->
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-full bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-xs shrink-0 border border-purple-200">KW</div>
                                <div>
                                    <div class="font-bold text-slate-800 text-xs">Kevin Wicaksono</div>
                                    <div class="text-[10px] text-slate-400">NIP: 2022-ADN-112 • Growth Marketing</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center bg-purple-50 text-purple-700 border border-purple-100 text-[10px] font-bold px-2 py-1 rounded-full">
                                <div class="w-1.5 h-1.5 rounded-full bg-purple-500 mr-1.5"></div> Cuti Menikah
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="text-xs font-bold text-slate-800">17 Mar - 19 Mar 2025</div>
                            <div class="text-[10px] text-slate-400">Senin - Rabu</div>
                        </td>
                        <td class="py-4 px-4 text-center font-bold text-slate-800 text-xs">3 Hari</td>
                        <td class="py-4 px-4">
                            <div class="text-xs text-slate-700">Akad & Resepsi Pernikahan</div>
                            <div class="text-[10px] text-slate-400">Kuota Khusus Ketenagakerjaan</div>
                        </td>
                        <td class="py-4 px-4">
                            <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-800 hover:underline text-[11px] font-bold">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                Undangan.pdf
                            </a>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <span class="inline-flex items-center text-amber-600 bg-amber-50 border border-amber-200/60 text-[10px] font-bold px-2.5 py-1 rounded-md">
                                <svg class="w-3 h-3 mr-1 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Menunggu Atasan
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <button class="text-slate-400 hover:text-emerald-600 transition-colors p-1.5 rounded-lg hover:bg-emerald-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </td>
                    </tr>

                    <!-- Row 4 -->
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs shrink-0 border border-slate-200">BP</div>
                                <div>
                                    <div class="font-bold text-slate-800 text-xs">Bayu Pratama</div>
                                    <div class="text-[10px] text-slate-400">NIP: 2020-ADN-052 • Security Ops</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-bold px-2 py-1 rounded-full">
                                <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></div> Cuti Tahunan
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="text-xs font-bold text-slate-800">10 Mar - 11 Mar 2025</div>
                            <div class="text-[10px] text-slate-400">Senin - Selasa</div>
                        </td>
                        <td class="py-4 px-4 text-center font-bold text-slate-800 text-xs">2 Hari</td>
                        <td class="py-4 px-4">
                            <div class="text-xs text-slate-700">Urusan Domisili Kependudukan</div>
                            <div class="text-[10px] text-slate-400">Delegasi: Satrio (SecOps)</div>
                        </td>
                        <td class="py-4 px-4 text-slate-300 text-xs text-center">-</td>
                        <td class="py-4 px-4 text-center">
                            <span class="inline-flex items-center text-slate-500 bg-slate-100 border border-slate-200 text-[10px] font-bold px-2.5 py-1 rounded-md">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Selesai
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <button class="text-slate-400 hover:text-emerald-600 transition-colors p-1.5 rounded-lg hover:bg-emerald-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[11px] text-slate-500">Menampilkan 4 dari <strong>27</strong> data pengajuan bulan Maret 2025</span>
            <div class="flex items-center space-x-1">
                <button class="px-3 py-1.5 border border-slate-200 rounded-lg text-slate-400 bg-slate-50 text-[11px] font-bold cursor-not-allowed">Sebelumnya</button>
                <button class="px-3 py-1.5 border border-emerald-600 bg-emerald-700 text-white rounded-lg text-[11px] font-bold shadow-sm">1</button>
                <button class="px-3 py-1.5 border border-slate-200 text-slate-600 hover:bg-slate-50 rounded-lg text-[11px] font-bold transition-colors">2</button>
                <button class="px-3 py-1.5 border border-slate-200 text-slate-600 hover:bg-slate-50 rounded-lg text-[11px] font-bold transition-colors">3</button>
                <button class="px-3 py-1.5 border border-slate-200 text-slate-600 hover:bg-slate-50 rounded-lg text-[11px] font-bold transition-colors">Berikutnya</button>
            </div>
        </div>

    </div>
</div>
@endsection
