<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrnEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'lot_no',
        'supplier',
        'vehicle_no',
        'supervisor_name',
        'raw_weight',
        'underboiled_weight',
        'net_weight',
        're_rotation_used',
    ];

    protected $casts = [
        'date' => 'date',
        'raw_weight' => 'double',
        'underboiled_weight' => 'double',
        'net_weight' => 'double',
        're_rotation_used' => 'double',
    ];
}
