<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$pelanggans = \App\Models\PelangganCorporate::whereHas('workOrderSurvei', function($q) {
    $q->where('status', 'selesai')->whereHas('barangs', function($q2) {
        $q2->where('status_alokasi', 'dialokasikan');
    });
})->whereDoesntHave('workOrderSurvei', function($q) {
    $q->where('status', 'selesai')->whereHas('barangs', function($q2) {
        $q2->where('status_alokasi', 'menunggu');
    });
})->whereDoesntHave('workOrderInstalasi', function($q) {
    $q->where('status', '!=', 'selesai');
})->get();

echo "Found " . count($pelanggans) . " fully allocated pelanggans without WO Instalasi.\n";

auth()->loginUsingId(1);
foreach($pelanggans as $p) {
    echo "Creating for: " . $p->nama_corporate . "\n";
    \App\Http\Controllers\WorkOrderInstalasiController::autoCreateDraft($p->id);
}
echo "Done.\n";
