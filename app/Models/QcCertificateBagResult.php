<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcCertificateBagResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'qc_certificate_analysis_id',
        'bag_no',
        'gt10_pct',
        'mesh_10x20_pct',
        'lt20_pct',
        'moisture_pct',
        'ad_gl',
        'iodine_mg',
        'ash_pct',
        'ph',
    ];

    public function certificateAnalysis()
    {
        return $this->belongsTo(QcCertificateAnalysis::class, 'qc_certificate_analysis_id');
    }
}
