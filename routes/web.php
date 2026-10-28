<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\DivisiController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\RekapAbsensiController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\ShiftSwapController;
use App\Http\Controllers\TwoFactorController;
use App\Models\Agenda;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Schedule;
use App\Models\Setting;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

Route::get('/', function () {
    return view('login.index');
})->name('login');

Route::post('/login', [LoginController::class, 'authenticate']);
Route::get('/login/2fa', [LoginController::class, 'showTwoFactorForm'])->name('login.2fa');
Route::post('/login/2fa', [LoginController::class, 'verifyTwoFactor'])->name('login.2fa.verify');
Route::post('/login/2fa/cancel', [LoginController::class, 'cancelTwoFactor'])->name('login.2fa.cancel');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    $employee = Employee::where('email', auth()->user()->email)->first();
    $todayAttendance = null;
    $monthlyAttendances = collect();
    $daysPresent = 0;
    $lateCount = 0;
    $ontimeCount = 0;
    $totalHoursWorked = 0;
    $totalWorkDaysInMonth = 22;
    $workDaysElapsed = 1;
    $attendanceRate = 0;
    $currentPayroll = null;

    if ($employee) {
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', date('Y-m-d'))
            ->first();

        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        $monthlyAttendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->get();

        $daysPresent = $monthlyAttendances->count();
        $lateCount = $monthlyAttendances->where('status', 'terlambat')->count();
        $ontimeCount = $monthlyAttendances->where('status', 'hadir')->count();

        // Hari kerja bulan ini
        $totalWorkDaysInMonth = Carbon::now()->startOfMonth()->diffInDaysFiltered(function (Carbon $date) {
            return ! $date->isWeekend();
        }, Carbon::now()->endOfMonth());
        if ($totalWorkDaysInMonth == 0) {
            $totalWorkDaysInMonth = 22;
        }

        $workDaysElapsed = Carbon::now()->startOfMonth()->diffInDaysFiltered(function (Carbon $date) {
            return ! $date->isWeekend();
        }, Carbon::now());
        if ($workDaysElapsed == 0) {
            $workDaysElapsed = 1;
        }

        $attendanceRate = $totalWorkDaysInMonth > 0 ? round(($daysPresent / $totalWorkDaysInMonth) * 100) : 0;

        // Hitung akumulasi jam kerja murni dari database attendance
        $totalMinutesWorked = 0;
        foreach ($monthlyAttendances as $att) {
            if ($att->clock_in_time && $att->clock_out_time) {
                $in = Carbon::parse($att->clock_in_time);
                $out = Carbon::parse($att->clock_out_time);
                $totalMinutesWorked += max(0, $out->diffInMinutes($in));
            } elseif ($att->clock_in_time && $att->date == Carbon::today()->toDateString()) {
                $in = Carbon::parse($att->clock_in_time);
                $now = Carbon::now();
                if ($now->greaterThan($in)) {
                    $totalMinutesWorked += $in->diffInMinutes($now);
                }
            }
        }
        $totalHoursWorked = round($totalMinutesWorked / 60, 1);

        $currentPayroll = Payroll::where('employee_id', $employee->id)
            ->orderBy('period_end', 'desc')
            ->first();

        // Deteksi Shift Kerja Terjadwal Hari Ini
        $scheduleToday = Schedule::with('shift')
            ->where('employee_id', $employee->id)
            ->where('date', Carbon::today()->toDateString())
            ->first();

        $activeShift = null;
        if ($scheduleToday && $scheduleToday->shift) {
            $activeShift = $scheduleToday->shift;
        } elseif ($employee->default_shift_id) {
            $activeShift = Shift::find($employee->default_shift_id);
        }
    } else {
        $scheduleToday = null;
        $activeShift = null;
    }
    $setting = Setting::first();
    $currentTime = Carbon::now()->format('H:i:s');
    $todayAgendas = Agenda::whereDate('tanggal', Carbon::today())
        ->where(function ($q) use ($currentTime) {
            $q->whereNull('waktu_selesai')
                ->orWhere('waktu_selesai', '>=', $currentTime);
        })
        ->orderBy('waktu_mulai', 'asc')
        ->get();

    return view('dashboard.index', compact(
        'employee',
        'todayAttendance',
        'setting',
        'activeShift',
        'scheduleToday',
        'todayAgendas',
        'monthlyAttendances',
        'daysPresent',
        'lateCount',
        'ontimeCount',
        'totalWorkDaysInMonth',
        'workDaysElapsed',
        'attendanceRate',
        'totalHoursWorked',
        'currentPayroll'
    ));
})->middleware('auth')->name('dashboard');

Route::get('/pegawai', [EmployeeController::class, 'index'])->name('pegawai.index')->middleware('auth');
Route::get('/pegawai/export', [EmployeeController::class, 'export'])->name('pegawai.export')->middleware('auth');
Route::get('/pegawai/create', [EmployeeController::class, 'create'])->name('pegawai.create')->middleware('auth');
Route::post('/pegawai', [EmployeeController::class, 'store'])->name('pegawai.store')->middleware('auth');
Route::get('/pegawai/{id}/edit', [EmployeeController::class, 'edit'])->name('pegawai.edit')->middleware('auth');
Route::put('/pegawai/{id}', [EmployeeController::class, 'update'])->name('pegawai.update')->middleware('auth');
Route::delete('/pegawai/{id}', [EmployeeController::class, 'destroy'])->name('pegawai.destroy')->middleware('auth');

