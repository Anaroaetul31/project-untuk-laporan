<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AttendanceController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Group rute yang memerlukan autentikasi (misal menggunakan Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    
    // API Absensi
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn']);
    
    // Nanti bisa ditambahkan untuk Clock Out
    // Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut']);
    
    // Nanti bisa ditambahkan untuk Cuti
    // Route::post('/leave-request', [LeaveRequestController::class, 'store']);
});
