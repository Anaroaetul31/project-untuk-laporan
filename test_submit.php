<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\PelangganCorporate;
use App\Models\ProposalTeknis;
use App\Models\ProposalServiceCost;
use Illuminate\Support\Facades\DB;

try {
    $pelanggan = PelangganCorporate::first();
    if (!$pelanggan) {
        echo "No pelanggan found.\n";
        exit;
    }

    echo "Testing with Pelanggan ID: " . $pelanggan->id . "\n";

    DB::beginTransaction();

    $proposal = ProposalTeknis::create([
        'pelanggan_corporate_id' => $pelanggan->id,
        'tanggal_dibuat' => date('Y-m-d'),
        'masa_berlaku' => 30,
        'status' => 'Review'
    ]);

    echo "Proposal created with ID: " . $proposal->id . "\n";

    $services = DB::table('pelanggan_corporate_services')
        ->where('pelanggan_id', $pelanggan->id)
        ->get();

    echo "Found " . count($services) . " services.\n";

    foreach ($services as $service) {
        ProposalServiceCost::create([
            'proposal_teknis_id' => $proposal->id,
            'corporate_service_id' => $service->corporate_service_id,
            'deskripsi' => $service->deskripsi,
            'vendor' => $service->vendor,
            'harga' => $service->harga,
            'unit' => $service->unit,
            'ppn' => $service->ppn,
            'total_harga' => $service->total_harga,
            'pembayaran' => $service->pembayaran,
        ]);
        echo "Created service cost.\n";
    }

    DB::rollBack();
    echo "SUCCESS!\n";
} catch (\Exception $e) {
    DB::rollBack();
    echo "ERROR: " . $e->getMessage() . "\n";
}
