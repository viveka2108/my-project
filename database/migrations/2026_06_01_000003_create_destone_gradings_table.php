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
        if (!Schema::hasTable('destone_gradings')) {
            Schema::create('destone_gradings', function (Blueprint $table) {
                $table->id();
                $table->date('date');
                $table->string('kiln_id');
                $table->string('shift');
                $table->string('grade');
                $table->string('lot_no');
                $table->string('bag_no');
                $table->double('weight');
                $table->double('input');
                $table->double('output');
                $table->double('stones');
                $table->double('sand');
                $table->double('dust')->default(0);
                $table->string('remarks')->nullable();
                $table->string('barcode')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destone_gradings');
    }
};
