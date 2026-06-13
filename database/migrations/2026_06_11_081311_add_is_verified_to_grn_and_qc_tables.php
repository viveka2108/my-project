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
        Schema::table('own_materials', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('status');
        });

        Schema::table('domestic_suppliers', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('status');
        });

        Schema::table('international_suppliers', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('status');
        });

        Schema::table('qc_raw_material_tests', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('remarks');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('own_materials', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });

        Schema::table('domestic_suppliers', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });

        Schema::table('international_suppliers', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });

        Schema::table('qc_raw_material_tests', function (Blueprint $table) {
            $table->dropColumn('is_verified');
        });
    }
};
