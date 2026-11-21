<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$c = new App\Http\Controllers\WorkOrderInstalasiController();
$pegawai = App\Models\Pegawai::first();

// Create new WO
$req1 = Illuminate\Http\Request::create('/test1', 'POST', ['pelanggan_id' => 1, 'tanggal' => '2026-07-25']);
$req1->headers->set('X-Requested-With', 'XMLHttpRequest');
$r1 = $c->store($req1);
$msg1 = json_decode($r1->getContent(), true)['message'];
// Extract nomor_wo
preg_match('/WO\/I\/FBT\/([^\"]+)/', $msg1, $matches);
$nomorWo = 'WO/I/FBT/' . $matches[1];
$wo = App\Models\WorkOrderInstalasi::where('nomor_wo', $nomorWo)->first();

echo "STORE SUCCESS. ID: " . $wo->id . "\n";

// TEST 2: PILIH TEKNISI
$req2 = Illuminate\Http\Request::create('/test2', 'POST', [
    'teknisi_1' => $pegawai->id,
    'teknisi_2' => null
]);
$req2->headers->set('X-Requested-With', 'XMLHttpRequest');
$r2 = $c->pilihTeknisi($req2, $wo->id);
echo "PILIH TEKNISI:\n";
echo $r2->getContent() . "\n";

// TEST 3: MULAI
$req3 = Illuminate\Http\Request::create('/test3', 'POST', []);
$req3->headers->set('X-Requested-With', 'XMLHttpRequest');
$r3 = $c->mulai($wo->id);
echo "MULAI:\n";
echo json_encode($r3->getData(true)) . "\n";

// TEST 4: SELESAI
$req4 = Illuminate\Http\Request::create('/test4', 'POST', [
    'catatan' => 'Selesai testing'
]);
$req4->headers->set('X-Requested-With', 'XMLHttpRequest');
$r4 = $c->selesai($req4, $wo->id);
echo "SELESAI:\n";
echo json_encode($r4->getData(true)) . "\n";
