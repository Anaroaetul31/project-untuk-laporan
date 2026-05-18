<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/user', function () {
        return view('user.index');
    })->name('user.index');

    Route::get('/user/permission', function () {
        return view('user.permission');
    })->name('user.permission');

    Route::get('/permission', function () {
        return view('permission.index');
    })->name('permission.index');

    // Menu Produk (Grup)
    Route::prefix('produk')->name('produk.')->group(function () {
        Route::get('/daftar', function () { return view('produk.daftar'); })->name('daftar');
        Route::get('/tambah', function () { return view('produk.tambah'); })->name('tambah');
        Route::get('/kategori', function () { return view('produk.kategori'); })->name('kategori');
        Route::get('/merek', function () { return view('produk.merek'); })->name('merek');
    });

    Route::get('/produk/tambah', function () {
        return view('produk.tambah');
    })->name('produk.tambah');

    Route::get('/paket', function () {
        return view('paket.index');
    })->name('paket.index');

    

    // route untuk logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});