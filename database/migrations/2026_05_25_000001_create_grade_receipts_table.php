<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('grade_receipts', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('kiln_id');
            $table->string('grade');
            $table->string('bag_no');
            $table->decimal('plus_6', 8, 2)->nullable();
            $table->decimal('size_6x8', 8, 2)->nullable();
            $table->decimal('size_8x10', 8, 2)->nullable();
            $table->decimal('size_10x12', 8, 2)->nullable();
            $table->decimal('size_12x14', 8, 2)->nullable();
            $table->decimal('minus_14', 8, 2)->nullable();
            $table->decimal('minus_12', 8, 2)->nullable();
            $table->decimal('platelet', 8, 2)->nullable();
            $table->decimal('total_ash', 8, 2)->nullable();
            $table->decimal('sand', 8, 2)->nullable();
            $table->decimal('ash', 8, 2)->nullable();
            $table->decimal('bph', 8, 2)->nullable();
            $table->decimal('ph', 8, 2)->nullable();
            $table->decimal('mc_pct', 8, 2)->nullable();
            $table->decimal('ad_gl', 8, 2)->nullable();
            $table->decimal('ctc_pct', 8, 2)->nullable();
            $table->string('chemist_name')->nullable();
            $table->string('remarks')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_receipts');
    }
};
?>
