<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcCertificateAnalysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'lot_no',
        'analysis_date',
        'container_number',
        'quantity_mt',
        'product_name',
        'product_description',
        'mesh_size',
        'method',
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

    protected $with = ['bagResults'];
    protected $appends = ['bag_results'];

    protected $casts = [
        'analysis_date' => 'date',
    ];

    public function bagResults()
    {
        return $this->hasMany(QcCertificateBagResult::class, 'qc_certificate_analysis_id');
    }

    public function getBagResultsAttribute()
    {
        $relation = $this->relationLoaded('bagResults')
            ? $this->getRelation('bagResults')
            : $this->bagResults()->get();

        return $relation->map(fn($bag) => [
            'bag_no' => $bag->bag_no,
            'gt10_pct' => $bag->gt10_pct,
            'mesh_10x20_pct' => $bag->mesh_10x20_pct,
            'lt20_pct' => $bag->lt20_pct,
            'moisture_pct' => $bag->moisture_pct,
            'ad_gl' => $bag->ad_gl,
            'iodine_mg' => $bag->iodine_mg,
            'ash_pct' => $bag->ash_pct,
            'ph' => $bag->ph,
        ])->all();
    }
}
