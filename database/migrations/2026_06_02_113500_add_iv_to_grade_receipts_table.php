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
            if (!Schema::hasColumn('grade_receipts', 'iv')) {
                $table->double('iv')->nullable()->after('ph');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('grade_receipts', function (Blueprint $table) {
            if (Schema::hasColumn('grade_receipts', 'iv')) {
                $table->dropColumn('iv');
            }
        });
    }
};
