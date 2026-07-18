<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\DataMaster\PermissionController;
use App\Http\Controllers\DataMaster\PrioritasTiketController;
use App\Http\Controllers\DataMaster\RekeningController;
use App\Http\Controllers\DataMaster\SatuanController;
use App\Http\Controllers\DataMaster\ServiceController;
use App\Http\Controllers\DataMaster\BarangController;
use App\Http\Controllers\DataMaster\ClusterController;
use App\Http\Controllers\DataMaster\FlagController;
use App\Http\Controllers\DataMaster\JabatanController;
use App\Http\Controllers\DataMaster\KategoriBarangController;
use App\Http\Controllers\DataMaster\KategoriTiketController;
use App\Http\Controllers\DataMaster\OntController;
use App\Http\Controllers\DataMaster\PajakController;
use App\Http\Controllers\DataMaster\SubKategoriTiketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DataMaster\VendorController;
use App\Http\Controllers\CalonPelangganCorporateController;
use App\Http\Controllers\PelangganCorporateController;
use App\Http\Controllers\ProposalTeknisController;
use App\Http\Controllers\WorkOrderSurveiController;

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

    // Calon Pelanggan Corporate Routes
    Route::prefix('calon-pelanggan-corporate')->name('calon_pelanggan_corporate.')->group(function () {
        Route::get('/', [CalonPelangganCorporateController::class, 'index'])->name('index');
        Route::get('/get-data', [CalonPelangganCorporateController::class, 'getData'])->name('getData');
        Route::get('/create', [CalonPelangganCorporateController::class, 'create'])->name('create');
        Route::post('/', [CalonPelangganCorporateController::class, 'store'])->name('store');
        Route::get('/{id}', [CalonPelangganCorporateController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [CalonPelangganCorporateController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CalonPelangganCorporateController::class, 'update'])->name('update');
        Route::delete('/{id}', [CalonPelangganCorporateController::class, 'destroy'])->name('destroy');
    });

    // Pelanggan Corporate Routes
    Route::prefix('pelanggan-corporate')->name('pelanggan_corporate.')->group(function () {
        Route::get('/', [PelangganCorporateController::class, 'index'])->name('index');
        Route::get('/get-data', [PelangganCorporateController::class, 'getData'])->name('getData');
        Route::get('/get-cities/{provinceId}', [PelangganCorporateController::class, 'getCities'])->name('getCities');
        Route::get('/get-districts/{cityId}', [PelangganCorporateController::class, 'getDistricts'])->name('getDistricts');
        Route::get('/get-villages/{districtId}', [PelangganCorporateController::class, 'getVillages'])->name('getVillages');
        Route::get('/get-clusters/{zoneCode}', [PelangganCorporateController::class, 'getClusters'])->name('getClusters');
        Route::get('/{id}', [PelangganCorporateController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PelangganCorporateController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PelangganCorporateController::class, 'update'])->name('update');
        Route::delete('/{id}', [PelangganCorporateController::class, 'destroy'])->name('destroy');

    });

    // User Routes
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/get-data', [UserController::class, 'getData'])->name('getData');
        Route::get('/{id}', [UserController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('update');
        Route::get('/role/{role_id}/permissions', [UserController::class, 'getRolePermissions'])->name('getRolePermissions');
    });

    // Pegawai Routes
    Route::prefix('pegawai')->name('pegawai.')->group(function () {
        Route::get('/', [PegawaiController::class, 'index'])->name('index');
        Route::get('/get-data', [PegawaiController::class, 'getData'])->name('getData');
        Route::get('/create', [PegawaiController::class, 'create'])->name('create');
        Route::get('/{pegawai}', [PegawaiController::class, 'show'])->name('show');
        Route::post('/', [PegawaiController::class, 'store'])->name('store');
        Route::get('/{pegawai}/edit', [PegawaiController::class, 'edit'])->name('edit');
        Route::put('/{pegawai}', [PegawaiController::class, 'update'])->name('update');
        Route::delete('/{pegawai}', [PegawaiController::class, 'destroy'])->name('destroy');
    });

    // Data Master Routes
    Route::prefix('data-master')->name('data-master.')->group(function () {
        // Permission Routes
        Route::prefix('permission')->name('permission.')->group(function () {
            Route::get('/', [PermissionController::class, 'index'])->name('index');
            Route::get('/get-data', [PermissionController::class, 'getData'])->name('getData');
            Route::get('/get-moduls', [PermissionController::class, 'getModuls'])->name('getModuls');
            Route::get('/create', [PermissionController::class, 'create'])->name('create');
            Route::post('/store', [PermissionController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PermissionController::class, 'edit'])->name('edit');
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

        // Wilayah Pelayanan Routes
        Route::prefix('wilayah-pelayanan')->name('wilayah_pelayanan.')->group(function () {
            Route::get('/', [\App\Http\Controllers\DataMaster\WilayahPelayananController::class, 'index'])->name('index');
            Route::get('/get-data', [\App\Http\Controllers\DataMaster\WilayahPelayananController::class, 'getData'])->name('getData');
            Route::post('/sync', [\App\Http\Controllers\DataMaster\WilayahPelayananController::class, 'syncData'])->name('sync');
            Route::get('/test-api', [\App\Http\Controllers\DataMaster\WilayahPelayananController::class, 'testApi'])->name('testApi');
        });

        // Cluster Routes
        Route::prefix('cluster')->name('cluster.')->group(function () {
            Route::get('/', [ClusterController::class, 'index'])->name('index');
            Route::get('/get-data', [ClusterController::class, 'getData'])->name('data');
            Route::get('/create', [ClusterController::class, 'create'])->name('create');
            Route::post('/', [ClusterController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [ClusterController::class, 'edit'])->name('edit');
            Route::put('/{id}', [ClusterController::class, 'update'])->name('update');
            Route::delete('/{id}', [ClusterController::class, 'destroy'])->name('destroy');
        });


        // Satuan Routes
        Route::prefix('satuan')->name('satuan.')->group(function () {
            Route::get('/', [SatuanController::class, 'index'])->name('index');
            Route::get('/get-data', [SatuanController::class, 'getData'])->name('data');
            Route::get('/create', [SatuanController::class, 'create'])->name('create');
            Route::post('/', [SatuanController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [SatuanController::class, 'edit'])->name('edit');
            Route::put('/{id}', [SatuanController::class, 'update'])->name('update');
            Route::delete('/{id}', [SatuanController::class, 'destroy'])->name('destroy');
        });

        // Service Routes
        Route::prefix('service')->name('service.')->group(function () {
            Route::get('/', [ServiceController::class, 'index'])->name('index');
            Route::get('/get-data', [ServiceController::class, 'getData'])->name('data');
            Route::get('/create', [ServiceController::class, 'create'])->name('create');
            Route::post('/', [ServiceController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [ServiceController::class, 'edit'])->name('edit');
            Route::put('/{id}', [ServiceController::class, 'update'])->name('update');
            Route::delete('/{id}', [ServiceController::class, 'destroy'])->name('destroy');
        });

        // Barang Routes
        Route::prefix('barang')->name('barang.')->group(function () {
            Route::get('/', [BarangController::class, 'index'])->name('index');
            
            Route::prefix('kategori')->name('kategori.')->group(function () {
                Route::get('/', [KategoriBarangController::class, 'index'])->name('index');
                Route::get('/get-data', [KategoriBarangController::class, 'getData'])->name('data');
                Route::post('/', [KategoriBarangController::class, 'store'])->name('store');
                Route::put('/{id}', [KategoriBarangController::class, 'update'])->name('update');
                Route::delete('/{id}', [KategoriBarangController::class, 'destroy'])->name('destroy');
            });
            
            Route::get('/get-data', [BarangController::class, 'getData'])->name('data');
            Route::post('/', [BarangController::class, 'store'])->name('store');
            Route::put('/{id}', [BarangController::class, 'update'])->name('update');
            Route::delete('/{id}', [BarangController::class, 'destroy'])->name('destroy');
        });

        // Rekening Routes
        Route::prefix('rekening')->name('rekening.')->group(function () {
            Route::get('/', [RekeningController::class, 'index'])->name('index');
            Route::get('/get-data', [RekeningController::class, 'getData'])->name('data');
            Route::get('/create', [RekeningController::class, 'create'])->name('create');
            Route::post('/', [RekeningController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [RekeningController::class, 'edit'])->name('edit');
            Route::put('/{id}', [RekeningController::class, 'update'])->name('update');
            Route::delete('/{id}', [RekeningController::class, 'destroy'])->name('destroy');
        });

        // Pajak Routes
        Route::prefix('pajak')->name('pajak.')->group(function () {
            Route::get('/', [PajakController::class, 'index'])->name('index');
            Route::get('/get-data', [PajakController::class, 'getData'])->name('data');
            Route::get('/create', [PajakController::class, 'create'])->name('create');
            Route::post('/', [PajakController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PajakController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PajakController::class, 'update'])->name('update');
            Route::delete('/{id}', [PajakController::class, 'destroy'])->name('destroy');
        });

        // ONT Routes
        Route::prefix('ont')->name('ont.')->group(function () {
            Route::get('/', [OntController::class, 'index'])->name('index');
            Route::get('/get-data', [OntController::class, 'getData'])->name('data');
            Route::get('/create', [OntController::class, 'create'])->name('create');
            Route::post('/', [OntController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [OntController::class, 'edit'])->name('edit');
            Route::put('/{id}', [OntController::class, 'update'])->name('update');
            Route::delete('/{id}', [OntController::class, 'destroy'])->name('destroy');
        });

        // Flag Routes
        Route::prefix('flag')->name('flag.')->group(function () {
            Route::get('/', [FlagController::class, 'index'])->name('index');
            Route::get('/get-data', [FlagController::class, 'getData'])->name('data');
            Route::get('/create', [FlagController::class, 'create'])->name('create');
            Route::post('/', [FlagController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [FlagController::class, 'edit'])->name('edit');
            Route::put('/{id}', [FlagController::class, 'update'])->name('update');
            Route::delete('/{id}', [FlagController::class, 'destroy'])->name('destroy');
        });

        // Vendor Routes
        Route::prefix('vendor')->name('vendor.')->group(function () {
            Route::get('/', [VendorController::class, 'index'])->name('index');
            Route::get('/get-data', [VendorController::class, 'getData'])->name('data');
            Route::get('/get-pic-data', [VendorController::class, 'getPicData'])->name('pic-data');
            Route::get('/create', [VendorController::class, 'create'])->name('create');
            Route::post('/', [VendorController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [VendorController::class, 'edit'])->name('edit');
            Route::put('/{id}', [VendorController::class, 'update'])->name('update');
            Route::delete('/{id}', [VendorController::class, 'destroy'])->name('destroy');
        });

        // Kategori Tiket Routes
        Route::prefix('kategori-tiket')->name('kategori-tiket.')->group(function () {
            Route::get('/', [KategoriTiketController::class, 'index'])->name('index');
            Route::get('/get-data', [KategoriTiketController::class, 'getData'])->name('data');
            Route::get('/create', [KategoriTiketController::class, 'create'])->name('create');
            Route::post('/', [KategoriTiketController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [KategoriTiketController::class, 'edit'])->name('edit');
            Route::put('/{id}', [KategoriTiketController::class, 'update'])->name('update');
            Route::delete('/{id}', [KategoriTiketController::class, 'destroy'])->name('destroy');
        });

        // Sub Kategori Tiket Routes
        Route::prefix('sub-kategori-tiket')->name('sub-kategori-tiket.')->group(function () {
            Route::get('/', [SubKategoriTiketController::class, 'index'])->name('index');
            Route::get('/get-data', [SubKategoriTiketController::class, 'getData'])->name('data');
            Route::get('/create', [SubKategoriTiketController::class, 'create'])->name('create');
            Route::post('/', [SubKategoriTiketController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [SubKategoriTiketController::class, 'edit'])->name('edit');
            Route::put('/{id}', [SubKategoriTiketController::class, 'update'])->name('update');
            Route::delete('/{id}', [SubKategoriTiketController::class, 'destroy'])->name('destroy');
        });

        // Prioritas Tiket Routes
        Route::prefix('prioritas-tiket')->name('prioritas-tiket.')->group(function () {
            Route::get('/', [PrioritasTiketController::class, 'index'])->name('index');
            Route::get('/get-data', [PrioritasTiketController::class, 'getData'])->name('data');
            Route::get('/create', [PrioritasTiketController::class, 'create'])->name('create');
            Route::post('/', [PrioritasTiketController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PrioritasTiketController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PrioritasTiketController::class, 'update'])->name('update');
            Route::delete('/{id}', [PrioritasTiketController::class, 'destroy'])->name('destroy');
        });
    });

    // Proposal Teknis Routes
    Route::prefix('proposal-teknis')->name('proposal-teknis.')->group(function () {
        Route::get('/', [ProposalTeknisController::class, 'index'])->name('index');
        Route::get('/get-data', [ProposalTeknisController::class, 'getData'])->name('getData');
        Route::get('/create', [ProposalTeknisController::class, 'create'])->name('create');
        Route::get('/survey-detail/{id}', [ProposalTeknisController::class, 'getSurveyDetail'])->name('getSurveyDetail');
        Route::post('/', [ProposalTeknisController::class, 'store'])->name('store');
        Route::get('/{id}/step-2', [ProposalTeknisController::class, 'createStep2'])->name('createStep2');
        Route::post('/{id}/step-2', [ProposalTeknisController::class, 'storeStep2'])->name('storeStep2');
        Route::get('/{id}/edit', [ProposalTeknisController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProposalTeknisController::class, 'update'])->name('update');
        Route::get('/{id}', [ProposalTeknisController::class, 'show'])->name('show');
        Route::post('/{id}/update-status', [ProposalTeknisController::class, 'updateStatus'])->name('updateStatus');
        Route::get('/{id}/download-pdf-pelanggan', [ProposalTeknisController::class, 'downloadPdfPelanggan'])->name('downloadPdfPelanggan');
        Route::get('/{id}/download-pdf-internal', [ProposalTeknisController::class, 'downloadPdfInternal'])->name('downloadPdfInternal');
        Route::delete('/{id}', [ProposalTeknisController::class, 'destroy'])->name('destroy');
    });

    // WO Survei Routes
    Route::prefix('wo-survei')->name('wo_survei.')->group(function () {
        Route::get('/', [WorkOrderSurveiController::class, 'index'])->name('index');
        Route::get('/get-data', [WorkOrderSurveiController::class, 'getData'])->name('data');
        Route::post('/', [WorkOrderSurveiController::class, 'store'])->name('store');
        Route::get('/{id}/detail', [WorkOrderSurveiController::class, 'detail'])->name('detail');
        Route::get('/{id}', [WorkOrderSurveiController::class, 'show'])->name('show');
        Route::post('/{id}/pilih-teknisi', [WorkOrderSurveiController::class, 'pilihTeknisi'])->name('pilih_teknisi');
        Route::post('/{id}/mulai', [WorkOrderSurveiController::class, 'mulaiSurvei'])->name('mulai');
        Route::post('/{id}/store-lampiran', [WorkOrderSurveiController::class, 'storeLampiran'])->name('store_lampiran');
        Route::post('/{id}/store-barang', [WorkOrderSurveiController::class, 'storeBarang'])->name('store_barang');
        Route::post('/{id}/submit-survei', [WorkOrderSurveiController::class, 'submitSurvei'])->name('submit_survei');
        Route::put('/{id}/update-barang-qty', [WorkOrderSurveiController::class, 'updateBarangQty'])->name('update_barang_qty');
        Route::post('/{id}/add-lampiran', [WorkOrderSurveiController::class, 'addLampiran'])->name('add_lampiran');
        Route::post('/{id}/add-barang', [WorkOrderSurveiController::class, 'addBarang'])->name('add_barang');
        Route::delete('/{id}/delete-barang/{barangId}', [WorkOrderSurveiController::class, 'deleteBarang'])->name('delete_barang');
        Route::post('/{id}/konfirmasi-noc', [WorkOrderSurveiController::class, 'konfirmasiNoc'])->name('konfirmasi_noc');
        Route::post('/{id}/approved', [WorkOrderSurveiController::class, 'approved'])->name('approved');
        Route::put('/{id}/status', [WorkOrderSurveiController::class, 'updateStatus'])->name('update_status');
        Route::delete('/{id}', [WorkOrderSurveiController::class, 'destroy'])->name('destroy');
    });

    // Menu Produk (Grup)
    Route::prefix('produk')->name('produk.')->group(function () {
        Route::get('/daftar', function () {
            return view('produk.daftar');
        })->name('daftar');
        Route::get('/tambah', function () {
            return view('produk.tambah');
        })->name('tambah');
        Route::get('/kategori', function () {
            return view('produk.kategori');
        })->name('kategori');
        Route::get('/merek', function () {
            return view('produk.merek');
        })->name('merek');
    });

    Route::get('/produk/tambah', function () {
        return view('data_master.produk.tambah');
    })->name('produk.tambah');

    Route::get('/paket', function () {
        return view('data_master.paket.index');
    })->name('paket.index');



    // route untuk logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
