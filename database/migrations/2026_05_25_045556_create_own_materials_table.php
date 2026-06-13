<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('own_materials', function (Blueprint $table) {
            $table->id();

            $table->string('lot_no', 20)->unique();
            $table->date('date');

            $table->string('shift', 40);

            $table->string('vehicle_no', 30)->nullable();

            $table->string('supervisor', 150);

            $table->string('origin_region', 150)->nullable();

            $table->json('bag_weights')->nullable();

            $table->unsignedSmallInteger('total_bags')->default(0);

            $table->decimal('bag_total_kg', 10, 2)->default(0);

            $table->enum('carry_forward', ['yes', 'no'])->default('no');

            $table->decimal('carry_forward_kg', 10, 2)->default(0);

            $table->decimal('available_for_kiln', 10, 2)->default(0);

            $table->text('qr_code')->nullable();

            $table->enum('status', ['pending', 'approved'])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('own_materials');
    }
};