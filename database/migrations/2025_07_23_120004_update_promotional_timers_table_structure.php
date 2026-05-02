<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Rename columns
        Schema::table('promotional_timers', function (Blueprint $table) {
            if (Schema::hasColumn('promotional_timers', 'description')) {
                $table->renameColumn('description', 'promo_text');
            }

            if (Schema::hasColumn('promotional_timers', 'end_date')) {
                $table->renameColumn('end_date', 'end_time');
            }
        });

        // Step 2: Add new columns with nullable first
        Schema::table('promotional_timers', function (Blueprint $table) {
            // Add start_time column as nullable first
            if (!Schema::hasColumn('promotional_timers', 'start_time')) {
                $table->datetime('start_time')->nullable()->after('promo_text');
            }

            // Add background_color column
            if (!Schema::hasColumn('promotional_timers', 'background_color')) {
                $table->string('background_color')->default('#9144ff')->after('is_active');
            }

            // Add text_color column
            if (!Schema::hasColumn('promotional_timers', 'text_color')) {
                $table->string('text_color')->default('#ffffff')->after('background_color');
            }

            // Update title default value
            $table->string('title')->default('Limited Time Offer')->change();
        });

        // Step 3: Update existing records and make start_time not nullable
        DB::statement("UPDATE promotional_timers SET start_time = NOW() WHERE start_time IS NULL");

        Schema::table('promotional_timers', function (Blueprint $table) {
            $table->datetime('start_time')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promotional_timers', function (Blueprint $table) {
            // Reverse the changes
            if (Schema::hasColumn('promotional_timers', 'promo_text')) {
                $table->renameColumn('promo_text', 'description');
            }
            
            if (Schema::hasColumn('promotional_timers', 'start_time')) {
                $table->dropColumn('start_time');
            }
            
            if (Schema::hasColumn('promotional_timers', 'end_time')) {
                $table->renameColumn('end_time', 'end_date');
            }
            
            if (Schema::hasColumn('promotional_timers', 'background_color')) {
                $table->dropColumn('background_color');
            }
            
            if (Schema::hasColumn('promotional_timers', 'text_color')) {
                $table->dropColumn('text_color');
            }
        });
    }
};
