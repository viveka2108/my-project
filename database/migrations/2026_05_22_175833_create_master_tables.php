<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Organization Masters
        Schema::create('organization_masters', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->text('address')->nullable();
            $table->string('logo')->nullable();        // file path
            $table->string('website')->nullable();
            $table->string('contact_details')->nullable();
            $table->timestamps();
        });

        // 2. Kiln Masters
        Schema::create('kiln_masters', function (Blueprint $table) {
            $table->id();
            $table->string('kiln_name');              // e.g. Kiln I, Kiln II
            $table->string('zones')->nullable();       // comma-separated zones
            $table->string('operating_limits')->nullable();
            $table->timestamps();
        });

        // 3. Shift Masters
        Schema::create('shift_masters', function (Blueprint $table) {
            $table->id();
            $table->string('shift_name');             // e.g. Shift A
            $table->time('start_time');
            $table->time('end_time');
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        // 4. Grade Masters
        Schema::create('grade_masters', function (Blueprint $table) {
            $table->id();
            $table->string('grade_value');             // e.g. 8x10, 10x20
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        // 5. Supplier Masters
        Schema::create('supplier_masters', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->string('mobile')->nullable();
            $table->string('location')->nullable();
            $table->string('transporter')->nullable();
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        // 6. Customer Masters
        Schema::create('customer_masters', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('country')->nullable();
            $table->string('preferred_grade')->nullable();
            $table->string('container_pattern')->nullable();
            $table->timestamps();
        });

        // 7. Employee Masters
        Schema::create('employee_masters', function (Blueprint $table) {
            $table->id();
            $table->string('employee_name');
            $table->string('department')->nullable();  // Chemist, Kiln incharge, Store, Dispatch
            $table->string('payroll_role')->nullable();
            $table->string('contact')->nullable();
            $table->timestamps();
        });

        // 8. Notification Masters
        Schema::create('notification_masters', function (Blueprint $table) {
            $table->id();
            $table->string('alert_type');              // QC out-of-spec, Pending approval, Low stock
            $table->string('condition')->nullable();
            $table->string('threshold')->nullable();
            $table->string('recipients')->nullable();  // comma-separated emails/roles
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_masters');
        Schema::dropIfExists('employee_masters');
        Schema::dropIfExists('customer_masters');
        Schema::dropIfExists('supplier_masters');
        Schema::dropIfExists('grade_masters');
        Schema::dropIfExists('shift_masters');
        Schema::dropIfExists('kiln_masters');
        Schema::dropIfExists('organization_masters');
    }
};
