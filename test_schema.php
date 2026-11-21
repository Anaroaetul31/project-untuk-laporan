<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "BA: \n";
echo json_encode(\Illuminate\Support\Facades\Schema::getColumnListing('berita_acara_instalasis'));
echo "\nProposal: \n";
echo json_encode(\Illuminate\Support\Facades\Schema::getColumnListing('work_order_proposals'));
echo "\nLampiran: \n";
echo json_encode(\Illuminate\Support\Facades\Schema::getColumnListing('workorder_instalasi_lampirans'));
