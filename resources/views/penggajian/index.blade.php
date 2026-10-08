@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-12 overflow-x-hidden">



    <!-- Main Green Banner (Take Home Pay) -->
    <div class="relative bg-[#11763e] rounded-2xl p-8 overflow-hidden shadow-lg mb-6">
        <!-- Animated Decorative Squares -->
        <div class="banner-sq-1 absolute top-6 right-[340px] w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-2 absolute top-14 right-[240px] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-3 absolute bottom-6 right-[420px] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-4 absolute bottom-10 right-[180px] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <!-- Top Badge -->
        <div class="relative z-10 mb-5">
            <span class="bg-black/20 text-emerald-50 px-4 py-1.5 rounded-full text-[11px] font-semibold tracking-wide">
                Siklus Penggajian &bull; 26 Feb - 25 Mar 2025
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-8 w-full">
            <!-- Left Side -->
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-3xl font-extrabold text-white mb-1.5 tracking-tight leading-tight">Gaji Bersih Diterima</h1>
                <div class="text-emerald-50/70 text-[13px] font-normal mb-4">
                    Rincian penerimaan gaji Anda secara transparan.
                </div>
                
                <div class="flex items-end text-white space-x-1.5 mb-4">
                    <span class="text-2xl font-bold mb-1">Rp</span>
                    <span class="text-5xl font-black tracking-tight leading-none">16.450.000</span>
                    <span class="text-xl font-bold mb-0.5 text-emerald-400">,00</span>
                </div>
                
                <div class="flex flex-wrap items-center gap-4 text-[12px] text-emerald-100 font-medium">
                    <div class="flex items-center space-x-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        <span>BCA **** 8129</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span>Ref: PAY-202503-774902</span>
                    </div>
                </div>
            </div>

            <!-- Right Side (Single Clean Card) -->
            <div class="shrink-0 flex flex-col space-y-4 w-full lg:w-[320px]">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-5 flex items-center space-x-4 shadow-sm">
                    <div class="bg-emerald-400/20 text-emerald-300 p-3 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-emerald-100/90 uppercase tracking-widest mb-1">Status Pembayaran</div>
                        <div class="text-[22px] font-extrabold text-white leading-none tracking-tight">Sukses Ditransfer</div>
                    </div>
                </div>
                
                <div class="flex space-x-3">
                    <button class="flex-1 flex justify-center items-center space-x-2 bg-white text-emerald-900 hover:bg-emerald-50 px-4 py-3 rounded-xl text-[13px] font-bold transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>Unduh PDF</span>
                    </button>
                    <button class="flex-1 flex justify-center items-center space-x-2 bg-black/20 text-white hover:bg-black/30 border border-white/20 px-4 py-3 rounded-xl text-[13px] font-bold transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        <span>Pratinjau</span>
                    </button>
                </div>
            </div>
        </div>
    </div>



    <!-- Control Bar -->
    <div class="bg-white border border-slate-200 rounded-2xl p-2 flex flex-col md:flex-row justify-between items-center shadow-sm gap-4 mt-6">
        <div class="flex items-center bg-slate-50 rounded-xl p-1 w-full md:w-auto justify-between md:justify-start">
            <button class="p-2 text-slate-400 hover:text-slate-700 hover:bg-white rounded-lg transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></button>
            <div class="px-6 text-center">
                <div class="text-[13px] font-extrabold text-slate-800 leading-tight">Maret 2025</div>
                <div class="text-[9px] font-medium text-slate-500">Siklus: 26 Feb - 25 Mar 2025</div>
            </div>
            <button class="p-2 text-slate-400 hover:text-slate-700 hover:bg-white rounded-lg transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></button>
        </div>
        
        <div class="flex-1 flex justify-center w-full md:w-auto">
            <div class="flex items-center space-x-2 text-emerald-600 bg-emerald-50/50 px-4 py-2 rounded-full border border-emerald-100/50">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="text-[11px] font-bold">Buku Kas Ditutup & Terbayar 100%</span>
            </div>
        </div>
        
        <div class="flex items-center space-x-2 shrink-0 w-full md:w-auto justify-end">
            <button class="flex items-center space-x-2 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-slate-800 px-4 py-2.5 rounded-xl text-xs font-semibold transition-colors shadow-sm">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                <span>Pratinjau Resi</span>
            </button>
            <button class="flex items-center space-x-2 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-slate-800 px-4 py-2.5 rounded-xl text-xs font-semibold transition-colors shadow-sm">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak Dokumen</span>
            </button>
            <button class="flex items-center space-x-2 bg-[#11763e] hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition-colors shadow-md shadow-emerald-900/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                <span>Unduh Slip PDF Resmi</span>
            </button>
        </div>
    </div>

    <!-- Ringkasan Presensi -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm mt-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <div class="flex flex-col">
                <div class="flex items-center space-x-2 mb-1">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    <h3 class="text-[15px] font-bold text-slate-800">Ringkasan Presensi & Rekapitulasi Kerja Karyawan</h3>
                </div>
                <p class="text-[11px] text-slate-500 md:ml-6">Data biometrik GPS tervalidasi Menara Astra Lt. 28 &bull; Periode cut-off 26 Feb - 25 Mar 2025</p>
            </div>
            <div class="bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-lg text-[10px] font-bold flex items-center space-x-1.5 border border-emerald-100/50 mt-4 md:mt-0">
                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                <span>Insentif Presensi 100% Tercapai (Grade A+)</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 lg:gap-5">
            <!-- Skor Kehadiran -->
            <div class="p-4 lg:p-5 flex flex-col xl:flex-row xl:items-center space-y-4 xl:space-y-0 xl:space-x-4 bg-white border border-slate-100 rounded-xl shadow-sm lg:col-span-1">
                <div class="relative w-24 h-24 mx-auto xl:mx-0 flex items-center justify-center shrink-0">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                        <path class="text-slate-100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3.5"/>
                        <path class="text-emerald-500" stroke-dasharray="100, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pt-0.5">
                        <span class="text-2xl font-black leading-none text-slate-800">100%</span>
                        <span class="text-[8px] font-bold uppercase tracking-widest text-emerald-600 mt-1">Sempurna</span>
                    </div>
                </div>
                <div class="text-center xl:text-left">
                    <div class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Skor Kehadiran</div>
                    <div class="text-[13px] font-bold text-slate-800 leading-tight mb-1">21 Hari Masuk Penuh</div>
                    <p class="text-[10px] text-slate-500 leading-snug mb-2">Tanpa alpha, izin mangkir, maupun denda keterlambatan.</p>
                    <div class="inline-flex items-center space-x-1 bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-md text-[9px] font-bold border border-emerald-100/50">
                        <svg class="w-2.5 h-2.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Reward: +Rp 750.000 cair</span>
                    </div>
                </div>
            </div>

            <!-- Hari Kerja -->
            <div class="p-5 bg-white border border-slate-100 rounded-xl shadow-sm flex flex-col justify-between">
                <div class="flex justify-between items-start mb-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Hari Kerja</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="flex items-baseline space-x-1.5 mb-2 mt-auto">
                    <span class="text-3xl font-black text-slate-800 leading-none">21</span>
                    <span class="text-[11px] font-bold text-slate-400">Hari</span>
                </div>
                <div class="text-[10px] font-medium text-slate-400">Sesuai Kalender Ops</div>
            </div>

            <!-- Tepat Waktu -->
            <div class="p-5 bg-emerald-50/70 border border-emerald-100/60 rounded-xl shadow-sm flex flex-col justify-between">
                <div class="flex justify-between items-start mb-2">
                    <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider">Tepat Waktu</span>
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="flex items-baseline space-x-1.5 mb-2 mt-auto">
                    <span class="text-3xl font-black text-emerald-700 leading-none">21</span>
                    <span class="text-[11px] font-bold text-emerald-600/70">/ 21 Hari</span>
                </div>
                <div class="text-[10px] font-bold text-emerald-700">100% Face ID GPS Valid</div>
            </div>

            <!-- Izin & Cuti -->
            <div class="p-5 bg-white border border-slate-100 rounded-xl shadow-sm flex flex-col justify-between">
                <div class="flex justify-between items-start mb-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Izin & Cuti</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="flex items-baseline space-x-1.5 mb-2 mt-auto">
                    <span class="text-3xl font-black text-slate-800 leading-none">0</span>
                    <span class="text-[11px] font-bold text-slate-400">Hari</span>
                </div>
                <div class="text-[10px] font-medium text-emerald-600">Sisa Cuti: 10 Hari</div>
            </div>

            <!-- Potongan Denda -->
            <div class="p-5 bg-emerald-50/70 border border-emerald-100/60 rounded-xl shadow-sm flex flex-col justify-between">
                <div class="flex justify-between items-start mb-2">
                    <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider">Potongan Denda</span>
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="flex items-baseline space-x-1 mb-2 mt-auto text-emerald-700">
                    <span class="text-[13px] font-bold">Rp</span>
                    <span class="text-3xl font-black leading-none">0</span>
                </div>
                <div class="text-[10px] font-bold text-emerald-700">Bebas Penalti Menit</div>
            </div>
        </div>
    </div>

    <!-- Proporsi Finansial & Rincian -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm mt-6">
        <div class="flex flex-col md:flex-row justify-between items-end mb-6">
            <div>
                <h3 class="text-[15px] font-bold text-slate-800 mb-1">Proporsi Finansial Slip Gaji</h3>
                <p class="text-[11px] text-slate-500">Perbandingan perolehan Gaji Bersih (96.2%) terhadap Potongan Pajak & BPJS (4.8%) dari bruto</p>
            </div>
            <div class="flex items-center space-x-6 mt-4 md:mt-0">
                <div class="flex items-center space-x-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div>
                    <div class="text-[10px] font-bold text-slate-600 leading-tight">Diterima Bersih: Rp<br><span class="text-slate-900 text-[11px]">16.450.000</span></div>
                </div>
                <div class="flex items-center space-x-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-rose-500"></div>
                    <div class="text-[10px] font-bold text-slate-600 leading-tight">Potongan: Rp<br><span class="text-slate-900 text-[11px]">700.000</span></div>
                </div>
            </div>
        </div>

        <!-- The Bar -->
        <div class="w-full h-2.5 flex rounded-full overflow-hidden mb-8 shadow-inner">
            <div class="bg-emerald-500 h-full w-[95.2%]"></div>
            <div class="bg-rose-500 h-full w-[4.8%]"></div>
        </div>

        <!-- Two Columns -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Pendapatan -->
            <div class="border border-emerald-100 bg-emerald-50/30 rounded-2xl p-5 flex flex-col">
                <div class="flex justify-between items-center mb-5">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">Penerimaan & Pendapatan</h4>
                            <div class="text-[10px] text-slate-500">4 Komponen Hak Finansial Karyawan</div>
                        </div>
                    </div>
                    <div class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded text-[9px] font-bold uppercase tracking-wider">
                        Kredit / Masuk
                    </div>
                </div>

                <div class="space-y-3 flex-1">
                    <!-- Item -->
                    <div class="flex justify-between items-center py-2.5 border-b border-emerald-100/50 border-dashed">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-slate-800">Gaji Pokok (Basic Salary)</span>
                                <span class="bg-slate-100 text-slate-500 text-[8px] font-bold px-1.5 py-0.5 rounded uppercase">Kontrak</span>
                            </div>
                            <div class="text-[10px] text-slate-500 mt-0.5">Jabatan Senior Software Engineer</div>
                        </div>
                        <div class="text-[13px] font-bold text-slate-800 font-mono">Rp 12.500.000</div>
                    </div>
                    <!-- Item -->
                    <div class="flex justify-between items-center py-2.5 border-b border-emerald-100/50 border-dashed">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-slate-800">Tunjangan Jabatan</span>
                                <span class="bg-slate-100 text-slate-500 text-[8px] font-bold px-1.5 py-0.5 rounded uppercase">Struktural</span>
                            </div>
                            <div class="text-[10px] text-slate-500 mt-0.5">Fungsional Tingkat Senior / Lead</div>
                        </div>
                        <div class="text-[13px] font-bold text-slate-800 font-mono">Rp 2.000.000</div>
                    </div>
                    <!-- Item -->
                    <div class="flex justify-between items-center py-2.5 border-b border-emerald-100/50 border-dashed">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-slate-800">Tunjangan Transport & Makan</span>
                                <span class="bg-slate-100 text-slate-500 text-[8px] font-bold px-1.5 py-0.5 rounded uppercase">Kehadiran</span>
                            </div>
                            <div class="text-[10px] text-slate-500 mt-0.5">Kalkulasi Rp 71.428 &times; 21 Hari Masuk</div>
                        </div>
                        <div class="text-[13px] font-bold text-slate-800 font-mono">Rp 1.500.000</div>
                    </div>
                    <!-- Item -->
                    <div class="flex justify-between items-center py-2.5 border-b border-emerald-100/50 border-dashed bg-emerald-50/50 -mx-2 px-2 rounded-lg">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-emerald-800">Insentif Presensi Disiplin</span>
                                <span class="bg-emerald-500 text-white text-[8px] font-bold px-1.5 py-0.5 rounded uppercase shadow-sm">Reward</span>
                            </div>
                            <div class="text-[10px] text-emerald-600 mt-0.5">Bonus 100% Ketepatan Jam Masuk GPS Menara Astra</div>
                        </div>
                        <div class="text-[13px] font-bold text-emerald-700 font-mono">Rp 750.000</div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-emerald-200 flex justify-between items-center">
                    <div>
                        <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">TOTAL PENDAPATAN BRUTO</div>
                        <div class="text-lg font-black text-slate-800 font-mono">Rp 16.750.000</div>
                    </div>
                    <div class="bg-emerald-600 text-white px-3 py-1.5 rounded-full text-[10px] font-bold shadow-sm shadow-emerald-500/20">
                        100% Hak Terpenuhi
                    </div>
                </div>
            </div>

            <!-- Potongan -->
            <div class="border border-rose-100 bg-rose-50/30 rounded-2xl p-5 flex flex-col">
                <div class="flex justify-between items-center mb-5">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">Potongan Resmi & Pajak</h4>
                            <div class="text-[10px] text-slate-500">3 Komponen Regulasi Ketentuan Pemerintah</div>
                        </div>
                    </div>
                    <div class="bg-rose-100 text-rose-700 px-2.5 py-1 rounded text-[9px] font-bold uppercase tracking-wider">
                        Debet / Keluar
                    </div>
                </div>

                <div class="space-y-3 flex-1">
                    <!-- Item -->
                    <div class="flex justify-between items-center py-2.5 border-b border-rose-100/50 border-dashed">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-slate-800">BPJS Ketenagakerjaan</span>
                                <span class="bg-slate-100 text-slate-500 text-[8px] font-bold px-1.5 py-0.5 rounded">2.0%</span>
                            </div>
                            <div class="text-[10px] text-slate-500 mt-0.5">JHT Jaminan Hari Tua & JP Karyawan</div>
                        </div>
                        <div class="text-[13px] font-bold text-rose-600 font-mono">Rp 250.000</div>
                    </div>
                    <!-- Item -->
                    <div class="flex justify-between items-center py-2.5 border-b border-rose-100/50 border-dashed">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-slate-800">BPJS Kesehatan</span>
                                <span class="bg-slate-100 text-slate-500 text-[8px] font-bold px-1.5 py-0.5 rounded">1.0%</span>
                            </div>
                            <div class="text-[10px] text-slate-500 mt-0.5">Iuran Program Jaminan Pemeliharaan Kesehatan</div>
                        </div>
                        <div class="text-[13px] font-bold text-rose-600 font-mono">Rp 125.000</div>
                    </div>
                    <!-- Item -->
                    <div class="flex justify-between items-center py-2.5 border-b border-rose-100/50 border-dashed bg-rose-50/50 -mx-2 px-2 rounded-lg">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-rose-900">PPh 21 (Metode TER)</span>
                                <span class="bg-slate-200 text-slate-600 text-[8px] font-bold px-1.5 py-0.5 rounded uppercase">Kategori A</span>
                            </div>
                            <div class="text-[10px] text-rose-700/80 mt-0.5">PP No. 58 Tahun 2023: PTKP TK/0</div>
                        </div>
                        <div class="text-[13px] font-bold text-rose-600 font-mono">Rp 325.000</div>
                    </div>
                    <!-- Item -->
                    <div class="flex justify-between items-center py-2.5 border-b border-rose-100/50 border-dashed opacity-60">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-slate-400">Denda Mangkir / Keterlambatan</span>
                                <span class="bg-emerald-100 text-emerald-600 text-[8px] font-bold px-1.5 py-0.5 rounded uppercase">Nihil</span>
                            </div>
                            <div class="text-[10px] text-slate-400 mt-0.5">Presensi sempurna 100%, tanpa penalti</div>
                        </div>
                        <div class="text-[13px] font-bold text-slate-400 font-mono">Rp 0</div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-rose-200 flex justify-between items-center">
                    <div>
                        <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">TOTAL POTONGAN RESMI</div>
                        <div class="text-lg font-black text-rose-600 font-mono">Rp 700.000</div>
                    </div>
                    <div class="bg-rose-100 text-rose-700 px-3 py-1.5 rounded-full text-[10px] font-bold border border-rose-200">
                        Kepatuhan UU RI
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <!-- Formula Transparansi -->
    <div class="bg-[#0f172a] rounded-2xl p-6 text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row justify-between items-center gap-6 mt-6">
        <!-- Abstract shape -->
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="w-full md:w-auto relative z-10">
            <div class="flex items-center space-x-2 mb-4">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                <h4 class="text-[11px] font-bold text-emerald-400 uppercase tracking-wider">FORMULA TRANSPARANSI SLIP GAJI (NETTO)</h4>
            </div>
            
            <div class="flex flex-wrap items-center gap-4 text-sm font-mono mb-4">
                <div class="flex flex-col">
                    <span class="text-[10px] font-sans text-slate-400 mb-0.5">Total Bruto</span>
                    <span class="text-lg font-bold">Rp 16.750.000</span>
                </div>
                <div class="text-rose-400 text-xl font-bold mt-3">-</div>
                <div class="flex flex-col">
                    <span class="text-[10px] font-sans text-rose-400/80 mb-0.5">Potongan</span>
                    <span class="text-lg font-bold text-rose-400">Rp 700.000</span>
                </div>
                <div class="text-emerald-400 text-xl font-bold mt-3">=</div>
                <div class="flex flex-col bg-emerald-900/40 border border-emerald-500/30 px-4 py-2 rounded-xl">
                    <span class="text-[10px] font-sans text-emerald-300 mb-0.5">NETTO DITERIMA</span>
                    <span class="text-xl font-black text-emerald-400">Rp 16.450.000</span>
                </div>
            </div>
            
            <p class="text-[11px] text-slate-400 font-medium">
                Sistem penggajian otomatis terhubung langsung dengan core banking BCA Corporate Host-to-Host.
            </p>
        </div>

        <div class="flex items-center space-x-4 relative z-10 shrink-0">
            <div class="border border-emerald-500/30 rounded-xl p-3 bg-emerald-900/20 flex flex-col items-center">
                <div class="text-[8px] font-bold text-emerald-400 uppercase tracking-widest mb-1 text-center">DISETUJUI HEAD OF FINANCE</div>
                <div class="text-[11px] font-bold text-white mb-0.5">Kartika Chandra, S.E., M.Ak</div>
                <div class="text-[8px] text-slate-400 font-mono">TOKEN: 2025-03-MRF-A8829377AL</div>
            </div>
            <div class="bg-white p-1.5 rounded-xl flex flex-col items-center shadow-lg">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data=VALID_PAYROLL_AD88421_202503" alt="QR" class="w-14 h-14 rounded-lg">
                <div class="text-[6px] font-black uppercase text-slate-800 mt-1">SCAN VALIDASI</div>
            </div>
        </div>
    </div>

    <!-- Bottom Grids -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <!-- Arsip & Tren -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="flex justify-between items-start mb-6">
                <div class="flex items-start space-x-3">
                    <div class="p-2 bg-emerald-50 text-emerald-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-[15px] font-bold text-slate-800">Arsip Slip Gaji & Tren Penghasilan</h3>
                        <p class="text-[11px] text-slate-500">Histori remunerasi tersimpan aman di cloud</p>
                    </div>
                </div>
                <div class="flex items-end space-x-2">
                    <div class="text-[9px] font-bold text-slate-400 uppercase">TREN 5<br>BLN</div>
                    <div class="flex items-end space-x-1 h-6">
                        <div class="w-1.5 bg-emerald-200 rounded-t-sm h-[60%]"></div>
                        <div class="w-1.5 bg-emerald-300 rounded-t-sm h-[70%]"></div>
                        <div class="w-1.5 bg-emerald-400 rounded-t-sm h-[65%]"></div>
                        <div class="w-1.5 bg-emerald-500 rounded-t-sm h-[90%]"></div>
                        <div class="w-1.5 bg-emerald-600 rounded-t-sm h-[75%]"></div>
                    </div>
                    <div class="text-[10px] font-bold text-emerald-600 ml-1">+1.2%<br>Stabil</div>
                </div>
            </div>

            <div class="space-y-3">
                <!-- Item 1 -->
                <div class="border border-slate-100 rounded-xl p-3 flex justify-between items-center hover:bg-slate-50 transition-colors cursor-pointer group">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-800">Februari 2025</div>
                            <div class="text-[10px] text-slate-500">Ditransfer 25 Feb 2025 &bull; BCA **** 8129</div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <div class="text-sm font-bold text-slate-800 font-mono">Rp 16.450.000</div>
                            <div class="flex items-center justify-end space-x-1 mt-0.5 text-emerald-600">
                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                <span class="text-[9px] font-bold">Lunas</span>
                            </div>
                        </div>
                        <button class="w-8 h-8 flex items-center justify-center text-slate-400 group-hover:text-emerald-600 bg-white border border-slate-200 rounded-lg shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        </button>
                    </div>
                </div>
                <!-- Item 2 -->
                <div class="border border-slate-100 rounded-xl p-3 flex justify-between items-center hover:bg-slate-50 transition-colors cursor-pointer group">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-800">Januari 2025</div>
                            <div class="text-[10px] text-slate-500">Ditransfer 25 Jan 2025 &bull; BCA **** 8129</div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <div class="text-sm font-bold text-slate-800 font-mono">Rp 16.320.000</div>
                            <div class="flex items-center justify-end space-x-1 mt-0.5 text-emerald-600">
                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                <span class="text-[9px] font-bold">Lunas</span>
                            </div>
                        </div>
                        <button class="w-8 h-8 flex items-center justify-center text-slate-400 group-hover:text-emerald-600 bg-white border border-slate-200 rounded-lg shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        </button>
                    </div>
                </div>
                <!-- Item 3 -->
                <div class="border border-amber-200 rounded-xl p-3 flex justify-between items-center hover:bg-amber-50/50 transition-colors cursor-pointer group bg-amber-50/30">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <div>
                            <div class="flex items-center space-x-2">
                                <div class="text-xs font-bold text-slate-800">Desember 2024</div>
                                <span class="bg-amber-100 text-amber-700 text-[8px] font-bold px-1.5 py-0.5 rounded border border-amber-200">Bonus Tahunan</span>
                            </div>
                            <div class="text-[10px] text-slate-500">Ditransfer 23 Des 2024 &bull; BCA **** 8129</div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <div class="text-sm font-bold text-slate-800 font-mono">Rp 24.950.000</div>
                            <div class="flex items-center justify-end space-x-1 mt-0.5 text-emerald-600">
                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                <span class="text-[9px] font-bold">Lunas</span>
                            </div>
                        </div>
                        <button class="w-8 h-8 flex items-center justify-center text-slate-400 group-hover:text-emerald-600 bg-white border border-slate-200 rounded-lg shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-slate-100 flex justify-between items-center text-[10px]">
                <div class="flex items-center space-x-1.5 text-slate-500">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Membutuhkan bukti potong resmi form 1721-A1?</span>
                </div>
                <button class="font-bold text-emerald-600 hover:text-emerald-700 flex items-center space-x-1 group">
                    <span>Unduh Formulir 1721-A1 (Tahun 2024)</span>
                    <svg class="w-3 h-3 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </div>
        </div>

        <!-- Tanya Jawab -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col">
            <div class="flex items-start space-x-3 mb-6">
                <div class="p-2 bg-emerald-50 text-emerald-600 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-[15px] font-bold text-slate-800">Pusat Tanya Jawab Payroll</h3>
                    <p class="text-[11px] text-slate-500">Bantuan regulasi dan klaim kompensasi</p>
                </div>
            </div>

            <div class="space-y-3 mb-6 flex-1">
                <!-- Accordion 1 (Open) -->
                <div class="border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                    <button class="w-full px-4 py-3 bg-slate-50 flex justify-between items-center text-left">
                        <span class="text-[11px] font-bold text-slate-800">Kapan siklus cut-off tanggal gaji?</span>
                        <svg class="w-4 h-4 text-slate-400 transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div class="px-4 pb-3 bg-slate-50 text-[11px] text-slate-500 leading-relaxed border-t border-slate-100/50 pt-2">
                        Siklus cut-off Akses Digital berlangsung dari tanggal 26 bulan sebelumnya hingga tanggal 25 bulan berjalan. Seluruh data presensi dan nilai cuti diproses final pada tanggal 25 malam.
                    </div>
                </div>
                <!-- Accordion 2 -->
                <div class="border border-slate-100 rounded-xl overflow-hidden">
                    <button class="w-full px-4 py-3 hover:bg-slate-50 flex justify-between items-center text-left transition-colors">
                        <span class="text-[11px] font-semibold text-slate-700">Bagaimana mekanisme tarif PPh 21 TER?</span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                </div>
                <!-- Accordion 3 -->
                <div class="border border-slate-100 rounded-xl overflow-hidden">
                    <button class="w-full px-4 py-3 hover:bg-slate-50 flex justify-between items-center text-left transition-colors">
                        <span class="text-[11px] font-semibold text-slate-700">Terdapat selisih nominal tunjangan/lembur?</span>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Hotline Card -->
            <div class="bg-emerald-50 rounded-xl p-4 flex items-center justify-between border border-emerald-100">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-emerald-500 text-white rounded-lg shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold text-emerald-900 mb-0.5">Hotline Keuangan & HR Ops</div>
                        <div class="text-[10px] text-emerald-700 font-mono">payroll-ops@aksesdigital.co.id</div>
                    </div>
                </div>
                <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-[10px] font-bold transition-colors shadow-sm shadow-emerald-500/20">
                    Hubungi
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