Route::middleware('auth')->controller(LeaveRequestController::class)->group(function () {
    Route::get('/cuti', 'index')->name('cuti.index');
    Route::get('/cuti/kelola', 'kelola')->name('cuti.kelola');
    Route::get('/cuti/export', 'export')->name('cuti.export');
    Route::post('/cuti', 'store')->name('cuti.store');
    Route::patch('/cuti/{leave}/setujui', 'approve')->name('cuti.approve');
    Route::patch('/cuti/{leave}/tolak', 'reject')->name('cuti.reject');
    Route::patch('/cuti/{leave}/reset', 'resetStatus')->name('cuti.reset');
    Route::delete('/cuti/{leave}', 'destroy')->name('cuti.destroy');
});

Route::get('/penggajian', [PayrollController::class, 'index'])->name('penggajian.index')->middleware('auth');
Route::get('/penggajian/cetak/{id?}', [PayrollController::class, 'cetak'])->name('penggajian.cetak')->middleware('auth');

Route::get('/kalender', [ScheduleController::class, 'index'])->middleware('auth')->name('kalender');
Route::get('/kalender/cetak', [ScheduleController::class, 'cetak'])->middleware('auth')->name('kalender.cetak');
Route::get('/kalender/cetak-pengajuan', [ScheduleController::class, 'cetakPengajuan'])->middleware('auth')->name('kalender.cetak-pengajuan');
Route::post('/kalender/sync', [ScheduleController::class, 'sync'])->middleware('auth')->name('kalender.sync');
Route::get('/kalender/sync-google', [ScheduleController::class, 'syncGoogleCalendar'])->middleware('auth')->name('kalender.sync-google');
Route::get('/kalender/export-ics', [ScheduleController::class, 'exportIcs'])->middleware('auth')->name('kalender.export-ics');
Route::get('/kalender/feed.ics', [ScheduleController::class, 'exportIcs'])->name('kalender.feed');

// Agenda Kalender (Popup Topbar & Manajemen)
Route::middleware('auth')->group(function () {
    Route::get('/agenda/monthly', [AgendaController::class, 'getMonthly'])->name('agenda.monthly');
    Route::post('/agenda/store', [AgendaController::class, 'store'])->name('agenda.store');
    Route::delete('/agenda/{id}', [AgendaController::class, 'destroy'])->name('agenda.destroy');
});

Route::get('/absensi', function () {
    // Ambil pengaturan dari Database
    $setting = Setting::first();
    $pengaturan_absensi = [
        'nama_kantor' => $setting ? $setting->nama_kantor : 'Menara Astra Lt. 24',
        'kantor_lat' => $setting ? $setting->kantor_lat : -6.7103751,
        'kantor_lng' => $setting ? $setting->kantor_lng : 108.5429418,
        'radius_toleransi' => $setting ? $setting->radius_toleransi : 500,
        'jam_masuk' => $setting ? $setting->jam_masuk : '08:00:00',
        'jam_pulang' => $setting ? $setting->jam_pulang : '16:00:00',
    ];

    $employee = Employee::where('email', auth()->user()->email)->first();
    $attendances = collect();
    $todayAttendance = null;
    $metrics = [
        'tingkat_kehadiran' => 0,
        'tepat_waktu' => true,
        'terlambat_count' => 0,
        'kepatuhan_biometrik' => 100,
        'jam_kerja' => 0,
    ];

    if ($employee) {
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', Carbon::today()->toDateString())
            ->first();

        $attendances = Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->take(3)
            ->get();

        // Hitung total akumulasi jam kerja minggu ini
        $startOfWeek = Carbon::now()->startOfWeek()->format('Y-m-d');
        $endOfWeek = Carbon::now()->endOfWeek()->format('Y-m-d');

        $weeklyAttendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startOfWeek, $endOfWeek])
            ->whereNotNull('clock_in_time')
            ->whereNotNull('clock_out_time')
            ->get();

        $totalHours = 0;
        foreach ($weeklyAttendances as $att) {
            $in = Carbon::parse($att->clock_in_time);
            $out = Carbon::parse($att->clock_out_time);
            $totalHours += $out->diffInMinutes($in) / 60;
        }
        $metrics['jam_kerja'] = round($totalHours, 1);

        // Hitung tingkat kehadiran bulan berjalan
        $startOfMonth = Carbon::now()->startOfMonth()->format('Y-m-d');
        $endOfMonth = Carbon::now()->endOfMonth()->format('Y-m-d');

        $monthlyAttendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->get();

        // Hari kerja bulan ini sampai hari ini
        $totalWorkDays = Carbon::now()->startOfMonth()->diffInDaysFiltered(function (Carbon $date) {
            return ! $date->isWeekend();
        }, Carbon::now());
        if ($totalWorkDays == 0) {
            $totalWorkDays = 1;
        }

        $daysPresent = $monthlyAttendances->count();
        $metrics['tingkat_kehadiran'] = min(100, round(($daysPresent / $totalWorkDays) * 100));

        $lateCount = $monthlyAttendances->where('status', 'terlambat')->count();
        $metrics['tepat_waktu'] = $lateCount == 0;
        $metrics['terlambat_count'] = $lateCount;

        // Kepatuhan Biometrik / Geofence
        $radius = $setting ? $setting->radius_toleransi : 500;
        $outOfRadiusCount = $monthlyAttendances->filter(function ($att) use ($radius) {
            return $att->clock_in_distance > $radius;
        })->count();

        if ($daysPresent > 0) {
            $metrics['kepatuhan_biometrik'] = round((($daysPresent - $outOfRadiusCount) / $daysPresent) * 100, 1);
        }

        // Deteksi Shift Kerja Hari Ini
        $todayStr = Carbon::today()->toDateString();
        $yesterdayStr = Carbon::yesterday()->toDateString();

        $scheduleToday = Schedule::with('shift')
            ->where('employee_id', $employee->id)
            ->where('date', $todayStr)
            ->first();

        $activeShift = null;
        if ($scheduleToday && $scheduleToday->shift) {
            $activeShift = $scheduleToday->shift;
        } elseif ($employee->default_shift_id) {
            $activeShift = Shift::find($employee->default_shift_id);
        }

        // Cek apakah ada shift malam kemarin yang belum absen pulang
        $openOvernightAttendance = Attendance::with('shift')
            ->where('employee_id', $employee->id)
            ->where('date', $yesterdayStr)
            ->whereNotNull('clock_in_time')
            ->whereNull('clock_out_time')
            ->first();

        if ($openOvernightAttendance) {
            $yesterdaySchedule = Schedule::with('shift')
                ->where('employee_id', $employee->id)
                ->where('date', $yesterdayStr)
                ->first();

            if ($yesterdaySchedule && ($yesterdaySchedule->lintas_hari || ($yesterdaySchedule->shift && $yesterdaySchedule->shift->lintas_hari))) {
                $todayAttendance = $openOvernightAttendance;
                $activeShift = $yesterdaySchedule->shift ?? ($openOvernightAttendance->shift ?? $activeShift);
            }
        }

        if ($activeShift) {
            $pengaturan_absensi['nama_shift'] = $activeShift->nama_shift;
            $pengaturan_absensi['kode_shift'] = $activeShift->kode_shift;
            $pengaturan_absensi['jam_masuk'] = $activeShift->jam_masuk;
            $pengaturan_absensi['jam_pulang'] = $activeShift->jam_pulang;
            $pengaturan_absensi['toleransi_menit'] = $activeShift->toleransi_menit;
            $pengaturan_absensi['lintas_hari'] = $activeShift->lintas_hari;
            $pengaturan_absensi['warna_shift'] = $activeShift->warna;
        } else {
            $pengaturan_absensi['nama_shift'] = 'Reguler / Non-Shift';
            $pengaturan_absensi['kode_shift'] = 'REG';
            $pengaturan_absensi['toleransi_menit'] = 15;
            $pengaturan_absensi['lintas_hari'] = false;
            $pengaturan_absensi['warna_shift'] = '#0284c7';
        }
    }

    $preferences = auth()->user() ? auth()->user()->getNotificationPreferences() : [];

    return view('absensi.index', compact('pengaturan_absensi', 'employee', 'attendances', 'metrics', 'preferences', 'todayAttendance'));
})->middleware('auth')->name('absensi');

