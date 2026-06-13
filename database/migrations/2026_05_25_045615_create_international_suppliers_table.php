<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('international_suppliers', function (Blueprint $table) {
            $table->id();

            $table->string('lot_no', 20)->unique();

            $table->date('date');

            $table->string('shift', 40);

            $table->string('vehicle_no', 30)->nullable();

            $table->string('supervisor', 150);

            $table->string('supplier_name', 200);

            $table->string('country_of_origin', 80);

            $table->string('bl_no', 60)->nullable();

            $table->string('port_of_entry', 100)->nullable();

            $table->string('invoice_no', 50)->nullable();

            $table->string('currency', 5)->default('USD');

            $table->decimal('raw_weight', 10, 2)->default(0);

            $table->decimal('net_weight', 10, 2)->default(0);

            $table->text('qc_notes')->nullable();

            $table->json('bag_weights')->nullable();

            $table->unsignedSmallInteger('total_bags')->default(0);

            $table->decimal('bag_total_kg', 10, 2)->default(0);

            $table->text('qr_code')->nullable();

            $table->enum('status', ['pending', 'approved'])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('international_suppliers');
    }
};