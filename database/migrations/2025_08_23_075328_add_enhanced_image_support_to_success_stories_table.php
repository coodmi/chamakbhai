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
        Schema::table('success_stories', function (Blueprint $table) {
            // Add enhanced image support (video_thumbnail already exists)
            $table->json('image_metadata')->nullable()->after('images'); // Store image metadata (titles, alt text, order)
            $table->integer('images_count')->default(0)->after('image_metadata'); // Cache count for performance
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('success_stories', function (Blueprint $table) {
            $table->dropColumn(['image_metadata', 'images_count']);
        });
    }
};
