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
        $tables = ['own_materials', 'domestic_suppliers', 'international_suppliers', 'granulation_logs'];
        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                if (!Schema::hasColumn($table->getTable(), 'hod_approved_by')) {
                    $table->string('hod_approved_by')->nullable();
                    $table->timestamp('hod_approved_at')->nullable();
                    $table->text('hod_remarks')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('grn_and_granulation_tables', function (Blueprint $table) {
            //
        });
    }
};
