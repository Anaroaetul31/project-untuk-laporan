<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$pelanggan_id = 1; // Try to use a valid id
$customers = \App\Models\PelangganCorporate::all();
if(count($customers) > 0) {
    $pelanggan_id = $customers->first()->id;
    echo "Using Pelanggan ID: " . $pelanggan_id . "\n";
    try {
        // simulate auth for activity logger
        auth()->loginUsingId(1);
        \App\Http\Controllers\WorkOrderInstalasiController::autoCreateDraft($pelanggan_id);
        echo "Success!\n";
    } catch (\Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
        echo $e->getTraceAsString() . "\n";
    }
}
