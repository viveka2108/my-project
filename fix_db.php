<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$keshika = \App\Models\Employee::where('name', 'LIKE', '%Keshika%')->first();
if ($keshika) {
    $lot = \App\Models\OwnMaterial::where('lot_no', 'GRN-112')->first();
    if ($lot) {
        $lot->created_by = $keshika->id;
        $lot->save();
        echo "Updated GRN-112 created_by to Keshika's ID: " . $keshika->id . "\n";
    } else {
        echo "GRN-112 not found\n";
    }
} else {
    echo "Keshika not found\n";
}
