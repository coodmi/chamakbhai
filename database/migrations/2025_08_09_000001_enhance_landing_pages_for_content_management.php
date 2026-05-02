<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('landing_pages', function (Blueprint $table) {
            // Enhanced content management fields - only add if they don't exist
            if (!Schema::hasColumn('landing_pages', 'hero_badge_text')) {
                $table->string('hero_badge_text')->nullable()->after('is_active');
            }
            if (!Schema::hasColumn('landing_pages', 'hero_subtitle')) {
                $table->text('hero_subtitle')->nullable()->after('hero_badge_text');
            }
            if (!Schema::hasColumn('landing_pages', 'lead_form_title')) {
                $table->string('lead_form_title')->default('Get Course Details')->after('hero_subtitle');
            }
            if (!Schema::hasColumn('landing_pages', 'lead_form_subtitle')) {
                $table->string('lead_form_subtitle')->default('Enter your details for personalized guidance')->after('lead_form_title');
            }
            if (!Schema::hasColumn('landing_pages', 'lead_form_button_text')) {
                $table->string('lead_form_button_text')->default('Get Free Consultation')->after('lead_form_subtitle');
            }
            if (!Schema::hasColumn('landing_pages', 'lead_form_privacy_text')) {
                $table->text('lead_form_privacy_text')->nullable()->after('lead_form_button_text');
            }
            
            // Section titles and content
            if (!Schema::hasColumn('landing_pages', 'benefits_section_title')) {
                $table->string('benefits_section_title')->default('Why Choose Elitepross')->after('lead_form_privacy_text');
            }
            if (!Schema::hasColumn('landing_pages', 'benefits_section_subtitle')) {
                $table->text('benefits_section_subtitle')->nullable()->after('benefits_section_title');
            }
            if (!Schema::hasColumn('landing_pages', 'benefits_content')) {
                $table->json('benefits_content')->nullable()->after('benefits_section_subtitle');
            }
            
            if (!Schema::hasColumn('landing_pages', 'testimonials_section_title')) {
                $table->string('testimonials_section_title')->default('What Our Students Say')->after('benefits_content');
            }
            if (!Schema::hasColumn('landing_pages', 'testimonials_section_subtitle')) {
                $table->text('testimonials_section_subtitle')->nullable()->after('testimonials_section_title');
            }
            if (!Schema::hasColumn('landing_pages', 'custom_testimonials')) {
                $table->json('custom_testimonials')->nullable()->after('testimonials_section_subtitle');
            }
            
            if (!Schema::hasColumn('landing_pages', 'instructor_section_title')) {
                $table->string('instructor_section_title')->default('Meet Your Expert Instructor')->after('custom_testimonials');
            }
            if (!Schema::hasColumn('landing_pages', 'instructor_section_subtitle')) {
                $table->text('instructor_section_subtitle')->nullable()->after('instructor_section_title');
            }
            if (!Schema::hasColumn('landing_pages', 'instructor_highlights')) {
                $table->json('instructor_highlights')->nullable()->after('instructor_section_subtitle');
            }
            
            if (!Schema::hasColumn('landing_pages', 'faq_section_title')) {
                $table->string('faq_section_title')->default('Frequently Asked Questions')->after('instructor_highlights');
            }
            if (!Schema::hasColumn('landing_pages', 'faq_section_subtitle')) {
                $table->text('faq_section_subtitle')->nullable()->after('faq_section_title');
            }
            if (!Schema::hasColumn('landing_pages', 'custom_faqs')) {
                $table->json('custom_faqs')->nullable()->after('faq_section_subtitle');
            }
            
            if (!Schema::hasColumn('landing_pages', 'final_cta_title')) {
                $table->string('final_cta_title')->default('Ready to Transform Your Career?')->after('custom_faqs');
            }
            if (!Schema::hasColumn('landing_pages', 'final_cta_subtitle')) {
                $table->text('final_cta_subtitle')->nullable()->after('final_cta_title');
            }
            if (!Schema::hasColumn('landing_pages', 'final_cta_button_text')) {
                $table->string('final_cta_button_text')->nullable()->after('final_cta_subtitle');
            }
        });
    }

    public function down(): void
    {
        Schema::table('landing_pages', function (Blueprint $table) {
            $columnsToCheck = [
                'hero_badge_text',
                'hero_subtitle',
                'lead_form_title',
                'lead_form_subtitle',
                'lead_form_button_text',
                'lead_form_privacy_text',
                'benefits_section_title',
                'benefits_section_subtitle',
                'benefits_content',
                'testimonials_section_title',
                'testimonials_section_subtitle',
                'custom_testimonials',
                'instructor_section_title',
                'instructor_section_subtitle',
                'instructor_highlights',
                'faq_section_title',
                'faq_section_subtitle',
                'custom_faqs',
                'final_cta_title',
                'final_cta_subtitle',
                'final_cta_button_text'
            ];
            
            $existingColumns = [];
            foreach ($columnsToCheck as $column) {
                if (Schema::hasColumn('landing_pages', $column)) {
                    $existingColumns[] = $column;
                }
            }
            
            if (!empty($existingColumns)) {
                $table->dropColumn($existingColumns);
            }
        });
    }
};
