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
        Schema::table('granulation_logs', function (Blueprint $table) {
            $table->dropColumn(['bag_no', 'weight', 'sample_bag_no', 'sample_time', 'qc_signature']);
            
            $table->string('supervisor')->nullable();
            $table->string('vehicle_no')->nullable();
            $table->integer('total_bags')->default(0);
            $table->double('total_weight_kg')->default(0.0);
            $table->json('bags_data')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('granulation_logs', function (Blueprint $table) {
            $table->dropColumn(['supervisor', 'vehicle_no', 'total_bags', 'total_weight_kg', 'bags_data']);
            
            $table->unsignedInteger('bag_no')->default(1);
            $table->double('weight')->default(0.0);
            $table->unsignedInteger('sample_bag_no')->default(1);
            $table->time('sample_time')->nullable();
            $table->string('qc_signature')->nullable();
        });
    }
};
