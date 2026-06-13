<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->addStatusColumn('shift_masters');
        $this->addStatusColumn('supplier_masters');
        $this->addStatusColumn('currency_masters');
        $this->addStatusColumn('country_masters');

        if (Schema::hasTable('grade_masters')) {
            Schema::table('grade_masters', function (Blueprint $table) {
                if (Schema::hasColumn('grade_masters', 'grade_name') && !Schema::hasColumn('grade_masters', 'grade_value')) {
                    $table->renameColumn('grade_name', 'grade_value');
                }
            });

            Schema::table('grade_masters', function (Blueprint $table) {
                if (!Schema::hasColumn('grade_masters', 'grade_value')) {
                    $table->string('grade_value')->after('id');
                }

                if (!Schema::hasColumn('grade_masters', 'status')) {
                    $table->string('status')->default('Active')->after('grade_value');
                }

                if (Schema::hasColumn('grade_masters', 'size_mm')) {
                    $table->dropColumn('size_mm');
                }

                if (Schema::hasColumn('grade_masters', 'description')) {
                    $table->dropColumn('description');
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['shift_masters', 'supplier_masters', 'currency_masters', 'country_masters'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'status')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('status');
                });
            }
        }

        if (Schema::hasTable('grade_masters')) {
            Schema::table('grade_masters', function (Blueprint $table) {
                if (!Schema::hasColumn('grade_masters', 'size_mm')) {
                    $table->string('size_mm')->nullable()->after('grade_value');
                }

                if (!Schema::hasColumn('grade_masters', 'description')) {
                    $table->text('description')->nullable()->after('size_mm');
                }
            });
        }
    }

    private function addStatusColumn(string $tableName): void
    {
        if (!Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'status')) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) {
            $table->string('status')->default('Active');
        });
    }
};