Route::post('/absensi/register-face', function (Request $request) {
    $employee = Employee::where('email', auth()->user()->email)->first();
    if (! $employee) {
        return response()->json(['success' => false, 'message' => 'Data pegawai tidak ditemukan.'], 404);
    }

    $descriptor = $request->descriptor;
    if (empty($descriptor) || ! is_array($descriptor) || count($descriptor) !== 128) {
        return response()->json([
            'success' => false,
            'message' => 'Data biometrik wajah tidak valid (harus 128 titik landmark biometrik).',
        ], 422);
    }

    // Jika biometrik sudah ada sebelumnya (perbarui wajah), wajibkan konfirmasi password akun demi keamanan industri
    if (! empty($employee->face_descriptor)) {
        if (! $request->filled('password') || ! Hash::check($request->password, auth()->user()->password)) {
            return response()->json([
                'success' => false,
                'need_password' => true,
                'message' => 'Password salah! Konfirmasi password diperlukan untuk memperbarui biometrik wajah.',
            ], 401);
        }
    }

    // Simpan descriptor wajah
    $employee->face_descriptor = json_encode($descriptor);

    // Simpan foto referensi biometrik wajah ke folder biometrics (JANGAN ubah foto profil resmi pegawai)
    if ($request->filled('face_photo')) {
        $photoData = $request->face_photo;
        if (preg_match('/^data:image\/(\w+);base64,/', $photoData, $type)) {
            $data = substr($photoData, strpos($photoData, ',') + 1);
            $type = strtolower($type[1]);
            $decoded = base64_decode($data);
            if ($decoded !== false) {
                if ($employee->face_photo && Storage::disk('public')->exists($employee->face_photo)) {
                    Storage::disk('public')->delete($employee->face_photo);
                }
                $filename = 'biometrics/face_'.$employee->id.'_'.time().'.'.$type;
                Storage::disk('public')->put($filename, $decoded);
                $employee->face_photo = $filename;
            }
        }
    }

    $employee->save();

    return response()->json([
        'success' => true,
        'message' => 'Wajah biometrik berhasil didaftarkan untuk akun '.$employee->full_name.'!',
        'face_photo_url' => $employee->face_photo ? Storage::url($employee->face_photo) : null,
        'photo_url' => $employee->photo ? Storage::url($employee->photo) : null,
    ]);
})->middleware('auth')->name('absensi.register-face');

Route::post('/absensi/reset-pulang-test', function () {
    $employee = Employee::where('email', auth()->user()?->email)->first();
    if ($employee) {
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', date('Y-m-d'))
            ->first();
        if ($todayAttendance) {
            $todayAttendance->update([
                'clock_out_time' => null,
                'overtime_hours' => 0.00,
            ]);
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Presensi pulang berhasil di-reset. Anda dapat menguji coba presensi pulang kembali.',
    ]);
})->middleware('auth')->name('absensi.reset-pulang-test');

