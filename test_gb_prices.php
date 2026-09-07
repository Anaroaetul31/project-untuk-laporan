
<?php
require __DIR__."/vendor/autoload.php";
$app = require_once __DIR__."/bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$gbs = App\Models\GudangBarang::where("barang_id", 12)->get();
foreach($gbs as $gb) {
    echo "Gudang: " . $gb->gudang_id . " Harga: " . $gb->harga_beli . "\n";
}

