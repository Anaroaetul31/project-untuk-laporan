<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\WilayahPelayanan;
use App\Models\Barang;
use App\Models\PermintaanBarang;
use App\Models\PermintaanBarangDetail;
use Carbon\Carbon;

$wp = WilayahPelayanan::first();
$b1 = Barang::firstOrCreate(['kode_barang' => 'DUM-01'], ['nama_barang' => 'Router Dummy 1', 'tipe_item' => 'stok', 'satuan' => 'Pcs']);
$b2 = Barang::firstOrCreate(['kode_barang' => 'DUM-02'], ['nama_barang' => 'Kabel Dummy 2', 'tipe_item' => 'stok', 'satuan' => 'Roll']);

for ($i = 1; $i <= 3; $i++) {
    $pb = PermintaanBarang::create([
        'kode_permintaan' => 'REQ-DUMMY-' . rand(1000, 9999),
        'tanggal_permintaan' => Carbon::now()->subDays($i),
        'referensi_pemasangan_id' => 'PEM-NEW-' . rand(100,999),
        'nama_teknisi' => 'Teknisi ' . $i,
        'wilayah_pelayanan_id' => $wp->id,
        'zone_code' => 'ZONE-TEST',
        'status' => $i == 1 ? 'Menunggu' : ($i == 2 ? 'Diproses PO' : 'Dikirim'),
        'keterangan' => "Keterangan tambahan untuk data ke-$i"
    ]);

    PermintaanBarangDetail::create([
        'permintaan_barang_id' => $pb->id,
        'barang_id' => $b1->id,
        'qty_diminta' => rand(1, 10)
    ]);
}

echo "3 Data Dummy Tambahan Berhasil Dibuat!\n";
