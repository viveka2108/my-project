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
        Schema::table('own_materials', function (Blueprint $table) {
            if (!Schema::hasColumn('own_materials', 'vehicle_no')) {
                $table->string('vehicle_no', 30)->nullable()->after('shift');
            }
            if (!Schema::hasColumn('own_materials', 'origin_region')) {
                $table->string('origin_region', 150)->nullable()->after('supervisor');
            }
            if (!Schema::hasColumn('own_materials', 'carry_forward')) {
                $table->enum('carry_forward', ['yes', 'no'])->default('no')->after('bag_total_kg');
            }
            if (!Schema::hasColumn('own_materials', 'carry_forward_kg')) {
                $table->decimal('carry_forward_kg', 10, 2)->default(0)->after('carry_forward');
            }
            if (!Schema::hasColumn('own_materials', 'carry_forward_reason')) {
                $table->text('carry_forward_reason')->nullable()->after('carry_forward_kg');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('own_materials', function (Blueprint $table) {
            $table->dropColumn([
                'vehicle_no',
                'origin_region',
                'carry_forward',
                'carry_forward_kg',
                'carry_forward_reason'
            ]);
        });
    }
};
