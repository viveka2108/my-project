<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('own_materials', function (Blueprint $table) {
            if (!Schema::hasColumn('own_materials', 'carry_forward_reason')) {
                $table->string('carry_forward_reason', 80)->nullable()->after('carry_forward_kg');
            }
        });

        Schema::table('domestic_suppliers', function (Blueprint $table) {
            if (!Schema::hasColumn('domestic_suppliers', 'carry_forward')) {
                $table->enum('carry_forward', ['yes', 'no'])->default('no')->after('bag_total_kg');
            }
            if (!Schema::hasColumn('domestic_suppliers', 'carry_forward_kg')) {
                $table->decimal('carry_forward_kg', 10, 2)->default(0)->after('carry_forward');
            }
            if (!Schema::hasColumn('domestic_suppliers', 'carry_forward_reason')) {
                $table->string('carry_forward_reason', 80)->nullable()->after('carry_forward_kg');
            }
            if (!Schema::hasColumn('domestic_suppliers', 'available_for_kiln')) {
                $table->decimal('available_for_kiln', 10, 2)->default(0)->after('carry_forward_reason');
            }
        });

        Schema::table('international_suppliers', function (Blueprint $table) {
            if (!Schema::hasColumn('international_suppliers', 'carry_forward')) {
                $table->enum('carry_forward', ['yes', 'no'])->default('no')->after('bag_total_kg');
            }
            if (!Schema::hasColumn('international_suppliers', 'carry_forward_kg')) {
                $table->decimal('carry_forward_kg', 10, 2)->default(0)->after('carry_forward');
            }
            if (!Schema::hasColumn('international_suppliers', 'carry_forward_reason')) {
                $table->string('carry_forward_reason', 80)->nullable()->after('carry_forward_kg');
            }
            if (!Schema::hasColumn('international_suppliers', 'available_for_kiln')) {
                $table->decimal('available_for_kiln', 10, 2)->default(0)->after('carry_forward_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('international_suppliers', function (Blueprint $table) {
            $table->dropColumn(['carry_forward', 'carry_forward_kg', 'carry_forward_reason', 'available_for_kiln']);
        });

        Schema::table('domestic_suppliers', function (Blueprint $table) {
            $table->dropColumn(['carry_forward', 'carry_forward_kg', 'carry_forward_reason', 'available_for_kiln']);
        });

        Schema::table('own_materials', function (Blueprint $table) {
            $table->dropColumn('carry_forward_reason');
        });
    }
};
