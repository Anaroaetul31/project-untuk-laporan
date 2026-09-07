
<?php
require __DIR__."/vendor/autoload.php";
$app = require_once __DIR__."/bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$gudangs = App\Models\Gudang::all();
foreach($gudangs as $g) {
    echo $g->id . ": " . $g->nama_gudang . "\n";
}

