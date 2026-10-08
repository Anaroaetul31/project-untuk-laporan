<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PayrollController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login.index');
})->name('login');

Route::post('/login', [LoginController::class, 'authenticate']);

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware('auth')->name('dashboard');

Route::get('/pegawai', [EmployeeController::class, 'index'])->name('pegawai.index')->middleware('auth');
Route::post('/pegawai', [EmployeeController::class, 'store'])->name('pegawai.store')->middleware('auth');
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

    return view('absensi.index', compact('pengaturan_absensi'));
})->middleware('auth')->name('absensi');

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
