<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Drop foreign key constraints
try {
    DB::statement('ALTER TABLE own_materials DROP FOREIGN KEY own_materials_created_by_foreign');
    echo "Dropped FK on own_materials\n";
} catch (\Exception $e) {
    echo "Error dropping FK on own_materials: " . $e->getMessage() . "\n";
}

try {
    DB::statement('ALTER TABLE domestic_suppliers DROP FOREIGN KEY domestic_suppliers_created_by_foreign');
    echo "Dropped FK on domestic_suppliers\n";
} catch (\Exception $e) {
    echo "Error dropping FK on domestic_suppliers: " . $e->getMessage() . "\n";
}

try {
    DB::statement('ALTER TABLE international_suppliers DROP FOREIGN KEY international_suppliers_created_by_foreign');
    echo "Dropped FK on international_suppliers\n";
} catch (\Exception $e) {
    echo "Error dropping FK on international_suppliers: " . $e->getMessage() . "\n";
}

// Fix GRN-112
$keshika = \App\Models\Employee::where('name', 'LIKE', '%Keshika%')->first();
if ($keshika) {
    $lot = \App\Models\OwnMaterial::where('lot_no', 'GRN-112')->first();
    if ($lot) {
        $lot->created_by = $keshika->id;
        $lot->save();
        echo "Updated GRN-112 created_by to Keshika (ID: {$keshika->id})\n";
    }
}
