<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Currency Master
        Schema::create('currency_masters', function (Blueprint $table) {
            $table->id();
            $table->string('currency_name');          // e.g. US Dollar
            $table->string('currency_code', 10);      // e.g. USD
            $table->string('symbol', 10)->nullable();  // e.g. $
            $table->decimal('exchange_rate', 12, 4)->default(1.0000); // vs INR
            $table->boolean('is_active')->default(true);
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        // Country / Region Master
        Schema::create('country_masters', function (Blueprint $table) {
            $table->id();
            $table->string('country_name');            // e.g. Sri Lanka
            $table->string('country_code', 10)->nullable(); // e.g. LKA / LK
            $table->string('region')->nullable();       // e.g. South Asia
            $table->string('default_currency')->nullable(); // e.g. USD
            $table->boolean('is_active')->default(true);
            $table->string('status')->default('Active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('country_masters');
        Schema::dropIfExists('currency_masters');
    }
};
