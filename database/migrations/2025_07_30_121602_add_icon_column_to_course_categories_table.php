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
        Schema::table('course_categories', function (Blueprint $table) {
            // Check if the column doesn't exist before adding it
            if (!Schema::hasColumn('course_categories', 'icon')) {
                $table->string('icon')->nullable()->after('description')->comment('FontAwesome icon class');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_categories', function (Blueprint $table) {
            // Check if the column exists before dropping it
            if (Schema::hasColumn('course_categories', 'icon')) {
                $table->dropColumn('icon');
            }
        });
    }
};
