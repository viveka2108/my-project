<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DispatchOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'dispatch_date',
        'customer_name',
        'customer_country',
        'container_number',
        'vessel_name',
        'quantity_mt',
        'product_grade',
        'lot_numbers',
        'bag_count',
        'total_weight_kg',
        'coa_reference',
        'dispatch_status',
    ];

    protected $casts = [
        'dispatch_date' => 'date',
        'quantity_mt' => 'double',
        'bag_count' => 'integer',
        'total_weight_kg' => 'double',
    ];
}
