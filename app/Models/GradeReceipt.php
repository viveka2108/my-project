<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeReceipt extends Model
{
    protected $table = 'grade_receipts';

    public $timestamps = false;

    protected $fillable = [
        'date',
        'kiln_id',
        'lot_no',
        'grade',
        'bag_no',
        'plus_6',
        'size_6x8',
        'size_8x10',
        'size_10x12',
        'size_12x14',
        'minus_14',
        'minus_12',
        'platelet',
        'total_ash',
        'sand',
        'ash',
        'bph',
        'ph',
        'iv',
        'mc_pct',
        'ad_gl',
        'ctc_pct',
        'chemist_name',
        'remarks',
    ];
}
