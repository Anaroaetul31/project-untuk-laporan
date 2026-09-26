<?php
use App\Models\PermintaanBarang;
use App\Models\PermintaanBarangDetail;
use App\Models\Barang;
use App\Models\Gudang;
use App\Models\WilayahPelayanan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

$wilayah = WilayahPelayanan::firstOrCreate(['nama_wilayah' => 'Wilayah Dummy Pusat']);
$gudang = Gudang::firstOrCreate(
    ['nama_gudang' => 'Gudang Pusat Dummy'],
    ['wilayah_pelayanan_id' => $wilayah->id, 'kode_gudang' => 'GDG-001']
);

$permintaan = PermintaanBarang::create([
    'kode_permintaan' => 'REQ-FULL-STOK-' . rand(100,999),
    'tanggal_permintaan' => Carbon::now(),
    'nama_teknisi' => 'Teknisi Handal',
    'referensi_pemasangan_id' => 'PEM-NEW-999',
    'wilayah_pelayanan_id' => $wilayah->id,
    'status' => 'Menunggu'
]);

$barang1 = Barang::firstOrCreate(['kode_barang' => 'BRG-X1', 'nama_barang' => 'Kabel UTP 100m']);
$barang2 = Barang::firstOrCreate(['kode_barang' => 'BRG-X2', 'nama_barang' => 'Router Modem Z']);

DB::table('gudang_barang')->updateOrInsert(
    ['gudang_id' => $gudang->id, 'barang_id' => $barang1->id],
    ['stok' => 1000] // Stok sangat banyak
);

DB::table('gudang_barang')->updateOrInsert(
    ['gudang_id' => $gudang->id, 'barang_id' => $barang2->id],
    ['stok' => 500] // Stok sangat banyak
);

PermintaanBarangDetail::create([
    'permintaan_barang_id' => $permintaan->id,
    'barang_id' => $barang1->id,
    'qty_diminta' => 10,
    'keterangan' => 'Untuk tes kirim'
]);

PermintaanBarangDetail::create([
    'permintaan_barang_id' => $permintaan->id,
    'barang_id' => $barang2->id,
    'qty_diminta' => 5,
    'keterangan' => 'Untuk tes kirim'
]);

echo "Dummy data created with ID: " . $permintaan->id . "\n";
