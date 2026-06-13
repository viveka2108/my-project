<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcRawMaterialTest extends Model
{
    use HasFactory;

    protected $table = 'qc_raw_material_tests';

    protected $fillable = [
        'report_date',
        'lot_no',
        'chemist_name',
        'material_type',
        'vehicle_no',
        'weight',
        'dust_sample_total_wt',
        'dust_wt',
        'dust_percent',
        'unburned_wt',
        'unburned_percent',
        'volatile_empty_crucible_wt',
        'volatile_crucible_sample_wt',
        'volatile_crucible_sample_after_wt',
        'volatile_percent',
        'stone_wt',
        'stone_percent',
        'fixed_carbon',
        'remarks',
        'is_verified',
    ];

    public function moistures()
    {
        return $this->hasMany(QcRawMaterialTestMoisture::class, 'raw_material_test_id');
    }
}
