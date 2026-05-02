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
        Schema::table('promotional_timers', function (Blueprint $table) {
            $table->enum('variant', ['gradient_glass', 'solid_modern', 'animated_pulse', 'minimalist_clean'])
                  ->default('gradient_glass')
                  ->after('text_color')
                  ->comment('Visual variant style for the promotional timer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promotional_timers', function (Blueprint $table) {
            $table->dropColumn('variant');
        });
    }
};
