<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
// Bootstrap properly to avoid Facade error
$kernel->bootstrap();

$request = Illuminate\Http\Request::create('/pelanggan-corporate/get-data', 'GET', [
    'draw' => 1,
    'columns' => [
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'searchable' => 'false', 'orderable' => 'false', 'search' => ['value' => '', 'regex' => 'false']],
        ['data' => 'customer_id', 'name' => 'kode_corporate', 'searchable' => 'true', 'orderable' => 'true', 'search' => ['value' => '', 'regex' => 'false']],
        ['data' => 'name', 'name' => 'nama_corporate', 'searchable' => 'true', 'orderable' => 'true', 'search' => ['value' => '', 'regex' => 'false']],
    ],
    'order' => [
        ['column' => 0, 'dir' => 'asc']
    ],
    'start' => 0,
    'length' => 10,
    'search' => ['value' => '', 'regex' => 'false']
], [], [], [], ['HTTP_X-Requested-With' => 'XMLHttpRequest']);

Illuminate\Support\Facades\Auth::loginUsingId(1);
$response = $kernel->handle($request);
echo $response->getContent();
