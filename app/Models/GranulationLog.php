<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GranulationLog extends Model
{
    use HasFactory, HasBagVerification;

    protected $fillable = [
        'date',
        'lot_no',
        'shift',
        'supervisor',
        'vehicle_no',
        'total_bags',
        'total_weight_kg',
        'bags_data',
        'status',
        'bag_numbers_verified',
        'weight_entries_verified',
        'shift_entries_verified',
        'raw_material_report_verified',
        'lab_report_verified',
        'production_loss_verified',
        'qc_results_verified',
        'authorized_by',
        'authorized_at',
        'authorized_at',
        'incharge_remarks',
        'hod_approved_by',
        'hod_approved_at',
        'hod_remarks',
    ];

    protected $casts = [
        'date' => 'date',
        'total_bags' => 'integer',
        'total_weight_kg' => 'double',
        'bags_data' => 'array',
        'bag_numbers_verified' => 'boolean',
        'weight_entries_verified' => 'boolean',
        'shift_entries_verified' => 'boolean',
        'raw_material_report_verified' => 'boolean',
        'lab_report_verified' => 'boolean',
        'production_loss_verified' => 'boolean',
        'qc_results_verified' => 'boolean',
        'authorized_at' => 'datetime',
    ];
}
