<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KilnProcessLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'kiln_id',
        'date',
        'shift',
        'time',
        'feed_rate_rpm',
        'feed_rate_kg',
        'boiler_press',
        'header_press',
        'kiln_press',
        'damper_md',
        'damper_bd',
        'dscg_rate',
        't1',
        't2',
        't3',
        't4',
    ];

    protected $casts = [
        'date' => 'date',
        'feed_rate_rpm' => 'double',
        'feed_rate_kg' => 'double',
        'boiler_press' => 'double',
        'header_press' => 'double',
        'kiln_press' => 'double',
        'damper_md' => 'double',
        'damper_bd' => 'double',
        'dscg_rate' => 'double',
        't1' => 'double',
        't2' => 'double',
        't3' => 'double',
        't4' => 'double',
    ];
}
