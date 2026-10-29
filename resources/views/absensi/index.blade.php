@extends('layouts.app')

@section('content')
@php
    $registeredPhotoUrl = ($employee && $employee->face_photo) ? Storage::url($employee->face_photo) : (($employee && $employee->photo) ? Storage::url($employee->photo) : null);
    $registeredDescriptor = ($employee && $employee->face_descriptor) ? json_decode($employee->face_descriptor) : null;
    $hasRegisteredFace = (!empty($registeredDescriptor) || !empty($employee->face_photo));
    $userPreferences = $preferences ?? (auth()->check() ? auth()->user()->getNotificationPreferences() : [
        'presensi_otomatis' => true,
        'anti_spoofing' => true,
    ]);

    $clockInTime = ($todayAttendance && $todayAttendance->clock_in_time) ? substr($todayAttendance->clock_in_time, 0, 5) : null;
    $clockOutTime = ($todayAttendance && $todayAttendance->clock_out_time) ? substr($todayAttendance->clock_out_time, 0, 5) : null;
    $hasClockedIn = !empty($clockInTime);
    $hasClockedOut = !empty($clockOutTime);
    $todayAttendanceData = $todayAttendance ? [
        'id' => $todayAttendance->id,
        'date' => $todayAttendance->date,
        'clock_in_time' => $todayAttendance->clock_in_time,
        'clock_out_time' => $todayAttendance->clock_out_time,
        'status' => $todayAttendance->status,
    ] : null;

    $shiftName = $pengaturan_absensi['nama_shift'] ?? 'Reguler';
    $shiftJamMasuk = substr($pengaturan_absensi['jam_masuk'] ?? '08:00', 0, 5);
    $shiftJamPulang = substr($pengaturan_absensi['jam_pulang'] ?? '16:00', 0, 5);
    $shiftJamBuka = substr($pengaturan_absensi['jam_buka_masuk'] ?? '07:00', 0, 5);
    $shiftToleransi = (int) ($pengaturan_absensi['toleransi_menit'] ?? 15);
    $shiftLintasHari = !empty($pengaturan_absensi['lintas_hari']);
    $shiftIsHoliday = !empty($pengaturan_absensi['is_holiday']);
    $shiftHolidayName = $pengaturan_absensi['holiday_name'] ?? 'Libur (Off)';

    $nowTime = date('H:i:s');
    $jamMasukClean = strlen($pengaturan_absensi['jam_masuk'] ?? '08:00:00') === 5 ? ($pengaturan_absensi['jam_masuk'] . ':00') : ($pengaturan_absensi['jam_masuk'] ?? '08:00:00');
    $jamPulangClean = strlen($pengaturan_absensi['jam_pulang'] ?? '16:00:00') === 5 ? ($pengaturan_absensi['jam_pulang'] . ':00') : ($pengaturan_absensi['jam_pulang'] ?? '16:00:00');
    $jamBukaClean = strlen($pengaturan_absensi['jam_buka_masuk'] ?? '07:00:00') === 5 ? ($pengaturan_absensi['jam_buka_masuk'] . ':00') : ($pengaturan_absensi['jam_buka_masuk'] ?? '07:00:00');

    $isTooEarlyMasuk = false;
    $isEndedMasuk = false;
    if (!$shiftLintasHari) {
        if ($nowTime < $jamBukaClean) {
            $isTooEarlyMasuk = true;
        } elseif ($nowTime > $jamPulangClean) {
            $isEndedMasuk = true;
        }
    } else {
        if ($nowTime >= $jamPulangClean && $nowTime < $jamBukaClean) {
            $isTooEarlyMasuk = true;
        }
    }
