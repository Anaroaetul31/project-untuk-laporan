<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$log = \Spatie\Activitylog\Models\Activity::where('event', 'updated')->latest()->first();

$logPropsRaw = $log->properties ? (is_array($log->properties) ? $log->properties : $log->properties->toArray()) : [];
$attrChanges = is_string($log->attribute_changes) ? json_decode($log->attribute_changes, true) : (is_object($log->attribute_changes) ? (array)$log->attribute_changes : $log->attribute_changes);
$logProps = (is_countable($attrChanges) ? count($attrChanges) : 0) > 0 ? $attrChanges : $logPropsRaw;

echo "logPropsRaw:\n";
print_r($logPropsRaw);

echo "attrChanges:\n";
print_r($attrChanges);

echo "logProps:\n";
print_r($logProps);

$keys = [];
if (isset($logProps['attributes']) && is_iterable($logProps['attributes'])) {
    $keys = collect($logProps['attributes'])->keys()->toArray();
    $keys = array_diff($keys, ['updated_at', 'created_at', 'deleted_at', 'tanggal_cetak_qr', 'tanggal_pemasangan', 'password', 'remember_token']);
}

echo "keys:\n";
print_r($keys);
