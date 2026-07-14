<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DataMaster\PermissionController;
use App\Http\Controllers\DataMaster\JabatanController;
use App\Http\Controllers\DataMaster\SatuanController;
use App\Http\Controllers\DataMaster\OntController;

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

    // User Routes
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/get-data', [UserController::class, 'getData'])->name('getData');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::get('/role/{role_id}/permissions', [UserController::class, 'getRolePermissions'])->name('getRolePermissions');
    });

    // Data Master Routes
    Route::prefix('data-master')->name('data-master.')->group(function () {
        // Permission Routes
        Route::prefix('permission')->name('permission.')->group(function () {
            Route::get('/', [PermissionController::class, 'index'])->name('index');
            Route::get('/get-data', [PermissionController::class, 'getData'])->name('getData');
            Route::get('/get-moduls', [PermissionController::class, 'getModuls'])->name('getModuls');
            Route::post('/store', [PermissionController::class, 'store'])->name('store');
            Route::get('/{id}', [PermissionController::class, 'show'])->name('show');
            Route::put('/{id}', [PermissionController::class, 'update'])->name('update');
            Route::delete('/{id}', [PermissionController::class, 'destroy'])->name('destroy');
        });

        // Jabatan Routes
        Route::prefix('jabatan')->name('jabatan.')->group(function () {
            Route::get('/', [JabatanController::class, 'index'])->name('index');
            Route::get('/get-data', [JabatanController::class, 'getData'])->name('getData');
            Route::get('/create', [JabatanController::class, 'create'])->name('create');
            Route::post('/', [JabatanController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [JabatanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [JabatanController::class, 'update'])->name('update');
            Route::delete('/{id}', [JabatanController::class, 'destroy'])->name('destroy');
        });

        // Satuan Routes
        Route::prefix('satuan')->name('satuan.')->group(function () {
            Route::get('/', [SatuanController::class, 'index'])->name('index');
            Route::get('/get-data', [SatuanController::class, 'getData'])->name('getData');
            Route::post('/', [SatuanController::class, 'store'])->name('store');
            Route::get('/{id}', [SatuanController::class, 'show'])->name('show');
            Route::put('/{id}', [SatuanController::class, 'update'])->name('update');
            Route::delete('/{id}', [SatuanController::class, 'destroy'])->name('destroy');
        });

        // ONT Routes
        Route::prefix('ont')->name('ont.')->group(function () {
            Route::get('/', [OntController::class, 'index'])->name('index');
            Route::get('/get-data', [OntController::class, 'getData'])->name('getData');
            Route::post('/', [OntController::class, 'store'])->name('store');
            Route::get('/{id}', [OntController::class, 'show'])->name('show');
            Route::put('/{id}', [OntController::class, 'update'])->name('update');
            Route::delete('/{id}', [OntController::class, 'destroy'])->name('destroy');
        });

        // Wilayah Pelayanan Routes
        Route::prefix('wilayah-pelayanan')->name('wilayah_pelayanan.')->group(function () {
            Route::get('/', [\App\Http\Controllers\DataMaster\WilayahPelayananController::class, 'index'])->name('index');
            Route::get('/get-data', [\App\Http\Controllers\DataMaster\WilayahPelayananController::class, 'getData'])->name('getData');
            Route::post('/sync', [\App\Http\Controllers\DataMaster\WilayahPelayananController::class, 'syncData'])->name('sync');
            Route::get('/test-api', [\App\Http\Controllers\DataMaster\WilayahPelayananController::class, 'testApi'])->name('testApi');
        });
    });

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