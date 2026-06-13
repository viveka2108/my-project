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
        Schema::create('granulation_logs', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('lot_no');
            $table->string('shift', 10);
            $table->unsignedInteger('bag_no');
            $table->double('weight')->default(0.0);
            $table->unsignedInteger('sample_bag_no');
            $table->time('sample_time');
            $table->string('qc_signature');
            $table->timestamps();
        });

        Schema::create('dispatch_orders', function (Blueprint $table) {
            $table->id();
            $table->date('dispatch_date');
            $table->string('customer_name');
            $table->string('customer_country');
            $table->string('container_number');
            $table->string('vessel_name');
            $table->double('quantity_mt')->default(0.0);
            $table->string('product_grade');
            $table->string('lot_numbers');
            $table->unsignedInteger('bag_count')->default(0);
            $table->double('total_weight_kg')->default(0.0);
            $table->string('coa_reference')->nullable();
            $table->string('dispatch_status')->default('Ready for Loading');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispatch_orders');
        Schema::dropIfExists('granulation_logs');
    }
};
