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
        Schema::table('course_progress', function (Blueprint $table) {
            $table->boolean('is_completed')->default(false)->comment('lesson completion status')->after('progress');
            $table->timestamp('completed_at')->nullable()->comment('when lesson was completed')->after('is_completed');
            $table->integer('watch_time_seconds')->default(0)->comment('total watch time in seconds')->after('completed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_progress', function (Blueprint $table) {
            $table->dropColumn(['is_completed', 'completed_at', 'watch_time_seconds']);
        });
    }
};
