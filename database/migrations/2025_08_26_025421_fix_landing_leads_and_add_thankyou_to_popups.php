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
        // Fix landing_leads table to make foreign keys nullable for popup submissions
        Schema::table('landing_leads', function (Blueprint $table) {
            // Drop existing foreign key constraints
            $table->dropForeign(['landing_page_id']);
            $table->dropForeign(['course_id']);
            
            // Modify columns to be nullable
            $table->foreignId('landing_page_id')->nullable()->change();
            $table->foreignId('course_id')->nullable()->change();
            
            // Re-add foreign key constraints with nullable columns
            $table->foreign('landing_page_id')
                  ->references('id')
                  ->on('landing_pages')
                  ->onDelete('cascade');
            $table->foreign('course_id')
                  ->references('id')
                  ->on('courses')
                  ->onDelete('cascade');
        });
        
        // Add thank you page customization fields to popups table
        Schema::table('popups', function (Blueprint $table) {
            $table->boolean('use_custom_thank_you_page')->default(false)->after('success_message');
            $table->string('thank_you_page_title')->nullable()->after('use_custom_thank_you_page');
            $table->text('thank_you_page_subtitle')->nullable()->after('thank_you_page_title');
            $table->text('thank_you_page_content')->nullable()->after('thank_you_page_subtitle');
            $table->string('thank_you_page_button_text')->nullable()->after('thank_you_page_content');
            $table->string('thank_you_page_button_url')->nullable()->after('thank_you_page_button_text');
            $table->string('thank_you_page_background_color')->default('#ffffff')->after('thank_you_page_button_url');
            $table->string('thank_you_page_text_color')->default('#1f2937')->after('thank_you_page_background_color');
            $table->string('thank_you_page_button_color')->default('#9144ff')->after('thank_you_page_text_color');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert landing_leads foreign keys back to non-nullable
        Schema::table('landing_leads', function (Blueprint $table) {
            $table->dropForeign(['landing_page_id']);
            $table->dropForeign(['course_id']);
            
            $table->foreignId('landing_page_id')->nullable(false)->change();
            $table->foreignId('course_id')->nullable(false)->change();
            
            $table->foreign('landing_page_id')
                  ->references('id')
                  ->on('landing_pages')
                  ->onDelete('cascade');
            $table->foreign('course_id')
                  ->references('id')
                  ->on('courses')
                  ->onDelete('cascade');
        });
        
        // Remove thank you page fields from popups table
        Schema::table('popups', function (Blueprint $table) {
            $table->dropColumn([
                'use_custom_thank_you_page',
                'thank_you_page_title',
                'thank_you_page_subtitle', 
                'thank_you_page_content',
                'thank_you_page_button_text',
                'thank_you_page_button_url',
                'thank_you_page_background_color',
                'thank_you_page_text_color',
                'thank_you_page_button_color'
            ]);
        });
    }
};
