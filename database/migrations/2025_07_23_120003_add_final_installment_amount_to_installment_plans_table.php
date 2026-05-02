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
        Schema::table('installment_plans', function (Blueprint $table) {
            if (!Schema::hasColumn('installment_plans', 'final_installment_amount')) {
                $table->decimal('final_installment_amount', 10, 2)->nullable()->after('installment_amount');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('installment_plans', function (Blueprint $table) {
            if (Schema::hasColumn('installment_plans', 'final_installment_amount')) {
                $table->dropColumn('final_installment_amount');
            }
        });
    }
};
