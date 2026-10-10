<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ScheduleController;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login.index');
})->name('login');

Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    $employee = Employee::where('email', auth()->user()->email)->first();
    $todayAttendance = null;
    if ($employee) {
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', date('Y-m-d'))
            ->first();
    }
    $setting = Setting::first();

    return view('dashboard.index', compact('todayAttendance', 'setting'));
})->middleware('auth')->name('dashboard');

Route::get('/pegawai', [EmployeeController::class, 'index'])->name('pegawai.index')->middleware('auth');
Route::get('/pegawai/create', [EmployeeController::class, 'create'])->name('pegawai.create')->middleware('auth');
Route::post('/pegawai', [EmployeeController::class, 'store'])->name('pegawai.store')->middleware('auth');
Route::get('/pegawai/{id}/edit', [EmployeeController::class, 'edit'])->name('pegawai.edit')->middleware('auth');
Route::put('/pegawai/{id}', [EmployeeController::class, 'update'])->name('pegawai.update')->middleware('auth');
Route::delete('/pegawai/{id}', [EmployeeController::class, 'destroy'])->name('pegawai.destroy')->middleware('auth');

Route::middleware('auth')->controller(LeaveRequestController::class)->group(function () {
    Route::get('/cuti', 'index')->name('cuti.index');
    Route::get('/cuti/kelola', 'kelola')->name('cuti.kelola');
    Route::post('/cuti', 'store')->name('cuti.store');
    Route::patch('/cuti/{leave}/setujui', 'approve')->name('cuti.approve');
    Route::patch('/cuti/{leave}/tolak', 'reject')->name('cuti.reject');
    Route::delete('/cuti/{leave}', 'destroy')->name('cuti.destroy');
});

Route::get('/penggajian', [PayrollController::class, 'index'])->name('penggajian.index')->middleware('auth');

Route::get('/kalender', [ScheduleController::class, 'index'])->middleware('auth')->name('kalender');



Route::get('/absensi', function () {
    // Ambil pengaturan dari Database
    $setting = Setting::first();
    $pengaturan_absensi = [
        'nama_kantor' => $setting ? $setting->nama_kantor : 'Menara Astra Lt. 24',
        'kantor_lat' => $setting ? $setting->kantor_lat : -6.7103751,
        'kantor_lng' => $setting ? $setting->kantor_lng : 108.5429418,
        'radius_toleransi' => $setting ? $setting->radius_toleransi : 500,
    ];

    $employee = Employee::where('email', auth()->user()->email)->first();
    $attendances = collect();
    $metrics = [
        'tingkat_kehadiran' => 0,
        'tepat_waktu' => true,
        'terlambat_count' => 0,
        'kepatuhan_biometrik' => 100,
        'jam_kerja' => 0,
    ];

    if ($employee) {
        $attendances = Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->take(3)
            ->get();
            
        // Hitung total akumulasi jam kerja minggu ini
        $startOfWeek = \Carbon\Carbon::now()->startOfWeek()->format('Y-m-d');
        $endOfWeek = \Carbon\Carbon::now()->endOfWeek()->format('Y-m-d');
        
        $weeklyAttendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startOfWeek, $endOfWeek])
            ->whereNotNull('clock_in_time')
            ->whereNotNull('clock_out_time')
            ->get();
            
        $totalHours = 0;
        foreach ($weeklyAttendances as $att) {
            $in = \Carbon\Carbon::parse($att->clock_in_time);
            $out = \Carbon\Carbon::parse($att->clock_out_time);
            $totalHours += $out->diffInMinutes($in) / 60;
        }
        $metrics['jam_kerja'] = round($totalHours, 1);
        
        // Hitung tingkat kehadiran bulan berjalan
        $startOfMonth = \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d');
        $endOfMonth = \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d');
        
        $monthlyAttendances = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->get();
            
        // Hari kerja bulan ini sampai hari ini
        $totalWorkDays = \Carbon\Carbon::now()->startOfMonth()->diffInDaysFiltered(function (\Carbon\Carbon $date) {
            return !$date->isWeekend();
        }, \Carbon\Carbon::now());
        if ($totalWorkDays == 0) $totalWorkDays = 1;
        
        $daysPresent = $monthlyAttendances->count();
        $metrics['tingkat_kehadiran'] = min(100, round(($daysPresent / $totalWorkDays) * 100));
        
        $lateCount = $monthlyAttendances->where('status', 'terlambat')->count();
        $metrics['tepat_waktu'] = $lateCount == 0;
        $metrics['terlambat_count'] = $lateCount;
        
        // Kepatuhan Biometrik / Geofence
        $radius = $setting ? $setting->radius_toleransi : 500;
        $outOfRadiusCount = $monthlyAttendances->filter(function($att) use ($radius) {
            return $att->clock_in_distance > $radius;
        })->count();
        
        if ($daysPresent > 0) {
            $metrics['kepatuhan_biometrik'] = round((($daysPresent - $outOfRadiusCount) / $daysPresent) * 100, 1);
        }
    }

    return view('absensi.index', compact('pengaturan_absensi', 'employee', 'attendances', 'metrics'));
})->middleware('auth')->name('absensi');

