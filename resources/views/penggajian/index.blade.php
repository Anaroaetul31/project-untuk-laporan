@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-12 overflow-x-hidden">



    <!-- Main Green Banner (Take Home Pay) -->
    <div class="relative bg-[#11763e] rounded-2xl p-5 sm:p-8 overflow-hidden shadow-lg mb-6">
        <!-- Animated Decorative Squares -->
        <div class="banner-sq-1 absolute top-6 right-[340px] w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-2 absolute top-14 right-[240px] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-3 absolute bottom-6 right-[420px] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-4 absolute bottom-10 right-[180px] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none hidden sm:block"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <!-- Top Badge -->
        <div class="relative z-10 mb-4 sm:mb-5">
            <span class="bg-black/25 text-emerald-50 px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide inline-flex items-center whitespace-nowrap">
                @if($currentPayroll)
                    Siklus {{ \Carbon\Carbon::parse($currentPayroll->period_start)->format('d M') }} - {{ \Carbon\Carbon::parse($currentPayroll->period_end)->format('d M Y') }}
                @else
                    Siklus {{ $selectedDate->copy()->startOfMonth()->format('d M') }} - {{ $selectedDate->copy()->endOfMonth()->format('d M Y') }}
                @endif
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 lg:gap-8 w-full">
            <!-- Left Side -->
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white mb-1.5 tracking-tight leading-tight">Gaji Bersih Diterima</h1>
                <div class="text-emerald-50/70 text-xs sm:text-[13px] font-normal mb-4">
                    Rincian penerimaan gaji Anda secara transparan &bull; {{ $setting->nama_kantor ?? 'CV Akses Digital' }}
                </div>
                
                <div class="flex items-end text-white space-x-1.5 mb-4">
                    <span class="text-xl sm:text-2xl font-bold mb-1">Rp</span>
                    <span class="text-3xl sm:text-5xl font-black tracking-tight leading-none">
                        {{ $currentPayroll ? number_format($currentPayroll->net_salary, 0, ',', '.') : '0' }}
                    </span>
                    <span class="text-lg sm:text-xl font-bold mb-0.5 text-emerald-400">,00</span>
                </div>
                
                <div class="flex flex-wrap items-center gap-4 text-[12px] text-emerald-100 font-medium">
                    <div class="flex items-center space-x-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>
                            @if($currentPayroll)
                                Periode: {{ \Carbon\Carbon::parse($currentPayroll->period_start)->format('d M') }} - {{ \Carbon\Carbon::parse($currentPayroll->period_end)->format('d M Y') }} &bull; Status: {{ ucfirst($currentPayroll->status) }}
                            @else
                                Belum Ada Data Penggajian Bulan Ini ({{ $selectedDate->translatedFormat('F Y') }})
                            @endif
                        </span>
                    </div>
                </div>
            </div>


        </div>
    </div>



    <!-- Control Bar -->
    <div class="bg-white border border-slate-200 rounded-2xl p-2 flex flex-col md:flex-row justify-between items-center shadow-sm gap-4 mt-6 print:hidden">
        <div class="flex items-center bg-slate-50 rounded-xl p-1 w-full md:w-auto justify-between md:justify-start">
            <a href="{{ route('penggajian.index', ['month' => $prevMonth]) }}" title="Bulan Sebelumnya" class="p-2 text-slate-400 hover:text-slate-700 hover:bg-white rounded-lg transition-colors cursor-pointer flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div class="px-6 text-center">
                <div class="text-[13px] font-extrabold text-slate-800 leading-tight">{{ $selectedDate->translatedFormat('F Y') }}</div>
                <div class="text-[9px] font-medium text-slate-500">Siklus: {{ $selectedDate->copy()->startOfMonth()->format('d M') }} - {{ $selectedDate->copy()->endOfMonth()->format('d M Y') }}</div>
            </div>
            <a href="{{ route('penggajian.index', ['month' => $nextMonth]) }}" title="Bulan Berikutnya" class="p-2 text-slate-400 hover:text-slate-700 hover:bg-white rounded-lg transition-colors cursor-pointer flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0 w-full md:w-auto justify-end">
            @if($currentPayroll)
                <button type="button" onclick="showReceiptModal()" class="flex items-center justify-center space-x-2 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-slate-800 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-colors shadow-sm cursor-pointer">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    <span>Pratinjau</span>
                </button>
                <a href="{{ route('penggajian.cetak', ['id' => $currentPayroll->id, 'month' => $selectedDate->format('Y-m'), 'action' => 'print']) }}" target="_blank" class="flex items-center justify-center space-x-2 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-slate-800 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-colors shadow-sm cursor-pointer">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    <span>Cetak Dokumen</span>
                </a>
                <a href="{{ route('penggajian.cetak', ['id' => $currentPayroll->id, 'month' => $selectedDate->format('Y-m'), 'action' => 'download']) }}" target="_blank" class="flex items-center justify-center space-x-2 bg-[#11763e] hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition-colors shadow-md shadow-emerald-900/20 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>Unduh Slip PDF Resmi</span>
                </a>
            @else
                <button type="button" onclick="notifyNoPayroll()" class="flex items-center justify-center space-x-2 bg-slate-50 border border-slate-200 text-slate-400 hover:bg-slate-100 hover:text-slate-600 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    <span>Pratinjau</span>
                </button>
                <button type="button" onclick="notifyNoPayroll()" class="flex items-center justify-center space-x-2 bg-slate-50 border border-slate-200 text-slate-400 hover:bg-slate-100 hover:text-slate-600 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    <span>Cetak Dokumen</span>
                </button>
                <button type="button" onclick="notifyNoPayroll()" class="flex items-center justify-center space-x-2 bg-slate-100 border border-slate-200 text-slate-400 hover:bg-slate-200 hover:text-slate-600 px-4 py-2.5 rounded-xl text-xs font-bold transition-colors shadow-xs cursor-pointer">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>Unduh Slip PDF Resmi</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Ringkasan Presensi -->
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm mt-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pb-5 border-b border-slate-100 mb-6">
            <div class="flex items-start md:items-center gap-3 min-w-0">
                <div class="w-9 h-9 sm:w-8 sm:h-8 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/60 flex items-center justify-center shrink-0 shadow-2xs mt-0.5 md:mt-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm sm:text-[15px] font-bold text-slate-800 leading-snug">Ringkasan Presensi &amp; Rekapitulasi Kerja Karyawan</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Data kehadiran tervalidasi &bull; Periode {{ $selectedDate->copy()->startOfMonth()->format('d M') }} &ndash; {{ $selectedDate->copy()->endOfMonth()->format('d M Y') }}</p>
                </div>
            </div>
            <div class="shrink-0 self-start md:self-auto pt-1 md:pt-0">
                <div class="inline-flex items-center gap-1.5 {{ $currentPayroll ? 'bg-emerald-50 text-emerald-800 border-emerald-200/80' : 'bg-slate-50 text-slate-600 border-slate-200/90' }} px-3 py-1.5 rounded-xl text-[10px] font-bold border shadow-2xs whitespace-nowrap">
                    <span class="w-1.5 h-1.5 rounded-full {{ $currentPayroll ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>
                    <span>{{ $currentPayroll ? 'Gaji Selesai Dihitung' : 'Menunggu Proses Penggajian' }}</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-5 gap-2.5 sm:gap-4 lg:gap-5">
            <!-- Skor Kehadiran -->
            <div class="metric-card col-span-2 lg:col-span-1 p-3.5 sm:p-4 bg-white border border-slate-100 rounded-xl shadow-sm flex flex-row items-center gap-3 hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-1 hover:border-emerald-200 transition-all duration-200 cursor-pointer group overflow-hidden">
                <div class="relative w-16 h-16 shrink-0 flex items-center justify-center">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                        <path class="text-slate-100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="4"/>
                        <path class="text-emerald-500" stroke-dasharray="{{ $attendanceScore ?? 0 }}, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pt-0.5">
                        <span class="text-base font-black leading-none text-slate-800 group-active:text-white transition-colors">{{ $attendanceScore ?? 0 }}%</span>
                    </div>
                </div>
                <div class="text-left flex-1 min-w-0">
                    <div class="text-[8px] font-bold text-slate-400 group-active:text-emerald-100 uppercase tracking-widest mb-0.5 truncate transition-colors">Skor Kehadiran</div>
                    <div class="text-[11px] font-bold text-slate-800 group-active:text-white leading-tight mb-1 truncate transition-colors">{{ $daysPresent ?? 0 }} Hari Masuk</div>
                    <p class="text-[9px] text-slate-500 group-active:text-emerald-50 leading-snug mb-1.5 truncate transition-colors">{{ ($daysPresent ?? 0) > 0 ? 'Tercatat ' . $daysPresent . ' hari hadir' : 'Belum ada data kehadiran.' }}</p>
                    <div class="inline-flex items-center space-x-1 bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded text-[8px] font-bold border border-emerald-100/50 whitespace-nowrap">
                        <svg class="w-2 h-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ ($daysPresent ?? 0) > 0 ? 'Aktif Bekerja' : 'Belum ada presensi' }}</span>
                    </div>
                </div>
            </div>

            <!-- Hari Kerja -->
            <div class="metric-card p-5 bg-white border border-slate-100 rounded-xl shadow-sm flex flex-col justify-between hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-1 hover:border-emerald-200 transition-all duration-200 cursor-pointer group">
                <div class="flex justify-between items-start mb-2">
                    <span class="text-[10px] font-bold text-slate-400 group-active:text-emerald-100 uppercase tracking-wider transition-colors">Hari Kerja</span>
                    <svg class="w-4 h-4 text-slate-400 group-active:text-emerald-200 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="flex items-baseline space-x-1.5 mb-2 mt-auto">
                    <span class="text-3xl font-black text-slate-800 group-active:text-white leading-none transition-colors">{{ $totalWorkDays ?? 22 }}</span>
                    <span class="text-[11px] font-bold text-slate-400 group-active:text-emerald-100 transition-colors">Hari</span>
                </div>
                <div class="text-[10px] font-medium text-slate-400 group-active:text-emerald-50 transition-colors">Bulan {{ now()->translatedFormat('F Y') }}</div>
            </div>

            <!-- Tepat Waktu -->
            <div class="metric-card p-5 bg-emerald-50/70 border border-emerald-100/60 rounded-xl shadow-sm flex flex-col justify-between hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-1 hover:border-emerald-300 transition-all duration-200 cursor-pointer group">
                <div class="flex justify-between items-start mb-2">
                    <span class="text-[10px] font-bold text-emerald-700 group-active:text-white uppercase tracking-wider transition-colors">Tepat Waktu</span>
                    <svg class="w-4 h-4 text-emerald-600 group-active:text-emerald-200 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="flex items-baseline space-x-1.5 mb-2 mt-auto">
                    <span class="text-3xl font-black text-emerald-700 group-active:text-white leading-none transition-colors">{{ max(0, ($daysPresent ?? 0) - ($lateCount ?? 0)) }}</span>
                    <span class="text-[11px] font-bold text-emerald-600/70 group-active:text-emerald-100 transition-colors">/ {{ $daysPresent ?? 0 }} Hari</span>
                </div>
                <div class="text-[10px] font-bold text-emerald-700 group-active:text-emerald-50 transition-colors">{{ ($lateCount ?? 0) > 0 ? $lateCount . ' hari terlambat' : 'Tidak ada keterlambatan' }}</div>
            </div>

            <!-- Izin & Cuti -->
            <div class="metric-card p-5 bg-white border border-slate-100 rounded-xl shadow-sm flex flex-col justify-between hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-1 hover:border-emerald-200 transition-all duration-200 cursor-pointer group">
                <div class="flex justify-between items-start mb-2">
                    <span class="text-[10px] font-bold text-slate-400 group-active:text-emerald-100 uppercase tracking-wider transition-colors">Cuti Terpakai</span>
                    <svg class="w-4 h-4 text-slate-400 group-active:text-emerald-200 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="flex items-baseline space-x-1.5 mb-2 mt-auto">
                    <span class="text-3xl font-black text-slate-800 group-active:text-white leading-none transition-colors">{{ $usedLeave ?? 0 }}</span>
                    <span class="text-[11px] font-bold text-slate-400 group-active:text-emerald-100 transition-colors">Hari</span>
                </div>
                <div class="text-[10px] font-medium text-emerald-600 group-active:text-emerald-50 transition-colors">Sisa Kuota: {{ $remainingLeave ?? 12 }} Hari</div>
            </div>

            <!-- Potongan Denda -->
            <div class="metric-card p-5 bg-emerald-50/70 border border-emerald-100/60 rounded-xl shadow-sm flex flex-col justify-between hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-1 hover:border-emerald-300 transition-all duration-200 cursor-pointer group">
                <div class="flex justify-between items-start mb-2">
                    <span class="text-[10px] font-bold text-emerald-700 group-active:text-white uppercase tracking-wider transition-colors">Potongan Denda</span>
                    <svg class="w-4 h-4 text-emerald-600 group-active:text-emerald-200 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="flex items-baseline space-x-1 mb-2 mt-auto text-emerald-700 group-active:text-white transition-colors">
                    <span class="text-[13px] font-bold">Rp</span>
                    <span class="text-3xl font-black leading-none">{{ $currentPayroll ? number_format($currentPayroll->deductions, 0, ',', '.') : '0' }}</span>
                </div>
                <div class="text-[10px] font-bold text-emerald-700 group-active:text-emerald-50 transition-colors">{{ $currentPayroll && $currentPayroll->deductions > 0 ? 'Potongan resmi BPJS/PPh' : 'Tidak ada denda bulan ini' }}</div>
            </div>
        </div>
    </div>

    <!-- Proporsi Finansial & Rincian -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm mt-6">
        <div class="mb-6 text-center md:text-left">
            <h3 class="text-[15px] font-bold text-slate-800">Rincian Gaji</h3>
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
                            <h4 class="text-sm font-bold text-slate-800">Pemasukan</h4>
                        </div>
                    </div>
                    <div class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded text-[9px] font-bold uppercase tracking-wider">
                        Masuk
                    </div>
                </div>

                <div class="space-y-3 flex-1">
                    <!-- Item -->
                    <div class="flex justify-between items-center py-2.5 border-b border-emerald-100/50 border-dashed">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-slate-800">Gaji Pokok</span>
                                @if($currentPayroll && ($currentPayroll->salary_type ?? 'harian') === 'harian' && ($currentPayroll->daily_rate ?? 0) > 0)
                                    <span class="text-[10px] text-slate-500 font-mono">({{ $currentPayroll->total_days_worked ?? 0 }} hari &times; Rp {{ number_format($currentPayroll->daily_rate, 0, ',', '.') }})</span>
                                @endif
                            </div>
                        </div>
                        <div class="text-[13px] font-bold text-slate-800 font-mono">Rp {{ $currentPayroll ? number_format($currentPayroll->basic_salary, 0, ',', '.') : '0' }}</div>
                    </div>
                    <!-- Item: Bonus Kehadiran -->
                    @if($currentPayroll && ($currentPayroll->bonus ?? 0) > 0)
                    <div class="flex justify-between items-center py-2.5 border-b border-emerald-100/50 border-dashed bg-emerald-50/70 -mx-1.5 px-2 rounded-lg">
                        <div>
                            <div class="flex items-center space-x-1.5">
                                <span class="text-xs font-bold text-emerald-800">Bonus Kehadiran Penuh</span>
                                <span class="text-[9px] bg-emerald-200 text-emerald-900 font-extrabold px-1.5 py-0.2 rounded-full">Otomatis</span>
                            </div>
                            <div class="text-[10px] text-emerald-700/80">{{ $currentPayroll->bonus_notes ?: '100% Kehadiran & Disiplin' }}</div>
                        </div>
                        <div class="text-[13px] font-bold text-emerald-700 font-mono">+Rp {{ number_format($currentPayroll->bonus, 0, ',', '.') }}</div>
                    </div>
                    @endif
                    @if($currentPayroll && ($currentPayroll->overtime_pay ?? 0) > 0)
                    <div class="py-2.5 border-b border-blue-100/50 border-dashed bg-blue-50/70 -mx-1.5 px-2.5 rounded-lg">
                        <div class="flex justify-between items-center cursor-pointer select-none" onclick="document.getElementById('overtime-detail-list')?.classList.toggle('hidden'); document.getElementById('overtime-toggle-icon')?.classList.toggle('rotate-180');">
                            <div>
                                <div class="flex items-center space-x-1.5">
                                    <span class="text-xs font-bold text-blue-900">Upah Lembur</span>
                                    <span class="text-[9px] bg-blue-200 text-blue-900 font-extrabold px-1.5 py-0.2 rounded-full">{{ (int)($currentPayroll->overtime_hours ?? 0) }} Jam Total</span>
                                    @if(isset($overtimeBreakdown) && $overtimeBreakdown->count() > 0)
                                    <span class="text-[9px] text-blue-600 underline font-medium flex items-center">
                                        Rincian Tanggal
                                        <svg id="overtime-toggle-icon" class="w-2.5 h-2.5 ml-0.5 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </span>
                                    @endif
                                </div>
                                <div class="text-[10px] text-blue-700/80">
                                    {{ (int)($currentPayroll->overtime_hours ?? 0) }} Jam &times; Rp {{ number_format($overtimeRatePerHour ?? ($setting->upah_lembur_per_jam ?? 20000), 0, ',', '.') }}/jam
                                </div>
                            </div>
                            <div class="text-[13px] font-bold text-blue-700 font-mono">+Rp {{ number_format($currentPayroll->overtime_pay, 0, ',', '.') }}</div>
                        </div>

                        @if(isset($overtimeBreakdown) && $overtimeBreakdown->count() > 0)
                        <div id="overtime-detail-list" class="mt-2 pt-2 border-t border-blue-200/60 space-y-1.5">
                            <div class="text-[9px] font-bold uppercase tracking-wider text-blue-800">Daftar Tanggal Lembur:</div>
                            <div class="grid grid-cols-1 gap-1 max-h-36 overflow-y-auto pr-1">
                                @foreach($overtimeBreakdown as $ot)
                                <div class="flex items-center justify-between text-[11px] bg-white/80 px-2.5 py-1.5 rounded-lg border border-blue-100">
                                    <div class="flex items-center space-x-1.5">
                                        <span class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($ot->date)->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
                                        <span class="text-[10px] text-slate-500 font-mono">({{ $ot->clock_in_time ? substr($ot->clock_in_time, 0, 5) : '-' }} - {{ $ot->clock_out_time ? substr($ot->clock_out_time, 0, 5) : '-' }} WIB)</span>
                                    </div>
                                    <div class="font-bold text-blue-700 font-mono text-[11px]">
                                        +{{ (float)$ot->overtime_hours }} Jam &bull; Rp {{ number_format(((float)$ot->overtime_hours) * ($overtimeRatePerHour ?? ($setting->upah_lembur_per_jam ?? 20000)), 0, ',', '.') }}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif
                    <!-- Item -->
                    <div class="flex justify-between items-center py-2.5 border-b border-emerald-100/50 border-dashed">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-slate-800">Tunjangan & Operasional</span>
                            </div>
                            @if($currentPayroll && $currentPayroll->allowance_notes)
                                <div class="text-[10px] text-slate-500 mt-0.5">{{ $currentPayroll->allowance_notes }}</div>
                            @endif
                        </div>
                        <div class="text-[13px] font-bold text-slate-800 font-mono">Rp {{ $currentPayroll ? number_format($currentPayroll->allowances, 0, ',', '.') : '0' }}</div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-emerald-200 flex justify-between items-center">
                    <div>
                        <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">TOTAL PEMASUKAN</div>
                        <div class="text-lg font-black text-slate-800 font-mono">Rp {{ $currentPayroll ? number_format($currentPayroll->basic_salary + $currentPayroll->allowances + ($currentPayroll->bonus ?? 0) + ($currentPayroll->overtime_pay ?? 0), 0, ',', '.') : '0' }}</div>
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
                            <h4 class="text-sm font-bold text-slate-800">Potongan</h4>
                        </div>
                    </div>
                    <div class="bg-rose-100 text-rose-700 px-2.5 py-1 rounded text-[9px] font-bold uppercase tracking-wider">
                        Potongan
                    </div>
                </div>

                <div class="space-y-3 flex-1">
                    <!-- Item -->
                    <div class="flex justify-between items-center py-2.5 border-b border-rose-100/50 border-dashed">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-slate-800">Potongan Wajib & Denda</span>
                            </div>
                        </div>
                        <div class="text-[13px] font-bold text-rose-600 font-mono">Rp {{ $currentPayroll ? number_format($currentPayroll->deductions, 0, ',', '.') : '0' }}</div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-rose-200 flex justify-between items-center">
                    <div>
                        <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">TOTAL POTONGAN</div>
                        <div class="text-lg font-black text-rose-600 font-mono">Rp {{ $currentPayroll ? number_format($currentPayroll->deductions, 0, ',', '.') : '0' }}</div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <!-- Formula Transparansi -->
    <div class="bg-[#0f172a] rounded-2xl p-5 md:p-6 text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row justify-between items-center gap-6 mt-6">
        <!-- Abstract shape -->
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="w-full md:w-auto relative z-10">
            <div class="flex items-center space-x-2 mb-4">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                <h4 class="text-[11px] font-bold text-emerald-400 uppercase tracking-wider">HITUNGAN GAJI BERSIH</h4>
            </div>
            
            <!-- Mobile: Stack rapi vertikal / Desktop (md ke atas): Persis seperti semula -->
            <div class="flex flex-col md:flex-row md:flex-wrap md:items-center gap-3 md:gap-4 text-sm font-mono mb-4">
                <!-- Total Pemasukan -->
                <div class="flex flex-col bg-white/[0.04] md:bg-transparent border border-white/10 md:border-0 rounded-xl p-3 md:p-0">
                    <span class="text-[10px] font-sans text-slate-400 mb-0.5">Total Pemasukan</span>
                    <span class="text-base md:text-lg font-bold">Rp {{ $currentPayroll ? number_format($currentPayroll->basic_salary + $currentPayroll->allowances + ($currentPayroll->bonus ?? 0) + ($currentPayroll->overtime_pay ?? 0), 0, ',', '.') : '0' }}</span>
                </div>

                <!-- Minus Operator -->
                <div class="text-rose-400 text-xl font-bold self-center md:self-auto md:mt-3">-</div>

                <!-- Total Potongan -->
                <div class="flex flex-col bg-white/[0.04] md:bg-transparent border border-white/10 md:border-0 rounded-xl p-3 md:p-0">
                    <span class="text-[10px] font-sans text-rose-400/80 mb-0.5">Total Potongan</span>
                    <span class="text-base md:text-lg font-bold text-rose-400">Rp {{ $currentPayroll ? number_format($currentPayroll->deductions, 0, ',', '.') : '0' }}</span>
                </div>

                <!-- Equals Operator -->
                <div class="text-emerald-400 text-xl font-bold self-center md:self-auto md:mt-3">=</div>

                <!-- Gaji Bersih -->
                <div class="flex flex-col bg-emerald-900/40 border border-emerald-500/30 px-4 py-2.5 md:py-2 rounded-xl">
                    <span class="text-[10px] font-sans text-emerald-300 mb-0.5">GAJI BERSIH</span>
                    <span class="text-xl font-black text-emerald-400">Rp {{ $currentPayroll ? number_format($currentPayroll->net_salary, 0, ',', '.') : '0' }}</span>
                </div>
            </div>
            
            <p class="text-[11px] text-slate-400 font-medium">
                Gaji Anda akan langsung ditransfer ke rekening BCA setiap bulannya.
            </p>
        </div>
    </div>

    <!-- Bottom Grids -->
    <div class="grid grid-cols-1 gap-6 mt-6">
        <!-- Arsip & Tren -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="flex justify-between items-start mb-6">
                <div class="flex items-start space-x-3">
                    <div class="p-2 bg-emerald-50 text-emerald-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-[15px] font-bold text-slate-800">Riwayat Slip Gaji</h3>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                @forelse($payrollHistory as $hist)
                    <div class="border border-slate-100 rounded-xl p-3 flex justify-between items-center hover:bg-slate-50 transition-colors cursor-pointer group">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-slate-800">{{ \Carbon\Carbon::parse($hist->period_end)->locale('id')->translatedFormat('F Y') }}</div>
                                <div class="text-[10px] text-slate-500">Periode: {{ \Carbon\Carbon::parse($hist->period_start)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($hist->period_end)->format('d/m/Y') }}</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="text-right">
                                <div class="text-sm font-bold text-slate-800 font-mono">Rp {{ number_format($hist->net_salary, 0, ',', '.') }}</div>
                                <div class="flex items-center justify-end space-x-1 mt-0.5 text-emerald-600">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                    <span class="text-[9px] font-bold uppercase">{{ $hist->status }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-xs">
                        Belum ada riwayat slip gaji untuk akun Anda.
                    </div>
                @endforelse
            </div>


        </div>


    </div>
</div>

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
    .metric-card.active .text-slate-800,
    .metric-card.active .text-slate-600,
    .metric-card.active .text-emerald-700 {
        color: white !important;
    }
    .metric-card.active .text-slate-400,
    .metric-card.active .text-emerald-600 {
        color: #a7f3d0 !important;
    }
    .metric-card.active .bg-emerald-50,
    .metric-card.active .bg-slate-100 {
        background-color: rgba(255, 255, 255, 0.15) !important;
        color: white !important;
    }
    .metric-card.active .bg-emerald-500 {
        background-color: white !important;
    }
    .metric-card.active p.text-slate-500 {
        color: #a7f3d0 !important;
    }
    .metric-card.active .text-emerald-600\/70 {
        color: #a7f3d0 !important;
    }
</style>

<script>
    // Bersihkan query string ?month=... dari URL browser tanpa reload
    // Sehingga jika pengguna menekan Refresh (F5), halaman langsung kembali ke bulan saat ini (default)
    if (window.location.search.includes('month=')) {
        const cleanUrl = window.location.pathname;
        window.history.replaceState({}, document.title, cleanUrl);
    }

    // Active state for metric cards
    document.querySelectorAll('.metric-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.metric-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
        });
    });

    const payrollData = {
        employeeName: "{{ $employee->full_name ?? 'Karyawan' }}",
        employeeCode: "{{ $employee->employee_code ?? '-' }}",
        position: "{{ $employee->position ?? '-' }}",
        department: "{{ $employee->department ?? '-' }}",
        company: "{{ $setting->nama_kantor ?? 'CV Akses Digital' }}",
        period: "{{ $currentPayroll ? \Carbon\Carbon::parse($currentPayroll->period_start)->format('d M') . ' - ' . \Carbon\Carbon::parse($currentPayroll->period_end)->format('d M Y') : $selectedDate->copy()->startOfMonth()->format('d M') . ' - ' . $selectedDate->copy()->endOfMonth()->format('d M Y') }}",
        basicSalary: "{{ $currentPayroll ? number_format($currentPayroll->basic_salary, 0, ',', '.') : '0' }}",
        allowances: "{{ $currentPayroll ? number_format($currentPayroll->allowances, 0, ',', '.') : '0' }}",
        bonus: "{{ $currentPayroll ? number_format($currentPayroll->bonus ?? 0, 0, ',', '.') : '0' }}",
        hasBonus: {{ ($currentPayroll && ($currentPayroll->bonus ?? 0) > 0) ? 'true' : 'false' }},
        deductions: "{{ $currentPayroll ? number_format($currentPayroll->deductions, 0, ',', '.') : '0' }}",
        netSalary: "{{ $currentPayroll ? number_format($currentPayroll->net_salary, 0, ',', '.') : '0' }}",
        status: "{{ $currentPayroll ? ucfirst($currentPayroll->status) : 'Menunggu Proses' }}",
        hasData: {{ $currentPayroll ? 'true' : 'false' }}
    };

    function showReceiptModal() {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Pratinjau Resi Slip Gaji',
                html: `
                    <div class="text-left p-2 space-y-3 font-sans text-xs text-slate-700">
                        <div class="border-b border-slate-200 pb-3 text-center">
                            <h4 class="font-bold text-sm text-slate-800">${payrollData.company}</h4>
                            <p class="text-[10px] text-slate-500">Bukti Penerimaan Gaji Karyawan</p>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-[11px] bg-slate-50 p-3 rounded-xl border border-slate-200/60">
                            <div><span class="text-slate-400">Nama:</span> <strong class="text-slate-800">${payrollData.employeeName}</strong></div>
                            <div><span class="text-slate-400">NIP/ID:</span> <strong class="text-slate-800">${payrollData.employeeCode}</strong></div>
                            <div><span class="text-slate-400">Jabatan:</span> <strong class="text-slate-800">${payrollData.position}</strong></div>
                            <div><span class="text-slate-400">Periode:</span> <strong class="text-slate-800">${payrollData.period}</strong></div>
                        </div>
                        <div class="space-y-1.5 border-t border-b border-slate-100 py-3">
                            <div class="flex justify-between"><span>Gaji Pokok:</span> <strong class="font-mono">Rp ${payrollData.basicSalary}</strong></div>
                            ${payrollData.hasBonus ? `<div class="flex justify-between text-emerald-700 bg-emerald-50 px-2 py-1 rounded"><span>Bonus Kehadiran:</span> <strong class="font-mono">+Rp ${payrollData.bonus}</strong></div>` : ''}
                            <div class="flex justify-between text-emerald-600"><span>Tunjangan:</span> <strong class="font-mono">+Rp ${payrollData.allowances}</strong></div>
                            <div class="flex justify-between text-rose-500"><span>Potongan:</span> <strong class="font-mono">-Rp ${payrollData.deductions}</strong></div>
                        </div>
                        <div class="flex justify-between items-center bg-emerald-50 text-emerald-900 p-3 rounded-xl border border-emerald-200 font-bold">
                            <span class="text-xs">TOTAL GAJI BERSIH:</span>
                            <span class="text-base font-mono font-black text-emerald-700">Rp ${payrollData.netSalary}</span>
                        </div>
                        <div class="text-center text-[10px] text-slate-400 pt-1">
                            Status Penggajian: <span class="font-bold uppercase text-emerald-600">${payrollData.status}</span>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#11763e',
                confirmButtonText: 'Cetak Sekarang',
                cancelButtonText: 'Tutup',
                cancelButtonColor: '#94a3b8',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-100 max-w-md'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open("{{ route('penggajian.cetak', ['id' => $currentPayroll?->id, 'month' => $selectedDate->format('Y-m')]) }}", '_blank');
                }
            });
        } else {
            alert(`Resi Gaji:\nNama: ${payrollData.employeeName}\nPeriode: ${payrollData.period}\nTotal Bersih: Rp ${payrollData.netSalary}`);
        }
    }

    function printSlipGaji() {
        if (!payrollData.hasData) {
            notifyNoPayroll();
            return;
        }

        window.open("{{ route('penggajian.cetak', ['id' => $currentPayroll?->id, 'month' => $selectedDate->format('Y-m'), 'action' => 'print']) }}", '_blank');
    }

    function downloadPdfOfficial() {
        if (!payrollData.hasData) {
            notifyNoPayroll();
            return;
        }

        window.open("{{ route('penggajian.cetak', ['id' => $currentPayroll?->id, 'month' => $selectedDate->format('Y-m'), 'action' => 'download']) }}", '_blank');
    }

    function notifyNoPayroll() {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'info',
                title: 'Slip Gaji Belum Tersedia',
                text: 'Data gaji periode ini belum diproses oleh HRD.',
                confirmButtonColor: '#11763e',
                confirmButtonText: 'Oke',
                customClass: {
                    popup: 'rounded-2xl shadow-xl'
                }
            });
        } else {
            alert('Data slip gaji periode ini belum diproses oleh HRD.');
        }
    }
</script>
@endsection
