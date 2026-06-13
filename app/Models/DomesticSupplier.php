<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Scopes\ShiftScope;

class DomesticSupplier extends Model
{
    use HasFactory, HasBagVerification;

    protected $table = 'domestic_suppliers';

    protected $fillable = [
        'created_by',
        'lot_no',
        'date',
        'shift',
        'vehicle_no',
        'supervisor',
        'supplier_name',
        'supplier_region',
        'invoice_no',
        'invoice_date',
        'purchase_rate',
        'raw_weight',
        'waste_weight',
        'net_weight',
        'qc_notes',
        'bag_weights',       // JSON array
        'total_bags',
        'bag_total_kg',
        'carry_forward',
        'carry_forward_kg',
        'carry_forward_reason',
        'available_for_kiln',
        'qr_code',
        'status',
        'auth_status',
        'is_verified',
        'bag_numbers_verified',
        'weight_entries_verified',
        'shift_entries_verified',
        'raw_material_report_verified',
        'lab_report_verified',
        'production_loss_verified',
        'qc_results_verified',
        'authorized_by',
        'authorized_at',
        'incharge_remarks',
        'hod_approved_by',
        'hod_approved_at',
        'hod_remarks',
    ];

    protected $casts = [
        'bag_weights'   => 'array',
        'raw_weight'    => 'float',
        'waste_weight'  => 'float',
        'net_weight'    => 'float',
        'bag_total_kg'  => 'float',
        'carry_forward_kg' => 'float',
        'available_for_kiln' => 'float',
        'purchase_rate' => 'float',
        'date'          => 'date',
        'invoice_date'  => 'date',
        'bag_numbers_verified' => 'boolean',
        'weight_entries_verified' => 'boolean',
        'shift_entries_verified' => 'boolean',
        'raw_material_report_verified' => 'boolean',
        'lab_report_verified' => 'boolean',
        'production_loss_verified' => 'boolean',
        'qc_results_verified' => 'boolean',
        'authorized_at' => 'datetime',
    ];

    public static function nextLotNo(): string
    {
        $last = static::orderByDesc('id')->value('lot_no');
        if (!$last) return 'ASP-101';
        $num = (int) substr($last, 4);
        return 'ASP-' . ($num + 1);
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new ShiftScope);
    }
}
