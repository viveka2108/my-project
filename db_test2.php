<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$reports = \App\Models\GranulationLog::all();
foreach ($reports as $r) {
    echo "ID: {$r->id}, Lot No: '{$r->lot_no}'\n";
}
