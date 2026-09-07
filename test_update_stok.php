<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$gb = \App\Models\GudangBarang::first();
if ($gb) {
    $gb->stok = $gb->stok + 1;
    $gb->save();
}

$logs = \Spatie\Activitylog\Models\Activity::latest()->take(1)->get(['id', 'subject_type', 'event', 'properties', 'attribute_changes']);
echo json_encode($logs, JSON_PRETTY_PRINT);
