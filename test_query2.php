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
})->orderBy('nama_corporate')->get();

echo 'Found: ' . count($pelanggans) . "\n";
foreach($pelanggans as $p) {
    echo $p->nama_corporate . " | WO Instalasi count: " . $p->workOrderInstalasi()->count() . "\n";
}
