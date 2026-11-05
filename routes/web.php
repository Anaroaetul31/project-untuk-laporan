<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\PemasokController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\FakturPemasokController;
use App\Http\Controllers\TransaksiGudangController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\WilayahPelayananController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\PermissionController;
/*
|--------------------------------------------------------------------------
| Web Routes - Stoknesia Purchase Order Application
|--------------------------------------------------------------------------
*/

// Redirect Root to Dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

// Dashboard Routes
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Export Laporan (Restricted to lihat_laporan)
Route::middleware(['permission:lihat_laporan'])->group(function () {
    Route::get('/dashboard/export-excel', [DashboardController::class, 'exportCsv'])->name('dashboard.export_csv');
    Route::get('/dashboard/export-pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.export_pdf');
});

// Barang (Master Items & Stok) Routes
Route::middleware(['permission:view_barang'])->group(function () {
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/data-json', [BarangController::class, 'getDataJson'])->name('barang.data_json');
    Route::get('/barang/stok', [BarangController::class, 'stok'])->name('barang.stok');
    Route::get('/barang/{id}', [BarangController::class, 'show'])->name('barang.show');

    // Kategori Barang Routes
    Route::get('/kategori_barang', [KategoriBarangController::class, 'index'])->name('kategori_barang.index');
    Route::get('/kategori_barang/data-json', [KategoriBarangController::class, 'getDataJson'])->name('kategori_barang.data_json');
    Route::get('/kategori_barang/{id}', [KategoriBarangController::class, 'show'])->name('kategori_barang.show');
});
Route::middleware(['permission:kelola_barang|kelola_kategori_barang'])->group(function () {
    Route::post('/kategori_barang', [KategoriBarangController::class, 'store'])->name('kategori_barang.store');
    Route::put('/kategori_barang/{id}', [KategoriBarangController::class, 'update'])->name('kategori_barang.update');
    Route::delete('/kategori_barang/{id}', [KategoriBarangController::class, 'destroy'])->name('kategori_barang.destroy');
});
Route::middleware(['permission:kelola_barang'])->group(function () {
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');
});

// Pemasok / Supplier Routes
Route::middleware(['permission:view_pemasok'])->group(function () {
    Route::get('/pemasok', [PemasokController::class, 'index'])->name('pemasok.index');
    Route::get('/pemasok/data-json', [PemasokController::class, 'getDataJson'])->name('pemasok.data_json');
    Route::get('/pemasok/{id}', [PemasokController::class, 'show'])->name('pemasok.show');
});
Route::middleware(['permission:kelola_pemasok'])->group(function () {
    Route::post('/pemasok', [PemasokController::class, 'store'])->name('pemasok.store');
    Route::put('/pemasok/{id}', [PemasokController::class, 'update'])->name('pemasok.update');
    Route::delete('/pemasok/{id}', [PemasokController::class, 'destroy'])->name('pemasok.destroy');
});

// Gudang / Warehouse Routes
Route::middleware(['permission:view_gudang'])->group(function () {
    Route::get('/gudang', [GudangController::class, 'index'])->name('gudang.index');
    Route::get('/gudang/data-json', [GudangController::class, 'getDataJson'])->name('gudang.data_json');
    Route::get('/gudang/{id}', [GudangController::class, 'show'])->name('gudang.show');
});
Route::middleware(['permission:kelola_gudang'])->group(function () {
    Route::post('/gudang', [GudangController::class, 'store'])->name('gudang.store');
    Route::put('/gudang/{id}', [GudangController::class, 'update'])->name('gudang.update');
    Route::delete('/gudang/{id}', [GudangController::class, 'destroy'])->name('gudang.destroy');
    Route::post('/gudang/{gudang_id}/barang', [GudangController::class, 'addBarang'])->name('gudang.add_barang');
    Route::match(['put', 'patch'], '/gudang/{gudang_id}/barang/{barang_id}', [GudangController::class, 'updateBarang'])->name('gudang.update_barang');
    Route::match(['put', 'patch'], '/gudang/{gudang_id}/update-barang/{barang_id}', [GudangController::class, 'updateBarang']);
    Route::delete('/gudang/{gudang_id}/barang/{barang_id}', [GudangController::class, 'removeBarang'])->name('gudang.remove_barang');
});

