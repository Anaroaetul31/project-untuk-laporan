<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$wo = \App\Models\WorkOrderInstalasi::orderBy('id', 'desc')->first();
if ($wo) {
    echo "WO ID: " . $wo->id . "\n";
    echo "Nomor: " . $wo->nomor_wo . "\n";
    $proposal = $wo->workOrderProposal;
    if ($proposal) {
        echo "Ada proposal: " . $proposal->nomor_proposal . "\n";
    } else {
        echo "TIDAK ADA proposal.\n";
    }
}
