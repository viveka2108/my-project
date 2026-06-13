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
        Schema::table('grade_receipts', function (Blueprint $table) {
            // Check if lot_no doesn't exist, add it
            if (!Schema::hasColumn('grade_receipts', 'lot_no')) {
                $table->string('lot_no')->nullable()->after('kiln_id');
            }
            // Make grade nullable if it exists
            if (Schema::hasColumn('grade_receipts', 'grade')) {
                $table->string('grade')->nullable()->change();
            }

            // Change decimal columns to double to store decimal values with higher precision
            $table->double('plus_6')->nullable()->change();
            $table->double('size_6x8')->nullable()->change();
            $table->double('size_8x10')->nullable()->change();
            $table->double('size_10x12')->nullable()->change();
            $table->double('size_12x14')->nullable()->change();
            $table->double('minus_14')->nullable()->change();
            $table->double('minus_12')->nullable()->change();
            $table->double('platelet')->nullable()->change();
            $table->double('total_ash')->nullable()->change();
            $table->double('sand')->nullable()->change();
            $table->double('ash')->nullable()->change();
            $table->double('bph')->nullable()->change();
            $table->double('ph')->nullable()->change();
            $table->double('mc_pct')->nullable()->change();
            $table->double('ad_gl')->nullable()->change();
            $table->double('ctc_pct')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('grade_receipts', function (Blueprint $table) {
            if (Schema::hasColumn('grade_receipts', 'lot_no')) {
                $table->dropColumn('lot_no');
            }
            if (Schema::hasColumn('grade_receipts', 'grade')) {
                $table->string('grade')->nullable(false)->change();
            }

            // Revert back to decimal(8, 2)
            $table->decimal('plus_6', 8, 2)->nullable()->change();
            $table->decimal('size_6x8', 8, 2)->nullable()->change();
            $table->decimal('size_8x10', 8, 2)->nullable()->change();
            $table->decimal('size_10x12', 8, 2)->nullable()->change();
            $table->decimal('size_12x14', 8, 2)->nullable()->change();
            $table->decimal('minus_14', 8, 2)->nullable()->change();
            $table->decimal('minus_12', 8, 2)->nullable()->change();
            $table->decimal('platelet', 8, 2)->nullable()->change();
            $table->decimal('total_ash', 8, 2)->nullable()->change();
            $table->decimal('sand', 8, 2)->nullable()->change();
            $table->decimal('ash', 8, 2)->nullable()->change();
            $table->decimal('bph', 8, 2)->nullable()->change();
            $table->decimal('ph', 8, 2)->nullable()->change();
            $table->decimal('mc_pct', 8, 2)->nullable()->change();
            $table->decimal('ad_gl', 8, 2)->nullable()->change();
            $table->decimal('ctc_pct', 8, 2)->nullable()->change();
        });
    }
};