Route::post('/absensi/store', function (Request $request) {
    $request->validate([
        'mode' => 'required|in:masuk,pulang',
        'lat' => 'required|numeric',
        'lng' => 'required|numeric',
        'face_verified' => 'required',
    ]);

    $employee = Employee::where('email', auth()->user()->email)->first();
    if (! $employee) {
        return response()->json(['success' => false, 'message' => 'Karyawan tidak ditemukan.'], 404);
    }

    // Validasi Wajah Terdaftar
    if (empty($employee->face_descriptor) && empty($employee->face_photo)) {
        return response()->json([
            'success' => false,
            'not_registered' => true,
            'message' => 'Akun Anda belum memiliki data biometrik wajah. Harap daftarkan wajah terlebih dahulu.',
        ], 422);
    }

    // Validasi Kesesuaian Wajah dengan Akun
    if (! $request->boolean('face_verified')) {
        return response()->json([
            'success' => false,
            'unrecognized' => true,
            'message' => 'Presensi ditolak! Wajah tidak dikenali atau tidak sesuai dengan akun Anda ('.$employee->full_name.'). Harap gunakan akun masing-masing.',
        ], 403);
    }

    $setting = Setting::first();
    $kantorLat = $setting ? (float) $setting->kantor_lat : -6.7103751;
    $kantorLng = $setting ? (float) $setting->kantor_lng : 108.5429418;
    $maxRadius = $setting ? (int) $setting->radius_toleransi : 500;

    $lat = (float) $request->lat;
    $lng = (float) $request->lng;

    // Hitung jarak sebenarnya di server menggunakan rumus Haversine (Anti-Bypass Geofence)
    $dLat = deg2rad($lat - $kantorLat);
    $dLng = deg2rad($lng - $kantorLng);
    $a = sin($dLat / 2) * sin($dLat / 2) +
         cos(deg2rad($kantorLat)) * cos(deg2rad($lat)) *
         sin($dLng / 2) * sin($dLng / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    $distance = (int) round(6371000 * $c);

    // Validasi Geofencing ketat di Server
    if ($distance > $maxRadius) {
        return response()->json([
            'success' => false,
            'out_of_radius' => true,
            'distance' => $distance,
            'max_radius' => $maxRadius,
            'message' => "Presensi ditolak! Anda berada di luar radius kantor ({$distance} meter dari kantor, batas maksimal {$maxRadius} meter).",
        ], 422);
    }

    $today = date('Y-m-d');
    $mode = $request->mode; // 'masuk' atau 'pulang'
    $time = date('H:i:s');

    // Simpan snapshot saat absen jika ada
    $attendancePhotoUrl = null;
    if ($request->filled('snapshot')) {
        $snapshot = $request->snapshot;
        if (preg_match('/^data:image\/(\w+);base64,/', $snapshot, $type)) {
            $data = substr($snapshot, strpos($snapshot, ',') + 1);
            $type = strtolower($type[1]);
            $decoded = base64_decode($data);
            if ($decoded !== false) {
                $filename = 'attendances/'.$employee->id.'_'.$mode.'_'.date('Ymd_His').'.'.$type;
                Storage::disk('public')->put($filename, $decoded);
                $attendancePhotoUrl = $filename;
            }
        }
    }

    // Deteksi Jadwal Shift Kerja Hari Ini
    $yesterday = date('Y-m-d', strtotime('-1 day'));

    $scheduleToday = Schedule::with('shift')
        ->where('employee_id', $employee->id)
        ->where('date', $today)
        ->first();

    $activeShift = null;
    if ($scheduleToday && $scheduleToday->shift) {
        $activeShift = $scheduleToday->shift;
    } elseif ($employee->default_shift_id) {
        $activeShift = Shift::find($employee->default_shift_id);
    }

    $jamMasuk = $activeShift ? $activeShift->jam_masuk : ($setting ? $setting->jam_masuk : '08:00:00');
    $jamPulang = $activeShift ? $activeShift->jam_pulang : ($setting ? $setting->jam_pulang : '16:00:00');
    $toleransiMenit = $activeShift ? (int) $activeShift->toleransi_menit : 15;
    $isLintasHari = $activeShift ? (bool) $activeShift->lintas_hari : false;
    $shiftName = $activeShift ? $activeShift->nama_shift : 'Reguler';
    $shiftId = $activeShift ? $activeShift->id : null;

    if ($mode === 'masuk') {
        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        if ($attendance) {
            $clockInFormatted = date('H:i', strtotime($attendance->clock_in_time));

            return response()->json([
                'success' => false,
                'already_clocked_in' => true,
                'message' => "Anda sudah melakukan presensi masuk hari ini pada pukul {$clockInFormatted} WIB.",
            ]);
        }

        // Karyawan hadir tepat waktu jika datang sebelum atau tepat batas toleransi masuk
        $jamMasukStr = strlen($jamMasuk) === 5 ? $jamMasuk.':00' : $jamMasuk;
        $jamMasukCarbon = Carbon::createFromFormat('H:i:s', $jamMasukStr);
        $batasToleransi = $jamMasukCarbon->copy()->addMinutes($toleransiMenit)->format('H:i:s');
        $status = ($time > $batasToleransi) ? 'terlambat' : 'hadir';

        Attendance::create([
            'employee_id' => $employee->id,
            'shift_id' => $shiftId,
            'shift_name' => $shiftName,
            'date' => $today,
            'clock_in_time' => $time,
            'clock_in_lat' => $lat,
            'clock_in_long' => $lng,
            'clock_in_distance' => $distance,
            'clock_in_photo_url' => $attendancePhotoUrl,
            'status' => $status,
        ]);

        $infoShift = " ({$shiftName})";
        if ($status === 'terlambat') {
            $menitTelat = Carbon::parse($time)->diffInMinutes($jamMasukCarbon);
            $msg = "Presensi masuk{$infoShift} tercatat (Terlambat {$menitTelat} menit).";
        } else {
            $msg = "Presensi masuk{$infoShift} berhasil dicatat tepat waktu.";
        }

        return response()->json([
            'success' => true,
            'message' => $msg,
            'status' => $status,
            'shift_name' => $shiftName,
            'clock_in_time' => substr($time, 0, 5),
        ]);
    } else {
        // Cek apakah ada shift malam kemarin yang belum absen pulang
        $openOvernightAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $yesterday)
            ->whereNotNull('clock_in_time')
            ->whereNull('clock_out_time')
            ->first();

        if ($openOvernightAttendance) {
            $yesterdaySchedule = Schedule::with('shift')
                ->where('employee_id', $employee->id)
                ->where('date', $yesterday)
                ->first();

            if ($yesterdaySchedule && ($yesterdaySchedule->lintas_hari || ($yesterdaySchedule->shift && $yesterdaySchedule->shift->lintas_hari))) {
                $nightShiftJamPulang = $yesterdaySchedule->shift ? $yesterdaySchedule->shift->jam_pulang : '07:00:00';
                $nightJamPulangClean = strlen($nightShiftJamPulang) === 5 ? $nightShiftJamPulang.':00' : $nightShiftJamPulang;
                $nightPulangCarbon = Carbon::createFromFormat('H:i:s', $nightJamPulangClean);
                $clockOutCarbon = Carbon::createFromFormat('H:i:s', $time);
                $overtimeHours = 0;
                if ($clockOutCarbon->gt($nightPulangCarbon)) {
                    $diffMinutes = abs($clockOutCarbon->diffInMinutes($nightPulangCarbon));
                    if ($diffMinutes >= 60) {
                        $overtimeHours = (int) floor($diffMinutes / 60);
                    }
                }

                $openOvernightAttendance->update([
                    'clock_out_time' => $time,
                    'overtime_hours' => $overtimeHours,
                    'clock_out_lat' => $lat,
                    'clock_out_long' => $lng,
                    'clock_out_distance' => $distance,
                    'clock_out_photo_url' => $attendancePhotoUrl ?: $openOvernightAttendance->clock_out_photo_url,
                ]);

                $msg = $overtimeHours >= 1
                    ? 'Presensi pulang Shift Malam (lintas hari) berhasil dicatat pukul '.substr($time, 0, 5)." WIB. Melebihi batas jam kerja, otomatis terhitung lembur {$overtimeHours} jam."
                    : 'Presensi pulang Shift Malam (lintas hari) berhasil dicatat. Selamat beristirahat!';

                return response()->json([
                    'success' => true,
                    'message' => $msg,
                    'clock_out_time' => substr($time, 0, 5),
                    'status' => $openOvernightAttendance->status,
                    'overtime_hours' => $overtimeHours,
                    'is_overtime' => $overtimeHours >= 1,
                ]);
            }
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        if (! $attendance) {
            return response()->json(['success' => false, 'message' => 'Anda belum presensi masuk hari ini.']);
        }
        if ($attendance->clock_out_time) {
            $clockOutFormatted = date('H:i', strtotime($attendance->clock_out_time));

            return response()->json([
                'success' => false,
                'already_clocked_out' => true,
                'message' => "Anda sudah melakukan presensi pulang hari ini pada pukul {$clockOutFormatted} WIB.",
            ]);
        }

        // Jika bukan shift lintas hari, periksa batas jam pulang
        if (! $isLintasHari && $time < $jamPulang) {
            $jamPulangFormatted = date('H:i', strtotime($jamPulang));

            return response()->json([
                'success' => false,
                'message' => "Belum waktunya pulang! Presensi pulang untuk {$shiftName} baru bisa dilakukan mulai jam {$jamPulangFormatted} WIB.",
            ]);
        }

        // Hitung Lembur Otomatis jika melebihi batas jam pulang yang ditentukan minimal 1 jam (kelebihan jam penuh / pembulatan ke bawah)
        $overtimeHours = 0;
        $jamPulangClean = strlen($jamPulang) === 5 ? $jamPulang.':00' : $jamPulang;
        $jamPulangCarbon = Carbon::createFromFormat('H:i:s', $jamPulangClean);
        $clockOutCarbon = Carbon::createFromFormat('H:i:s', $time);

        if ($clockOutCarbon->gt($jamPulangCarbon)) {
            $diffMinutes = abs($clockOutCarbon->diffInMinutes($jamPulangCarbon));
            if ($diffMinutes >= 60) {
                $overtimeHours = (int) floor($diffMinutes / 60);
            }
        }

        $attendance->update([
            'clock_out_time' => $time,
            'overtime_hours' => $overtimeHours,
            'clock_out_lat' => $lat,
            'clock_out_long' => $lng,
            'clock_out_distance' => $distance,
            'clock_out_photo_url' => $attendancePhotoUrl ?: $attendance->clock_out_photo_url,
        ]);

        if ($overtimeHours >= 1) {
            $msg = "Presensi pulang ({$shiftName}) berhasil dicatat pukul ".substr($time, 0, 5)." WIB. Melebihi jam operasional, otomatis terhitung lembur {$overtimeHours} jam.";
        } else {
            $msg = "Presensi pulang ({$shiftName}) berhasil dicatat pukul ".substr($time, 0, 5).' WIB. Selamat beristirahat!';
        }

        return response()->json([
            'success' => true,
            'message' => $msg,
            'clock_out_time' => substr($time, 0, 5),
            'status' => $attendance->status,
            'overtime_hours' => $overtimeHours,
            'is_overtime' => $overtimeHours >= 1,
        ]);
    }

})->middleware('auth');

Route::get('/pengaturan', function () {
    $setting = Setting::first();
    $pengaturan_absensi = [
        'nama_kantor' => $setting ? $setting->nama_kantor : 'Menara Astra Lt. 24',
        'kantor_lat' => $setting ? $setting->kantor_lat : -6.7103751,
        'kantor_lng' => $setting ? $setting->kantor_lng : 108.5429418,
        'radius_toleransi' => $setting ? $setting->radius_toleransi : 500,
        'jam_masuk' => $setting ? $setting->jam_masuk : '08:00',
        'jam_pulang' => $setting ? $setting->jam_pulang : '17:00',
        'gaji_harian_default' => $setting ? ($setting->gaji_harian_default ?? 150000) : 150000,
        'bonus_kehadiran_penuh' => $setting ? ($setting->bonus_kehadiran_penuh ?? 300000) : 300000,
        'max_terlambat_bonus' => $setting ? ($setting->max_terlambat_bonus ?? 0) : 0,
        'upah_lembur_per_jam' => $setting ? ($setting->upah_lembur_per_jam ?? 20000) : 20000,
    ];

    return view('pengaturan.index', compact('pengaturan_absensi'));
})->middleware('auth')->name('pengaturan');

Route::get('/pengaturan-akun', function () {
    $user = auth()->user();
    $employee = Employee::where('email', $user->email)->first();
    $preferences = $user->getNotificationPreferences();

    return view('pengaturan_akun.index', compact('user', 'employee', 'preferences'));
})->middleware('auth')->name('pengaturan-akun');

Route::post('/pengaturan-akun/update-preferences', function (Request $request) {
    $user = auth()->user();

    $currentPrefs = $user->getNotificationPreferences();

    $updatedPrefs = [
        'jam_masuk' => $request->has('jam_masuk') ? filter_var($request->input('jam_masuk'), FILTER_VALIDATE_BOOLEAN) : ($currentPrefs['jam_masuk'] ?? true),
        'cuti_izin' => $request->has('cuti_izin') ? filter_var($request->input('cuti_izin'), FILTER_VALIDATE_BOOLEAN) : ($currentPrefs['cuti_izin'] ?? true),
        'slip_gaji' => $request->has('slip_gaji') ? filter_var($request->input('slip_gaji'), FILTER_VALIDATE_BOOLEAN) : ($currentPrefs['slip_gaji'] ?? true),
        'presensi_otomatis' => $request->has('presensi_otomatis') ? filter_var($request->input('presensi_otomatis'), FILTER_VALIDATE_BOOLEAN) : ($currentPrefs['presensi_otomatis'] ?? true),
        'anti_spoofing' => $request->has('anti_spoofing') ? filter_var($request->input('anti_spoofing'), FILTER_VALIDATE_BOOLEAN) : ($currentPrefs['anti_spoofing'] ?? true),
    ];

    $user->notification_preferences = json_encode($updatedPrefs);
    $user->save();

    return response()->json([
        'success' => true,
        'message' => 'Preferensi notifikasi & presensi berhasil disimpan.',
        'preferences' => $updatedPrefs,
    ]);
})->middleware('auth')->name('pengaturan-akun.update-preferences');

Route::post('/pengaturan-akun/update-profil', function (Request $request) {
    $validator = Validator::make($request->all(), [
        'full_name' => 'required|string|min:3|max:100',
        'phone_number' => 'nullable|string|max:20',
    ], [
        'full_name.required' => 'Nama lengkap wajib diisi.',
        'full_name.min' => 'Nama lengkap minimal 3 karakter.',
        'full_name.max' => 'Nama lengkap maksimal 100 karakter.',
        'phone_number.max' => 'Nomor handphone maksimal 20 karakter.',
    ]);

    if ($validator->fails()) {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        return back()->withErrors($validator)->with('error', $validator->errors()->first());
    }

    $user = auth()->user();
    $user->nama = $request->full_name;
    if ($request->filled('phone_number') && empty($user->two_factor_wa_phone)) {
        $user->two_factor_wa_phone = $request->phone_number;
    }
    $user->save();

    $employee = Employee::where('email', $user->email)->first();
    if ($employee) {
        $employee->full_name = $request->full_name;
        $employee->phone_number = $request->phone_number;
        $employee->save();
    }

    if ($request->expectsJson() || $request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Profil pegawai berhasil diperbarui.',
            'data' => [
                'full_name' => $user->nama,
                'phone_number' => $employee?->phone_number ?? $request->phone_number,
            ],
        ]);
    }

    return back()->with('success', 'Profil pegawai berhasil diperbarui.');
})->middleware('auth')->name('pengaturan-akun.update-profil');

