<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$controller = new \App\Http\Controllers\WorkOrderInstalasiController();
$response = $controller->getData(request());
echo json_encode(json_decode($response->getContent()), JSON_PRETTY_PRINT);
