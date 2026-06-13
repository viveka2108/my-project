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
        Schema::create('qc_certificate_analyses', function (Blueprint $table) {
            $table->id();
            $table->string('lot_no');
            $table->date('analysis_date');
            $table->string('container_number');
            $table->string('quantity_mt');
            $table->string('product_name');
            $table->string('product_description');
            $table->string('mesh_size');
            $table->string('method');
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
            $table->json('bag_results')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qc_certificate_analyses');
    }
};
