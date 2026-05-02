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
        Schema::table('lessons', function (Blueprint $table) {
            if (!Schema::hasColumn('lessons', 'is_locked')) {
                $table->boolean('is_locked')->default(false)->comment('true = premium/locked, false = preview/unlocked')->after('is_active');
            }
            if (!Schema::hasColumn('lessons', 'duration_minutes')) {
                $table->integer('duration_minutes')->nullable()->comment('lesson duration in minutes')->after('is_locked');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $columnsToRemove = [];
            if (Schema::hasColumn('lessons', 'is_locked')) {
                $columnsToRemove[] = 'is_locked';
            }
            if (Schema::hasColumn('lessons', 'duration_minutes')) {
                $columnsToRemove[] = 'duration_minutes';
            }

            if (!empty($columnsToRemove)) {
                $table->dropColumn($columnsToRemove);
            }
        });
    }
};
