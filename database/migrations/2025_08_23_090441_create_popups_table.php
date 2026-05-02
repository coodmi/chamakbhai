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
        Schema::create('popups', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content')->nullable();
            $table->boolean('is_active')->default(true);
            
            // Trigger Settings
            $table->enum('trigger_type', ['time', 'scroll', 'both'])->default('time');
            $table->integer('trigger_time')->default(5); // seconds to show after
            $table->integer('trigger_scroll')->default(50); // percentage of scroll to trigger
            
            // Display Settings
            $table->enum('display_frequency', ['always', 'once_per_session', 'once_per_user'])->default('once_per_session');
            $table->integer('display_duration')->nullable(); // seconds to auto-close, null for manual close
            $table->boolean('show_close_button')->default(true);
            $table->boolean('overlay_clickable')->default(true); // close on overlay click
            
            // Styling
            $table->string('popup_size')->default('medium'); // small, medium, large
            $table->string('popup_position')->default('center'); // center, top, bottom
            $table->string('background_color')->default('#ffffff');
            $table->string('text_color')->default('#333333');
            $table->string('button_color')->default('#9144ff');
            
            // Lead Form Settings
            $table->boolean('include_lead_form')->default(true);
            $table->string('form_title')->nullable();
            $table->string('form_subtitle')->nullable();
            $table->string('button_text')->default('Get Started');
            $table->string('success_message')->default('Thank you! We will contact you soon.');
            
            // Targeting
            $table->json('target_pages')->nullable(); // specific pages to show on
            $table->boolean('show_on_all_pages')->default(true);
            $table->json('exclude_pages')->nullable(); // pages to exclude from
            
            // Analytics
            $table->integer('views_count')->default(0);
            $table->integer('submissions_count')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('popups');
    }
};