Route::post('/absensi/store', function (Request $request) {
    $employee = Employee::where('email', auth()->user()->email)->first();
    if (! $employee) {
        return response()->json(['success' => false, 'message' => 'Karyawan tidak ditemukan.']);
    }

    $today = date('Y-m-d');
    $mode = $request->mode; // 'masuk' atau 'pulang'
    $time = date('H:i:s');
    $distance = $request->distance;

    $attendance = Attendance::where('employee_id', $employee->id)
        ->where('date', $today)->first();

    $setting = Setting::first();
    $jamMasuk = $setting ? $setting->jam_masuk : '08:00:00';
    $jamPulang = $setting ? $setting->jam_pulang : '16:00:00';

    if ($mode === 'masuk') {
        if ($time < $jamMasuk) {
            $jamMasukFormatted = date('H:i', strtotime($jamMasuk));
            return response()->json(['success' => false, 'message' => "Belum waktunya absen masuk! Absen masuk baru bisa dilakukan mulai jam {$jamMasukFormatted}."]);
        }
        if ($attendance) {
            return response()->json(['success' => false, 'message' => 'Anda sudah presensi masuk hari ini.']);
        }
        $status = 'hadir'; // default, bisa dikasih logika keterlambatan
        if ($time > date('H:i:s', strtotime($jamMasuk . ' +30 minutes'))) {
            $status = 'terlambat'; // contoh logika telat 30 menit
        }
        
        Attendance::create([
            'employee_id' => $employee->id,
            'date' => $today,
            'clock_in_time' => $time,
            'clock_in_lat' => $request->lat,
            'clock_in_long' => $request->lng,
            'clock_in_distance' => $distance,
            'status' => $status,
        ]);

        return response()->json(['success' => true, 'message' => 'Data masuk berhasil dicatat.']);
    } else {
        if ($time < $jamPulang) {
            $jamPulangFormatted = date('H:i', strtotime($jamPulang));
            return response()->json(['success' => false, 'message' => "Belum waktunya pulang! Absen pulang baru bisa dilakukan mulai jam {$jamPulangFormatted}."]);
        }
        if (! $attendance) {
            return response()->json(['success' => false, 'message' => 'Anda belum presensi masuk hari ini.']);
        }
        if ($attendance->clock_out_time) {
            return response()->json(['success' => false, 'message' => 'Anda sudah presensi pulang hari ini.']);
        }
        $attendance->update([
            'clock_out_time' => $time,
            'clock_out_lat' => $request->lat,
            'clock_out_long' => $request->lng,
            'clock_out_distance' => $distance,
        ]);

        return response()->json(['success' => true, 'message' => 'Data pulang berhasil dicatat.']);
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
    ];

    return view('pengaturan.index', compact('pengaturan_absensi'));
})->middleware('auth')->name('pengaturan');