// Purchase Order Routes
Route::middleware(['permission:buat_po'])->group(function () {
    Route::get('/purchase_order/create', [PurchaseOrderController::class, 'create'])->name('purchase_order.create');
    Route::post('/purchase_order', [PurchaseOrderController::class, 'store'])->name('purchase_order.store');
});
Route::middleware(['permission:view_po'])->group(function () {
    Route::get('/purchase_order', [PurchaseOrderController::class, 'index'])->name('purchase_order.index');
    Route::get('/purchase_order/data-json', [PurchaseOrderController::class, 'getDataJson'])->name('purchase_order.data_json');
    Route::get('/purchase_order/{id}', [PurchaseOrderController::class, 'show'])->name('purchase_order.show');
    Route::get('/purchase_order/{id}/pdf', [PurchaseOrderController::class, 'exportPdf'])->name('purchase_order.export_pdf');
});
Route::middleware(['permission:approve_po'])->group(function () {
    Route::match(['post', 'patch'], '/purchase_order/{id}/status', [PurchaseOrderController::class, 'updateStatus'])->name('purchase_order.update_status');
});
Route::middleware(['permission:hapus_po'])->group(function () {
    Route::delete('/purchase_order/{id}', [PurchaseOrderController::class, 'destroy'])->name('purchase_order.destroy');
});

// Faktur Pemasok / Supplier Invoice Routes
Route::middleware(['permission:kelola_faktur'])->group(function () {
    Route::get('/faktur_pemasok/create', [FakturPemasokController::class, 'create'])->name('faktur_pemasok.create');
    Route::post('/faktur_pemasok', [FakturPemasokController::class, 'store'])->name('faktur_pemasok.store');
    Route::match(['post', 'patch'], '/faktur_pemasok/{id}/lunasi', [FakturPemasokController::class, 'lunasi'])->name('faktur_pemasok.lunasi');
    Route::post('/faktur_pemasok/{id}/catat-termin', [FakturPemasokController::class, 'catatPembayaranTermin'])->name('faktur_pemasok.catat_termin');
    Route::delete('/faktur_pemasok/{id}', [FakturPemasokController::class, 'destroy'])->name('faktur_pemasok.destroy');
});
Route::middleware(['permission:view_faktur|terima_barang'])->group(function () {
    Route::get('/faktur_pemasok', [FakturPemasokController::class, 'index'])->name('faktur_pemasok.index');
    Route::get('/faktur_pemasok/data-json', [FakturPemasokController::class, 'getDataJson'])->name('faktur_pemasok.data_json');
    Route::get('/faktur_pemasok/detail-po/{id}', [FakturPemasokController::class, 'getDetailPo'])->name('faktur_pemasok.detail_po');
    Route::get('/faktur_pemasok/po_details/{id}', [FakturPemasokController::class, 'getDetailPo']);
    Route::get('/faktur_pemasok/{id}/pdf', [FakturPemasokController::class, 'exportPdf'])->name('faktur_pemasok.export_pdf');
    Route::get('/faktur_pemasok/{id}', [FakturPemasokController::class, 'show'])->name('faktur_pemasok.show');
});
Route::middleware(['permission:terima_barang'])->group(function () {
    Route::match(['post', 'patch'], '/faktur_pemasok/{id}/terima-barang', [FakturPemasokController::class, 'terimaBarang'])->name('faktur_pemasok.terima_barang');
});