Route::post('/pengaturan-akun/update-password', function (Request $request) {
    $validator = Validator::make($request->all(), [
        'current_password' => 'required',
        'new_password' => 'required|min:6',
    ], [
        'current_password.required' => 'Kata sandi saat ini wajib diisi.',
        'new_password.required' => 'Kata sandi baru wajib diisi.',
        'new_password.min' => 'Kata sandi baru minimal 6 karakter.',
    ]);

    if ($validator->fails()) {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        return back()->withErrors($validator)->with('error', $validator->errors()->first());
    }

    $user = auth()->user();

    if (! Hash::check($request->current_password, $user->kata_sandi)) {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Kata sandi saat ini tidak cocok.',
            ], 422);
        }

        return back()->with('error', 'Kata sandi saat ini tidak cocok.');
    }

    if (Hash::check($request->new_password, $user->kata_sandi)) {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Kata sandi baru tidak boleh sama dengan kata sandi saat ini.',
            ], 422);
        }

        return back()->with('error', 'Kata sandi baru tidak boleh sama dengan kata sandi saat ini.');
    }

    $newHashed = Hash::make($request->new_password);
    $user->kata_sandi = $newHashed;
    $user->save();

    // Sinkronisasi juga ke employee jika ada
    $employee = Employee::where('email', $user->email)->first();
    if ($employee) {
        $employee->password = $newHashed;
        $employee->save();
    }

    if ($request->expectsJson() || $request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Kata sandi berhasil diperbarui.',
        ]);
    }

    return back()->with('success', 'Kata sandi berhasil diperbarui.');
})->middleware('auth')->name('pengaturan-akun.update-password');

