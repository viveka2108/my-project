<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // Professional Details
            $table->string('designation')->nullable()->after('role_id');
            $table->string('employment_type')->nullable()->after('designation'); // Permanent, Contract, Daily Wage
            $table->string('shift_assignment')->nullable()->after('employment_type'); // Shift A, B, C, General
            $table->string('work_location')->nullable()->after('shift_assignment'); // Kiln I, Lab, Store, etc.
            $table->unsignedBigInteger('reporting_manager_id')->nullable()->after('work_location'); // Self-referencing
            $table->date('date_of_birth')->nullable()->after('reporting_manager_id');
            $table->string('skill')->nullable()->after('date_of_birth');
            $table->unsignedTinyInteger('experience_years')->nullable()->after('skill');

            // Emergency Contact Relationship
            $table->string('contact_person_relationship')->nullable()->after('contact_person_email');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'designation', 'employment_type', 'shift_assignment',
                'work_location', 'reporting_manager_id', 'date_of_birth',
                'skill', 'experience_years', 'contact_person_relationship'
            ]);
        });
    }
};
