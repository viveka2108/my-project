<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcRawMaterialTestMoisture extends Model
{
    use HasFactory;

    protected $table = 'qc_raw_material_test_moistures';

    protected $fillable = [
        'raw_material_test_id',
        'date',
        'bag_no',
        'petri_dish_name',
        'empty_dish_wt',
        'dish_sample_wt',
        'dish_sample_dried_wt',
        'moisture_content_percent',
    ];

    public function rawMaterialTest()
    {
        return $this->belongsTo(QcRawMaterialTest::class, 'raw_material_test_id');
    }
}
