<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ==========================================
        // SYSTEM MASTERS (MODULE 28-32)
        // ==========================================

        Schema::create('m_grades', function (Blueprint $table) {
            $table->id('grade_id');
            $table->string('grade_code')->unique();
            $table->string('mesh_size_description')->nullable();
            $table->decimal('psd_plus_spec_max_pct')->nullable();
            $table->decimal('psd_in_range_min_pct')->nullable();
            $table->decimal('psd_minus_spec_max_pct')->nullable();
            $table->decimal('moisture_max_pct')->nullable();
            $table->decimal('apparent_density_min')->nullable();
            $table->decimal('iodine_min_mg_per_g')->nullable();
            $table->decimal('ash_max_pct')->nullable();
            $table->decimal('ph_min')->nullable();
            $table->decimal('ph_max')->nullable();
            $table->decimal('ctc_min_pct')->nullable();
            $table->decimal('ctc_max_pct')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('m_shifts', function (Blueprint $table) {
            $table->id('shift_id');
            $table->string('shift_name');
            $table->string('shift_code')->unique();
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_overnight')->default(false);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('m_kilns', function (Blueprint $table) {
            $table->id('kiln_id');
            $table->string('kiln_name');
            $table->string('kiln_type')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('m_employees', function (Blueprint $table) {
            $table->id('employee_id');
            $table->string('employee_name');
            $table->string('designation')->nullable();
            $table->string('department')->nullable();
            $table->string('shift_preference')->nullable();
            $table->string('phone')->nullable();
            $table->date('joining_date')->nullable();
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        Schema::create('m_customers', function (Blueprint $table) {
            $table->id('customer_id');
            $table->string('customer_name');
            $table->string('customer_country')->nullable();
            $table->string('email')->nullable();
            $table->boolean('active_status')->default(true);
            $table->timestamps();
        });

        Schema::create('m_suppliers', function (Blueprint $table) {
            $table->id('supplier_id');
            $table->string('supplier_name');
            $table->string('supplier_type')->nullable();
            $table->boolean('active_status')->default(true);
            $table->timestamps();
        });

        // ==========================================
        // STAGE 1: GRN (RAW MATERIAL)
        // ==========================================

        Schema::create('grn_entries', function (Blueprint $table) {
            $table->id('grn_id');
            $table->string('lot_number')->unique();
            $table->date('grn_date');
            $table->string('supervisor_name')->nullable();
            $table->string('vehicle_number')->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->integer('no_of_bags_received')->default(0);
            $table->double('total_weight_kg')->default(0.0);
            $table->double('rerotation_carry_kg')->default(0.0);
            $table->double('available_for_kiln_kg')->default(0.0);
            $table->double('moisture_at_receipt')->nullable();
            $table->string('grn_status')->default('Draft');
            $table->timestamps();
        });

        Schema::create('grn_bags', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('grn_id');
            $table->string('bag_no');
            $table->double('bag_weight_kg');
            $table->string('shift_code')->nullable();
            $table->timestamps();
        });

        // ==========================================
        // STAGE 2: KILN PROCESS & FEED/DISCHARGE
        // ==========================================

        Schema::create('kiln_logs', function (Blueprint $table) {
            $table->id('log_id');
            $table->unsignedBigInteger('kiln_id');
            $table->date('log_date');
            $table->string('shift_code');
            $table->time('time');
            $table->double('feed_rate_rpm')->nullable();
            $table->double('kg_per_min')->nullable();
            $table->double('boiler_pressure')->nullable();
            $table->double('header_pressure')->nullable();
            $table->double('damper_md')->nullable();
            $table->double('damper_bd')->nullable();
            $table->double('dscg_rate_kg_rev')->nullable();
            $table->double('temp_t1')->nullable();
            $table->double('temp_t2')->nullable();
            $table->double('temp_t3')->nullable();
            $table->double('temp_t4')->nullable();
            $table->timestamps();
        });

        Schema::create('kiln_feeds', function (Blueprint $table) {
            $table->id('feed_id');
            $table->unsignedBigInteger('kiln_id');
            $table->date('feed_date');
            $table->string('shift_code');
            $table->string('lot_number')->nullable();
            $table->string('qty_range')->nullable();
            $table->timestamps();
        });

        Schema::create('kiln_discharges', function (Blueprint $table) {
            $table->id('discharge_id');
            $table->unsignedBigInteger('kiln_id');
            $table->date('discharge_date');
            $table->string('shift_code');
            $table->string('bag_number');
            $table->time('time_in')->nullable();
            $table->time('time_out')->nullable();
            $table->double('bag_weight_kg')->nullable();
            $table->double('mbd')->nullable();
            $table->double('ctc_pct')->nullable();
            $table->timestamps();
        });

        // ==========================================
        // STAGE 3: DESTONE PROCESS
        // ==========================================

        Schema::create('destone_reports', function (Blueprint $table) {
            $table->id('destone_id');
            $table->unsignedBigInteger('kiln_id');
            $table->date('report_date');
            $table->string('shift_code');
            $table->string('bag_number');
            $table->double('bag_tag_weight_kg')->nullable();
            $table->double('input_kg')->nullable();
            $table->double('output_kg')->nullable();
            $table->double('stone_kg')->nullable();
            $table->double('sand_kg')->nullable();
            $table->double('dust_kg')->nullable();
            $table->unsignedBigInteger('assigned_grade_id')->nullable();
            $table->timestamps();
        });

        // ==========================================
        // STAGE 4: GRANULATION
        // ==========================================

        Schema::create('granulation_reports', function (Blueprint $table) {
            $table->id('granulation_id');
            $table->date('report_date');
            $table->string('shift_code');
            $table->string('lot_number');
            $table->unsignedBigInteger('kiln_id');
            $table->integer('total_bags')->default(0);
            $table->double('total_weight_kg')->default(0.0);
            $table->timestamps();
        });

        // ==========================================
        // STAGE 5: LAB QUALITY REPORTS
        // ==========================================

        Schema::create('charcoal_lab_tests', function (Blueprint $table) {
            $table->id('lab_id');
            $table->date('test_date');
            $table->string('bag_number');
            $table->unsignedBigInteger('kiln_id');
            $table->unsignedBigInteger('grade_id');
            $table->decimal('psd_plus3')->nullable();
            $table->decimal('psd_3x10')->nullable();
            $table->decimal('psd_10x30')->nullable();
            $table->decimal('psd_minus30')->nullable();
            $table->decimal('mc_pct')->nullable();
            $table->decimal('ad_g_per_l')->nullable();
            $table->decimal('ctc_pct')->nullable();
            $table->decimal('total_ash')->nullable();
            $table->string('qc_status')->default('Pending');
            $table->timestamps();
        });

        Schema::create('gac_lab_tests', function (Blueprint $table) {
            $table->id('gac_lab_id');
            $table->date('test_date');
            $table->string('lot_number');
            $table->string('container_number')->nullable();
            $table->unsignedBigInteger('grade_id')->nullable();
            $table->string('bag_number')->nullable();
            $table->decimal('psd_plus10')->nullable();
            $table->decimal('psd_10x20')->nullable();
            $table->decimal('psd_minus20')->nullable();
            $table->decimal('moisture_pct')->nullable();
            $table->decimal('apparent_density')->nullable();
            $table->decimal('iodine_number')->nullable();
            $table->decimal('ash_pct')->nullable();
            $table->decimal('ph_value')->nullable();
            $table->string('spec_pass_fail')->default('Pending');
            $table->timestamps();
        });

        // ==========================================
        // STAGE 6: DISPATCH & COA
        // ==========================================

        Schema::create('coas', function (Blueprint $table) {
            $table->id('coa_id');
            $table->string('lot_number');
            $table->string('container_number')->nullable();
            $table->date('analysis_date');
            $table->string('coa_status')->default('Draft');
            $table->timestamps();
        });

        Schema::create('inventories', function (Blueprint $table) {
            $table->id('inventory_id');
            $table->string('lot_number');
            $table->unsignedBigInteger('grade_id');
            $table->integer('total_bags')->default(0);
            $table->double('total_weight_kg')->default(0.0);
            $table->integer('available_bags')->default(0);
            $table->integer('dispatched_bags')->default(0);
            $table->timestamps();
        });

        Schema::create('dispatches', function (Blueprint $table) {
            $table->id('dispatch_id');
            $table->date('dispatch_date');
            $table->unsignedBigInteger('customer_id');
            $table->string('container_number')->nullable();
            $table->double('quantity_mt')->default(0.0);
            $table->string('dispatch_status')->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispatches');
        Schema::dropIfExists('inventories');
        Schema::dropIfExists('coas');
        Schema::dropIfExists('gac_lab_tests');
        Schema::dropIfExists('charcoal_lab_tests');
        Schema::dropIfExists('granulation_reports');
        Schema::dropIfExists('destone_reports');
        Schema::dropIfExists('kiln_discharges');
        Schema::dropIfExists('kiln_feeds');
        Schema::dropIfExists('kiln_logs');
        Schema::dropIfExists('grn_bags');
        Schema::dropIfExists('grn_entries');
        Schema::dropIfExists('m_suppliers');
        Schema::dropIfExists('m_customers');
        Schema::dropIfExists('m_employees');
        Schema::dropIfExists('m_kilns');
        Schema::dropIfExists('m_shifts');
        Schema::dropIfExists('m_grades');
    }
};
