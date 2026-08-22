<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "--- DAFTAR GUDANG ---" . PHP_EOL;
foreach (App\Models\Gudang::all() as $g) {
    echo "ID: " . $g->id . " | Kode: " . $g->kode_gudang . " | Nama: " . $g->nama_gudang . PHP_EOL;
}

echo PHP_EOL . "--- DAFTAR BARANG & GUDANGNYA ---" . PHP_EOL;
foreach (App\Models\Barang::with('gudangs')->get() as $b) {
    echo $b->kode_barang . " - " . $b->nama_barang . " (Total Stok: " . $b->stok . "): ";
    foreach ($b->gudangs as $g) {
        echo "[" . $g->nama_gudang . " (ID: " . $g->id . "): " . $g->pivot->stok . " Pcs] ";
    }
    echo PHP_EOL;
}
