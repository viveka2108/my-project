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
        Schema::table('international_suppliers', function (Blueprint $table) {
            if (!Schema::hasColumn('international_suppliers', 'invoice_no')) {
                $table->string('invoice_no', 50)->nullable()->after('port_of_entry');
            }
            if (!Schema::hasColumn('international_suppliers', 'carry_forward')) {
                $table->enum('carry_forward', ['yes', 'no'])->default('no')->after('bag_total_kg');
            }
            if (!Schema::hasColumn('international_suppliers', 'carry_forward_kg')) {
                $table->decimal('carry_forward_kg', 10, 2)->default(0)->after('carry_forward');
            }
            if (!Schema::hasColumn('international_suppliers', 'carry_forward_reason')) {
                $table->string('carry_forward_reason', 80)->nullable()->after('carry_forward_kg');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('international_suppliers', function (Blueprint $table) {
            //
        });
    }
};