// Transaksi Gudang Routes
Route::middleware(['permission:kelola_transaksi_gudang'])->group(function () {
    Route::get('/transaksi_gudang/create', [TransaksiGudangController::class, 'create'])->name('transaksi_gudang.create');
    Route::post('/transaksi_gudang', [TransaksiGudangController::class, 'store'])->name('transaksi_gudang.store');
    Route::get('/transaksi_gudang/{id}/edit', [TransaksiGudangController::class, 'edit'])->name('transaksi_gudang.edit');
    Route::put('/transaksi_gudang/{id}', [TransaksiGudangController::class, 'update'])->name('transaksi_gudang.update');
    Route::delete('/transaksi_gudang/{id}', [TransaksiGudangController::class, 'destroy'])->name('transaksi_gudang.destroy');
});
Route::middleware(['permission:view_transaksi_gudang'])->group(function () {
    Route::get('/transaksi_gudang', [TransaksiGudangController::class, 'index'])->name('transaksi_gudang.index');
    Route::get('/transaksi_gudang/data-json', [TransaksiGudangController::class, 'getDataJson'])->name('transaksi_gudang.data_json');
    Route::get('/transaksi_gudang/{id}/cetak-barcode', [TransaksiGudangController::class, 'cetakBarcode'])->name('transaksi_gudang.cetak_barcode');
    Route::get('/transaksi_gudang/{id}', [TransaksiGudangController::class, 'show'])->name('transaksi_gudang.show');
});

// Wilayah Pelayanan Routes
Route::middleware(['permission:kelola_wilayah'])->group(function () {
    Route::get('/wilayah_pelayanan', [WilayahPelayananController::class, 'index'])->name('wilayah_pelayanan.index');
    Route::get('/wilayah_pelayanan/data-json', [WilayahPelayananController::class, 'getDataJson'])->name('wilayah_pelayanan.data_json');
    Route::post('/wilayah_pelayanan/sync', [WilayahPelayananController::class, 'sync'])->name('wilayah_pelayanan.sync');
    Route::post('/wilayah_pelayanan', [WilayahPelayananController::class, 'store'])->name('wilayah_pelayanan.store');
    Route::get('/wilayah_pelayanan/{id}', [WilayahPelayananController::class, 'show'])->name('wilayah_pelayanan.show');
    Route::put('/wilayah_pelayanan/{id}', [WilayahPelayananController::class, 'update'])->name('wilayah_pelayanan.update');
    Route::delete('/wilayah_pelayanan/{id}', [WilayahPelayananController::class, 'destroy'])->name('wilayah_pelayanan.destroy');
});

// Permintaan Barang Routes (Microservice)
Route::middleware(['auth'])->group(function () {
    Route::get('/permintaan_barang/data-json', [App\Http\Controllers\PermintaanBarangController::class, 'getDataJson'])->name('permintaan_barang.data_json');
    Route::resource('permintaan_barang', App\Http\Controllers\PermintaanBarangController::class)->only(['index', 'show']);
    Route::post('/permintaan_barang/{id}/confirm', [App\Http\Controllers\PermintaanBarangController::class, 'confirm'])->name('permintaan_barang.confirm');
    Route::post('/permintaan_barang/{id}/reject', [App\Http\Controllers\PermintaanBarangController::class, 'reject'])->name('permintaan_barang.reject');
});

