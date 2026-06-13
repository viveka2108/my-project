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
        Schema::create('qc_quality_tests', function (Blueprint $table) {
            $table->id();
            $table->string('lot_no');
            $table->date('date');
            $table->string('bag_number');
            $table->string('sample_time')->nullable();
            $table->float('psd_plus')->nullable();
            $table->float('psd_3x10')->nullable();
            $table->float('psd_10x20')->nullable();
            $table->float('psd_minus_20')->nullable();
            $table->float('moisture_pct')->nullable();
            $table->float('mbd')->nullable();
            $table->float('ctc')->nullable();
            $table->float('ash_pct')->nullable();
            $table->float('ph')->nullable();
            $table->float('iodine_value')->nullable();
            $table->string('chemist_name')->nullable();
            $table->string('remarks')->nullable();
            $table->string('status')->nullable();
            $table->string('signature')->nullable();
            $table->string('tested_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qc_quality_tests');
    }
};
