@extends('dashboard.layout')

@section('content')
<div class="space-y-6 pb-10">
    
    <!-- Welcome Banner / Dashboard Header -->
    <div class="bg-[#0f2128] rounded-[24px] p-8 text-white relative overflow-hidden shadow-xl">
        <!-- Abstract gradient backgrounds -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-20 w-[300px] h-[300px] bg-teal-400/10 rounded-full blur-3xl translate-y-1/3"></div>

        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="space-y-4">
                <div class="flex items-center space-x-3 text-[11px] font-medium">
                    <span class="bg-white/10 px-2.5 py-1 rounded-full border border-white/5 backdrop-blur-sm flex items-center">
                        <div class="w-1.5 h-1.5 bg-emerald-400 rounded-full mr-1.5"></div> Sistem HRIS Terintegrasi • Enterprise
                    </span>
                    <span class="bg-white/5 px-2.5 py-1 rounded-full border border-white/5 flex items-center text-slate-300">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg> Enkripsi Token API SHA-256
                    </span>
                    <span class="bg-white/5 px-2.5 py-1 rounded-full border border-white/5 flex items-center text-slate-300">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Audit ISO 27001
                    </span>
                </div>
                
                <div>
                    <h1 class="text-3xl font-bold tracking-tight mb-1">Selamat Pagi, Dimas Prasetyo! 👋</h1>
                    <p class="text-emerald-100/70 text-sm font-light">Desainer Produk Senior <span class="mx-2 opacity-50">•</span> Divisi Teknologi & Inovasi Digital <span class="mx-2 opacity-50">•</span> PT Akses Digital Nusantara</p>
                </div>

                <div class="flex items-center space-x-3 pt-2">
                    <button class="bg-emerald-500 hover:bg-emerald-400 text-white text-xs font-semibold px-4 py-2.5 rounded-lg flex items-center space-x-2 transition-colors shadow-lg shadow-emerald-900/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Presensi Cepat</span>
                    </button>
                    <button class="bg-white/10 hover:bg-white/15 border border-white/10 text-white text-xs font-medium px-4 py-2.5 rounded-lg flex items-center space-x-2 transition-colors backdrop-blur-sm">
                        <svg class="w-4 h-4 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>Unduh Slip Gaji</span>
                    </button>
                    <button class="bg-white/10 hover:bg-white/15 border border-white/10 text-white text-xs font-medium px-4 py-2.5 rounded-lg flex items-center space-x-2 transition-colors backdrop-blur-sm">
                        <svg class="w-4 h-4 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Ajukan Cuti</span>
                    </button>
                </div>
            </div>

            <!-- Stats in Banner -->
            <div class="flex flex-col space-y-3 shrink-0">
                <div class="bg-black/20 backdrop-blur-md border border-white/10 rounded-xl p-4 w-[280px]">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-[10px] text-slate-300 font-medium">Kehadiran Prima Bulan Ini</span>
                        <span class="text-[9px] bg-emerald-500/20 text-emerald-400 px-1.5 py-0.5 rounded font-bold">100% Sempurna</span>
                    </div>
                    <div class="text-xl font-bold mb-1">21 <span class="text-sm font-medium text-slate-300">/ 21 Hari Masuk</span></div>
                    <div class="text-[10px] text-slate-400">Kedisiplinan 100% • Tepat Waktu</div>
                </div>
                <div class="bg-black/20 backdrop-blur-md border border-white/10 rounded-xl p-4 w-[280px]">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-[10px] text-slate-300 font-medium">Gaji Tersedia (Bulan Feb)</span>
                        <span class="text-[9px] text-emerald-400 font-bold">Ditransfer</span>
                    </div>
                    <div class="text-xl font-bold font-mono tracking-tight mb-1">Rp 16.450.000</div>
                    <div class="flex items-center text-[10px] text-slate-400">
                        <svg class="w-3 h-3 mr-1 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        Menara Astra • Lantai 28 (Pusat)
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Key Metrics Cards -->
    <div class="grid grid-cols-4 gap-4">
        <!-- Card 1 -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xs font-semibold text-slate-600">Kehadiran Bulan Ini</h3>
                <div class="p-1.5 bg-emerald-50 text-emerald-600 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="flex items-end mb-2">
                <span class="text-3xl font-bold text-slate-800 leading-none mr-2">100%</span>
                <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full mb-1">21/21 Hari</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-1.5 mb-3">
                <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 100%"></div>
            </div>
            <div class="flex justify-between text-[10px] font-medium">
                <div class="flex items-center text-slate-500"><svg class="w-3 h-3 mr-1 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Tanpa Terlambat</div>
                <div class="text-emerald-600 font-bold">Reward Aktif</div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xs font-semibold text-slate-600">Sisa Hak Cuti Tahunan</h3>
                <div class="p-1.5 bg-teal-50 text-teal-600 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </div>
            </div>
            <div class="flex items-end mb-2">
                <span class="text-3xl font-bold text-slate-800 leading-none mr-2">9</span>
                <span class="text-xs font-medium text-slate-400 mb-1">/ 12 Hari Kerja</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-1.5 mb-3">
                <div class="bg-teal-500 h-1.5 rounded-full" style="width: 75%"></div>
            </div>
            <div class="flex justify-between text-[10px] font-medium">
                <span class="text-slate-500">Terpakai: 3 Hari</span>
                <span class="text-teal-600 font-bold">75% Tersedia</span>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xs font-semibold text-slate-600">Akumulasi Jam Kerja</h3>
                <div class="p-1.5 bg-blue-50 text-blue-600 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="flex items-end mb-4">
                <span class="text-3xl font-bold text-slate-800 leading-none mr-2">168</span>
                <span class="text-[10px] font-medium text-slate-400 leading-tight mb-0.5">Jam (Target 160<br>Jam)</span>
            </div>
            <div class="flex items-center text-[10px] font-medium text-blue-600 bg-blue-50/50 px-2 py-1.5 rounded-md mt-auto">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                +8 Jam Lembur Disetujui
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xs font-semibold text-slate-600">Take Home Pay Bersih</h3>
                <div class="p-1.5 bg-emerald-50 text-emerald-600 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <div class="mb-5 mt-2">
                <span class="text-2xl font-bold text-slate-800 font-mono tracking-tight">Rp 16.450.000</span>
            </div>
            <div class="flex items-center justify-between text-[10px] font-medium pt-1">
                <div class="flex items-center text-emerald-600">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Transfer Berhasil
                </div>
                <div class="text-slate-400 font-mono">BCA • *8812</div>
            </div>
        </div>
    </div>

    <!-- Live Attendance & Geofencing Section -->
    <div class="flex gap-4">
        <!-- Live Time & Check In Actions -->
        <div class="flex-1 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <div class="flex items-center space-x-2 text-[10px] font-bold text-emerald-600 uppercase tracking-wider mb-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Status Shift Kerja</span>
                    </div>
                    <h2 class="text-base font-bold text-slate-800">Shift Reguler Pagi (Kantor Pusat Astra)</h2>
                </div>
                <div class="bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-lg flex items-center space-x-2 text-[11px] font-medium text-slate-600">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Jadwal Hari Ini: <strong class="text-slate-800">08:00 - 17:00 WIB</strong></span>
                </div>
            </div>

            <div class="border-t border-slate-100 py-6 flex items-center justify-between">
                <div>
                    <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wide mb-1 flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Waktu Indonesia Barat (WIB) • Real-Time
                    </div>
                    <div class="flex items-baseline space-x-2">
                        <span id="realtime-clock" class="text-5xl font-bold font-mono text-slate-800 tracking-tight">18:54:04</span>
                        <span class="text-sm font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">WIB</span>
                    </div>
                </div>
                <div class="bg-emerald-50/50 border border-emerald-100 p-3 rounded-xl max-w-[220px]">
                    <div class="flex items-start space-x-2 mb-1">
                        <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-[10px] font-bold text-emerald-700 leading-tight">Tersinkronisasi Server NTP BMKG</span>
                    </div>
                    <div class="text-[9px] text-slate-500 pl-6 leading-tight">Kamis, 13 Maret 2025 • Presensi Sah Terenkripsi</div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <!-- Check In Box -->
                <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/50">
                    <div class="flex items-center space-x-2 text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-2">
                        <div class="w-6 h-6 bg-emerald-100 text-emerald-600 rounded flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        </div>
                        <span>Jam Masuk (Check-In)</span>
                    </div>
                    <div class="flex items-baseline space-x-1.5 mb-1.5">
                        <span class="text-2xl font-bold text-slate-800">08:35</span>
                        <span class="text-xs font-semibold text-slate-400">WIB</span>
                    </div>
                    <div class="flex items-center text-[10px] font-medium text-emerald-600">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Tepat Waktu (Biometrik Valid)
                    </div>
                </div>

                <!-- Check Out Box -->
                <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/50">
                    <div class="flex items-center space-x-2 text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-2">
                        <div class="w-6 h-6 bg-slate-200 text-slate-600 rounded flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </div>
                        <span>Jam Pulang (Check-Out)</span>
                    </div>
                    <div class="flex items-baseline space-x-1.5 mb-1.5 opacity-40">
                        <span class="text-2xl font-bold text-slate-800 font-mono tracking-widest">-- : --</span>
                        <span class="text-xs font-semibold text-slate-400">WIB</span>
                    </div>
                    <div class="flex items-center text-[10px] font-medium text-amber-600 leading-tight">
                        <svg class="w-3.5 h-3.5 mr-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Menunggu jam operasional berakhir (17:00 WIB)
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center space-x-3">
                <button class="flex-1 bg-[#0e5c2b] hover:bg-[#0a4520] text-white font-semibold py-3.5 rounded-xl text-xs flex items-center justify-center space-x-2 transition-colors shadow-lg shadow-green-900/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span>Catat Jam Pulang</span>
                </button>
                <button class="px-6 py-3.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-semibold rounded-xl text-xs flex items-center justify-center space-x-2 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                    <span>Verifikasi Wajah Ulang</span>
                </button>
                <button class="p-3.5 bg-white border border-slate-200 text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </button>
            </div>
        </div>

        <!-- Geolokasi Map & Details -->
        <div class="w-[340px] shrink-0 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center space-x-2">
                    <div class="p-1.5 bg-emerald-50 text-emerald-600 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h3 class="text-xs font-bold text-slate-800">Geolokasi<br>Presensi</h3>
                </div>
                <div class="bg-emerald-100 text-emerald-700 text-[9px] font-bold px-2 py-1 rounded-md text-center leading-tight">Dalam<br>Radius</div>
            </div>

            <!-- Fake Map UI -->
            <div class="bg-[#0b171e] rounded-xl h-[130px] mb-4 relative overflow-hidden flex items-center justify-center border border-slate-200">
                <!-- Grid Lines -->
                <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.05)_1px,transparent_1px)] bg-[size:15px_15px]"></div>
                <!-- Radar Circles -->
                <div class="absolute w-[200px] h-[200px] rounded-full border border-emerald-500/20 opacity-50"></div>
                <div class="absolute w-[120px] h-[120px] rounded-full border border-emerald-500/40 opacity-70"></div>
                <div class="absolute w-[60px] h-[60px] rounded-full border border-emerald-500/60 bg-emerald-500/10"></div>
                <!-- Ping dot -->
                <div class="relative w-3 h-3 bg-emerald-400 rounded-full shadow-[0_0_15px_rgba(52,211,153,1)]">
                    <div class="absolute inset-0 rounded-full bg-emerald-400 animate-ping opacity-75"></div>
                </div>

                <!-- Labels on Map -->
                <div class="absolute top-2 left-2 bg-black/60 backdrop-blur text-emerald-400 font-mono text-[8px] px-1.5 py-0.5 rounded border border-emerald-500/30">LAT: -6.2088 • LNG: 106.8227</div>
                <div class="absolute bottom-2 left-2 right-2 bg-black/60 backdrop-blur flex justify-between items-center text-white text-[9px] px-2 py-1 rounded border border-emerald-500/30">
                    <div class="flex items-center"><svg class="w-3 h-3 mr-1 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg> Menara Astra - Lt...</div>
                    <div class="text-emerald-400 font-bold">14m <span class="text-white/50">/ 50m</span></div>
                </div>
            </div>

            <div class="space-y-3 mb-4 flex-1">
                <div class="flex justify-between items-center text-[10px]">
                    <span class="text-slate-500">Akurasi GPS<br>Peringkat</span>
                    <div class="text-right">
                        <div class="font-mono font-bold text-slate-800">± 2.4 meter</div>
                        <div class="font-mono font-bold text-slate-800">(Sangat Kuat)</div>
                    </div>
                </div>
                <div class="flex justify-between items-center text-[10px]">
                    <span class="text-slate-500">IP Wi-Fi Kantor<br>Terverifikasi</span>
                    <span class="font-mono font-bold text-slate-800 text-right">103.245.112.44</span>
                </div>
                <div class="flex justify-between items-center text-[10px]">
                    <span class="text-slate-500">Kecocokan<br>Wajah AI</span>
                    <div class="flex items-center text-emerald-600 font-bold text-right">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        99.4% Presisi<br>Liveness
                    </div>
                </div>
            </div>

            <div class="bg-emerald-50/50 p-2.5 rounded-lg border border-emerald-100 flex items-start space-x-2">
                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                <p class="text-[9px] text-emerald-700/80 leading-snug">Enkripsi SHA-256 melindungi posisi GPS agar presensi tidak dapat dipalsukan (Anti-Mock Location).</p>
            </div>
        </div>
    </div>

    <!-- Self Service Grid -->
    <div class="bg-slate-50/80 border border-slate-200 rounded-2xl p-6">
        <div class="flex justify-between items-center mb-5">
            <div>
                <h3 class="text-sm font-bold text-slate-800">Layanan Mandiri Karyawan (Self-Service)</h3>
                <p class="text-[11px] text-slate-500">Akses instan formulir operasional tanpa birokrasi manual.</p>
            </div>
            <span class="bg-emerald-100 text-emerald-700 text-[10px] font-bold px-3 py-1 rounded-full">5 Modul Terintegrasi</span>
        </div>

        <div class="grid grid-cols-5 gap-4">
            <!-- Modul 1 -->
            <a href="#" class="bg-white border border-slate-200 hover:border-emerald-300 hover:shadow-md hover:shadow-emerald-900/5 p-4 rounded-xl flex flex-col items-center justify-center text-center transition-all group">
                <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h4 class="text-[11px] font-bold text-slate-800 mb-1">Ajukan Cuti & Izin</h4>
                <p class="text-[9px] text-slate-400">Sisa Kuota 9 Hari</p>
            </a>
            <!-- Modul 2 -->
            <a href="#" class="bg-white border border-slate-200 hover:border-emerald-300 hover:shadow-md hover:shadow-emerald-900/5 p-4 rounded-xl flex flex-col items-center justify-center text-center transition-all group">
                <div class="w-10 h-10 rounded-full bg-teal-50 text-teal-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h4 class="text-[11px] font-bold text-slate-800 mb-1">Slip Gaji & Finansial</h4>
                <p class="text-[9px] text-slate-400">Unduh PDF Resmi</p>
            </a>
            <!-- Modul 3 -->
            <a href="#" class="bg-white border border-slate-200 hover:border-emerald-300 hover:shadow-md hover:shadow-emerald-900/5 p-4 rounded-xl flex flex-col items-center justify-center text-center transition-all group">
                <div class="w-10 h-10 rounded-full bg-green-50 text-green-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="text-[11px] font-bold text-slate-800 mb-1">Absensi Wajah AI</h4>
                <p class="text-[9px] text-slate-400">Liveness Biometrik</p>
            </a>
            <!-- Modul 4 -->
            <a href="#" class="bg-white border border-slate-200 hover:border-emerald-300 hover:shadow-md hover:shadow-emerald-900/5 p-4 rounded-xl flex flex-col items-center justify-center text-center transition-all group">
                <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h4 class="text-[11px] font-bold text-slate-800 mb-1">Direktori Pegawai</h4>
                <p class="text-[9px] text-slate-400">128 Rekan Terdaftar</p>
            </a>
            <!-- Modul 5 -->
            <a href="#" class="bg-white border border-slate-200 hover:border-emerald-300 hover:shadow-md hover:shadow-emerald-900/5 p-4 rounded-xl flex flex-col items-center justify-center text-center transition-all group">
                <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h4 class="text-[11px] font-bold text-slate-800 mb-1">Klaim Reimbursement</h4>
                <p class="text-[9px] text-slate-400">Plafon Kesehatan</p>
            </a>
        </div>
    </div>

    <!-- Bottom Section: Announcements & Activities -->
    <div class="flex gap-4">
        <!-- Pengumuman Resmi SDM -->
        <div class="flex-[3] bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col">
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center space-x-2">
                    <div class="p-1.5 bg-emerald-50 text-emerald-600 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Pengumuman Resmi SDM</h3>
                </div>
                <a href="#" class="text-[11px] font-semibold text-emerald-600 hover:text-emerald-700 flex items-center transition-colors">
                    Arsip Pengumuman <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <!-- Main Announcement -->
            <div class="border border-slate-200 rounded-xl p-5 bg-slate-50/50 mb-4">
                <div class="flex items-center space-x-2 mb-3">
                    <span class="bg-emerald-600 text-white text-[9px] font-bold px-2 py-0.5 rounded-full tracking-wide">Surat Edaran Direksi</span>
                    <span class="text-[9px] font-mono text-slate-400">No: 042/SE-HRD/AKSES/III/2025</span>
                </div>
                <h4 class="text-sm font-bold text-slate-800 leading-snug mb-3">Jadwal Libur Nasional & Cuti Bersama Hari Raya Idul Fitri 1446 H</h4>
                <p class="text-[11px] text-slate-600 leading-relaxed mb-4">
                    Diumumkan kepada seluruh karyawan PT Akses Digital Nusantara bahwa operasional kantor pusat akan diliburkan mulai tanggal <strong>28 Maret s/d 4 April 2025</strong>. Layanan dukungan on-call server divisi teknologi tetap beroperasi sesuai jadwal piket tim DevOps.
                </p>
                <div class="bg-amber-50 border border-amber-100 rounded-lg p-3 flex justify-between items-center">
                    <div class="flex items-center space-x-2 text-[10px] text-amber-800">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Batas permohonan cuti tambahan: <strong>21 Maret 2025</strong></span>
                    </div>
                    <button class="bg-white text-emerald-700 border border-emerald-200 text-[10px] font-bold px-3 py-1.5 rounded hover:bg-emerald-50 transition-colors">Wajib Patuh</button>
                </div>
            </div>

            <!-- Secondary Announcement -->
            <div class="border border-slate-200 rounded-xl p-4 bg-emerald-50/30 flex items-center justify-between mb-4">
                <div class="flex items-center space-x-4">
                    <div class="p-2 bg-emerald-100 text-emerald-600 rounded-lg shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-800 mb-0.5">Pembaruan Foto Profil ID Card Digital</h4>
                        <p class="text-[10px] text-slate-500 leading-snug">Lakukan verifikasi swafoto ulang sebelum audit sertifikasi ISO.</p>
                    </div>
                </div>
                <button class="bg-[#0e5c2b] text-white hover:bg-[#0a4520] text-[10px] font-bold px-4 py-2 rounded-lg transition-colors shrink-0">Perbarui</button>
            </div>
            
            <div class="mt-auto flex justify-between items-center pt-2 border-t border-slate-100">
                <span class="text-[9px] text-slate-400">Dipublikasikan oleh: Divisi SDM & Budaya Perusahaan</span>
                <button class="text-[10px] bg-slate-100 text-slate-600 font-semibold px-3 py-1.5 rounded hover:bg-slate-200 transition-colors">Baca Selengkapnya</button>
            </div>
        </div>

        <!-- Aktivitas Terkini -->
        <div class="flex-[2] bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col">
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center space-x-2">
                    <div class="p-1.5 bg-emerald-50 text-emerald-600 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Aktivitas Terkini</h3>
                </div>
                <span class="text-[9px] font-mono text-slate-400 bg-slate-50 px-2 py-0.5 rounded border border-slate-100">Real-Time Log</span>
            </div>

            <div class="space-y-3 mb-4 flex-1 overflow-y-auto pr-2">
                <!-- Activity 1 -->
                <div class="border border-slate-100 rounded-xl p-3 hover:bg-slate-50 transition-colors flex items-start space-x-3">
                    <div class="bg-emerald-100 text-emerald-600 p-1.5 rounded-full shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-1">
                            <h4 class="text-[11px] font-bold text-slate-800">Presensi Masuk Berhasil</h4>
                            <span class="text-[9px] font-bold text-emerald-700 bg-emerald-50 px-1.5 rounded border border-emerald-100 font-mono tracking-tighter">08:35 WIB</span>
                        </div>
                        <p class="text-[10px] text-slate-500 leading-tight mb-1">WFO di Menara Astra • Biometrik Wajah 99.4%</p>
                        <p class="text-[8px] text-slate-400">Hari ini • Kamis, 13 Mar 2025</p>
                    </div>
                </div>

                <!-- Activity 2 -->
                <div class="border border-slate-100 rounded-xl p-3 hover:bg-slate-50 transition-colors flex items-start space-x-3">
                    <div class="bg-slate-100 text-slate-600 p-1.5 rounded-full shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-1">
                            <h4 class="text-[11px] font-bold text-slate-800">Cuti Tahunan Disetujui</h4>
                            <span class="text-[9px] text-slate-400">Kemarin</span>
                        </div>
                        <p class="text-[10px] text-slate-500 leading-tight mb-2">Periode 20-21 Mar 2025 (2 hari) disetujui Manajer.</p>
                        <span class="text-[8px] font-bold text-emerald-600 bg-emerald-50 border border-emerald-100 px-1.5 py-0.5 rounded">Status: Approved by HR</span>
                    </div>
                </div>

                <!-- Activity 3 -->
                <div class="border border-slate-100 rounded-xl p-3 hover:bg-slate-50 transition-colors flex items-start space-x-3">
                    <div class="bg-slate-100 text-slate-600 p-1.5 rounded-full shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-1">
                            <h4 class="text-[11px] font-bold text-slate-800">Slip Gaji Februari 2025</h4>
                            <span class="text-[9px] text-slate-400">10 Mar</span>
                        </div>
                        <p class="text-[10px] text-slate-500 leading-tight mb-2">Dokumen slip gaji resmi siap diunduh secara terenkripsi.</p>
                        <a href="#" class="text-[9px] font-bold text-emerald-600 hover:text-emerald-700 flex items-center transition-colors">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Unduh PDF
                        </a>
                    </div>
                </div>
            </div>

            <button class="w-full mt-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-600 text-[10px] font-bold py-2.5 rounded-lg flex items-center justify-center space-x-1 transition-colors">
                <span>Lihat Semua Log Aktivitas (30 Hari)</span>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        
        const clockElement = document.getElementById('realtime-clock');
        if (clockElement) {
            clockElement.textContent = `${hours}:${minutes}:${seconds}`;
        }
    }

    // Update clock immediately and then every second
    updateClock();
    setInterval(updateClock, 1000);
</script>
@endsection
