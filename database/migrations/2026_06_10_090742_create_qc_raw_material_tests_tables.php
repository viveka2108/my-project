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
        Schema::create('qc_raw_material_tests', function (Blueprint $table) {
            $table->id();
            $table->date('report_date');
            $table->string('lot_no');
            $table->string('material_type'); // 'own', 'domestic', 'international'
            $table->string('vehicle_no')->nullable();
            $table->decimal('weight', 10, 2)->nullable();
            
            // Dust
            $table->decimal('dust_sample_total_wt', 10, 2)->nullable();
            $table->decimal('dust_wt', 10, 2)->nullable();
            $table->decimal('dust_percent', 10, 2)->nullable();
            
            // Unburned
            $table->decimal('unburned_wt', 10, 2)->nullable();
            $table->decimal('unburned_percent', 10, 2)->nullable();
            
            // Volatile
            $table->decimal('volatile_empty_crucible_wt', 10, 2)->nullable();
            $table->decimal('volatile_crucible_sample_wt', 10, 2)->nullable();
            $table->decimal('volatile_crucible_sample_after_wt', 10, 2)->nullable();
            $table->decimal('volatile_percent', 10, 2)->nullable();
            
            // Stone
            $table->decimal('stone_wt', 10, 2)->nullable();
            $table->decimal('stone_percent', 10, 2)->nullable();
            
            // Fixed Carbon
            $table->decimal('fixed_carbon', 10, 2)->nullable();
            
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('qc_raw_material_test_moistures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raw_material_test_id')->constrained('qc_raw_material_tests')->onDelete('cascade');
            $table->date('date')->nullable();
            $table->string('bag_no')->nullable();
            $table->string('petri_dish_name')->nullable();
            $table->decimal('empty_dish_wt', 10, 2)->nullable();
            $table->decimal('dish_sample_wt', 10, 2)->nullable();
            $table->decimal('dish_sample_dried_wt', 10, 2)->nullable();
            $table->decimal('moisture_content_percent', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qc_raw_material_test_moistures');
        Schema::dropIfExists('qc_raw_material_tests');
    }
};
