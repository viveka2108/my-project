<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierMaster extends Model
{
    protected $fillable = [
        'supplier_name',
        'mobile',
        'location',
        'transporter',
        'status',
    ];
}
