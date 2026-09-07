
<?php
require __DIR__."/vendor/autoload.php";
$app = require_once __DIR__."/bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$gb = App\Models\GudangBarang::find(22);
if ($gb) {
    echo "ID: " . $gb->id . "\n";
    echo "Gudang ID: " . $gb->gudang_id . "\n";
    echo "Barang ID: " . $gb->barang_id . "\n";
    echo "Gudang Name: " . ($gb->gudang ? $gb->gudang->nama_gudang : "null") . "\n";
} else {
    echo "GudangBarang 22 not found\n";
}

