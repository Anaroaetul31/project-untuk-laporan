<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\CalonPelangganCorporateController;

try {
    Illuminate\Support\Facades\Auth::loginUsingId(1);
    
    $controller = new CalonPelangganCorporateController();
    $response = $controller->create();
    
    // Check if response is a View or Redirect
    if ($response instanceof \Illuminate\View\View) {
        $html = $response->render();
        if (preg_match('/<select[^>]*id="provinsi_select"[^>]*>(.*?)<\/select>/is', $html, $matches)) {
            echo "FOUND provinsi_select:\n" . trim($matches[1]) . "\n";
        } else {
            echo "provinsi_select NOT FOUND in HTML!\n";
        }
    } else {
        echo "Response is not a View. Class: " . get_class($response) . "\n";
        if (method_exists($response, 'getSession')) {
            echo "Session errors: " . print_r($response->getSession()->get('errors'), true) . "\n";
        }
    }
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "TRACE:\n" . $e->getTraceAsString() . "\n";
}