Route::get('/pengaturan-akun', function () {
    return view('pengaturan_akun.index');
})->middleware('auth')->name('pengaturan-akun');

Route::get('/notifikasi', function () {
    return view('notifikasi.index');
})->middleware('auth')->name('notifikasi');

// HRD Routes
Route::prefix('hrd')->middleware('auth')->group(function () {
    Route::get('/approval-cuti', function () {
        return view('hrd.approval-cuti');
    })->name('hrd.approval-cuti');
    
    Route::get('/jabatan/create', function () {
        return view('hrd.jabatan-create');
    })->name('hrd.jabatan.create');

    Route::get('/jabatan', function () {
        return view('hrd.jabatan');
    })->name('hrd.jabatan');

    Route::get('/rekap-absensi', function (\Illuminate\Http\Request $request) {
        $date = $request->input('date', date('Y-m-d'));
        $query = \App\Models\Attendance::with('employee')->whereDate('date', $date);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $attendances = $query->get();
        return view('hrd.rekap-absensi', compact('attendances', 'date'));
    })->name('hrd.rekap-absensi');

    Route::get('/rekap-absensi/export-karyawan', function (\Illuminate\Http\Request $request) {
        $employeeId = $request->input('employee_id');
        $month = $request->input('month'); // format YYYY-MM
        
        if (!$employeeId || !$month) {
            return redirect()->back()->with('error', 'Data tidak lengkap untuk export.');
        }

        $employee = \App\Models\Employee::find($employeeId);
        if (!$employee) {
            return redirect()->back()->with('error', 'Karyawan tidak ditemukan.');
        }

        $attendances = \App\Models\Attendance::where('employee_id', $employeeId)
            ->whereYear('date', substr($month, 0, 4))
            ->whereMonth('date', substr($month, 5, 2))
            ->orderBy('date', 'asc')
            ->get();

        $csvFileName = 'rekap_absensi_' . str_replace(' ', '_', $employee->full_name) . '_' . $month . '.csv';
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        return response()->stream(function() use ($attendances, $employee, $month) {
            $handle = fopen('php://output', 'w');
            
            // Info Karyawan
            fputcsv($handle, ['NAMA KARYAWAN', $employee->full_name], ';');
            fputcsv($handle, ['JABATAN', $employee->position ?? '-'], ';');
            $periodeIndo = \Carbon\Carbon::parse($month . '-01')->locale('id')->translatedFormat('F Y');
            fputcsv($handle, ['PERIODE', $periodeIndo], ';');
            fputcsv($handle, [], ';'); // Empty row for spacing

            // CSV Headers
            fputcsv($handle, ['Tanggal', 'Hari', 'Jam Masuk', 'Jam Pulang', 'Status'], ';');

            foreach ($attendances as $absen) {
                $hariIndo = \Carbon\Carbon::parse($absen->date)->locale('id')->translatedFormat('l');
                fputcsv($handle, [
                    $absen->date,
                    $hariIndo,
                    $absen->clock_in_time ? date('H:i', strtotime($absen->clock_in_time)) : '-',
                    $absen->clock_out_time ? date('H:i', strtotime($absen->clock_out_time)) : '-',
                    ucfirst($absen->status)
                ], ';');
            }
            fclose($handle);
        }, 200, $headers);
    })->name('hrd.rekap-absensi.export-karyawan');

    Route::get('/payroll', function () {
        return view('hrd.payroll');
    })->name('hrd.payroll');
});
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
    
    $setting->save();

    return redirect()->back()->with('success', 'Pengaturan berhasil disimpan ke Database!');
})->middleware('auth')->name('pengaturan.store');

Route::get('/bantuan', [HelpController::class, 'index'])->name('bantuan.index')->middleware('auth');
