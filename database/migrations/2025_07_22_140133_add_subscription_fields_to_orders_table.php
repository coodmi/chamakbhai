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
        // Check if orders table exists before trying to modify it
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'product_name')) {
                    $table->string('product_name')->nullable()->after('currency');
                }
                if (!Schema::hasColumn('orders', 'product_category')) {
                    $table->string('product_category')->nullable()->after('product_name');
                }
                if (!Schema::hasColumn('orders', 'product_profile')) {
                    $table->string('product_profile')->nullable()->after('product_category');
                }
                if (!Schema::hasColumn('orders', 'value_a')) {
                    $table->string('value_a')->nullable()->after('product_profile');
                }
                if (!Schema::hasColumn('orders', 'value_b')) {
                    $table->string('value_b')->nullable()->after('value_a');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                $columnsToRemove = [];
                if (Schema::hasColumn('orders', 'product_name')) {
                    $columnsToRemove[] = 'product_name';
                }
                if (Schema::hasColumn('orders', 'product_category')) {
                    $columnsToRemove[] = 'product_category';
                }
                if (Schema::hasColumn('orders', 'product_profile')) {
                    $columnsToRemove[] = 'product_profile';
                }
                if (Schema::hasColumn('orders', 'value_a')) {
                    $columnsToRemove[] = 'value_a';
                }
                if (Schema::hasColumn('orders', 'value_b')) {
                    $columnsToRemove[] = 'value_b';
                }

                if (!empty($columnsToRemove)) {
                    $table->dropColumn($columnsToRemove);
                }
            });
        }
    }
};
