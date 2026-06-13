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
        if (Schema::hasTable('kl_discharges') && !Schema::hasColumn('kl_discharges', 'lot_no')) {
            Schema::table('kl_discharges', function (Blueprint $table) {
                $table->string('lot_no')->nullable()->after('shift');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('kl_discharges') && Schema::hasColumn('kl_discharges', 'lot_no')) {
            Schema::table('kl_discharges', function (Blueprint $table) {
                $table->dropColumn('lot_no');
            });
        }
    }
};
