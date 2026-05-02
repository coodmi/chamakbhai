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
        Schema::create('success_stories', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('student_email')->nullable();
            $table->string('profile_photo')->nullable();
            $table->string('designation')->nullable();
            $table->string('company')->nullable();
            $table->string('location')->nullable();

            // Course/Program information
            $table->foreignId('course_id')->nullable()->constrained()->onDelete('set null');
            $table->string('program_completed')->nullable(); // For non-course programs
            $table->date('completion_date')->nullable();

            // Testimonial content
            $table->text('testimonial_content');
            $table->enum('content_type', ['text', 'video', 'mixed'])->default('text');

            // Media files
            $table->string('video_url')->nullable(); // Vimeo/YouTube URL
            $table->string('video_platform')->nullable(); // vimeo, youtube
            $table->json('images')->nullable(); // Array of image URLs

            // Achievement metrics
            $table->string('previous_role')->nullable();
            $table->string('current_role')->nullable();
            $table->decimal('salary_increase_percentage', 5, 2)->nullable();
            $table->integer('career_change_months')->nullable(); // Time to career change
            $table->json('skills_gained')->nullable(); // Array of skills
            $table->json('achievements')->nullable(); // Array of achievements

            // Display settings
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->integer('display_order')->default(0);
            $table->enum('category', ['career_change', 'skill_upgrade', 'promotion', 'freelancing', 'entrepreneurship', 'other'])->default('other');

            // SEO and metadata
            $table->string('slug')->unique();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['is_published', 'is_featured']);
            $table->index(['category', 'is_published']);
            $table->index('display_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('success_stories');
    }
};