// 2FA Routes
Route::prefix('pengaturan-akun/2fa')->middleware('auth')->group(function () {
    Route::get('/setup', [TwoFactorController::class, 'setup'])->name('2fa.setup');
    Route::post('/confirm', [TwoFactorController::class, 'confirm'])->name('2fa.confirm');
    Route::get('/recovery-codes', [TwoFactorController::class, 'recoveryCodes'])->name('2fa.recovery-codes');
    Route::post('/regenerate-recovery-codes', [TwoFactorController::class, 'regenerateRecoveryCodes'])->name('2fa.regenerate-recovery-codes');
    Route::get('/download-recovery-codes', [TwoFactorController::class, 'downloadRecoveryCodes'])->name('2fa.download-recovery-codes');
    Route::post('/update-wa', [TwoFactorController::class, 'updateWaNumber'])->name('2fa.update-wa');
    Route::post('/disable', [TwoFactorController::class, 'disable'])->name('2fa.disable');
});

Route::get('/notifikasi', function () {
    return view('notifikasi.index');
})->middleware('auth')->name('notifikasi');

Route::get('/kalender-kerja', [AgendaController::class, 'index'])->middleware('auth')->name('kalender.kerja');

// HRD Routes
Route::prefix('hrd')->middleware('auth')->group(function () {
    Route::get('/approval-cuti', [LeaveRequestController::class, 'kelola'])->name('hrd.approval-cuti');
    Route::get('/approval-cuti/export', [LeaveRequestController::class, 'export'])->name('hrd.approval-cuti.export');

    // Jabatan CRUD & Export
    Route::get('/jabatan', [JabatanController::class, 'index'])->name('hrd.jabatan');
    Route::post('/jabatan', [JabatanController::class, 'store'])->name('hrd.jabatan.store');
    Route::put('/jabatan/{id}', [JabatanController::class, 'update'])->name('hrd.jabatan.update');
    Route::delete('/jabatan/{id}', [JabatanController::class, 'destroy'])->name('hrd.jabatan.destroy');
    Route::get('/jabatan/export', [JabatanController::class, 'export'])->name('hrd.jabatan.export');

    // Divisi CRUD & Export
    Route::get('/divisi', [DivisiController::class, 'index'])->name('hrd.divisi');
    Route::post('/divisi', [DivisiController::class, 'store'])->name('hrd.divisi.store');
    Route::put('/divisi/{id}', [DivisiController::class, 'update'])->name('hrd.divisi.update');
    Route::delete('/divisi/{id}', [DivisiController::class, 'destroy'])->name('hrd.divisi.destroy');
    Route::get('/divisi/export', [DivisiController::class, 'export'])->name('hrd.divisi.export');

    // Rekap Absensi & Export Excel/PDF
    Route::get('/rekap-absensi', [RekapAbsensiController::class, 'index'])->name('hrd.rekap-absensi');
    Route::get('/rekap-absensi/export-excel', [RekapAbsensiController::class, 'exportExcel'])->name('hrd.rekap-absensi.export-excel');
    Route::get('/rekap-absensi/export-pdf', [RekapAbsensiController::class, 'exportPdf'])->name('hrd.rekap-absensi.export-pdf');

    Route::get('/rekap-absensi/export-karyawan', function (Request $request) {
        $employeeId = $request->input('employee_id');
        $month = $request->input('month'); // format YYYY-MM

        if (! $employeeId || ! $month) {
            return redirect()->back()->with('error', 'Data tidak lengkap untuk export.');
        }

        $employee = Employee::find($employeeId);
        if (! $employee) {
            return redirect()->back()->with('error', 'Karyawan tidak ditemukan.');
        }

        $attendances = Attendance::where('employee_id', $employeeId)
            ->whereYear('date', substr($month, 0, 4))
            ->whereMonth('date', substr($month, 5, 2))
            ->orderBy('date', 'asc')
            ->get();

        $csvFileName = 'rekap_absensi_'.str_replace(' ', '_', $employee->full_name).'_'.$month.'.csv';
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$csvFileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($attendances, $employee, $month) {
            $handle = fopen('php://output', 'w');

            // Info Karyawan
            fputcsv($handle, ['NAMA KARYAWAN', $employee->full_name], ';');
            fputcsv($handle, ['JABATAN', $employee->position ?? '-'], ';');
            $periodeIndo = Carbon::parse($month.'-01')->locale('id')->translatedFormat('F Y');
            fputcsv($handle, ['PERIODE', $periodeIndo], ';');
            fputcsv($handle, [], ';'); // Empty row for spacing

            // CSV Headers
            fputcsv($handle, ['Tanggal', 'Hari', 'Jam Masuk', 'Jam Pulang', 'Status'], ';');

            foreach ($attendances as $absen) {
                $hariIndo = Carbon::parse($absen->date)->locale('id')->translatedFormat('l');
                fputcsv($handle, [
                    $absen->date,
                    $hariIndo,
                    $absen->clock_in_time ? date('H:i', strtotime($absen->clock_in_time)) : '-',
                    $absen->clock_out_time ? date('H:i', strtotime($absen->clock_out_time)) : '-',
                    ucfirst($absen->status),
                ], ';');
            }
            fclose($handle);
        }, 200, $headers);
    })->name('hrd.rekap-absensi.export-karyawan');

    Route::get('/payroll', [PayrollController::class, 'hrdIndex'])->name('hrd.payroll');
    Route::get('/payroll/create', [PayrollController::class, 'create'])->name('hrd.payroll.create');
    Route::get('/payroll/preview', [PayrollController::class, 'previewAttendance'])->name('hrd.payroll.preview');
    Route::post('/payroll/generate', [PayrollController::class, 'generateMonthlyPayroll'])->name('hrd.payroll.generate');

    // Manajemen Shift & Plotting Jadwal
    Route::get('/shift', [ShiftController::class, 'index'])->name('hrd.shift.index');
    Route::post('/shift', [ShiftController::class, 'store'])->name('hrd.shift.store');
    Route::get('/shift/{id}', fn () => redirect()->route('hrd.shift.index'));
    Route::put('/shift/{id}', [ShiftController::class, 'update'])->name('hrd.shift.update');
    Route::delete('/shift/{id}', [ShiftController::class, 'destroy'])->name('hrd.shift.destroy');
    Route::post('/shift/assign', [ShiftController::class, 'assign'])->name('hrd.shift.assign');
    Route::post('/shift/auto-generate', [ShiftController::class, 'autoGenerate'])->name('hrd.shift.auto-generate');
    Route::delete('/shift/schedule/{id}', [ShiftController::class, 'destroySchedule'])->name('hrd.shift.schedule.destroy');
    Route::post('/shift/default', [ShiftController::class, 'setDefaultShift'])->name('hrd.shift.default');
    Route::get('/shift/export-excel', [ShiftController::class, 'exportExcel'])->name('hrd.shift.export-excel');

    // Persetujuan Tukar Shift oleh HRD
    Route::post('/shift/swap/{id}/approve', [ShiftSwapController::class, 'hrdApprove'])->name('hrd.shift.swap.approve');
    Route::post('/shift/swap/{id}/reject', [ShiftSwapController::class, 'hrdReject'])->name('hrd.shift.swap.reject');

    // Manajemen Role & Hak Akses (Permissions Spatie)
    Route::get('/roles', [RolePermissionController::class, 'index'])->name('hrd.roles.index');
    Route::post('/roles', [RolePermissionController::class, 'storeRole'])->name('hrd.roles.store');
    Route::delete('/roles/{id}', [RolePermissionController::class, 'destroyRole'])->name('hrd.roles.destroy');
    Route::put('/roles/{id}/permissions', [RolePermissionController::class, 'updateRolePermissions'])->name('hrd.roles.update-permissions');
    Route::post('/roles/assign-user', [RolePermissionController::class, 'assignUserRole'])->name('hrd.roles.assign-user');
});

