<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$lotNo = 'GRN-107';

$report = \App\Models\GranulationLog::where('lot_no', $lotNo)->first();
echo "GranulationLog bags_data before:\n";
print_r($report ? $report->bags_data : 'No report found');

$rm = \App\Models\OwnMaterial::where('lot_no', $lotNo)->first();
echo "\nOwnMaterial bag_weights before:\n";
print_r($rm ? $rm->bag_weights : 'No rm found');

