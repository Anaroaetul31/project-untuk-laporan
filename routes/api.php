<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// 1. API Outbound (Memberikan Data Barang ke Projek Lain)
// Menggunakan INVENTORY_API_TOKEN
Route::middleware(['api.token:INVENTORY_API_TOKEN', 'throttle:60,1'])->group(function () {
    Route::get('/barang', [\App\Http\Controllers\Api\BarangApiController::class, 'index']);
    Route::get('/barang/{id}', [\App\Http\Controllers\Api\BarangApiController::class, 'show']);
});

// 2. API Inbound (Menerima / Menampilkan Permintaan Barang dari/ke Projek Lain)
// Menggunakan PERMINTAAN_API_TOKEN
Route::middleware(['api.token:PERMINTAAN_API_TOKEN', 'throttle:60,1'])->group(function () {
    Route::get('/stok', [\App\Http\Controllers\Api\PermintaanBarangApiController::class, 'stok']);
    Route::get('/permintaan-barang', [\App\Http\Controllers\Api\PermintaanBarangApiController::class, 'index']);
    Route::post('/barang-masuk', [\App\Http\Controllers\Api\BarangMasukApiController::class, 'store']);
    Route::post('/permintaan-barang', [\App\Http\Controllers\Api\PermintaanBarangApiController::class, 'store']);
    Route::get('/permintaan-barang/{id}', [\App\Http\Controllers\Api\PermintaanBarangApiController::class, 'show'])->whereNumber('id');
    Route::post('/permintaan-barang/{id}/acc', [\App\Http\Controllers\Api\PermintaanBarangApiController::class, 'acc'])->whereNumber('id');
    Route::post('/permintaan-barang/{id}/batal', [\App\Http\Controllers\Api\PermintaanBarangApiController::class, 'batal'])->whereNumber('id');
});
