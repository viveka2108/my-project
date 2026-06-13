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
        Schema::create('kl_hourly_logs', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('kiln_id');
            $table->string('shift');
            $table->string('time');
            $table->float('feed_rate_rpm')->nullable();
            $table->float('feed_rate_kg')->nullable();
            $table->float('boiler_press')->nullable();
            $table->float('header_press')->nullable();
            $table->float('kiln_press')->nullable();
            $table->float('damper_md')->nullable();
            $table->float('damper_bd')->nullable();
            $table->float('dscg_rate')->nullable();
            $table->float('t1')->nullable();
            $table->float('t2')->nullable();
            $table->float('t3')->nullable();
            $table->float('t4')->nullable();
            $table->string('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('kl_parameters', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('kiln_id');
            $table->string('t1_range')->nullable();
            $table->string('t2_range')->nullable();
            $table->string('t3_range')->nullable();
            $table->string('t4_range')->nullable();
            $table->string('steam')->nullable();
            $table->string('feed_rate')->nullable();
            $table->string('dscg_rate')->nullable();
            $table->string('bag_weight')->nullable();
            $table->string('grade_ctc')->nullable();
            $table->string('kiln_speed')->nullable();
            $table->string('cooler_rotary_speed')->nullable();
            $table->timestamps();
        });

        Schema::create('kl_moistures', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('shift');
            $table->string('sample_label')->nullable();
            $table->string('time')->nullable();
            $table->float('h2o')->nullable();
            $table->timestamps();
        });

        Schema::create('kl_operators', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('shift_1')->nullable();
            $table->string('shift_2')->nullable();
            $table->string('shift_3')->nullable();
            $table->string('incharge')->nullable();
            $table->timestamps();
        });

        Schema::create('kl_feeds', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('shift');
            $table->string('kiln_id');
            $table->string('lot_no');
            $table->string('bag_no');
            $table->string('qty')->nullable();
            $table->string('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('kl_discharges', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('shift');
            $table->string('lot_no')->nullable(); // Added lot_no column here
            $table->string('kiln_id');
            $table->string('bag_no');
            $table->string('time_in')->nullable();
            $table->string('time_out')->nullable();
            $table->float('weight')->nullable();
            $table->float('mbd')->nullable();
            $table->float('ctc')->nullable();
            $table->string('batch_color')->nullable();
            $table->timestamps();
        });

        Schema::create('kl_remarks', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('shift');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kl_remarks');
        Schema::dropIfExists('kl_discharges');
        Schema::dropIfExists('kl_feeds');
        Schema::dropIfExists('kl_operators');
        Schema::dropIfExists('kl_moistures');
        Schema::dropIfExists('kl_parameters');
        Schema::dropIfExists('kl_hourly_logs');
    }
};