// Pengajuan Transfer Antar-Gudang (Inter-Warehouse Transfer Request)
Route::middleware(['auth'])->group(function () {
    Route::middleware(['permission:kelola_pengajuan_transfer|kelola_transaksi_gudang|kelola_gudang'])->group(function () {
        Route::get('/pengajuan_transfer/create', [App\Http\Controllers\PengajuanTransferController::class, 'create'])->name('pengajuan_transfer.create');
        Route::post('/pengajuan_transfer', [App\Http\Controllers\PengajuanTransferController::class, 'store'])->name('pengajuan_transfer.store');
        Route::post('/pengajuan_transfer/{id}/approve-send', [App\Http\Controllers\PengajuanTransferController::class, 'approveAndSend'])->name('pengajuan_transfer.approve_send');
        Route::post('/pengajuan_transfer/{id}/alihkan', [App\Http\Controllers\PengajuanTransferController::class, 'alihkanGudang'])->name('pengajuan_transfer.alihkan');
        Route::match(['get', 'post'], '/pengajuan_transfer/{id}/eskalasi-po', [App\Http\Controllers\PengajuanTransferController::class, 'eskalasiPo'])->name('pengajuan_transfer.eskalasi_po');
        Route::post('/pengajuan_transfer/{id}/reject', [App\Http\Controllers\PengajuanTransferController::class, 'reject'])->name('pengajuan_transfer.reject');
    });

    Route::middleware(['permission:view_pengajuan_transfer|view_transaksi_gudang'])->group(function () {
        Route::get('/pengajuan_transfer', [App\Http\Controllers\PengajuanTransferController::class, 'index'])->name('pengajuan_transfer.index');
        Route::get('/pengajuan_transfer/{id}', [App\Http\Controllers\PengajuanTransferController::class, 'show'])->name('pengajuan_transfer.show');
        Route::get('/pengajuan_transfer/{id}/cetak', [App\Http\Controllers\PengajuanTransferController::class, 'cetak'])->name('pengajuan_transfer.cetak');
    });
});

// Pengaturan & Bantuan Routes
// Manajemen Aset Lapangan Routes
Route::middleware(['permission:kelola_aset'])->group(function () {
    Route::get('/aset/pemasangan', [AsetController::class, 'pemasangan'])->name('aset.pemasangan');
    Route::post('/aset/pemasangan', [AsetController::class, 'storePemasangan'])->name('aset.store_pemasangan');
    Route::post('/aset/{id}/kembalikan', [AsetController::class, 'kembalikan'])->name('aset.kembalikan');
    Route::post('/aset/{id}/tandai-rusak', [AsetController::class, 'tandaiRusak'])->name('aset.tandai_rusak');
    Route::post('/aset/mark-qr-printed', [AsetController::class, 'markQrPrinted'])->name('aset.mark_qr_printed');
    Route::get('/aset/{id}/pasang', [AsetController::class, 'formPemasanganHold'])->name('aset.form_pemasangan_hold');
    Route::post('/aset/{id}/update-pemasangan-hold', [AsetController::class, 'updatePemasanganHold'])->name('aset.update_pemasangan_hold');
});
Route::middleware(['permission:view_aset'])->group(function () {
    Route::get('/aset', [AsetController::class, 'index'])->name('aset.index');
    Route::get('/aset/data-json', [AsetController::class, 'getDataJson'])->name('aset.data_json');
    Route::get('/aset/scan-qr', [AsetController::class, 'scanQr'])->name('aset.scan_qr');
    Route::get('/aset/cetak-qr', [AsetController::class, 'cetakQr'])->name('aset.cetak_qr');
    Route::get('/aset/{id}', [AsetController::class, 'show'])->name('aset.show');
});

// Log Aktivitas Route
Route::middleware(['permission:lihat_log_aktivitas'])->group(function () {
    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity_log.index');
    Route::get('/activity-log/data-json', [ActivityLogController::class, 'getDataJson'])->name('activity_log.data_json');
});

Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

Route::get('/bantuan', function () {
    return view('bantuan.index');
})->name('bantuan.index');

// Data Pegawai & Jabatan Routes (Restricted to Super Admin)
Route::group(['middleware' => ['role:Super Admin']], function () {
    Route::get('pegawai/export', [PegawaiController::class, 'exportExcel'])->name('pegawai.export');
    Route::post('pegawai/import', [PegawaiController::class, 'importExcel'])->name('pegawai.import');
    Route::get('pegawai/data-json', [PegawaiController::class, 'getDataJson'])->name('pegawai.data_json');
    Route::resource('pegawai', PegawaiController::class)->except(['show']);
    Route::get('jabatan/data-json', [JabatanController::class, 'getDataJson'])->name('jabatan.data_json');
    Route::resource('jabatan', JabatanController::class)->except(['show']);
    Route::get('permission/data-json', [PermissionController::class, 'getDataJson'])->name('permission.data_json');
    Route::resource('permission', PermissionController::class)->except(['show']);
});

});
