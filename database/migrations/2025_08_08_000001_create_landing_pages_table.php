<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('landing_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->string('slug')->unique();
            $table->string('custom_title')->nullable();
            $table->text('custom_description')->nullable();
            $table->json('highlights')->nullable();
            $table->string('cta_text')->nullable();
            $table->string('cta_url')->nullable();
            $table->string('redirect_url')->nullable();
            $table->boolean('is_active')->default(true);

            // Enhanced content management fields
            $table->string('hero_badge_text')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('lead_form_title')->default('Get Course Details');
            $table->string('lead_form_subtitle')->default('Enter your details for personalized guidance');
            $table->string('lead_form_button_text')->default('Get Free Consultation');
            $table->text('lead_form_privacy_text')->nullable();

            // Section titles and content
            $table->string('benefits_section_title')->default('Why Choose Elitepross');
            $table->text('benefits_section_subtitle')->nullable();
            $table->json('benefits_content')->nullable(); // Custom benefits with icons, titles, descriptions

            $table->string('testimonials_section_title')->default('What Our Students Say');
            $table->text('testimonials_section_subtitle')->nullable();
            $table->json('custom_testimonials')->nullable(); // Custom testimonials for this landing page

            $table->string('instructor_section_title')->default('Meet Your Expert Instructor');
            $table->text('instructor_section_subtitle')->nullable();
            $table->json('instructor_highlights')->nullable(); // Custom instructor info

            $table->string('faq_section_title')->default('Frequently Asked Questions');
            $table->text('faq_section_subtitle')->nullable();
            $table->json('custom_faqs')->nullable(); // Custom FAQ content

            $table->string('final_cta_title')->default('Ready to Transform Your Career?');
            $table->text('final_cta_subtitle')->nullable();
            $table->string('final_cta_button_text')->nullable(); // Uses cta_text if null

            $table->timestamps();

            $table->index(['course_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_pages');
    }
};

