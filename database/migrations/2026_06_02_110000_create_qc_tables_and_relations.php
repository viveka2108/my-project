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
        // 1. Drop bag_results from qc_certificate_analyses if it exists
        if (Schema::hasColumn('qc_certificate_analyses', 'bag_results')) {
            Schema::table('qc_certificate_analyses', function (Blueprint $table) {
                $table->dropColumn('bag_results');
            });
        }

        // 2. Create qc_certificate_bag_results table
        Schema::create('qc_certificate_bag_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qc_certificate_analysis_id')
                ->constrained('qc_certificate_analyses')
                ->cascadeOnDelete();
            $table->string('bag_no');
            $table->double('gt10_pct')->nullable();
            $table->double('mesh_10x20_pct')->nullable();
            $table->double('lt20_pct')->nullable();
            $table->double('moisture_pct')->nullable();
            $table->double('ad_gl')->nullable();
            $table->double('iodine_mg')->nullable();
            $table->double('ash_pct')->nullable();
            $table->double('ph')->nullable();
            $table->timestamps();
        });

        // 3. Create qc_lotwise_certificates table
        Schema::create('qc_lotwise_certificates', function (Blueprint $table) {
            $table->id();
            $table->string('lot_no');
            $table->date('analysis_date');
            $table->string('container_number');
            $table->string('quantity_mt');
            $table->string('analysed_by');
            $table->string('authorised_by');
            $table->string('spec_plus_10');
            $table->double('result_plus_10');
            $table->string('spec_10x20');
            $table->double('result_10x20');
            $table->string('spec_minus_20');
            $table->double('result_minus_20');
            $table->string('spec_moisture');
            $table->double('result_moisture');
            $table->string('spec_ad');
            $table->double('result_ad');
            $table->string('spec_iodine');
            $table->double('result_iodine');
            $table->string('spec_ash');
            $table->double('result_ash');
            $table->string('spec_ph');
            $table->double('result_ph');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qc_lotwise_certificates');
        Schema::dropIfExists('qc_certificate_bag_results');

        if (!Schema::hasColumn('qc_certificate_analyses', 'bag_results')) {
            Schema::table('qc_certificate_analyses', function (Blueprint $table) {
                $table->json('bag_results')->nullable();
            });
        }
    }
};
