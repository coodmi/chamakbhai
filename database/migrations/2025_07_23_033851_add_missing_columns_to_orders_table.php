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
        Schema::table('orders', function (Blueprint $table) {
            // Add missing columns that were lost when orders table was recreated
            if (!Schema::hasColumn('orders', 'payment_type')) {
                $table->enum('payment_type', ['full', 'installment'])->default('full')->after('course_id');
            }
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $columnsToRemove = [];
            if (Schema::hasColumn('orders', 'payment_type')) {
                $columnsToRemove[] = 'payment_type';
            }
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
};
