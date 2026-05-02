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
            if (!Schema::hasColumn('orders', 'coupon_id')) {
                $table->unsignedBigInteger('coupon_id')->nullable()->after('course_id');
            }
            if (!Schema::hasColumn('orders', 'coupon_code')) {
                $table->string('coupon_code')->nullable()->after('coupon_id');
            }
            if (!Schema::hasColumn('orders', 'discount_amount')) {
                $table->decimal('discount_amount', 10, 2)->default(0)->after('coupon_code');
            }
            if (!Schema::hasColumn('orders', 'original_amount')) {
                $table->decimal('original_amount', 10, 2)->nullable()->after('discount_amount');
            }

            // Add foreign key constraint for coupon
            if (Schema::hasColumn('orders', 'coupon_id') && !Schema::hasColumn('orders', 'coupon_id_foreign')) {
                $table->foreign('coupon_id')->references('id')->on('coupons')->onDelete('set null');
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
            
            // Drop foreign key first
            if (Schema::hasColumn('orders', 'coupon_id')) {
                $table->dropForeign(['coupon_id']);
            }
            
            if (Schema::hasColumn('orders', 'coupon_id')) {
                $columnsToRemove[] = 'coupon_id';
            }
            if (Schema::hasColumn('orders', 'coupon_code')) {
                $columnsToRemove[] = 'coupon_code';
            }
            if (Schema::hasColumn('orders', 'discount_amount')) {
                $columnsToRemove[] = 'discount_amount';
            }
            if (Schema::hasColumn('orders', 'original_amount')) {
                $columnsToRemove[] = 'original_amount';
            }

            if (!empty($columnsToRemove)) {
                $table->dropColumn($columnsToRemove);
            }
        });
    }
};
