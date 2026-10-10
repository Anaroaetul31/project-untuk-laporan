<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login.index');
})->name('login');

Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    $employee = \App\Models\Employee::where('email', auth()->user()->email)->first();
    $todayAttendance = null;
    if ($employee) {
        $todayAttendance = \App\Models\Attendance::where('employee_id', $employee->id)
                            ->where('date', date('Y-m-d'))
                            ->first();
    }
    $setting = \App\Models\Setting::first();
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
    Route::post('/cuti', 'store')->name('cuti.store');
    Route::patch('/cuti/{leave}/setujui', 'approve')->name('cuti.approve');
    Route::patch('/cuti/{leave}/tolak', 'reject')->name('cuti.reject');
    Route::delete('/cuti/{leave}', 'destroy')->name('cuti.destroy');
});

Route::get('/penggajian', [PayrollController::class, 'index'])->name('penggajian.index')->middleware('auth');

Route::get('/kalender', function () {
    return view('kalender.index');
})->middleware('auth')->name('kalender');

use App\Models\Setting;
use Illuminate\Http\Request;

Route::get('/absensi', function () {
    // Ambil pengaturan dari Database
    $setting = Setting::first();
    $pengaturan_absensi = [
        'nama_kantor' => $setting ? $setting->nama_kantor : 'Menara Astra Lt. 24',
        'kantor_lat' => $setting ? $setting->kantor_lat : -6.7103751,
        'kantor_lng' => $setting ? $setting->kantor_lng : 108.5429418,
        'radius_toleransi' => $setting ? $setting->radius_toleransi : 500
    ];

    $employee = \App\Models\Employee::where('email', auth()->user()->email)->first();
    $attendances = collect();
    if($employee) {
        $attendances = \App\Models\Attendance::where('employee_id', $employee->id)
                            ->orderBy('date', 'desc')
                            ->take(3)
                            ->get();
    }

    return view('absensi.index', compact('pengaturan_absensi', 'employee', 'attendances'));
})->middleware('auth')->name('absensi');

Route::post('/absensi/store', function(Request $request) {
    $employee = \App\Models\Employee::where('email', auth()->user()->email)->first();
    if(!$employee) {
        return response()->json(['success' => false, 'message' => 'Karyawan tidak ditemukan.']);
    }

    $today = date('Y-m-d');
    $mode = $request->mode; // 'masuk' atau 'pulang'
    $time = date('H:i:s');
    $distance = $request->distance;

    $attendance = \App\Models\Attendance::where('employee_id', $employee->id)
                        ->where('date', $today)->first();

    if ($mode === 'masuk') {
        if ($attendance) {
            return response()->json(['success' => false, 'message' => 'Anda sudah presensi masuk hari ini.']);
        }
        $status = 'hadir'; // default, bisa dikasih logika keterlambatan
        \App\Models\Attendance::create([
            'employee_id' => $employee->id,
            'date' => $today,
            'clock_in_time' => $time,
            'clock_in_lat' => $request->lat,
            'clock_in_long' => $request->lng,
            'clock_in_distance' => $distance,
            'status' => $status
        ]);
        return response()->json(['success' => true, 'message' => 'Data masuk berhasil dicatat.']);
    } else {
        if (!$attendance) {
            return response()->json(['success' => false, 'message' => 'Anda belum presensi masuk hari ini.']);
        }
        if ($attendance->clock_out_time) {
            return response()->json(['success' => false, 'message' => 'Anda sudah presensi pulang hari ini.']);
        }
        $attendance->update([
            'clock_out_time' => $time,
            'clock_out_lat' => $request->lat,
            'clock_out_long' => $request->lng,
            'clock_out_distance' => $distance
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
        'radius_toleransi' => $setting ? $setting->radius_toleransi : 500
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
    
    Route::get('/jabatan', function () {
        return view('hrd.jabatan');
    })->name('hrd.jabatan');
});



// Route untuk menangani proses simpan pengaturan
Route::post('/pengaturan', function (Request $request) {
    $setting = Setting::first();
    if (!$setting) {
        $setting = new Setting();
    }
    $setting->nama_kantor = $request->nama_kantor;
    $setting->kantor_lat = $request->kantor_lat;
    $setting->kantor_lng = $request->kantor_lng;
    $setting->radius_toleransi = $request->radius_toleransi;
    $setting->save();

    return redirect()->back()->with('success', 'Pengaturan berhasil disimpan ke Database!');
})->middleware('auth')->name('pengaturan.store');

Route::get('/bantuan', [HelpController::class, 'index'])->name('bantuan.index')->middleware('auth');