// Tukar Shift Pegawai (Shift Swap Antar Karyawan)
Route::middleware('auth')->prefix('tukar-shift')->group(function () {
    Route::get('/', [ShiftSwapController::class, 'index'])->name('tukar-shift.index');
    Route::get('/jadwal-rekan', [ShiftSwapController::class, 'getColleagueSchedules'])->name('tukar-shift.jadwal-rekan');
    Route::post('/', [ShiftSwapController::class, 'store'])->name('tukar-shift.store');
    Route::post('/{id}/rekan-respond', [ShiftSwapController::class, 'rekanRespond'])->name('tukar-shift.rekan-respond');
    Route::post('/{id}/cancel', [ShiftSwapController::class, 'cancel'])->name('tukar-shift.cancel');
});

// Alias & Shortcut URL untuk Manajemen Shift agar akses langsung tanpa prefix /hrd tidak menghasilkan 404
Route::get('/shift', fn () => redirect()->route('hrd.shift.index'))->middleware('auth')->name('shift.index');
Route::get('/shifts', fn () => redirect()->route('hrd.shift.index'))->middleware('auth');
Route::get('/manajemen-shift', fn () => redirect()->route('hrd.shift.index'))->middleware('auth');
// Route untuk menangani proses simpan pengaturan
Route::post('/pengaturan', function (Request $request) {
    $setting = Setting::first();
    if (! $setting) {
        $setting = new Setting;
    }
    $setting->nama_kantor = $request->nama_kantor;
    $setting->kantor_lat = $request->kantor_lat;
    $setting->kantor_lng = $request->kantor_lng;
    $setting->radius_toleransi = $request->radius_toleransi;

    if ($request->has('jam_masuk')) {
        $setting->jam_masuk = $request->jam_masuk;
    }
    if ($request->has('jam_pulang')) {
        $setting->jam_pulang = $request->jam_pulang;
    }

    if ($request->has('gaji_harian_default')) {
        $cleanedDaily = preg_replace('/[^0-9]/', '', (string) $request->gaji_harian_default);
        $setting->gaji_harian_default = $cleanedDaily !== '' ? (float) $cleanedDaily : 150000;
    }
    if ($request->has('bonus_kehadiran_penuh')) {
        $cleanedBonus = preg_replace('/[^0-9]/', '', (string) $request->bonus_kehadiran_penuh);
        $setting->bonus_kehadiran_penuh = $cleanedBonus !== '' ? (float) $cleanedBonus : 300000;
    }
    if ($request->has('max_terlambat_bonus')) {
        $setting->max_terlambat_bonus = (int) $request->max_terlambat_bonus;
    }
    if ($request->has('upah_lembur_per_jam')) {
        $cleanedLembur = preg_replace('/[^0-9]/', '', (string) $request->upah_lembur_per_jam);
        $setting->upah_lembur_per_jam = $cleanedLembur !== '' ? (float) $cleanedLembur : 20000;
    }

    $setting->save();

    return redirect()->back()->with('success', 'Pengaturan kantor dan skema penggajian berhasil diperbarui!');
})->middleware('auth')->name('pengaturan.store');

Route::get('/bantuan', [HelpController::class, 'index'])->name('bantuan.index')->middleware('auth');
Route::post('/bantuan/chat', [HelpController::class, 'chat'])->name('bantuan.chat')->middleware('auth');
