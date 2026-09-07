
<?php
require __DIR__."/vendor/autoload.php";
$app = require_once __DIR__."/bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$logs = Spatie\Activitylog\Models\Activity::latest()->take(5)->get();
foreach($logs as $log) {
    echo $log->created_at . " | " . $log->subject_type . " #" . $log->subject_id . " | " . $log->event . "\n";
}

