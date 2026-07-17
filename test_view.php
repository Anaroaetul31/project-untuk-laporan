<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ProposalTeknis;
use Illuminate\Support\ViewErrorBag;

try {
    $proposal = ProposalTeknis::first();
    
    $view = view('proposal-teknis.create-step-2', [
        'proposal' => $proposal,
        'errors' => new ViewErrorBag()
    ])->render();
    
    echo "View rendered successfully. Length: " . strlen($view) . "\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
