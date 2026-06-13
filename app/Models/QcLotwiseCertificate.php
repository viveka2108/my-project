<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcLotwiseCertificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'lot_no',
        'analysis_date',
        'container_number',
        'quantity_mt',
        'analysed_by',
        'authorised_by',
        'spec_plus_10',
        'result_plus_10',
        'spec_10x20',
        'result_10x20',
        'spec_minus_20',
        'result_minus_20',
        'spec_moisture',
        'result_moisture',
        'spec_ad',
        'result_ad',
        'spec_iodine',
        'result_iodine',
        'spec_ash',
        'result_ash',
        'spec_ph',
        'result_ph',
    ];

    protected $casts = [
        'analysis_date' => 'date',
    ];
}
