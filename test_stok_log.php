<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$logs = \Spatie\Activitylog\Models\Activity::where('event', 'updated')
    ->where('properties', 'like', '%"stok"%')
    ->limit(10)
    ->get(['id', 'subject_type', 'properties']);

echo json_encode($logs, JSON_PRETTY_PRINT);
