
<?php
require __DIR__."/vendor/autoload.php";
$app = require_once __DIR__."/bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$g = App\Models\GudangBarang::first();
echo "GudangBarang attributes:\n";
print_r($g->toArray());
echo "\nRelations:\n";
if(method_exists($g, "barang")) {
    $b = $g->barang;
    echo "Barang name: " . ($b ? $b->nama_barang : "None") . "\n";
}

