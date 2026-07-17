<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\ProposalTeknisController;

try {
    $request = Request::create('/proposal-teknis', 'POST', [
        'pelanggan_corporate_id' => 1,
        'tanggal_dibuat' => date('Y-m-d'),
        'masa_berlaku' => 30,
        '_token' => csrf_token() // May not be needed if testing controller directly
    ]);

    $controller = new ProposalTeknisController();
    $response = $controller->store($request);

    echo "Status Code: " . $response->getStatusCode() . "\n";
    if ($response->isRedirect()) {
        echo "Redirect URL: " . $response->headers->get('Location') . "\n";
        
        $session = $request->getSession();
        if ($session && $session->has('errors')) {
            echo "Validation Errors: " . print_r($session->get('errors')->all(), true) . "\n";
        }
    } else {
        echo "Response Content: " . substr($response->getContent(), 0, 500) . "\n";
    }

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
