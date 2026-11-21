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
use App\Http\Controllers\DataMaster\GradeController;
use App\Http\Controllers\DataMaster\MarketingController;
use App\Http\Controllers\DataMaster\KategoriBarangController;
use App\Http\Controllers\DataMaster\KategoriTiketController;
use App\Http\Controllers\DataMaster\OntController;
use App\Http\Controllers\DataMaster\PajakController;
use App\Http\Controllers\DataMaster\SubKategoriTiketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DataMaster\VendorController;
use App\Http\Controllers\CalonPelangganCorporateController;
use App\Http\Controllers\DokumenPelangganController;
use App\Http\Controllers\PelangganCorporateController;
use App\Http\Controllers\ProposalTeknisController;
use App\Http\Controllers\WorkOrderSurveiController;
use App\Http\Controllers\KontrakController;

use App\Http\Controllers\WorkOrderInstalasiController;
use App\Http\Controllers\BeritaAcaraController;
use App\Http\Controllers\PrePurchaseOrderController;
use App\Http\Controllers\KebutuhanBarangController;
use App\Http\Controllers\ForecastingController;
use App\Http\Controllers\ProformaInvoiceController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\TerminasiPelangganController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Calon Pelanggan Corporate Routes
    Route::prefix('calon-pelanggan-corporate')->name('calon_pelanggan_corporate.')->group(function () {
        Route::get('/', [CalonPelangganCorporateController::class, 'index'])->name('index');
        Route::get('/get-data', [CalonPelangganCorporateController::class, 'getData'])->name('getData');
        Route::get('/create', [CalonPelangganCorporateController::class, 'create'])->name('create');
        Route::post('/', [CalonPelangganCorporateController::class, 'store'])->name('store');
        Route::post('/odp-terdekat', [CalonPelangganCorporateController::class, 'odpTerdekat'])->name('odpTerdekat');
        Route::get('/{id}/tab/pic', [CalonPelangganCorporateController::class, 'tabPic'])->name('tab.pic');
        Route::get('/{id}/tab/lampiran', [CalonPelangganCorporateController::class, 'tabLampiran'])->name('tab.lampiran');
        Route::get('/{id}/tab/service', [CalonPelangganCorporateController::class, 'tabService'])->name('tab.service');
        Route::get('/{id}/tab/dokumen', [CalonPelangganCorporateController::class, 'tabDokumen'])->name('tab.dokumen');
        Route::get('/{id}/tab/proposal', [CalonPelangganCorporateController::class, 'tabProposal'])->name('tab.proposal');
        Route::post('/{id}/approve-proposal', [CalonPelangganCorporateController::class, 'approveProposal'])->name('approveProposal');
        Route::post('/{id}/negosiasi-ulang', [CalonPelangganCorporateController::class, 'negosiasiUlang'])->name('negosiasiUlang');
        Route::post('/{id}/tunda', [CalonPelangganCorporateController::class, 'tunda'])->name('tunda');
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
        Route::get('/{id}/tab/pic', [PelangganCorporateController::class, 'tabPic'])->name('tab.pic');
        Route::get('/{id}/tab/lampiran', [PelangganCorporateController::class, 'tabLampiran'])->name('tab.lampiran');
        Route::get('/{id}/tab/service', [PelangganCorporateController::class, 'tabService'])->name('tab.service');
        Route::get('/{id}', [PelangganCorporateController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PelangganCorporateController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PelangganCorporateController::class, 'update'])->name('update');
        Route::delete('/{id}', [PelangganCorporateController::class, 'destroy'])->name('destroy');
    });

    // Forecasting Routes
    Route::prefix('forecasting')->name('forecasting.')->group(function () {

        // Daftar global (menu sidebar sendiri). Harus didaftarkan sebelum
        // /{pelanggan} supaya "/forecasting/get-data" tidak ketangkap sebagai
        // parameter {pelanggan}.
        Route::get('/', [ForecastingController::class, 'indexAll'])
            ->name('index');

        Route::get('/get-data', [ForecastingController::class, 'getAllData'])
            ->name('getAllData');

        Route::get('/{pelanggan}', [ForecastingController::class, 'index'])
            ->name('byPelanggan');

        Route::get('/get-data/{pelanggan}', [ForecastingController::class, 'getData'])
            ->name('getData');

        Route::get('/create/{pelanggan}', [ForecastingController::class, 'create'])
            ->name('create');

        Route::post('/{pelanggan}', [ForecastingController::class, 'store'])
            ->name('store');

        Route::get('/detail/{forecasting}', [ForecastingController::class, 'show'])
            ->name('show');

        Route::get('/{forecasting}/edit', [ForecastingController::class, 'edit'])
            ->name('edit');

        Route::put('/{forecasting}', [ForecastingController::class, 'update'])
            ->name('update');

        Route::patch('/{forecasting}/status', [ForecastingController::class, 'updateStatus'])
            ->name('updateStatus');

        Route::delete('/{forecasting}', [ForecastingController::class, 'destroy'])
            ->name('destroy');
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

    // Kontrak Routes
    Route::get('/kontrak/get-data', [KontrakController::class, 'getData'])->name('kontrak.getData');
    Route::get('/kontrak/{id}/pdf', [KontrakController::class, 'downloadPdf'])->name('kontrak.downloadPdf');
    Route::get('/kontrak/{id}/download-file', [KontrakController::class, 'downloadFile'])->name('kontrak.downloadFile');
    Route::post('/kontrak/{kontrak}/upload-ttd-pelanggan', [KontrakController::class, 'uploadTtdPelanggan'])->name('kontrak.uploadTtdPelanggan');
    Route::post('/kontrak/{kontrak}/update-status', [KontrakController::class, 'updateStatus'])->name('kontrak.updateStatus');
    Route::resource('kontrak', KontrakController::class);

    // Proforma Invoice Routes
    Route::prefix('proforma-invoice')->name('proforma-invoice.')->group(function () {
        Route::get('/get-data', [ProformaInvoiceController::class, 'getData'])->name('getData');
        Route::get('/get-corporate-services/{id}', [ProformaInvoiceController::class, 'getCorporateServices'])->name('getCorporateServices');
        Route::get('/', [ProformaInvoiceController::class, 'index'])->name('index');
        Route::get('/create', [ProformaInvoiceController::class, 'create'])->name('create');
        Route::post('/', [ProformaInvoiceController::class, 'store'])->name('store');
        Route::get('/{id}', [ProformaInvoiceController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ProformaInvoiceController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProformaInvoiceController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProformaInvoiceController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/update-status', [ProformaInvoiceController::class, 'updateStatus'])->name('updateStatus');
        Route::post('/{id}/convert-to-invoice', [ProformaInvoiceController::class, 'convertToInvoice'])->name('convertToInvoice');
        Route::get('/{id}/download-pdf', [ProformaInvoiceController::class, 'downloadPdf'])->name('downloadPdf');
    });

    // Invoice Routes
    Route::prefix('invoice')->name('invoice.')->group(function () {
        Route::get('/get-data', [InvoiceController::class, 'getData'])->name('getData');
        Route::get('/', [InvoiceController::class, 'index'])->name('index');
        Route::get('/{id}', [InvoiceController::class, 'show'])->name('show');
        Route::put('/{id}', [InvoiceController::class, 'update'])->name('update');
        Route::delete('/{id}', [InvoiceController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/process-payment', [InvoiceController::class, 'processPayment'])->name('processPayment');
        Route::post('/{id}/confirm-payment', [InvoiceController::class, 'confirmPayment'])->name('confirmPayment');
        Route::get('/{id}/download-pdf', [InvoiceController::class, 'downloadPdf'])->name('downloadPdf');
        Route::get('/{id}/download-receipt-pdf', [InvoiceController::class, 'downloadReceiptPdf'])->name('downloadReceiptPdf');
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

        // Grade Routes
        Route::prefix('grade')->name('grade.')->group(function () {
            Route::get('/', [GradeController::class, 'index'])->name('index');
            Route::get('/get-data', [GradeController::class, 'getData'])->name('getData');
            Route::post('/', [GradeController::class, 'store'])->name('store');
            Route::get('/{id}', [GradeController::class, 'show'])->name('show');
            Route::put('/{id}', [GradeController::class, 'update'])->name('update');
            Route::delete('/{id}', [GradeController::class, 'destroy'])->name('destroy');
        });

        // Marketing Routes
        Route::prefix('marketing')->name('marketing.')->group(function () {
            Route::get('/', [MarketingController::class, 'index'])->name('index');
            Route::get('/get-data', [MarketingController::class, 'getData'])->name('getData');
            Route::post('/', [MarketingController::class, 'store'])->name('store');
            Route::get('/{id}', [MarketingController::class, 'show'])->name('show');
            Route::put('/{id}', [MarketingController::class, 'update'])->name('update');
            Route::delete('/{id}', [MarketingController::class, 'destroy'])->name('destroy');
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
        Route::get('/{id}/create-step-2', [ProposalTeknisController::class, 'createStep2'])->name('createStep2');
        Route::post('/{id}/store-step-2', [ProposalTeknisController::class, 'storeStep2'])->name('storeStep2');
        Route::get('/{id}/edit', [ProposalTeknisController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProposalTeknisController::class, 'update'])->name('update');
        Route::get('/{id}', [ProposalTeknisController::class, 'show'])->name('show');
        Route::post('/{id}/update-status', [ProposalTeknisController::class, 'updateStatus'])->name('updateStatus');
        Route::get('/{id}/download-pdf', [ProposalTeknisController::class, 'downloadPdf'])->name('downloadPdf');
        Route::delete('/{id}', [ProposalTeknisController::class, 'destroy'])->name('destroy');
    });

    // WO Instalasi Routes
    Route::prefix('wo-instalasi')->name('wo_instalasi.')->group(function () {
        Route::get('/', [WorkOrderInstalasiController::class, 'index'])->name('index');
        Route::get('/get-data', [WorkOrderInstalasiController::class, 'getData'])->name('data');
        Route::post('/', [WorkOrderInstalasiController::class, 'store'])->name('store');
        Route::get('/{id}', [WorkOrderInstalasiController::class, 'show'])->name('show');
        Route::post('/{id}/pilih-teknisi', [WorkOrderInstalasiController::class, 'pilihTeknisi'])->name('pilih_teknisi');
        Route::post('/{id}/mulai', [WorkOrderInstalasiController::class, 'mulai'])->name('mulai');
        Route::post('/{id}/store-lampiran', [WorkOrderInstalasiController::class, 'storeLampiran'])->name('store_lampiran');
        Route::post('/{id}/add-lampiran', [WorkOrderInstalasiController::class, 'addLampiran'])->name('add_lampiran');
        Route::post('/{id}/selesai', [WorkOrderInstalasiController::class, 'selesai'])->name('selesai');
        Route::post('/{id}/add-lampiran-noc', [WorkOrderInstalasiController::class, 'addLampiranNoc'])->name('add_lampiran_noc');
        Route::post('/{id}/konfirmasi-noc', [WorkOrderInstalasiController::class, 'konfirmasiNoc'])->name('konfirmasi_noc');
        Route::post('/{id}/submit-hasil-tes', [WorkOrderInstalasiController::class, 'submitHasilTes'])->name('submit_hasil_tes');
        Route::post('/{id}/konfirmasi-kacab', [WorkOrderInstalasiController::class, 'konfirmasiKacab'])->name('konfirmasi_kacab');
        Route::post('/{id}/sign-proposal', [WorkOrderInstalasiController::class, 'signProposal'])->name('sign_proposal');
        Route::delete('/{id}/delete-lampiran/{lampiranId}', [WorkOrderInstalasiController::class, 'deleteLampiran'])->name('delete_lampiran');
        Route::post('/{id}/ttd', [WorkOrderInstalasiController::class, 'submitTandaTangan'])->name('submit_ttd');
        Route::get('/{id}/pdf', [WorkOrderInstalasiController::class, 'downloadPdf'])->name('pdf');
        Route::get('/{id}/download-proposal-pdf', [WorkOrderInstalasiController::class, 'downloadProposalPdf'])->name('download_proposal_pdf');
        Route::delete('/{id}', [WorkOrderInstalasiController::class, 'destroy'])->name('destroy');
    });

    // Berita Acara Aktivasi (BAA) Routes
    Route::prefix('berita-acara')->name('berita_acara.')->group(function () {
        Route::get('/', [BeritaAcaraController::class, 'index'])->name('index');
        Route::get('/get-data', [BeritaAcaraController::class, 'getData'])->name('data');
        Route::get('/{id}', [BeritaAcaraController::class, 'show'])->name('show');
        Route::post('/{id}/sign-teknisi', [BeritaAcaraController::class, 'signTeknisi'])->name('sign_teknisi');
        Route::post('/{id}/sign-pelanggan', [BeritaAcaraController::class, 'signPelanggan'])->name('sign_pelanggan');
        Route::get('/{id}/pdf', [BeritaAcaraController::class, 'downloadPdf'])->name('pdf');
        Route::get('/{id}/view-pdf', [BeritaAcaraController::class, 'viewPdf'])->name('view_pdf');
    });

    // Terminasi Pelanggan Routes
    Route::prefix('terminasi')->name('terminasi.')->group(function () {
        Route::get('/', [TerminasiPelangganController::class, 'index'])->name('index');
        Route::get('/get-data', [TerminasiPelangganController::class, 'getData'])->name('getData');
        Route::post('/', [TerminasiPelangganController::class, 'store'])->name('store');
        Route::get('/{id}', [TerminasiPelangganController::class, 'show'])->name('show');
        Route::post('/{id}/pilih-teknisi', [TerminasiPelangganController::class, 'pilihTeknisi'])->name('pilih_teknisi');
        Route::post('/{id}/mulai', [TerminasiPelangganController::class, 'mulai'])->name('mulai');
        Route::post('/{id}/simpan-barang', [TerminasiPelangganController::class, 'simpanBarang'])->name('simpan_barang');
        Route::post('/{id}/hapus-perangkat/{index}', [TerminasiPelangganController::class, 'hapusPerangkat'])->name('hapus_perangkat');
        Route::post('/{id}/simpan-catatan', [TerminasiPelangganController::class, 'simpanCatatan'])->name('simpan_catatan');
        Route::post('/{id}/selesai', [TerminasiPelangganController::class, 'selesai'])->name('selesai');
        Route::post('/{id}/store-lampiran', [TerminasiPelangganController::class, 'storeLampiran'])->name('store_lampiran');
        Route::post('/{id}/add-lampiran', [TerminasiPelangganController::class, 'addLampiran'])->name('add_lampiran');
        Route::delete('/lampiran/{lampiranId}', [TerminasiPelangganController::class, 'hapusLampiran'])->name('hapus_lampiran');
        Route::delete('/{id}', [TerminasiPelangganController::class, 'destroy'])->name('destroy');
    });

    // WO Survei Routes
    Route::prefix('wo-survei')->name('wo_survei.')->group(function () {
        Route::get('/', [WorkOrderSurveiController::class, 'index'])->name('index');
        Route::get('/get-data', [WorkOrderSurveiController::class, 'getData'])->name('data');
        Route::post('/', [WorkOrderSurveiController::class, 'store'])->name('store');
        Route::get('/{id}/detail', [WorkOrderSurveiController::class, 'detail'])->name('detail');
        Route::get('/{id}/layanan-info', [WorkOrderSurveiController::class, 'layananInfo'])->name('layanan_info');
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


    // Tiket Routes
    Route::prefix('tiket')->name('tiket.')->group(function () {
        Route::get('/', [TiketController::class, 'index'])->name('index');
        Route::get('/get-data', [TiketController::class, 'getData'])->name('getData');
        Route::post('/', [TiketController::class, 'store'])->name('store');
        Route::get('/{id}', [TiketController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [TiketController::class, 'edit'])->name('edit');
        Route::put('/{id}', [TiketController::class, 'update'])->name('update');
        Route::post('/{id}/update-status', [TiketController::class, 'updateStatus'])->name('updateStatus');
        Route::post('/{id}/konfirmasi-noc', [TiketController::class, 'konfirmasiNoc'])->name('konfirmasi_noc');
        Route::post('/{id}/mulai', [TiketController::class, 'mulai'])->name('mulai');
        Route::post('/{id}/pilih-teknisi', [TiketController::class, 'pilihTeknisi'])->name('pilih_teknisi');
        Route::post('/{id}/store-lampiran', [TiketController::class, 'storeLampiran'])->name('store_lampiran');
        Route::delete('/{id}', [TiketController::class, 'destroy'])->name('destroy');
        Route::delete('/lampiran/{lampiranId}', [TiketController::class, 'destroyLampiran'])->name('destroy_lampiran');
        Route::get('/sub-kategoris/{kategoriId}', [TiketController::class, 'getSubKategoris'])->name('subKategoris');
        Route::get('/pelanggan-search', [TiketController::class, 'getPelangganSearch'])->name('pelangganSearch');
        Route::get('/penugasan-search', [TiketController::class, 'getPenugasanSearch'])->name('penugasanSearch');
    });

    // Dokumen Pelanggan
    Route::prefix('dokumen-pelanggan')->name('dokumen_pelanggan.')->group(function () {
        Route::get('/dokumen/{id}', [DokumenPelangganController::class, 'getDokumen'])->name('get_dokumen');
        Route::post('/upload', [DokumenPelangganController::class, 'store'])->name('store');
        Route::put('/{id}/update', [DokumenPelangganController::class, 'update'])->name('update');
        Route::put('/{id}/status', [DokumenPelangganController::class, 'updateStatus'])->name('update_status');
        Route::delete('/{id}', [DokumenPelangganController::class, 'destroy'])->name('destroy');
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

    // Kebutuhan Barang Routes
    Route::prefix('kebutuhan-barang')->name('kebutuhan_barang.')->group(function () {
        Route::get('/', [KebutuhanBarangController::class, 'index'])->name('index');
        Route::get('/get-pelanggan', [KebutuhanBarangController::class, 'getPelangganData'])->name('getPelanggan');
        Route::get('/get-data', [KebutuhanBarangController::class, 'getData'])->name('getData');
        Route::post('/store', [KebutuhanBarangController::class, 'store'])->name('store');
        Route::delete('/{id}', [KebutuhanBarangController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/detail', [KebutuhanBarangController::class, 'detail'])->name('detail');
        Route::post('/alokasi', [KebutuhanBarangController::class, 'alokasi'])->name('alokasi');
        Route::get('/{barangId}/riwayat', [KebutuhanBarangController::class, 'riwayat'])->name('riwayat');
    });

    // Purchase Order Routes
    Route::prefix('purchase-order')->name('pre_purchase_order.')->group(function () {
        Route::get('/', [PrePurchaseOrderController::class, 'index'])->name('index');
        Route::get('/get-data', [PrePurchaseOrderController::class, 'getData'])->name('getData');
        Route::get('/create', [PrePurchaseOrderController::class, 'create'])->name('create');
        Route::post('/', [PrePurchaseOrderController::class, 'store'])->name('store');
        Route::get('/{id}', [PrePurchaseOrderController::class, 'show'])->name('show');
        Route::post('/{id}/update-status', [PrePurchaseOrderController::class, 'updateStatus'])->name('updateStatus');
        Route::delete('/{id}', [PrePurchaseOrderController::class, 'destroy'])->name('destroy');
    });

    // route untuk logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
