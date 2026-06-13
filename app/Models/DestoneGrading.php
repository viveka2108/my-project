<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DestoneGrading extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'kiln_id',
        'shift',
        'bag_no',
        'weight',
        'input',
        'output',
        'stones',
        'sand',
        'grade',
        'barcode',
        'lot_no',
        'dust',
        'remarks',
    ];

    protected $casts = [
        'date' => 'date',
        'weight' => 'double',
        'input' => 'double',
        'output' => 'double',
        'stones' => 'double',
        'sand' => 'double',
        'dust' => 'double',
    ];
}
