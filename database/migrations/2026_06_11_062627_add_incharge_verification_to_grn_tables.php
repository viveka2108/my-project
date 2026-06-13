<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = ['own_materials', 'domestic_suppliers', 'international_suppliers'];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('auth_status')->default('Supervisor Verified')->after('status');
                
                $table->boolean('bag_numbers_verified')->default(false);
                $table->boolean('weight_entries_verified')->default(false);
                $table->boolean('shift_entries_verified')->default(false);
                $table->boolean('raw_material_report_verified')->default(false);
                $table->boolean('lab_report_verified')->default(false);
                $table->boolean('production_loss_verified')->default(false);
                $table->boolean('qc_results_verified')->default(false);

                $table->string('authorized_by')->nullable();
                $table->timestamp('authorized_at')->nullable();
                $table->text('incharge_remarks')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = ['own_materials', 'domestic_suppliers', 'international_suppliers'];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn([
                    'auth_status',
                    'bag_numbers_verified',
                    'weight_entries_verified',
                    'shift_entries_verified',
                    'raw_material_report_verified',
                    'lab_report_verified',
                    'production_loss_verified',
                    'qc_results_verified',
                    'authorized_by',
                    'authorized_at',
                    'incharge_remarks'
                ]);
            });
        }
    }
};
