@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-10">
    
    <!-- Welcome Banner / Dashboard Header -->
    <div class="relative bg-[#11763e] rounded-2xl p-5 sm:p-8 overflow-hidden shadow-lg mb-6">
        <!-- Animated Decorative Squares -->
        <div class="banner-sq-1 absolute top-6 right-[340px] w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-2 absolute top-14 right-[240px] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-3 absolute bottom-6 right-[420px] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-4 absolute bottom-10 right-[180px] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-40 -right-24 w-[600px] h-[600px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none hidden sm:block"></div>
        <div class="banner-circle-pulse absolute -bottom-56 left-1/4 w-[560px] h-[560px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <!-- Top Badge -->
        <div class="relative z-10 mb-4 sm:mb-5">
            <span class="bg-black/25 text-emerald-50 px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide inline-flex items-center whitespace-nowrap">
                <span class="sm:hidden">Semester {{ now()->month <= 6 ? 1 : 2 }} &bull; Th {{ now()->year }}</span>
                <span class="hidden sm:inline">Tahun Operasional {{ now()->year }} &bull; Periode Semester {{ now()->month <= 6 ? 1 : 2 }}</span>
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-5 lg:gap-8 w-full">
            <!-- Left Side -->
            @php
                $user = Auth::user();
                $employee = \App\Models\Employee::where('email', $user->email)->first();
                $name = $employee ? $employee->full_name : ($user->nama ?? 'User');
                $position = $employee ? $employee->position : 'Admin';
                $department = $employee ? $employee->department : '-';
                
                // Cuti Logic
                $quota = $employee ? (int) $employee->annual_leave_quota : 12;
                $usedLeave = $employee ? $employee->leaveRequests()->where('jenis_cuti', 'tahunan')->whereIn('status', ['menunggu', 'disetujui'])->whereYear('tanggal_mulai', now()->year)->sum('jumlah_hari') : 0;
                $remainingLeave = max(0, $quota - $usedLeave);
                $remainingLeavePercentage = $quota > 0 ? round(($remainingLeave / $quota) * 100) : 0;

                // Pengaturan Jadwal Shift & Clock-out Rules (Sesuai Manajemen Shift Terpasang)
                $isHoliday = $isHoliday ?? ($scheduleToday && $scheduleToday->is_holiday);
                $holidayName = $holidayName ?? ($scheduleToday ? $scheduleToday->holiday_name : 'Libur');
                $activeShiftName = $isHoliday ? ('Libur (' . ($holidayName ?: 'Off') . ')') : ($activeShift ? $activeShift->nama_shift : 'Shift Reguler Pagi');
                $jamMasukSetting = $activeShift ? $activeShift->jam_masuk : ($setting && $setting->jam_masuk ? $setting->jam_masuk : '08:00:00');
                $jamPulangSetting = $activeShift ? $activeShift->jam_pulang : ($setting && $setting->jam_pulang ? $setting->jam_pulang : '16:00:00');
                $isLintasHari = $activeShift ? (bool) $activeShift->lintas_hari : false;
                $jamMasukFmt = date('H:i', strtotime($jamMasukSetting));
                $jamPulangFmt = date('H:i', strtotime($jamPulangSetting));
                
                // Toleransi keterlambatan sesuai manajemen shift (default 15 menit)
                $toleransiMenit = ($scheduleToday && $scheduleToday->toleransi_menit !== null) 
                    ? (int) $scheduleToday->toleransi_menit 
                    : ($activeShift ? (int) $activeShift->toleransi_menit : 15);
                $batasToleransiTimestamp = strtotime($jamMasukSetting) + ($toleransiMenit * 60);
                $batasToleransiStr = date('H:i:s', $batasToleransiTimestamp);
                $batasToleransiFmt = date('H:i', $batasToleransiTimestamp);

                // Window jam masuk: dibuka 60 menit sebelum shift mulai
                $jamBukaMasukTimestamp = strtotime($jamMasukSetting) - (60 * 60);
                $jamBukaMasukFmt = date('H:i', $jamBukaMasukTimestamp);
                $jamBukaMasukStr = date('H:i:s', $jamBukaMasukTimestamp);
                $jamPulangClean = date('H:i:s', strtotime($jamPulangSetting));

                $currentTime = date('H:i:s');
                $isAlreadyClockedIn = !empty($todayAttendance && $todayAttendance->clock_in_time);
                $isAlreadyClockedOut = !empty($todayAttendance && $todayAttendance->clock_out_time);

                $isTooEarlyToClockIn = false;
                $isShiftEnded = false;
                if ($isHoliday) {
                    $isTooEarlyToClockIn = false;
                } elseif ($isLintasHari) {
                    if ($currentTime >= $jamPulangClean && $currentTime < $jamBukaMasukStr) {
                        $isTooEarlyToClockIn = true;
                    }
                } else {
                    if ($currentTime < $jamBukaMasukStr) {
                        $isTooEarlyToClockIn = true;
                    } elseif ($currentTime > $jamPulangClean) {
                        $isShiftEnded = true;
                    }
                }

                $isCanClockOut = !$isAlreadyClockedOut && ($isLintasHari ? false : ($currentTime >= $jamPulangClean));
                $isPastJamMasuk = !$isHoliday && ($currentTime >= date('H:i:s', strtotime($jamMasukSetting)));
                $isWithinTolerance = !$isHoliday && !$isAlreadyClockedIn && ($currentTime >= date('H:i:s', strtotime($jamMasukSetting)) && $currentTime <= $batasToleransiStr);
                $isLateNotice = !$isAlreadyClockedIn && !$isHoliday && ($currentTime > $batasToleransiStr) && !$isShiftEnded;
                $isClockOutNotice = $isAlreadyClockedIn && !$isAlreadyClockedOut && $isCanClockOut;
            @endphp
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-2xl sm:text-3xl lg:text-[32px] font-extrabold text-white mb-2 sm:mb-3 tracking-tight leading-tight">Selamat Pagi, {{ explode(' ', $name)[0] }}!</h1>
                <div class="text-emerald-50/90 text-xs sm:text-[14px] font-normal leading-relaxed max-w-xl mb-1">
                    {{ $position }} &bull; Divisi {{ $department }} &bull; {{ $setting->nama_kantor ?? 'CV Akses Digital' }}
                </div>
            </div>

            <!-- Right Side (Compact on Mobile, Full Card on Desktop) -->
            <!-- Mobile Compact Stat Pill (< lg) -->
            <div class="lg:hidden w-full">
                <div class="bg-black/20 backdrop-blur-md border border-white/15 rounded-xl px-3.5 py-2.5 flex items-center justify-between text-white shadow-sm">
                    <div class="flex items-center space-x-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-[11px] font-medium text-emerald-100">Presensi Bulan Ini:</span>
                    </div>
                    <div class="text-xs font-bold flex items-center space-x-1.5">
                        <span>{{ $daysPresent ?? 0 }}/{{ $totalWorkDaysInMonth ?? 22 }} Hari</span>
                        <span class="text-[10px] bg-emerald-400/30 text-white px-2 py-0.5 rounded-full border border-emerald-300/30 font-extrabold">{{ $attendanceRate ?? 0 }}%</span>
                    </div>
                </div>
            </div>

            <!-- Desktop Full Card (lg:block - exactly as originally designed for desktop) -->
            <div class="hidden lg:block shrink-0 flex flex-col space-y-4 w-[320px]">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-5 shadow-sm">
                    <div class="flex justify-between items-start mb-3 gap-2">
                        <span class="text-[10px] font-bold text-emerald-100/90 uppercase tracking-wide leading-tight mt-0.5">Tingkat Kehadiran Bulan Ini</span>
                        @if(($daysPresent ?? 0) > 0)
                            <span class="text-[10px] bg-emerald-400/30 text-white px-2.5 py-0.5 rounded-full font-bold border border-emerald-300/40 shadow-inner whitespace-nowrap">{{ $attendanceRate ?? 0 }}% Hadir</span>
                        @else
                            <span class="text-[10px] bg-emerald-500/30 text-emerald-200 px-2.5 py-0.5 rounded-full font-bold border border-emerald-500/40 shadow-inner whitespace-nowrap">Belum Ada Data</span>
                        @endif
                    </div>
                    <div class="text-[32px] font-extrabold text-white mb-1 leading-none tracking-tight">
                        {{ $daysPresent ?? 0 }} <span class="text-[16px] font-semibold text-emerald-100/60">/ {{ $totalWorkDaysInMonth ?? 22 }} Hari Masuk</span>
                    </div>
                    <div class="text-[11px] text-emerald-100/70 font-medium">
                        @if(($daysPresent ?? 0) > 0)
                            {{ $ontimeCount ?? 0 }} Tepat Waktu &bull; {{ $lateCount ?? 0 }} Terlambat Masuk
                        @else
                            Data kehadiran belum tercatat
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Key Metrics Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
        <!-- Card 1 -->
        <div class="metric-card bg-white p-3.5 sm:p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-1 hover:border-emerald-200 transition-all duration-200 group cursor-pointer relative overflow-hidden flex flex-col justify-between h-full">
            <div>
                <div class="flex items-center justify-between mb-2 sm:mb-3">
                    <h3 class="text-[11px] sm:text-xs font-bold text-slate-600 truncate group-hover:text-emerald-700 transition-colors">Kehadiran Bulan Ini</h3>
                    <span class="text-[9px] sm:text-[10px] font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200/80">{{ $attendanceRate ?? 0 }}%</span>
                </div>
                <div class="flex items-baseline mb-2 flex-wrap gap-1">
                    <span class="text-xl sm:text-3xl font-extrabold text-slate-800 leading-none group-hover:text-emerald-600 transition-colors">{{ $daysPresent ?? 0 }}</span>
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-400">/ {{ $totalWorkDaysInMonth ?? 22 }} Hari</span>
                </div>
            </div>
            <div>
                <div class="w-full bg-slate-100 rounded-full h-1 sm:h-1.5 mb-2 sm:mb-2.5 overflow-hidden">
                    <div class="bg-emerald-500 h-full rounded-full transition-all duration-500" style="width: {{ $attendanceRate ?? 0 }}%"></div>
                </div>
                <div class="flex justify-between items-center text-[9px] sm:text-[10px] font-medium text-slate-500">
                    <span class="flex items-center truncate mr-1">
                        <svg class="w-2.5 h-2.5 mr-1 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ $ontimeCount ?? 0 }} Tepat Waktu
                    </span>
                    <span class="text-emerald-600 font-bold shrink-0">{{ $daysPresent ?? 0 }} Hari Masuk</span>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="metric-card bg-white p-3.5 sm:p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-1 hover:border-emerald-200 transition-all duration-200 group cursor-pointer relative overflow-hidden flex flex-col justify-between h-full">
            <div>
                <div class="flex items-center justify-between mb-2 sm:mb-3">
                    <h3 class="text-[11px] sm:text-xs font-bold text-slate-600 truncate group-hover:text-emerald-700 transition-colors">Sisa Hak Cuti</h3>
                    <span class="text-[9px] sm:text-[10px] font-bold text-teal-700 bg-teal-50 px-1.5 py-0.5 rounded border border-teal-200/80">{{ $remainingLeavePercentage }}%</span>
                </div>
                <div class="flex items-baseline mb-2 flex-wrap gap-1">
                    <span class="text-xl sm:text-3xl font-extrabold text-slate-800 leading-none group-hover:text-emerald-600 transition-colors">{{ $remainingLeave }}</span>
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-400">/ {{ $quota }} Hari</span>
                </div>
            </div>
            <div>
                <div class="w-full bg-slate-100 rounded-full h-1 sm:h-1.5 mb-2 sm:mb-2.5 overflow-hidden">
                    <div class="bg-teal-500 h-full rounded-full transition-all duration-500" style="width: {{ $remainingLeavePercentage }}%"></div>
                </div>
                <div class="flex justify-between items-center text-[9px] sm:text-[10px] font-medium text-slate-500">
                    <span class="truncate mr-1">Terpakai: {{ $usedLeave }} Hari</span>
                    <span class="text-teal-600 font-bold shrink-0">Sisa {{ $remainingLeave }} Hari</span>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="metric-card bg-white p-3.5 sm:p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-1 hover:border-emerald-200 transition-all duration-200 group cursor-pointer relative overflow-hidden flex flex-col justify-between h-full">
            <div>
                @php
                    $targetHours = 160;
                    $hourPercentage = min(100, round((($totalHoursWorked ?? 0) / $targetHours) * 100));
                @endphp
                <div class="flex items-center justify-between mb-2 sm:mb-3">
                    <h3 class="text-[11px] sm:text-xs font-bold text-slate-600 truncate group-hover:text-emerald-700 transition-colors">Akumulasi Jam Kerja</h3>
                    <span class="text-[9px] sm:text-[10px] font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-200/80">{{ $hourPercentage }}%</span>
                </div>
                <div class="flex items-baseline mb-2 flex-wrap gap-1">
                    <span class="text-xl sm:text-3xl font-extrabold text-slate-800 leading-none group-hover:text-emerald-600 transition-colors">{{ $totalHoursWorked ?? 0 }}</span>
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-400">/ 160 Jam</span>
                </div>
            </div>
            <div>
                <div class="w-full bg-slate-100 rounded-full h-1 sm:h-1.5 mb-2 sm:mb-2.5 overflow-hidden">
                    <div class="bg-blue-500 h-full rounded-full transition-all duration-500" style="width: {{ $hourPercentage }}%"></div>
                </div>
                <div class="flex justify-between items-center text-[9px] sm:text-[10px] font-medium text-slate-500">
                    <span class="truncate mr-1">Target: 160 Jam</span>
                    <span class="text-blue-600 font-bold shrink-0">Hadir {{ $daysPresent ?? 0 }} Hari</span>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <a href="{{ route('penggajian.index') }}" class="metric-card bg-white p-3.5 sm:p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-lg hover:shadow-emerald-500/10 hover:-translate-y-1 hover:border-emerald-200 transition-all duration-200 group cursor-pointer relative overflow-hidden flex flex-col justify-between h-full block">
            <div>
                <div class="flex items-center justify-between mb-2 sm:mb-3">
                    <h3 class="text-[11px] sm:text-xs font-bold text-slate-600 truncate group-hover:text-emerald-700 transition-colors">Take Home Pay</h3>
                    <span class="text-[9px] sm:text-[10px] font-bold text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200/80">
                        @if($currentPayroll)
                            {{ $currentPayroll->status === 'paid' ? 'Ditransfer' : 'Diproses' }}
                        @elseif($employee && $employee->base_salary && $employee->base_salary > 0)
                            Pokok
                        @else
                            Belum Ada
                        @endif
                    </span>
                </div>
                <div class="flex items-baseline mb-2 flex-wrap gap-1">
                    @if($currentPayroll)
                        <span class="text-lg sm:text-2xl font-black text-slate-800 font-mono tracking-tight truncate block group-hover:text-emerald-700 transition-colors">
                            Rp {{ number_format($currentPayroll->net_salary, 0, ',', '.') }}
                        </span>
                    @elseif($employee && $employee->base_salary && $employee->base_salary > 0)
                        <span class="text-lg sm:text-2xl font-black text-slate-800 font-mono tracking-tight truncate block group-hover:text-emerald-700 transition-colors">
                            Rp {{ number_format($employee->base_salary, 0, ',', '.') }}
                        </span>
                    @else
                        <span class="text-lg sm:text-2xl font-bold text-slate-400 font-mono tracking-tight truncate block group-hover:text-emerald-700 transition-colors">
                            Rp 0
                        </span>
                    @endif
                </div>
            </div>
            <div>
                <div class="w-full bg-slate-100 rounded-full h-1 sm:h-1.5 mb-2 sm:mb-2.5 overflow-hidden">
                    <div class="bg-amber-500 h-full rounded-full transition-all duration-500" style="width: {{ ($currentPayroll || ($employee && $employee->base_salary > 0)) ? '100%' : '20%' }}"></div>
                </div>
                <div class="flex justify-between items-center text-[9px] sm:text-[10px] font-medium text-slate-500">
                    <span class="text-emerald-600 font-bold truncate mr-1">Rincian Slip &rsaquo;</span>
                    <span class="text-slate-400 font-mono shrink-0">{{ now()->translatedFormat('M Y') }}</span>
                </div>
            </div>
        </a>
    </div>

    <!-- Peringatan Jika Sudah Lewat Batas Toleransi Jam Masuk Tapi Belum Absen -->
    <div id="alert-belum-absen" class="{{ $isLateNotice ? 'flex' : 'hidden' }} bg-gradient-to-r from-amber-500/10 via-rose-500/10 to-amber-500/10 border-2 border-amber-400/80 rounded-2xl p-4 sm:p-5 shadow-lg shadow-amber-500/5 flex-col md:flex-row items-stretch md:items-center justify-between gap-4 transition-all">
        <div class="flex-1 min-w-0">
            <!-- Header baris atas: Ikon kecil + Badge + Teks batas waktu bersatu sejajar -->
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-extrabold bg-rose-600 text-white uppercase tracking-wider shadow-xs shrink-0">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <span>Peringatan Terlambat</span>
                </span>
                <span class="text-[11px] sm:text-xs font-bold text-rose-600 inline-flex items-center shrink-0">
                    <span class="w-2 h-2 rounded-full bg-rose-500 mr-1.5 animate-ping"></span>
                    Lewat Batas Toleransi {{ $batasToleransiFmt }} WIB
                </span>
            </div>
            <!-- Judul & Deskripsi mengalir penuh ke kiri tanpa terhalang kotak ikon besar -->
            <h3 class="text-sm sm:text-base font-bold text-slate-800 leading-snug">Anda Belum Melakukan Presensi Masuk Hari Ini!</h3>
            <p class="text-xs text-slate-600 mt-1 leading-relaxed max-w-4xl">
                Shift kerja Anda dimulai pukul <strong class="text-slate-800">{{ $jamMasukFmt }} WIB</strong> (toleransi {{ $toleransiMenit }} menit s/d <strong class="text-slate-800">{{ $batasToleransiFmt }} WIB</strong>). Karena telah melewati batas toleransi, kehadiran Anda saat ini akan tercatat sebagai <strong class="text-rose-600">Terlambat</strong>.
            </p>
        </div>
        <div class="w-full md:w-auto shrink-0 flex items-center">
            <a href="{{ route('absensi') }}" class="w-full md:w-auto px-5 py-2.5 sm:py-3 bg-gradient-to-r from-emerald-600 to-[#0e5c2b] hover:from-emerald-700 hover:to-[#0a4520] text-white font-bold text-xs rounded-xl shadow-md shadow-emerald-700/20 flex items-center justify-center gap-2 transition-all hover:scale-[1.02]">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                <span class="whitespace-nowrap">Presensi Masuk Sekarang</span>
            </a>
        </div>
    </div>

    <!-- Peringatan Jika Sudah Jam Pulang (16:00) Tapi Belum Absen Pulang & Belum Mengajukan Lembur -->
    <div id="alert-belum-pulang" class="{{ ($isAlreadyClockedIn && !$isAlreadyClockedOut && $isCanClockOut) ? 'flex' : 'hidden' }} bg-gradient-to-r from-amber-500/10 via-rose-500/10 to-amber-500/10 border-2 border-amber-400/80 rounded-2xl p-4 sm:p-5 shadow-lg shadow-amber-500/5 flex-col md:flex-row items-start md:items-center justify-between gap-4 transition-all">
        <div class="flex items-start sm:items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-amber-500/30 animate-pulse">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-500 text-white uppercase tracking-wider shadow-sm">
                        Peringatan Presensi
                    </span>
                    <span class="text-xs font-bold text-rose-600 flex items-center">
                        <span class="w-2 h-2 rounded-full bg-rose-500 mr-1.5 animate-ping"></span>
                        Sudah Lewat {{ $jamPulangFmt }} WIB
                    </span>
                </div>
                <h3 class="text-base font-bold text-slate-800 mt-1">Anda Belum Melakukan Presensi Pulang Hari Ini!</h3>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                    Jam kerja reguler hari ini telah selesai sejak pukul <strong class="text-slate-800">{{ $jamPulangFmt }} WIB</strong>. Harap segera catat kepulangan Anda. Kepulangan yang melebihi batas jam kerja minimal 1 jam akan otomatis terhitung sebagai lembur.
                </p>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row items-center gap-2.5 w-full md:w-auto shrink-0">
            <a href="{{ route('absensi') }}" class="w-full sm:w-auto px-5 py-3 bg-gradient-to-r from-emerald-600 to-[#0e5c2b] hover:from-emerald-700 hover:to-[#0a4520] text-white font-bold text-xs rounded-xl shadow-lg shadow-emerald-700/20 flex items-center justify-center space-x-2 transition-all hover:scale-[1.02]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span>Presensi Pulang Sekarang</span>
            </a>
        </div>
    </div>

    <!-- Banner Alert Agenda & Rapat Hari Ini (Desain Eksekutif Rapi & Elegan) -->
    @if(isset($todayAgendas) && $todayAgendas->count() > 0)
        <div id="banner-rapat-hari-ini" class="bg-white rounded-2xl border border-slate-200 border-l-4 border-l-[#11763e] shadow-sm hover:shadow-md p-4 sm:p-5 transition-all">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                
                <!-- Kiri: Kotak Tanggal & Rincian Rapat -->
                <div class="flex items-center space-x-3.5 sm:space-x-4 min-w-0 flex-1">
                    <!-- Date Block Badge -->
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-emerald-50 border border-emerald-200/90 flex flex-col items-center justify-center shrink-0 shadow-2xs">
                        <span class="text-[10px] font-black uppercase tracking-wider text-[#11763e] leading-none">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMM') }}</span>
                        <span class="text-lg sm:text-2xl font-black text-slate-800 leading-none mt-1">{{ \Carbon\Carbon::now()->format('d') }}</span>
                    </div>

                    <!-- Meeting Details -->
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center space-x-2 flex-wrap gap-y-1 mb-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100/90 text-[#11763e] border border-emerald-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 mr-1.5 animate-ping"></span>
                                Rapat Hari Ini
                            </span>
                            <span class="text-xs font-semibold text-slate-500">
                                {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                            </span>
                        </div>

                        @php
                            $currTime = \Carbon\Carbon::now()->format('H:i:s');
                        @endphp
                        @foreach($todayAgendas as $agenda)
                            @php
                                $isOngoing = ($agenda->waktu_mulai && $agenda->waktu_selesai && $currTime >= $agenda->waktu_mulai && $currTime <= $agenda->waktu_selesai);
                            @endphp
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 capitalize tracking-tight">
                                    {{ $agenda->judul }}
                                </h3>
                                @if($isOngoing)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-100 text-rose-700 border border-rose-300 animate-pulse">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600 mr-1"></span>
                                        Sedang Berlangsung
                                    </span>
                                @endif
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold font-mono bg-slate-50 text-emerald-800 border border-emerald-200/90">
                                    <svg class="w-3.5 h-3.5 mr-1 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $agenda->waktu_mulai ? substr($agenda->waktu_mulai, 0, 5) : '00:00' }} &mdash; {{ $agenda->waktu_selesai ? substr($agenda->waktu_selesai, 0, 5) : 'Selesai' }} WIB
                                </span>
                                @if($agenda->created_by)
                                    <span class="text-xs text-slate-400">
                                        &bull; Penyelenggara: <strong class="text-slate-700 font-semibold">{{ $agenda->created_by }}</strong>
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Kanan: Tombol Aksi & Tutup -->
                <div class="flex items-center space-x-2 shrink-0 self-end lg:self-center">
                    <a href="{{ route('kalender') }}" class="px-4 py-2.5 bg-[#11763e] hover:bg-[#0a4520] active:scale-95 text-white font-bold text-xs rounded-xl shadow-sm hover:shadow-md flex items-center space-x-1.5 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Buka Kalender</span>
                    </a>
                    <button type="button" onclick="document.getElementById('banner-rapat-hari-ini').style.display='none'" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer" title="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Live Attendance & Geofencing Section -->
    <div class="flex flex-col lg:flex-row gap-4">
        <!-- Live Time & Check In Actions -->
        <div class="flex-1 bg-white p-4 sm:p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2">
                <div>
                    <div class="flex items-center space-x-2 text-[10px] font-bold text-emerald-600 uppercase tracking-wider mb-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Status Shift Kerja</span>
                    </div>
                    <h2 class="text-base font-bold text-slate-800">{{ $activeShiftName }} ({{ $setting->nama_kantor ?? 'Kantor Utama' }})</h2>
                </div>
                <div class="bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-lg flex items-center space-x-2 text-[11px] font-medium text-slate-600">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    @if($isHoliday)
                        <span>Jadwal Hari Ini: <strong class="text-rose-600">Libur Terjadwal ({{ $holidayName ?: 'Off' }})</strong></span>
                    @else
                        <span>Jadwal: <strong class="text-slate-800">{{ $jamMasukFmt }} - {{ $jamPulangFmt }} WIB</strong> <span class="text-slate-300 mx-1">|</span> Toleransi: <strong class="text-emerald-700">{{ $toleransiMenit }} Menit</strong></span>
                    @endif
                </div>
            </div>

            <div class="border-t border-slate-100 py-4 sm:py-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wide mb-1 flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Waktu Indonesia Barat (WIB)
                    </div>
                    <div class="flex items-baseline space-x-2">
                        <span id="realtime-clock" class="text-3xl sm:text-5xl font-bold font-mono text-slate-800 tracking-tight">--:--:--</span>
                        <span class="text-sm font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">WIB</span>
                    </div>
                </div>
                <div class="bg-slate-50 border border-slate-200 p-3 rounded-xl min-w-[200px]">
                    <div class="flex items-center space-x-2 mb-1 text-slate-700 font-semibold text-xs">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</span>
                    </div>
                    <div class="text-[10px] text-slate-500 flex items-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                        Status: Jam Operasional Kantor
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <!-- Check In Box -->
                <div id="checkin-box" class="border {{ $isLateNotice ? 'border-amber-300 bg-amber-50/60 ring-2 ring-amber-400/20' : 'border-slate-200 bg-slate-50/50' }} rounded-xl p-4 transition-all">
                    <div class="flex items-center space-x-2 text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-2">
                        <div id="checkin-icon-bg" class="w-6 h-6 {{ $isLateNotice ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-600' }} rounded flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        </div>
                        <span>Jam Masuk (Check-In)</span>
                    </div>
                    <div class="flex items-baseline space-x-1.5 mb-1.5 {{ $isAlreadyClockedIn ? '' : 'opacity-70' }}">
                        <span class="text-2xl font-bold text-slate-800">{{ ($todayAttendance && $todayAttendance->clock_in_time) ? substr($todayAttendance->clock_in_time, 0, 5) : ($isHoliday ? 'LIBUR' : $jamMasukFmt) }}</span>
                        @if(!$isHoliday)
                            <span class="text-xs font-semibold text-slate-400">WIB</span>
                        @endif
                    </div>
                    <div id="checkin-status-label" class="flex items-center text-[10px] font-medium {{ $isAlreadyClockedIn ? 'text-emerald-600' : ($isHoliday ? 'text-blue-600' : ($isTooEarlyToClockIn ? 'text-amber-600 font-semibold' : ($isShiftEnded ? 'text-slate-500' : ($isWithinTolerance ? 'text-amber-600 font-bold' : ($isLateNotice ? 'text-rose-600 font-bold' : 'text-slate-500'))))) }}">
                        @if($isAlreadyClockedIn)
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>{{ ($todayAttendance && $todayAttendance->status === 'terlambat') ? 'Terlambat Masuk' : 'Tepat Waktu (Biometrik Valid)' }}</span>
                        @elseif($isHoliday)
                            <svg class="w-3 h-3 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span>Jadwal Libur Kerja ({{ $holidayName ?: 'Off' }})</span>
                        @elseif($isTooEarlyToClockIn)
                            <svg class="w-3.5 h-3.5 mr-1 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Belum Waktunya Masuk (Buka {{ $jamBukaMasukFmt }} WIB)</span>
                        @elseif($isShiftEnded)
                            <svg class="w-3.5 h-3.5 mr-1 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Jam Shift Berakhir ({{ $jamPulangFmt }} WIB)</span>
                        @elseif($isWithinTolerance)
                            <svg class="w-3.5 h-3.5 mr-1 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Masa Toleransi Masuk (s/d {{ $batasToleransiFmt }} WIB)</span>
                        @elseif($isLateNotice)
                            <svg class="w-3.5 h-3.5 mr-1 text-rose-600 shrink-0 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            <span>Terlambat (Lewat Toleransi {{ $batasToleransiFmt }} WIB)</span>
                        @else
                            <svg class="w-3 h-3 mr-1 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Presensi Dibuka (Toleransi {{ $toleransiMenit }} Menit)</span>
                        @endif
                    </div>
                </div>

                <!-- Check Out Box -->
                <div id="checkout-box" class="border {{ ($isAlreadyClockedIn && !$isAlreadyClockedOut && $isCanClockOut) ? 'border-amber-300 bg-amber-50/60 ring-2 ring-amber-400/20' : 'border-slate-200 bg-slate-50/50' }} rounded-xl p-4 transition-all">
                    <div class="flex items-center space-x-2 text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-2">
                        <div id="checkout-icon-bg" class="w-6 h-6 {{ ($isAlreadyClockedIn && !$isAlreadyClockedOut && $isCanClockOut) ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-600' }} rounded flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </div>
                        <span>Jam Pulang (Check-Out)</span>
                    </div>
                    <div class="flex items-baseline space-x-1.5 mb-1.5 {{ $todayAttendance && $todayAttendance->clock_out_time ? '' : 'opacity-40' }}">
                        <span class="text-2xl font-bold text-slate-800 font-mono tracking-widest">{{ $todayAttendance && $todayAttendance->clock_out_time ? substr($todayAttendance->clock_out_time, 0, 5) : '--:--' }}</span>
                        <span class="text-xs font-semibold text-slate-400">WIB</span>
                    </div>
                    <div id="checkout-status-label">
                        @if($isAlreadyClockedOut)
                            <div class="flex items-center text-[10px] font-medium text-emerald-600 leading-tight">
                                <svg class="w-3.5 h-3.5 mr-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Presensi pulang telah tercatat</span>
                            </div>
                        @elseif($isAlreadyClockedIn && $isCanClockOut)
                            <div class="flex items-center text-[10px] font-bold text-rose-600 leading-tight">
                                <svg class="w-3.5 h-3.5 mr-1 text-rose-600 shrink-0 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                <span>Belum Absen Pulang (Lewat {{ $jamPulangFmt }} WIB)</span>
                            </div>
                        @elseif($isCanClockOut)
                            <div class="flex items-center text-[10px] font-medium text-emerald-600 leading-tight">
                                <svg class="w-3.5 h-3.5 mr-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Waktu pulang dibuka (&ge; {{ $jamPulangFmt }} WIB)</span>
                            </div>
                        @else
                            <div class="flex items-center text-[10px] font-medium text-amber-600 leading-tight">
                                <svg class="w-3.5 h-3.5 mr-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Menunggu jam pulang ({{ $jamPulangFmt }} WIB)</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3" id="clockout-actions-wrapper">
                @if(!$isAlreadyClockedIn)
                    @if($isHoliday)
                        <button type="button" onclick="showLockedHolidayNotice('{{ $holidayName ?: 'Off' }}')" class="flex-1 bg-slate-100 hover:bg-slate-200/80 text-slate-500 font-semibold py-3.5 rounded-xl text-xs flex items-center justify-center space-x-2 transition-all border border-slate-200 cursor-not-allowed group shadow-sm">
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span>Hari Ini Libur Terjadwal ({{ $holidayName ?: 'Off' }})</span>
                        </button>
                    @elseif($isTooEarlyToClockIn)
                        <button type="button" id="btn-masuk-locked" onclick="showLockedClockInNotice('{{ $jamBukaMasukFmt }}', '{{ $jamMasukFmt }}', '{{ $activeShiftName }}')" class="flex-1 bg-slate-100 hover:bg-slate-200/80 text-slate-500 font-semibold py-3.5 rounded-xl text-xs flex items-center justify-center space-x-2 transition-all border border-slate-200 cursor-not-allowed group shadow-sm" title="Belum waktunya masuk kerja">
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            <span>Belum Waktunya Masuk (Buka {{ $jamBukaMasukFmt }} WIB)</span>
                        </button>
                    @elseif($isShiftEnded)
                        <button type="button" onclick="showShiftEndedNotice('{{ $jamPulangFmt }}')" class="flex-1 bg-slate-100 hover:bg-slate-200/80 text-rose-500 font-semibold py-3.5 rounded-xl text-xs flex items-center justify-center space-x-2 transition-all border border-rose-200 cursor-not-allowed group shadow-sm">
                            <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                            <span>Jam Shift Telah Berakhir</span>
                        </button>
                    @else
                        <a href="{{ route('absensi') }}" id="btn-presensi-masuk-active" class="flex-1 bg-gradient-to-r from-emerald-700 via-emerald-600 to-[#0e5c2b] hover:from-emerald-800 hover:to-[#0a4520] text-white font-bold py-3.5 rounded-xl text-xs flex items-center justify-center space-x-2 transition-all shadow-lg shadow-emerald-900/20 {{ $isLateNotice ? 'ring-2 ring-amber-400/70 animate-pulse' : '' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            <span>Presensi Masuk Sekarang</span>
                        </a>
                    @endif
                @elseif($isAlreadyClockedOut)
                    <div class="flex-1 flex flex-col gap-2">
                        <button type="button" disabled class="w-full bg-slate-100 border border-slate-200 text-slate-500 font-semibold py-3.5 rounded-xl text-xs flex items-center justify-center space-x-2 cursor-not-allowed select-none">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Sudah Presensi Pulang ({{ substr($todayAttendance->clock_out_time, 0, 5) }} WIB)</span>
                        </button>
                        @if(($todayAttendance->overtime_hours ?? 0) > 0)
                            <div class="p-2.5 bg-blue-50 border border-blue-200 text-blue-800 rounded-xl text-xs flex items-center justify-between">
                                <span class="font-bold flex items-center space-x-1.5">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span>Lembur Terhitung Otomatis</span>
                                </span>
                                <span class="font-mono font-extrabold px-2 py-0.5 bg-blue-600 text-white rounded-full text-[11px]">{{ (int)$todayAttendance->overtime_hours }} Jam</span>
                            </div>
                        @endif
                    </div>
                @elseif($isCanClockOut)
                    <div class="flex-1 flex flex-col gap-2.5">
                        <div class="flex flex-col sm:flex-row items-stretch gap-2">
                            <a href="{{ route('absensi') }}" id="btn-catat-pulang" class="flex-1 bg-[#0e5c2b] hover:bg-[#0a4520] text-white font-semibold py-3.5 rounded-xl text-xs flex items-center justify-center space-x-2 transition-colors shadow-lg shadow-green-900/10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                <span>Catat Jam Pulang</span>
                            </a>
                        </div>
                    </div>
                @else
                    <button type="button" id="btn-catat-pulang-locked" onclick="showLockedClockOutNotice('{{ $jamPulangFmt }}')" class="flex-1 bg-slate-100 hover:bg-slate-200/80 text-slate-400 hover:text-slate-600 font-semibold py-3.5 rounded-xl text-xs flex items-center justify-center space-x-2 transition-all border border-slate-200 cursor-not-allowed group shadow-sm" title="Belum waktu pulang (mulai {{ $jamPulangFmt }} WIB)">
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-slate-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <span>Catat Jam Pulang (Terkunci)</span>
                    </button>
                @endif
            </div>
        </div>

        <!-- Lokasi & Radius Presensi -->
        <div class="w-full lg:w-[340px] shrink-0 bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-4">
                    <div class="flex items-center">
                        <div>
                            <h3 class="text-xs font-bold text-slate-800">Lokasi Presensi</h3>
                            <p class="text-[10px] text-slate-400">Verifikasi Geofence</p>
                        </div>
                    </div>
                    <span id="status-radius-badge" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-50 text-slate-500 border border-slate-200">
                        <span id="status-radius-dot" class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-1.5"></span>
                        <span id="status-radius-text">Mencari Lokasi...</span>
                    </span>
                </div>

                <!-- Info Titik Kantor -->
                <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-3.5 mb-4">
                    <div class="flex items-start space-x-2.5">
                        <div class="mt-0.5 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-xs font-bold text-slate-800 mb-0.5">{{ $setting->nama_kantor ?? 'Kantor Utama' }}</h4>
                            <p class="text-[11px] text-slate-500 leading-snug">Sesuai Koordinat GPS: {{ $setting->kantor_lat ?? '-' }}, {{ $setting->kantor_lng ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-t border-slate-200/60 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500">Jarak saat ini:</span>
                        <span class="font-bold text-slate-800"><span id="jarak-saat-ini">Mendeteksi...</span> <span class="text-slate-400 font-normal">/ batas {{ $setting->radius_toleransi ?? 50 }}m</span></span>
                    </div>
                </div>

                <!-- Detail Verifikasi -->
                <div class="space-y-2.5 text-[11px]">
                    <div class="flex justify-between items-center py-1 border-b border-slate-100">
                        <span class="text-slate-500">Metode Validasi</span>
                        <span class="font-medium text-slate-700">GPS & Deteksi Wajah</span>
                    </div>
                    <div class="flex justify-between items-center py-1 border-b border-slate-100">
                        <span class="text-slate-500">Status Sinyal GPS</span>
                        <span id="status-sinyal-gps" class="font-semibold text-slate-400 flex items-center">
                            Mencari...
                        </span>
                    </div>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-slate-500">Kesesuaian Lokasi</span>
                        <span id="kesesuaian-lokasi" class="font-semibold text-slate-400">Mengevaluasi...</span>
                    </div>
                </div>
            </div>

            <!-- Petunjuk Ringkas -->
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>Pastikan GPS aktif saat absen</span>
                <a href="https://maps.google.com/?q={{ $setting->kantor_lat ?? -6.7103751 }},{{ $setting->kantor_lng ?? 108.5429418 }}" target="_blank" class="font-medium text-emerald-600 hover:text-emerald-700 cursor-pointer flex items-center">
                    Cek Titik
                    <svg class="w-3 h-3 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Self Service Grid -->
    <div class="bg-slate-50/80 border border-slate-200 rounded-2xl p-4 sm:p-6">
        <div class="flex justify-between items-center mb-4 sm:mb-5">
            <div>
                <h3 class="text-sm font-bold text-slate-800">Pusat Layanan Karyawan</h3>
                <p class="text-[11px] text-slate-500 hidden sm:block">Kelola berbagai kebutuhan administrasi dan operasional Anda dengan lebih cepat, mudah, dan transparan.</p>
            </div>
            <span class="bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-full whitespace-nowrap">5 Modul</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2 sm:gap-3.5">
            <!-- Modul 1: Absensi -->
            <a href="{{ route('absensi') }}" class="bg-white border border-slate-200 hover:border-emerald-300 hover:shadow-md hover:shadow-emerald-900/5 active:scale-[0.97] active:bg-emerald-50 active:border-emerald-300 cursor-pointer p-3 sm:p-4 rounded-xl flex flex-col items-center justify-center text-center transition-all group">
                <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-2 sm:mb-2.5 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <h4 class="text-xs sm:text-[13px] font-bold text-slate-800 mb-0.5 whitespace-nowrap">Absensi</h4>
                <p class="text-[10px] text-slate-400">Liveness Biometrik</p>
            </a>
            <!-- Modul 2: Cuti -->
            <a href="{{ route('cuti.index') }}" class="bg-white border border-slate-200 hover:border-emerald-300 hover:shadow-md hover:shadow-emerald-900/5 active:scale-[0.97] active:bg-emerald-50 active:border-emerald-300 cursor-pointer p-3 sm:p-4 rounded-xl flex flex-col items-center justify-center text-center transition-all group">
                <div class="w-10 h-10 rounded-full bg-teal-50 text-teal-600 flex items-center justify-center mb-2 sm:mb-2.5 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h4 class="text-xs sm:text-[13px] font-bold text-slate-800 mb-0.5 whitespace-nowrap">Cuti & Izin</h4>
                <p class="text-[10px] text-slate-400">Sisa {{ $remainingLeave }} Hari</p>
            </a>
            <!-- Modul 3: Pegawai -->
            <a href="{{ route('pegawai.index') }}" class="bg-white border border-slate-200 hover:border-emerald-300 hover:shadow-md hover:shadow-emerald-900/5 active:scale-[0.97] active:bg-emerald-50 active:border-emerald-300 cursor-pointer p-3 sm:p-4 rounded-xl flex flex-col items-center justify-center text-center transition-all group">
                <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mb-2 sm:mb-2.5 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <h4 class="text-xs sm:text-[13px] font-bold text-slate-800 mb-0.5 whitespace-nowrap">Pegawai</h4>
                <p class="text-[10px] text-slate-400">{{ \App\Models\Employee::count() }} Rekan</p>
            </a>
            <!-- Modul 4: Penggajian -->
            <a href="{{ route('penggajian.index') }}" class="bg-white border border-slate-200 hover:border-emerald-300 hover:shadow-md hover:shadow-emerald-900/5 active:scale-[0.97] active:bg-emerald-50 active:border-emerald-300 cursor-pointer p-3 sm:p-4 rounded-xl flex flex-col items-center justify-center text-center transition-all group">
                <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mb-2 sm:mb-2.5 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h4 class="text-xs sm:text-[13px] font-bold text-slate-800 mb-0.5 whitespace-nowrap">Slip Gaji</h4>
                <p class="text-[10px] text-slate-400">Unduh PDF</p>
            </a>
            <!-- Modul 5: Kalender -->
            <a href="{{ route('kalender') }}" class="col-span-2 sm:col-span-1 bg-white border border-slate-200 hover:border-emerald-300 hover:shadow-md hover:shadow-emerald-900/5 active:scale-[0.97] active:bg-emerald-50 active:border-emerald-300 cursor-pointer p-3 sm:p-4 rounded-xl flex flex-col items-center justify-center text-center transition-all group">
                <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mb-2 sm:mb-2.5 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h4 class="text-xs sm:text-[13px] font-bold text-slate-800 mb-0.5 whitespace-nowrap">Kalender</h4>
                <p class="text-[10px] text-slate-400">Jadwal Shift</p>
            </a>
        </div>
    </div>

    <!-- Bottom Section: Announcements & Activities -->
    <div class="flex flex-col lg:flex-row gap-4">
        <!-- Pengumuman Resmi SDM -->
        <div class="flex-[3] bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col">
            <div class="flex justify-between items-center gap-2 mb-6">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="p-1.5 bg-emerald-50 text-emerald-600 rounded-lg shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800 whitespace-nowrap">Pengumuman SDM</h3>
                </div>
                <a href="#" class="text-[11px] font-semibold text-emerald-600 hover:text-emerald-700 flex items-center gap-1 shrink-0 whitespace-nowrap transition-colors">
                    <span>Arsip</span>
                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <!-- Empty State Pengumuman -->
            <div class="flex-1 flex flex-col items-center justify-center py-12 px-4 text-center border-2 border-dashed border-slate-100 rounded-xl">
                <div class="w-12 h-12 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                </div>
                <h4 class="text-xs font-semibold text-slate-700 mb-1">Belum Ada Pengumuman</h4>
                <p class="text-[11px] text-slate-400 max-w-[280px]">Pengumuman resmi dari divisi SDM dan manajemen akan ditampilkan di sini.</p>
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

            </div>

            <!-- Empty State Aktivitas -->
            <div class="flex-1 flex flex-col items-center justify-center py-12 px-4 text-center border-2 border-dashed border-slate-100 rounded-xl">
                <div class="w-12 h-12 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="text-xs font-semibold text-slate-700 mb-1">Belum Ada Aktivitas</h4>
                <p class="text-[11px] text-slate-400 max-w-[220px]">Riwayat presensi dan permohonan Anda hari ini akan dicatat di sini.</p>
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
</style>

<script>
    const jamPulangTarget = "{{ $jamPulangSetting }}";
    const jamPulangFmt = "{{ $jamPulangFmt }}";
    const jamMasukTarget = "{{ $jamMasukSetting }}";
    const jamMasukFmt = "{{ $jamMasukFmt }}";
    const toleransiMenit = {{ $toleransiMenit }};
    const batasToleransiTarget = "{{ $batasToleransiStr }}";
    const batasToleransiFmt = "{{ $batasToleransiFmt }}";
    const jamBukaMasukTarget = "{{ $jamBukaMasukStr }}";
    const jamBukaMasukFmt = "{{ $jamBukaMasukFmt }}";
    const isHoliday = {{ $isHoliday ? 'true' : 'false' }};
    const isTooEarlyToClockIn = {{ $isTooEarlyToClockIn ? 'true' : 'false' }};
    const isShiftEnded = {{ $isShiftEnded ? 'true' : 'false' }};
    const activeShiftName = "{{ $activeShiftName }}";
    const isAlreadyClockedIn = {{ $isAlreadyClockedIn ? 'true' : 'false' }};
    const isAlreadyClockedOut = {{ $isAlreadyClockedOut ? 'true' : 'false' }};
    const isLateNotice = {{ $isLateNotice ? 'true' : 'false' }};
    const isClockOutNotice = {{ ($isAlreadyClockedIn && !$isAlreadyClockedOut && $isCanClockOut) ? 'true' : 'false' }};
    const absensiUrl = "{{ route('absensi') }}";

    // Peringatan jika sudah lewat batas toleransi jam masuk tapi belum absen
    if (isLateNotice && !sessionStorage.getItem('dismissed_late_checkin_notice_' + '{{ date("Y-m-d") }}')) {
        setTimeout(() => {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Peringatan Keterlambatan Masuk!',
                    html: `
                        <div class="p-2 text-center">
                            <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-rose-200 shadow-sm animate-bounce">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <p class="text-rose-600 font-extrabold text-sm mb-1 uppercase tracking-wider">Lewat Batas Toleransi (${batasToleransiFmt} WIB)</p>
                            <p class="text-slate-600 text-xs leading-relaxed mb-4">
                                Jam masuk shift Anda adalah pukul <strong>${jamMasukFmt} WIB</strong> dengan toleransi <strong>${toleransiMenit} menit</strong> (batas <strong>${batasToleransiFmt} WIB</strong>). Saat ini Anda telah melewati batas toleransi tersebut dan akan tercatat dengan status <strong>Terlambat</strong>.
                            </p>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonColor: '#0e5c2b',
                    confirmButtonText: 'Presensi Masuk Sekarang',
                    cancelButtonText: 'Tutup & Ingatkan Nanti',
                    cancelButtonColor: '#94a3b8',
                    customClass: {
                        popup: 'rounded-2xl shadow-2xl border border-slate-100'
                    }
                }).then((res) => {
                    if (res.isConfirmed) {
                        window.location.href = absensiUrl;
                    } else {
                        sessionStorage.setItem('dismissed_late_checkin_notice_' + '{{ date("Y-m-d") }}', 'true');
                    }
                });
            }
        }, 500);
    }

    // Modal Peringatan Jika Masuk Terkunci (Belum Waktunya)
    function showLockedClockInNotice(bukaJam, masukJam, shiftName) {
        const targetBuka = bukaJam || jamBukaMasukFmt;
        const targetMasuk = masukJam || jamMasukFmt;
        const shift = shiftName || activeShiftName;
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Belum Waktunya Masuk Kerja!',
                html: `
                    <div class="p-2 text-center">
                        <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-amber-200 shadow-sm animate-bounce">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <p class="text-amber-700 font-extrabold text-sm mb-1 uppercase tracking-wider">${shift}</p>
                        <p class="text-slate-600 text-xs leading-relaxed mb-3">
                            Jadwal kerja Anda dimulai pukul <strong>${targetMasuk} WIB</strong>. Presensi masuk baru dibuka <strong>60 menit sebelum shift dimulai</strong>, yaitu pukul:
                        </p>
                        <div class="inline-block bg-slate-100 border border-slate-200 rounded-xl px-4 py-2 font-mono text-xl font-bold text-slate-800 tracking-wider mb-2">
                            ${targetBuka} WIB
                        </div>
                        <p class="text-xs text-slate-400 mt-2">
                            Presensi di luar jadwal shift tidak diperkenankan sesuai sistem manajemen shift perusahaan.
                        </p>
                    </div>
                `,
                confirmButtonColor: '#0e5c2b',
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-100'
                }
            });
        } else {
            alert(`Belum waktunya masuk kerja! Presensi masuk dibuka mulai jam ${targetBuka} WIB (Shift: ${targetMasuk} WIB).`);
        }
    }

    // Modal Peringatan Hari Libur
    function showLockedHolidayNotice(holidayName) {
        const holiday = holidayName || 'Libur';
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Hari Libur / Off Terjadwal',
                html: `
                    <div class="p-2 text-center">
                        <div class="w-16 h-16 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-blue-200 shadow-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <p class="text-blue-700 font-extrabold text-sm mb-1 uppercase tracking-wider">${holiday}</p>
                        <p class="text-slate-600 text-xs leading-relaxed mb-3">
                            Hari ini Anda tidak memiliki jadwal shift operasional (Status: Libur / Off). Anda tidak perlu melakukan presensi kehadiran.
                        </p>
                    </div>
                `,
                confirmButtonColor: '#0e5c2b',
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-100'
                }
            });
        }
    }

    // Modal Shift Berakhir
    function showShiftEndedNotice(pulangJam) {
        const targetPulang = pulangJam || jamPulangFmt;
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Jam Shift Telah Berakhir',
                html: `
                    <div class="p-2 text-center">
                        <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-rose-200 shadow-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                        </div>
                        <p class="text-rose-700 font-extrabold text-sm mb-1 uppercase tracking-wider">Shift Selesai Pukul ${targetPulang} WIB</p>
                        <p class="text-slate-600 text-xs leading-relaxed mb-3">
                            Waktu operasional shift kerja ini telah berakhir. Jika Anda mengalami kendala saat presensi, silakan hubungi tim HRD.
                        </p>
                    </div>
                `,
                confirmButtonColor: '#0e5c2b',
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-100'
                }
            });
        }
    }

    // Peringatan jika sudah lewat jam pulang dan sudah masuk tapi belum absen pulang
    function showClockOutReminderPopup() {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Peringatan Presensi Pulang!',
                html: `
                    <div class="p-2 text-center">
                        <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-amber-200 shadow-sm animate-bounce">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <p class="text-rose-600 font-extrabold text-sm mb-1 uppercase tracking-wider">Jam Pulang Telah Dimulai (${jamPulangFmt} WIB)</p>
                        <p class="text-slate-600 text-xs leading-relaxed mb-1">
                            Jam kerja reguler hari ini telah selesai. Anda tercatat <strong>belum melakukan presensi pulang</strong>. Kepulangan yang melebihi batas jam kerja minimal 1 jam akan otomatis terhitung sebagai lembur. Silakan catat kepulangan sekarang.
                        </p>
                    </div>
                `,
                showCloseButton: false,
                showCancelButton: true,
                confirmButtonColor: '#0e5c2b',
                confirmButtonText: 'Presensi Pulang Sekarang',
                cancelButtonText: 'Tutup & Ingatkan Nanti',
                cancelButtonColor: '#94a3b8',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-100'
                }
            }).then((res) => {
                if (res.isConfirmed) {
                    window.location.href = absensiUrl;
                } else {
                    sessionStorage.setItem('dismissed_clockout_notice_' + '{{ date("Y-m-d") }}', 'true');
                }
            });
        }
    }

    if (isClockOutNotice) {
        setTimeout(() => {
            showClockOutReminderPopup();
        }, 500);
    }

    function showLockedClockOutNotice(jam) {
        const targetJam = jam || jamPulangFmt;
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Belum Waktunya Pulang!',
                html: `
                    <div class="p-2 text-center">
                        <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-amber-200 shadow-sm animate-bounce">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <p class="text-rose-600 font-extrabold text-sm mb-1 uppercase tracking-wider">Jam Pulang Belum Dimulai (${targetJam} WIB)</p>
                        <p class="text-slate-600 text-xs leading-relaxed mb-3">
                            Tombol presensi pulang masih terkunci. Anda baru dapat mencatat kepulangan mulai pukul:
                        </p>
                        <div class="inline-block bg-slate-100 border border-slate-200 rounded-xl px-4 py-2 font-mono text-xl font-bold text-slate-800 tracking-wider mb-2">
                            ${targetJam} WIB
                        </div>
                        <p class="text-xs text-slate-400 mt-2">
                            Jadwal ini sesuai dengan pengaturan jam operasional kantor.
                        </p>
                    </div>
                `,
                confirmButtonColor: '#0e5c2b',
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-100'
                }
            });
        } else {
            alert(`Belum waktunya pulang! Presensi pulang baru bisa dilakukan mulai jam ${targetJam} WIB sesuai pengaturan kantor.`);
        }
    }

    window.showClockOutReminderPopup = showClockOutReminderPopup;
    window.showLockedClockOutNotice = showLockedClockOutNotice;
    window.showLockedClockInNotice = showLockedClockInNotice;
    window.showLockedHolidayNotice = showLockedHolidayNotice;
    window.showShiftEndedNotice = showShiftEndedNotice;

    let hasTriggeredDynamicClockOutPopup = false;

    function checkDynamicClockInUnlock(currentTimeStr) {
        if (isAlreadyClockedIn || isHoliday) return;
        const lockedMasukBtn = document.getElementById('btn-masuk-locked');
        if (lockedMasukBtn && currentTimeStr >= jamBukaMasukTarget && currentTimeStr <= jamPulangTarget) {
            const newAnchor = document.createElement('a');
            newAnchor.href = absensiUrl;
            newAnchor.id = 'btn-presensi-masuk-active';
            newAnchor.className = 'flex-1 bg-gradient-to-r from-emerald-700 via-emerald-600 to-[#0e5c2b] hover:from-emerald-800 hover:to-[#0a4520] text-white font-bold py-3.5 rounded-xl text-xs flex items-center justify-center space-x-2 transition-all shadow-lg shadow-emerald-900/20';
            newAnchor.innerHTML = `
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                <span>Presensi Masuk Sekarang</span>
            `;
            lockedMasukBtn.replaceWith(newAnchor);

            const statusLabel = document.getElementById('checkin-status-label');
            if (statusLabel) {
                statusLabel.className = 'flex items-center text-[10px] font-medium text-emerald-600';
                statusLabel.innerHTML = `
                    <svg class="w-3 h-3 mr-1 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Presensi Dibuka (s/d ${jamPulangFmt} WIB)</span>
                `;
            }
        }
    }

    function checkDynamicClockOutUnlock(currentTimeStr) {
        if (isAlreadyClockedOut) return;
        
        const lockedBtn = document.getElementById('btn-catat-pulang-locked');
        const targetTime = jamPulangTarget.length === 5 ? jamPulangTarget + ':00' : jamPulangTarget;
        
        if (currentTimeStr >= targetTime) {
            if (lockedBtn) {
                const newAnchor = document.createElement('a');
                newAnchor.href = absensiUrl;
                newAnchor.id = 'btn-catat-pulang';
                newAnchor.className = 'flex-1 bg-[#0e5c2b] hover:bg-[#0a4520] text-white font-semibold py-3.5 rounded-xl text-xs flex items-center justify-center space-x-2 transition-colors shadow-lg shadow-green-900/10';
                newAnchor.innerHTML = `
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span>Catat Jam Pulang</span>
                `;
                lockedBtn.replaceWith(newAnchor);

                const statusLabel = document.getElementById('checkout-status-label');
                if (statusLabel) {
                    statusLabel.innerHTML = `
                        <div class="flex items-center text-[10px] font-medium text-emerald-600 leading-tight">
                            <svg class="w-3.5 h-3.5 mr-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Waktu pulang dibuka (&ge; ${jamPulangFmt} WIB)</span>
                        </div>
                    `;
                }
            }

            // Tampilkan alert banner & popup jam pulang jika sudah masuk dan belum absen pulang
            if (isAlreadyClockedIn && !isAlreadyClockedOut) {
                const alertPulang = document.getElementById('alert-belum-pulang');
                if (alertPulang && alertPulang.classList.contains('hidden')) {
                    alertPulang.classList.remove('hidden');
                    alertPulang.classList.add('flex');
                }
                const checkoutBox = document.getElementById('checkout-box');
                if (checkoutBox && !checkoutBox.classList.contains('border-amber-300')) {
                    checkoutBox.className = 'border border-amber-300 bg-amber-50/60 ring-2 ring-amber-400/20 rounded-xl p-4 transition-all';
                }
                const checkoutIconBg = document.getElementById('checkout-icon-bg');
                if (checkoutIconBg) {
                    checkoutIconBg.className = 'w-6 h-6 bg-amber-100 text-amber-700 rounded flex items-center justify-center transition-colors';
                }

                if (!hasTriggeredDynamicClockOutPopup && !sessionStorage.getItem('dismissed_clockout_notice_' + '{{ date("Y-m-d") }}')) {
                    hasTriggeredDynamicClockOutPopup = true;
                    showClockOutReminderPopup();
                }
            }
        }
    }

    function checkDynamicLateCheckIn(timeString) {
        if (isAlreadyClockedIn) return;
        const targetMasuk = jamMasukTarget.length === 5 ? jamMasukTarget + ':00' : jamMasukTarget;
        const targetBatasToleransi = batasToleransiTarget.length === 5 ? batasToleransiTarget + ':00' : batasToleransiTarget;
        
        // Highlight check-in card saat sudah masuk jam kerja shift
        if (timeString >= targetMasuk) {
            const checkinBox = document.getElementById('checkin-box');
            if (checkinBox && !checkinBox.classList.contains('border-amber-300')) {
                checkinBox.className = 'border border-amber-300 bg-amber-50/60 ring-2 ring-amber-400/20 rounded-xl p-4 transition-all';
            }
        }

        // Tampilkan alert keterlambatan jika telah melebihi batas toleransi shift
        if (timeString > targetBatasToleransi) {
            const alertBanner = document.getElementById('alert-belum-absen');
            if (alertBanner && alertBanner.classList.contains('hidden')) {
                alertBanner.classList.remove('hidden');
                alertBanner.classList.add('flex');
            }
            const statusLabel = document.getElementById('checkin-status-label');
            if (statusLabel && !statusLabel.classList.contains('text-rose-600')) {
                statusLabel.className = 'flex items-center text-[10px] font-bold text-rose-600';
                statusLabel.innerHTML = `
                    <svg class="w-3.5 h-3.5 mr-1 text-rose-600 shrink-0 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <span>Terlambat (Lewat Toleransi ${batasToleransiFmt} WIB)</span>
                `;
            }
        }
    }

    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const timeString = `${hours}:${minutes}:${seconds}`;
        
        const clockElement = document.getElementById('realtime-clock');
        if (clockElement) {
            clockElement.textContent = timeString;
        }

        checkDynamicClockInUnlock(timeString);
        checkDynamicClockOutUnlock(timeString);
        checkDynamicLateCheckIn(timeString);
    }

    // Update clock immediately and then every second
    updateClock();
    setInterval(updateClock, 1000);

    // Active state for metric cards
    document.querySelectorAll('.metric-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.metric-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Geolocation Calculation
    const kantorLat = {{ $setting->kantor_lat ?? -6.7103751 }};
    const kantorLng = {{ $setting->kantor_lng ?? 108.5429418 }};
    const radiusToleransi = {{ $setting->radius_toleransi ?? 500 }};
    
    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371e3; // metres
        const φ1 = lat1 * Math.PI/180;
        const φ2 = lat2 * Math.PI/180;
        const Δφ = (lat2-lat1) * Math.PI/180;
        const Δλ = (lon2-lon1) * Math.PI/180;

        const a = Math.sin(Δφ/2) * Math.sin(Δφ/2) +
                Math.cos(φ1) * Math.cos(φ2) *
                Math.sin(Δλ/2) * Math.sin(Δλ/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));

        return R * c;
    }

    if ("geolocation" in navigator) {
        navigator.geolocation.watchPosition((position) => {
            const distance = Math.round(calculateDistance(
                position.coords.latitude, position.coords.longitude,
                kantorLat, kantorLng
            ));
            
            document.getElementById('jarak-saat-ini').textContent = distance + ' meter';
            
            const badge = document.getElementById('status-radius-badge');
            const dot = document.getElementById('status-radius-dot');
            const text = document.getElementById('status-radius-text');
            const statusLokasi = document.getElementById('kesesuaian-lokasi');
            const statusSinyal = document.getElementById('status-sinyal-gps');

            statusSinyal.className = "font-semibold text-emerald-600 flex items-center";
            statusSinyal.innerHTML = '<svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Akurat';
            
            if (distance <= radiusToleransi) {
                badge.className = "inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200";
                dot.className = "w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5";
                text.textContent = "Dalam Radius";
                statusLokasi.className = "font-semibold text-emerald-600";
                statusLokasi.textContent = "Sesuai Kebijakan WFO";
            } else {
                badge.className = "inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200";
                dot.className = "w-1.5 h-1.5 rounded-full bg-rose-500 mr-1.5";
                text.textContent = "Di Luar Radius";
                statusLokasi.className = "font-semibold text-rose-600";
                statusLokasi.textContent = "Di Luar Zona WFO";
            }
        }, (error) => {
            document.getElementById('jarak-saat-ini').textContent = 'GPS Error';
            document.getElementById('status-radius-text').textContent = 'Gagal Melacak Lokasi';
            
            const statusLokasi = document.getElementById('kesesuaian-lokasi');
            const statusSinyal = document.getElementById('status-sinyal-gps');
            statusSinyal.className = "font-semibold text-rose-600 flex items-center";
            statusSinyal.innerHTML = '<svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg> Tidak Tersedia';
            statusLokasi.className = "font-semibold text-rose-600";
            statusLokasi.textContent = "Tidak Memenuhi Syarat";
        }, { enableHighAccuracy: true });
    }
</script>

@endsection