@endphp
<div class="space-y-4 sm:space-y-6">
    <!-- Banner -->
    <div class="rounded-2xl p-3.5 sm:p-8 relative overflow-hidden shadow-xl text-white bg-[#11763e] mb-3 sm:mb-6">
        <!-- Animated Decorative Squares -->
        <div class="banner-sq-1 absolute top-6 right-[340px] w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-2 absolute top-14 right-[240px] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-3 absolute bottom-6 right-[420px] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-4 absolute bottom-10 right-[180px] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-40 -right-24 w-[600px] h-[600px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none hidden sm:block"></div>
        <div class="banner-circle-pulse absolute -bottom-56 left-1/4 w-[560px] h-[560px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>
        
        <!-- Main Banner Content -->
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-2 sm:gap-6 md:gap-8 w-full">
            <div class="flex-1 w-full md:w-auto pr-0 md:pr-8">
                <div class="flex items-center justify-between sm:block mb-1.5 sm:mb-6">
                    <h1 class="text-xs font-bold uppercase tracking-wider text-emerald-200 sm:text-3xl lg:text-[32px] sm:font-extrabold sm:text-white sm:normal-case sm:tracking-tight leading-tight">Presensi Pengenalan Wajah</h1>
                    <span class="sm:hidden text-[10px] bg-black/20 text-emerald-200 font-semibold px-2 py-0.5 rounded-full border border-white/10">{{ $shiftIsHoliday ? $shiftHolidayName : ($shiftName . ' • Tol. ' . $shiftToleransi . 'm') }}</span>
                </div>
                
                <!-- Time, Date, Shift -->
                <div class="flex flex-row items-center justify-between sm:justify-start gap-2 sm:gap-6">
                    <!-- Time -->
                    <div class="flex items-baseline space-x-1.5 sm:space-x-4">
                        <h1 class="font-extrabold tracking-tight text-white leading-none text-2xl sm:text-6xl md:text-7xl lg:text-[80px]" id="live-clock" style="font-feature-settings: 'tnum';">{{ \Carbon\Carbon::now()->format('H:i:s') }}</h1>
                        <span class="font-bold px-1.5 py-0.5 sm:px-4 sm:py-2 rounded sm:rounded-xl border bg-black/20 text-emerald-100 border-white/10 text-[10px] sm:text-base lg:text-[20px]">WIB</span>
                    </div>

                    <!-- Date & Shift -->
                    <div class="flex flex-col items-end sm:items-start sm:space-y-3 sm:border-l border-white/20 sm:pl-6 sm:ml-2">
                        <!-- Date -->
                        <div class="flex items-center text-white">
                            <svg class="w-3.5 h-3.5 sm:w-5 sm:h-5 mr-1 sm:mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #10b981; stroke-width: 2px;"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span class="text-[11px] sm:text-[15px] font-bold tracking-wide">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                        </div>
                        
                        <!-- Shift -->
                        <div class="hidden sm:flex items-center text-white">
                            <svg class="w-3.5 h-3.5 sm:w-5 sm:h-5 mr-1.5 sm:mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #10b981; stroke-width: 2px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            @if($shiftIsHoliday)
                                <span class="text-xs sm:text-[15px] font-bold tracking-wide text-rose-200">Jadwal <span class="text-white mx-1">&bull;</span> {{ $shiftHolidayName }}</span>
                            @else
                                <span class="text-xs sm:text-[15px] font-bold tracking-wide">Shift <span style="color: #34d399;" class="mx-1">&bull;</span> {{ $shiftName }} <span class="text-emerald-100 font-semibold text-xs sm:text-sm">({{ $shiftJamMasuk }} - {{ $shiftJamPulang }} WIB &bull; Toleransi {{ $shiftToleransi }} Menit{{ $shiftLintasHari ? ' • Lintas Hari' : '' }})</span></span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <p class="hidden sm:block mt-5 max-w-2xl font-medium text-xs sm:text-[13px] leading-relaxed" style="color: #cbd5e1;">
                    Kehadiran Anda dicatat dengan aman menggunakan pengenalan wajah pintar dan deteksi lokasi GPS secara otomatis.
                </p>
            </div>
            
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        
        <!-- Left Column: Camera -->
        <div class="lg:col-span-2 space-y-3 sm:space-y-4">
            <!-- Account Info Header (Formal, Bersih, Profesional) -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between px-2 pt-0.5 text-xs gap-2">
                <div class="flex items-center space-x-2 text-slate-700 truncate">
                    <span class="w-2 h-2 rounded-full {{ $hasRegisteredFace ? 'bg-emerald-500' : 'bg-amber-500' }} shrink-0"></span>
                    <span class="text-slate-500 font-medium">Pegawai:</span>
                    <strong class="text-slate-900 font-bold truncate">{{ $employee ? $employee->full_name : 'Pegawai' }}</strong>
                    <span class="text-[10px] px-2 py-0.5 rounded-md font-semibold {{ $hasRegisteredFace ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-amber-50 text-amber-700 border border-amber-100' }} shrink-0">
                        {{ $hasRegisteredFace ? 'Biometrik Aktif' : 'Belum Terdaftar' }}
                    </span>
                </div>
                <div class="flex items-center space-x-3 shrink-0">
                    @if($hasRegisteredFace)
                        <button type="button" id="btn-re-register-face" class="text-xs font-semibold text-slate-500 hover:text-emerald-700 transition-colors cursor-pointer flex items-center space-x-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            <span>Perbarui Biometrik</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- Notification / Status Banner jika sudah absen atau di luar jadwal shift -->
            <div id="attendance-status-banner-container">
            @if($shiftIsHoliday && !$hasClockedIn)
                <div class="bg-rose-50 border border-rose-300 rounded-2xl p-3.5 sm:p-4 flex items-center justify-between text-slate-800 shadow-xs mb-1">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-rose-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center space-x-2">
                                <span class="text-xs sm:text-sm font-extrabold text-rose-950">Hari Ini Jadwal Libur (Off)</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                    {{ $shiftHolidayName }}
                                </span>
                            </div>
                            <p class="text-[11px] sm:text-xs text-slate-600 mt-0.5">
                                Berdasarkan jadwal Manajemen Shift, hari ini Anda tidak memiliki jadwal kerja aktif. Anda tidak perlu melakukan presensi masuk.
                            </p>
                        </div>
                    </div>
                </div>
            @elseif($isTooEarlyMasuk && !$hasClockedIn)
                <div id="shift-too-early-banner" class="bg-gradient-to-r from-amber-500/15 via-amber-400/10 to-amber-500/15 border border-amber-400/70 rounded-2xl p-3 sm:p-3.5 flex items-center justify-between text-slate-800 shadow-xs mb-1">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center space-x-2">
                                <span class="text-xs sm:text-sm font-extrabold text-amber-950">Belum Waktunya Masuk Kerja</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                    {{ $shiftName }} ({{ $shiftJamMasuk }} - {{ $shiftJamPulang }} WIB)
                                </span>
                            </div>
                            <p class="text-[11px] sm:text-xs text-slate-600 mt-0.5">
                                Presensi masuk baru dibuka mulai pukul <strong>{{ $shiftJamBuka }} WIB</strong> (1 jam sebelum jam shift). Silakan kembali saat jam presensi dibuka.
                            </p>
                        </div>
                    </div>
                    <div class="shrink-0 ml-2 hidden sm:block">
                        <span class="text-[10px] font-bold text-amber-800 bg-white/90 border border-amber-300 px-2.5 py-1 rounded-xl shadow-xs">
                            Buka: {{ $shiftJamBuka }} WIB
                        </span>
                    </div>
                </div>
            @elseif($isEndedMasuk && !$hasClockedIn)
                <div id="shift-ended-banner" class="bg-rose-50 border border-rose-300 rounded-2xl p-3 sm:p-3.5 flex items-center justify-between text-slate-800 shadow-xs mb-1">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-rose-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center space-x-2">
                                <span class="text-xs sm:text-sm font-extrabold text-rose-950">Jam Shift Telah Berakhir</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-900 border border-rose-300">
                                    {{ $shiftName }}
                                </span>
                            </div>
                            <p class="text-[11px] sm:text-xs text-slate-600 mt-0.5">
                                Jam operasional shift {{ $shiftName }} hari ini telah berakhir pada pukul <strong>{{ $shiftJamPulang }} WIB</strong>.
                            </p>
                        </div>
                    </div>
                </div>
            @endif
            @if($hasClockedIn && !$hasClockedOut)
                <div class="bg-gradient-to-r from-emerald-500/15 via-teal-500/10 to-emerald-500/15 border border-emerald-500/40 rounded-2xl p-3 sm:p-3.5 flex items-center justify-between text-slate-800 shadow-xs animate-in fade-in duration-300">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center space-x-2">
                                <span class="text-xs sm:text-sm font-extrabold text-emerald-950">Presensi Masuk Berhasil</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $todayAttendance->status == 'hadir' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-200' }}">
                                    {{ $todayAttendance->status == 'hadir' ? 'Tepat Waktu' : 'Terlambat' }}
                                </span>
                            </div>
                            <p class="text-[11px] sm:text-xs text-slate-600 truncate mt-0.5">
                                Tercatat pukul <strong>{{ $clockInTime }} WIB</strong>. Anda tinggal melakukan presensi pulang saat jam kerja berakhir.
                            </p>
                        </div>
                    </div>
                    <div class="shrink-0 ml-2 hidden sm:block">
                        <span class="inline-flex items-center text-[10px] font-bold text-emerald-700 bg-white/90 border border-emerald-200 px-2.5 py-1 rounded-xl shadow-xs">
                            Shift Aktif
                        </span>
                    </div>
                </div>
            @elseif($hasClockedIn && $hasClockedOut)
                <div class="bg-gradient-to-r from-emerald-600/15 via-teal-600/10 to-emerald-600/15 border border-emerald-500/40 rounded-2xl p-3 sm:p-4 flex items-center justify-between text-slate-800 shadow-xs animate-in fade-in duration-300">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-md">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-xs sm:text-sm font-extrabold text-emerald-950">Presensi Hari Ini Telah Lengkap!</h4>
                            <p class="text-[11px] sm:text-xs text-slate-600 mt-0.5">
                                Masuk: <strong>{{ $clockInTime }} WIB</strong> &bull; Pulang: <strong>{{ $clockOutTime }} WIB</strong>. Terima kasih atas kerja keras Anda hari ini!
                            </p>
                        </div>
                    </div>
                    <div class="shrink-0 ml-2">
                        <span class="text-[10px] sm:text-xs font-bold bg-emerald-600 text-white px-2.5 py-1 rounded-xl shadow-xs">
                            Selesai
                        </span>
                    </div>
                </div>
            @endif
            </div>

            <!-- Tabs in a container -->
            <div class="flex items-center bg-white rounded-full p-1 sm:p-1.5 gap-1.5 shadow-xs border border-slate-100 w-full">
                <button id="tab-masuk" style="{{ $hasClockedIn ? 'background-color: transparent; color: #475569;' : 'background-color: #0c6a46; color: #ffffff;' }}" class="flex-1 flex items-center justify-center py-2 sm:py-2.5 px-3 sm:px-4 rounded-full font-bold text-xs sm:text-[13.5px] shadow-sm transition-all cursor-pointer">
                    <!-- Login icon -->
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-4 h-4 sm:w-[18px] sm:h-[18px] mr-1.5 sm:mr-2 {{ $hasClockedIn ? 'text-slate-400' : 'text-white' }}" style="stroke-width: 2.2px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5h7a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-7m5-7H3m8-4l4 4l-4 4"></path>
                    </svg>
                    Presensi Masuk {{ $hasClockedIn ? '✓' : '' }}
                </button>
                <button id="tab-pulang" style="{{ ($hasClockedIn && !$hasClockedOut) ? 'background-color: #0c6a46; color: #ffffff;' : 'background-color: transparent; color: #475569;' }}" class="flex-1 flex items-center justify-center py-2 sm:py-2.5 px-3 sm:px-4 rounded-full font-bold text-xs sm:text-[13.5px] transition-all cursor-pointer">
                    <!-- Logout icon -->
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-4 h-4 sm:w-[18px] sm:h-[18px] mr-1.5 sm:mr-2 {{ ($hasClockedIn && !$hasClockedOut) ? 'text-white' : 'text-slate-400' }}" style="stroke-width: 2.2px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 5h-7a2 2 0 0 0 -2 2v10a2 2 0 0 0 2 2h7m-1-7h10m-4-4l4 4l-4 4"></path>
                    </svg>
                    Presensi Pulang {{ $hasClockedOut ? '✓' : '' }}
                </button>
            </div>

            <!-- Camera Viewport -->
            <div class="bg-slate-900 overflow-hidden relative shadow-lg h-[260px] sm:h-[420px] md:h-[480px] rounded-2xl sm:rounded-[24px] isolate">
                <video id="webcam" autoplay muted playsinline class="w-full h-full object-cover transform scale-x-[-1] bg-slate-900"></video>
                <div id="camera-overlay" class="absolute inset-0 bg-slate-900 flex flex-col items-center justify-center text-white z-30 transition-opacity duration-500">
                    <svg class="animate-spin h-8 w-8 sm:h-10 sm:w-10 mb-3 sm:mb-4 text-emerald-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <p class="font-bold tracking-widest text-xs sm:text-sm text-emerald-400">MENYIAPKAN KAMERA & BIOMETRIK...</p>
                </div>

                <!-- Anti-Spoofing 3D Liveness Status HUD -->
                <div id="liveness-hud" class="absolute top-3 left-3 z-20 flex items-center space-x-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold backdrop-blur-md transition-all duration-300 {{ ($userPreferences['anti_spoofing'] ?? true) ? 'bg-slate-900/85 text-amber-300 border border-amber-400/40 shadow-lg' : 'bg-slate-900/60 text-slate-400 border border-white/10' }}">
                    <span id="liveness-dot" class="w-2 h-2 rounded-full {{ ($userPreferences['anti_spoofing'] ?? true) ? 'bg-amber-400 animate-ping' : 'bg-slate-500' }}"></span>
                    <span id="liveness-text">{{ ($userPreferences['anti_spoofing'] ?? true) ? 'Anti-Spoofing: Menunggu Kedipan...' : 'Anti-Spoofing: Nonaktif' }}</span>
                </div>

                <!-- Presensi Wajah Otomatis Instant Countdown Overlay -->
                <div id="auto-presensi-overlay" class="hidden absolute inset-0 z-35 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm transition-all duration-300">
                    <div class="bg-slate-900/95 border border-emerald-500/70 rounded-2xl p-5 shadow-[0_20px_50px_rgba(0,0,0,0.8)] flex flex-col items-center text-white max-w-xs w-full ring-2 ring-emerald-500/30 text-center animate-pulse-gentle">
                        <div class="relative w-16 h-16 mb-2 flex items-center justify-center">
                            <svg class="w-16 h-16 transform -rotate-90" viewBox="0 0 36 36">
                                <path class="text-slate-800" stroke-width="3.5" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path id="auto-countdown-ring" class="text-emerald-400 transition-all duration-1000 ease-linear" stroke-dasharray="100, 100" stroke-dashoffset="0" stroke-width="3.5" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            </svg>
                            <span id="auto-countdown-num" class="absolute font-black text-2xl text-emerald-300 font-mono">3</span>
                        </div>
                        <div class="text-xs font-black text-emerald-400 uppercase tracking-wider mb-1 flex items-center space-x-1">
                            <svg class="w-3.5 h-3.5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path></svg>
                            <span>Presensi Otomatis Aktif</span>
                        </div>
                        <p class="text-[11px] text-slate-300 mb-4 leading-snug">Wajah sesuai & dalam radius kantor.<br>Mencatat kehadiran dalam sekejap...</p>
                        <button type="button" id="btn-cancel-autopresensi" class="w-full py-1.5 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-bold border border-slate-700 transition cursor-pointer">
                            Batalkan Otomatis
                        </button>
                    </div>
                </div>

                <!-- Alert Banner: Wajah Tertutup (Masker, Tangan, Kain, atau Penutup Lainnya) -->
                <div id="face-covered-banner" class="hidden absolute top-2.5 sm:top-4 inset-x-2.5 sm:inset-x-6 z-30 transition-all duration-300">
                    <div class="backdrop-blur-md bg-rose-950/90 border border-rose-500/60 rounded-xl sm:rounded-2xl p-2.5 sm:p-3.5 shadow-2xl flex items-center justify-between text-white animate-pulse">
                        <div class="flex items-center space-x-2.5 sm:space-x-3 min-w-0">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-rose-600/30 border border-rose-500/50 text-rose-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-[11px] sm:text-xs font-black text-rose-300 uppercase tracking-wider flex items-center space-x-1.5">
                                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping inline-block"></span>
                                    <span>Wajah Tertutup!</span>
                                </div>
                                <div class="text-[10px] sm:text-[12px] text-rose-100/95 font-medium truncate sm:whitespace-normal">
                                    Wajah ditutup masker/tangan/benda lain. Buka penutup wajah agar dapat presensi!
                                </div>
                            </div>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[9px] sm:text-[10px] font-bold bg-rose-500/30 text-rose-200 border border-rose-500/50">
                            Ditolak
                        </span>
                    </div>
                </div>

                <!-- Alert Banner: Wajah Tidak Cocok / Bukan Pemilik Akun -->
                <div id="face-alert-banner" class="hidden absolute top-2.5 sm:top-4 inset-x-2.5 sm:inset-x-6 z-30 transition-all duration-300">
                    <div class="backdrop-blur-md bg-rose-950/90 border border-rose-500/60 rounded-xl sm:rounded-2xl p-2.5 sm:p-3.5 shadow-2xl flex items-center justify-between text-white animate-pulse">
                        <div class="flex items-center space-x-2.5 sm:space-x-3 min-w-0">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-rose-600/30 border border-rose-500/50 text-rose-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-[11px] sm:text-xs font-black text-rose-300 uppercase tracking-wider flex items-center space-x-1.5">
                                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping inline-block"></span>
                                    <span>Wajah Tidak Cocok!</span>
                                </div>
                                <div class="text-[10px] sm:text-[12px] text-rose-100/95 font-medium truncate sm:whitespace-normal">
                                    Wajah tidak sesuai dengan akun <strong class="text-white">{{ $employee ? $employee->full_name : 'ini' }}</strong>. Wajib gunakan akun masing-masing!
                                </div>
                            </div>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[9px] sm:text-[10px] font-bold bg-rose-500/30 text-rose-200 border border-rose-500/50">
                            Ditolak
                        </span>
                    </div>
                </div>

                <!-- Notice Banner: Belum Mendaftarkan Wajah Biometrik -->
                <div id="face-unregistered-banner" class="{{ $hasRegisteredFace ? 'hidden' : '' }} absolute top-2.5 sm:top-4 inset-x-2.5 sm:inset-x-5 z-30 transition-all duration-300">
                    <div class="relative overflow-hidden backdrop-blur-xl bg-slate-900/90 border border-amber-500/30 rounded-2xl p-3 sm:p-4 shadow-[0_12px_36px_rgba(0,0,0,0.55)] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-white ring-1 ring-white/10">
                        <!-- Ambient gradient glow accent -->
                        <div class="absolute -top-10 -left-10 w-32 h-32 bg-amber-500/15 rounded-full blur-2xl pointer-events-none"></div>
                        <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-orange-500/15 rounded-full blur-2xl pointer-events-none"></div>

                        <div class="relative flex items-center space-x-3 min-w-0">
                            <!-- Premium Glowing Icon -->
                            <div class="relative w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-br from-amber-400/20 via-amber-500/15 to-orange-500/20 border border-amber-400/40 text-amber-300 flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(245,158,11,0.25)]">
                                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="absolute -top-0.5 -right-0.5 flex h-2.5 w-2.5">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-500"></span>
                                </span>
                            </div>

                            <div class="min-w-0">
                                <div class="flex items-center space-x-2">
                                    <span class="text-[11px] sm:text-xs font-black tracking-wider uppercase bg-gradient-to-r from-amber-300 to-amber-100 bg-clip-text text-transparent">
                                        Wajah Belum Terdaftar
                                    </span>
                                    <span class="px-1.5 py-0.5 text-[9px] font-bold rounded-md bg-amber-500/15 text-amber-300 border border-amber-500/30 uppercase tracking-widest hidden sm:inline-block">
                                        Perlu Tindakan
                                    </span>
                                </div>
                                <div class="text-[11px] sm:text-xs text-slate-300 font-medium leading-relaxed mt-0.5">
                                    Daftarkan biometrik wajah akun <strong class="text-white font-semibold underline decoration-amber-400/50 underline-offset-2">{{ $employee ? $employee->full_name : '' }}</strong> agar sistem dapat memvalidasi kehadiran Anda.
                                </div>
                            </div>
                        </div>

                        <!-- Action Button with glowing gradient -->
                        <div class="relative shrink-0 flex items-center w-full sm:w-auto">
                            <button type="button" id="btn-register-face" class="group relative w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-4 py-2 sm:py-2.5 rounded-xl bg-gradient-to-r from-amber-500 via-amber-400 to-orange-400 hover:from-amber-400 hover:to-orange-300 text-slate-950 font-black text-xs shadow-[0_4px_16px_rgba(245,158,11,0.35)] hover:shadow-[0_6px_20px_rgba(245,158,11,0.5)] active:scale-95 transition-all duration-200 cursor-pointer overflow-hidden">
                                <div class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                                <svg class="w-4 h-4 text-slate-950 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="tracking-wide">Daftarkan Wajah Saya</span>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Biometric 3D Wireframe Mesh & Corner Brackets Overlay Canvas (Sesuai Referensi Foto) -->
                <canvas id="biometric-mesh-canvas" class="absolute inset-0 w-full h-full pointer-events-none z-25"></canvas>
                <div id="face-scanner-box" class="hidden"></div>

                <!-- Bottom Metrics -->
                <div class="absolute bottom-2 sm:bottom-4 inset-x-0 flex justify-center z-20 pointer-events-none">
                    <div class="backdrop-blur-md rounded-lg px-2.5 py-1 sm:px-4 sm:py-2 flex items-center font-mono tracking-widest shadow-lg text-[9px] sm:text-[11px]" style="background-color: rgba(15, 23, 42, 0.85); border: 1px solid rgba(255,255,255,0.15);">
                        <span id="nodes-status" style="color: #34d399;">MENCARI WAJAH...</span>
                        <span class="mx-1.5 sm:mx-3 w-px h-3 bg-slate-600"></span>
                        <span id="depth-status" class="text-white">--</span>
                    </div>
                </div>
            </div>

            <!-- Checks -->
            <div class="bg-white rounded-xl sm:rounded-2xl p-2.5 sm:p-4 grid grid-cols-2 sm:grid-cols-4 gap-2 shadow-xs sm:shadow-sm border border-slate-100">
                <div id="check-light" class="flex items-center justify-center sm:justify-start text-[11px] sm:text-xs font-semibold text-blue-600 transition-colors py-1">
                    <svg class="animate-spin w-4 h-4 mr-2 shrink-0 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span class="leading-tight">Cahaya Cukup</span>
                </div>
                <div id="check-face" class="flex items-center justify-center sm:justify-start text-[11px] sm:text-xs font-semibold text-slate-400 transition-colors py-1">
                    <svg class="w-4 h-4 mr-2 shrink-0 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" stroke-width="2" stroke-dasharray="3 3"></circle></svg>
                    <span class="leading-tight">Wajah Sesuai</span>
                </div>
                <div id="check-mask" class="flex items-center justify-center sm:justify-start text-[11px] sm:text-xs font-semibold text-slate-400 transition-colors py-1">
                    <svg class="w-4 h-4 mr-2 shrink-0 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" stroke-width="2" stroke-dasharray="3 3"></circle></svg>
                    <span class="leading-tight">Wajah Terbuka</span>
                </div>
                <div id="check-liveness" class="flex items-center justify-center sm:justify-start text-[11px] sm:text-xs font-semibold text-slate-400 transition-colors py-1">
                    <svg class="w-4 h-4 mr-2 shrink-0 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" stroke-width="2" stroke-dasharray="3 3"></circle></svg>
                    <span class="leading-tight">Kedipkan Mata</span>
                </div>
            </div>

            <!-- Action Button -->
            <button id="btn-submit" class="w-full hover:bg-emerald-700 text-white font-bold py-3 sm:py-4 px-4 rounded-xl sm:rounded-2xl shadow-md sm:shadow-lg transition-all flex items-center justify-center text-sm sm:text-[17px] group text-center cursor-pointer active:scale-[0.99]" style="background-color: #10a365;">
                <!-- ID Badge Portrait Icon -->
                <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 sm:mr-3 group-hover:scale-110 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="stroke-width: 2px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V8a2 2 0 00-2-2h-4m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                </svg>
                <span id="btn-submit-text">Ambil Foto & Catat Kehadiran Masuk</span>
            </button>
        </div>

        <!-- Right Column: Location -->
        <div class="h-full">
            <!-- Validasi Sensor Card -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden h-full flex flex-col">
                <div class="p-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-xs sm:text-sm font-bold text-slate-800 leading-tight">Cek Lokasi GPS</h3>
                            <p class="text-slate-500 text-[10px] truncate mt-0.5">Mengecek posisi Anda di area kantor</p>
                        </div>
                    </div>
                    <div class="bg-emerald-50 text-emerald-700 font-bold px-2.5 py-1 rounded-full border border-emerald-200/90 text-[10px] whitespace-nowrap shrink-0 shadow-2xs">
                        Sinyal GPS Bagus
                    </div>
                </div>

                <div class="p-5 flex flex-col flex-1 gap-5">
                    <!-- Status Radius Box -->
                    <?php $setting = \App\Models\Setting::first(); ?>
                    <div id="status-radius-box" class="border rounded-2xl p-3.5 sm:p-4 flex items-start gap-3 relative overflow-hidden transition-all duration-300 shrink-0" style="background-color: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                        <div class="absolute right-0 top-0 w-24 h-24 bg-emerald-100 rounded-full blur-2xl -mr-10 -mt-10 opacity-60 pointer-events-none"></div>
                        
                        <div id="status-radius-icon-box" class="w-9 h-9 rounded-xl bg-white border border-emerald-200 flex items-center justify-center shrink-0 shadow-xs z-10">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </div>
                        <div class="z-10 min-w-0 flex-1">
                            <h4 id="status-radius-title" class="text-xs sm:text-sm font-bold text-emerald-800 leading-snug">Menghitung Jarak...</h4>
                            <p id="status-radius-jarak" class="text-slate-600 text-[11px] mt-0.5 leading-tight">Mencari sinyal GPS...</p>
                            <p class="text-slate-400 text-[10px] mt-1 leading-tight">Batas radius kantor: {{ $setting->radius_toleransi ?? 500 }}m</p>
                        </div>
                        <div class="z-10 shrink-0 flex items-center">
                            <span class="inline-flex items-center gap-1 bg-emerald-100/90 text-emerald-800 text-[10px] font-bold px-2 py-1 rounded-lg border border-emerald-200/80 shadow-2xs whitespace-nowrap">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Akurasi Bagus
                            </span>
                        </div>
                    </div>

                    <!-- Location Details -->
                    <div class="space-y-3 pt-1 shrink-0 text-xs">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-slate-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <div class="min-w-0 flex-1">
                                <h5 class="text-xs font-bold text-slate-800">{{ $setting->nama_kantor ?? 'CV Akses Digital' }}</h5>
                                <p class="text-slate-500 mt-0.5 text-[11px] leading-relaxed">Jl. Tuparev, Kedawung, Cirebon, Jawa Barat 45153</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center text-slate-500 shrink-0">
                                <svg class="w-4 h-4 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path></svg>
                                Internet Aktif:
                            </div>
                            <span id="network-status" class="font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded text-[11px] truncate text-right">Mendeteksi Jaringan...</span>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center text-slate-500 shrink-0">
                                <svg class="w-4 h-4 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                Keamanan Data:
                            </div>
                            <span class="font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded text-[11px] whitespace-nowrap">Aman & Rahasia</span>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center text-slate-500 shrink-0">
                                <svg class="w-4 h-4 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Shift Aktif:
                            </div>
                            <span class="font-semibold px-2 py-0.5 rounded-lg text-[10.5px] shadow-2xs text-white max-w-[210px] truncate text-right" style="background-color: {{ $pengaturan_absensi['warna_shift'] ?? '#10b981' }}">
                                {{ $pengaturan_absensi['nama_shift'] ?? 'Reguler' }} ({{ substr($pengaturan_absensi['jam_masuk'] ?? '08:00', 0, 5) }} - {{ substr($pengaturan_absensi['jam_pulang'] ?? '16:00', 0, 5) }})
                            </span>
                        </div>
                        @if(!empty($pengaturan_absensi['toleransi_menit']))
                        <div class="flex items-center justify-between gap-2 text-[11px] text-slate-500">
                            <span class="text-slate-400">Toleransi Masuk:</span>
                            <span class="font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100">
                                {{ $pengaturan_absensi['toleransi_menit'] }} Menit
                            </span>
                        </div>
                        @endif
                    </div>

                    <!-- Small Map Viewport -->
                    <div class="bg-slate-100 rounded-xl border border-slate-200 overflow-hidden relative flex-1 min-h-[150px]" id="mini-map" 
                         data-lat="{{ $pengaturan_absensi['kantor_lat'] ?? ($setting->kantor_lat ?? -6.7103637) }}" 
                         data-lng="{{ $pengaturan_absensi['kantor_lng'] ?? ($setting->kantor_lng ?? 108.5430765) }}" 
                         data-radius="{{ $pengaturan_absensi['radius_toleransi'] ?? ($setting->radius_toleransi ?? 500) }}"
                         data-jam-masuk="{{ $pengaturan_absensi['jam_masuk'] ?? ($setting->jam_masuk ?? '08:00:00') }}"
                         data-jam-pulang="{{ $pengaturan_absensi['jam_pulang'] ?? ($setting->jam_pulang ?? '16:00:00') }}"
                         data-jam-buka-masuk="{{ $pengaturan_absensi['jam_buka_masuk'] ?? '07:00:00' }}"
                         data-nama-shift="{{ $pengaturan_absensi['nama_shift'] ?? 'Reguler' }}"
                         data-toleransi-menit="{{ $shiftToleransi }}"
                         data-lintas-hari="{{ !empty($pengaturan_absensi['lintas_hari']) ? '1' : '0' }}"
                         data-is-holiday="{{ !empty($pengaturan_absensi['is_holiday']) ? '1' : '0' }}"
                         data-holiday-name="{{ $pengaturan_absensi['holiday_name'] ?? '' }}">
                        <div class="absolute bottom-2 left-2 right-2 bg-white/90 backdrop-blur border border-slate-200 rounded-lg p-2 font-mono text-slate-700 flex items-center shadow-sm" style="z-index: 400; font-size: 10px;">
                            <svg class="w-3.5 h-3.5 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            Koordinat: -6.2088° S, 106.8206° E
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <!-- Metrik Performa Mingguan -->
    <div class="pt-6 border-t border-slate-200">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-3">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-slate-800">Metrik Performa & Rekapitulasi Presensi Mingguan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Kepatuhan kehadiran, ketepatan waktu, dan riwayat lokasi terverifikasi</p>
            </div>
            <div class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-3 py-1.5 rounded-full border border-emerald-100 self-start sm:self-auto">
                Bulan {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('F Y') }}
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
            <!-- Metric 1 -->
            <div class="bg-white rounded-[24px] border border-slate-100 p-5 shadow-sm flex items-center justify-between relative overflow-hidden">
                <div class="z-10">
                    <p class="font-bold text-slate-400 tracking-widest uppercase mb-2" style="font-size: 10px;">Tingkat Kehadiran</p>
                    <div class="text-3xl font-bold text-slate-800 mb-2">{{ $metrics['tingkat_kehadiran'] ?? 0 }}%</div>
                    <p class="{{ ($metrics['tepat_waktu'] ?? true) ? 'text-emerald-600' : 'text-red-500' }} font-medium flex items-center" style="font-size: 11px;">
                        @if($metrics['tepat_waktu'] ?? true)
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Tepat Waktu • 0 Terlambat
                        @else
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ $metrics['terlambat_count'] ?? 0 }} Kali Terlambat
                        @endif
                    </p>
                </div>
                <div class="w-12 h-12 rounded-full border-2 border-emerald-500 text-emerald-600 flex items-center justify-center z-10 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                </div>
            </div>

            <!-- Metric 2 -->
            <div class="bg-white rounded-[24px] border border-slate-100 p-5 shadow-sm flex items-center justify-between relative overflow-hidden">
                <div class="z-10">
                    <p class="font-bold text-slate-400 tracking-widest uppercase mb-2" style="font-size: 10px;">Lokasi Sesuai</p>
                    <div class="text-3xl font-bold text-slate-800 mb-2">{{ $metrics['kepatuhan_biometrik'] ?? 100 }}%</div>
                    <p class="text-emerald-600 font-medium flex items-center" style="font-size: 11px;">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Akurat & Valid
                    </p>
                </div>
                <div class="w-12 h-12 rounded-full border-2 border-emerald-500 text-emerald-600 flex items-center justify-center z-10 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path></svg>
                </div>
            </div>

            <!-- Metric 3 -->
            <div class="bg-white rounded-[24px] border border-slate-100 p-5 shadow-sm flex items-center justify-between relative overflow-hidden">
                <div class="z-10">
                    <p class="font-bold text-slate-400 tracking-widest uppercase mb-2" style="font-size: 10px;">Total Jam Kerja Mingguan</p>
                    <div class="text-3xl font-bold text-slate-800 mb-2">{{ $metrics['jam_kerja'] ?? 0 }} <span class="text-xl">Jam</span></div>
                    <p class="text-slate-500 font-medium flex items-center" style="font-size: 11px;">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Target Mingguan: 40 Jam
                    </p>
                </div>
                <div class="w-12 h-12 rounded-full border-2 border-slate-300 text-slate-500 flex items-center justify-center z-10 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </div>

        <!-- History Card Wrapper -->
        <div class="bg-white rounded-[24px] border border-slate-100 p-4 sm:p-6 shadow-sm mb-6">
            <!-- History Title -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-5 gap-2">
                <h4 class="text-sm font-bold text-slate-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="stroke-width: 2.5px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Riwayat Presensi 3 Hari Terakhir
                </h4>
                <span class="text-slate-500 text-[11px]">Data disinkronkan dengan server pusat HRIS</span>
            </div>

            <!-- History List -->
            <div id="attendance-history-list" class="space-y-4">
                @forelse($attendances as $att)
                @php
                    $durasi = "Belum Selesai";
                    if($att->clock_in_time && $att->clock_out_time) {
                        $in = \Carbon\Carbon::parse($att->clock_in_time);
                        $out = \Carbon\Carbon::parse($att->clock_out_time);
                        $diff = $in->diff($out);
                        $durasi = $diff->h . " Jam " . $diff->i . " Mnt";
                    }
                @endphp

                <!-- Mobile Card View (< sm: 100% rapi & terstruktur) -->
                <div class="block sm:hidden bg-slate-50 border border-slate-100 rounded-2xl p-3.5 space-y-3">
                    <!-- Header: Avatar + Tanggal + Status Badge -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2.5 min-w-0">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shadow-xs border border-emerald-200 shrink-0">
                                {{ substr($employee?->full_name ?? 'Pegawai', 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <h5 class="font-bold text-slate-800 text-xs truncate leading-snug">
                                    {{ \Carbon\Carbon::parse($att->date)->locale('id')->translatedFormat('l, d F Y') }}
                                </h5>
                                <div class="flex items-center text-emerald-600 text-[10px] font-medium mt-0.5">
                                    <svg class="w-3 h-3 mr-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    GPS Terverifikasi ({{ $att->clock_in_distance ? round($att->clock_in_distance) : 0 }}m)
                                </div>
                            </div>
                        </div>
                        <div class="shrink-0 ml-2">
                            @if($att->status == 'hadir')
                                <span class="bg-emerald-100/70 text-emerald-700 font-bold px-2 py-0.5 rounded-full text-[10px] border border-emerald-200/60 inline-flex items-center">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                    Tepat Waktu
                                </span>
                            @else
                                <span class="bg-amber-100/70 text-amber-700 font-bold px-2 py-0.5 rounded-full text-[10px] border border-amber-200/60 inline-flex items-center">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                                    Terlambat
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Grid 3 Kolom Jam Masuk, Pulang, dan Durasi -->
                    <div class="bg-white rounded-xl border border-slate-200/60 p-2.5 grid grid-cols-3 divide-x divide-slate-100 text-center shadow-xs">
                        <div class="px-1">
                            <span class="text-[9.5px] font-semibold text-slate-400 block tracking-tight">Jam Masuk</span>
                            <span class="text-xs font-bold text-slate-800 mt-0.5 block">
                                {{ $att->clock_in_time ? substr($att->clock_in_time, 0, 5) : '--:--' }}
                                <span class="text-[8.5px] font-normal text-slate-400">WIB</span>
                            </span>
                        </div>
                        <div class="px-1">
                            <span class="text-[9.5px] font-semibold text-slate-400 block tracking-tight">Jam Pulang</span>
                            <span class="text-xs font-bold text-slate-800 mt-0.5 block">
                                {{ $att->clock_out_time ? substr($att->clock_out_time, 0, 5) : '--:--' }}
                                <span class="text-[8.5px] font-normal text-slate-400">WIB</span>
                            </span>
                        </div>
                        <div class="px-1">
                            <span class="text-[9.5px] font-semibold text-slate-400 block tracking-tight">Durasi Kerja</span>
                            <span class="text-xs font-bold {{ $att->clock_in_time && $att->clock_out_time ? 'text-emerald-600' : 'text-amber-600' }} mt-0.5 block truncate">
                                {{ $durasi }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Desktop View (sm and up: 100% persis tampilan asli desktop) -->
                <div class="hidden sm:flex bg-slate-50 rounded-[18px] p-4 flex-col sm:flex-row sm:items-center justify-between gap-4 transition-colors">
                    <div class="flex items-center space-x-4">
                        <div class="w-11 h-11 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-lg shadow-sm border border-emerald-200">
                            {{ substr($employee?->full_name ?? 'Pegawai', 0, 1) }}
                        </div>
                        <div>
                            <div class="flex items-center space-x-3 mb-1">
                                <h5 class="font-bold text-slate-800 text-sm">{{ \Carbon\Carbon::parse($att->date)->locale('id')->translatedFormat('l, d F Y') }}</h5>
                                @if($att->status == 'hadir')
                                    <span class="bg-emerald-100/50 text-emerald-700 font-bold px-2.5 py-0.5 rounded-full" style="font-size: 10px;">Tepat Waktu</span>
                                @else
                                    <span class="bg-amber-100/50 text-amber-700 font-bold px-2.5 py-0.5 rounded-full" style="font-size: 10px;">Terlambat</span>
                                @endif
                            </div>
                            <div class="text-slate-500" style="font-size: 11px;">
                                Masuk: <b class="text-slate-700">{{ $att->clock_in_time ? substr($att->clock_in_time, 0, 5) : '--:--' }} WIB</b> &nbsp;•&nbsp; 
                                Pulang: <b class="text-slate-700">{{ $att->clock_out_time ? substr($att->clock_out_time, 0, 5) : '--:--' }} WIB</b> &nbsp;•&nbsp; 
                                <span class="text-emerald-600">GPS Terverifikasi ({{ $att->clock_in_distance ? round($att->clock_in_distance) : 0 }}m)</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="inline-block bg-emerald-50 text-emerald-700 text-[11px] font-bold px-3 py-1.5 rounded-full border border-emerald-100/50">
                            Durasi: {{ $durasi }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-slate-500 font-medium">Belum ada riwayat presensi bulan ini.</p>
                </div>
                @endforelse
            </div>
        </div>


    </div>
</div>

<style>
@keyframes scan {
    0%, 100% { top: 0%; opacity: 0; }
    10% { opacity: 1; }
    90% { opacity: 1; }
    50% { top: 100%; opacity: 1; }
}

/* ── Biometric Overlay Canvas (Hardware-Accelerated 60 FPS) ── */
#biometric-mesh-canvas {
    will-change: transform;
    pointer-events: none;
    z-index: 25;
}

/* Shake Animation when blocked/ngeyel */
@keyframes shakeBox {
    0%, 100% { margin-left: 0; }
    20%, 60% { margin-left: -10px; }
    40%, 80% { margin-left: 10px; }
}
/* GPU-Accelerated Ultra-Smooth Spinner (60-120fps hardware composited, zero stutter) */
.gpu-spinner {
    display: inline-block;
    width: 15px;
    height: 15px;
    margin-right: 8px;
    flex-shrink: 0;
    border: 2.5px solid rgba(37, 99, 235, 0.2);
    border-top-color: #2563eb;
    border-radius: 50%;
    animation: gpu-spin 0.75s linear infinite;
    will-change: transform;
    transform: translateZ(0);
}
@keyframes gpu-spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<!-- Local Vendor Libraries for Instant Offline Loading (No External CDN Latency) -->
<link rel="stylesheet" href="{{ asset('vendor/leaflet.css') }}" />
<script src="{{ asset('vendor/leaflet.js') }}"></script>
<script src="{{ asset('vendor/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('vendor/face-api.min.js') }}"></script>

<!-- Biometric Information Bridge -->
<script>
    window.EMPLOYEE_BIOMETRIC = {
        id: {{ $employee ? $employee->id : 'null' }},
        name: @json($employee ? $employee->full_name : 'Pegawai'),
        photoUrl: @json($registeredPhotoUrl),
        descriptor: @json($registeredDescriptor),
        hasRegisteredFace: {{ $hasRegisteredFace ? 'true' : 'false' }},
        preferences: @json($userPreferences),
        todayAttendance: @json($todayAttendanceData),
        shift: @json($pengaturan_absensi),
        isHoliday: {{ $shiftIsHoliday ? 'true' : 'false' }},
        holidayName: @json($shiftHolidayName),
        isTooEarlyMasuk: {{ $isTooEarlyMasuk ? 'true' : 'false' }},
        isEndedMasuk: {{ $isEndedMasuk ? 'true' : 'false' }}
    };

</script>

<!-- Aplikasi Utama JS -->
<script src="{{ asset('js/absensi.js?v=optimized_' . (file_exists(public_path('js/absensi.js')) ? filemtime(public_path('js/absensi.js')) : time())) }}"></script>

@endsection
