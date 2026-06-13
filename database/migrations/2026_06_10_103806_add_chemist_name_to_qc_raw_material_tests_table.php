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
        Schema::table('qc_raw_material_tests', function (Blueprint $table) {
            $table->string('chemist_name')->nullable()->after('lot_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qc_raw_material_tests', function (Blueprint $table) {
            $table->dropColumn('chemist_name');
        });
    }
};
