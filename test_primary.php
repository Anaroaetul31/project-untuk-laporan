<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;

$models = [Province::class, City::class, District::class, Village::class];
foreach ($models as $m) {
    $inst = new $m;
    echo "Model: $m\n";
    echo "  Table: " . $inst->getTable() . "\n";
    echo "  Primary Key: " . $inst->getKeyName() . "\n";
    echo "  Key Type: " . $inst->getKeyType() . "\n";
}
