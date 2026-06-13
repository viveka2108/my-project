<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcQualityTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'lot_no',
        'date',
        'bag_number',
        'sample_time',
        'psd_plus',
        'psd_3x10',
        'psd_10x20',
        'psd_minus_20',
        'moisture_pct',
        'mbd',
        'ctc',
        'ash_pct',
        'ph',
        'iodine_value',
        'chemist_name',
        'remarks',
        'status',
        'signature',
        'tested_by',
    ];

    protected $casts = [
        'date' => 'date',
        'psd_plus' => 'double',
        'psd_3x10' => 'double',
        'psd_10x20' => 'double',
        'psd_minus_20' => 'double',
        'moisture_pct' => 'double',
        'mbd' => 'double',
        'ctc' => 'double',
        'ash_pct' => 'double',
        'ph' => 'double',
        'iodine_value' => 'double',
    ];
}
