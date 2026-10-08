<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\HelpController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login.index');
})->name('login');

Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware('auth');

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

Route::get('/absensi', [AttendanceController::class, 'index'])->name('absensi.index')->middleware('auth');
Route::get('/kalender', [ScheduleController::class, 'index'])->name('kalender.index')->middleware('auth');
Route::get('/pengaturan', [SettingController::class, 'index'])->name('pengaturan.index')->middleware('auth');
Route::get('/bantuan', [HelpController::class, 'index'])->name('bantuan.index')->middleware('auth');
