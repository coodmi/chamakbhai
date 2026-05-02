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
        // Create batch_lessons pivot table
        Schema::create('batch_lessons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('batch_id');
            $table->unsignedBigInteger('lesson_id');
            $table->boolean('is_active')->default(true);
            $table->string('custom_title')->nullable();
            $table->text('custom_description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->date('available_from')->nullable();
            $table->date('available_until')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('batch_id')->references('id')->on('batches')->onDelete('cascade');
            $table->foreign('lesson_id')->references('id')->on('lessons')->onDelete('cascade');

            // Unique constraint to prevent duplicate lesson assignments per batch
            $table->unique(['batch_id', 'lesson_id']);

            // Indexes for better performance
            $table->index(['batch_id', 'is_active']);
            $table->index(['lesson_id', 'is_active']);
            $table->index(['batch_id', 'sort_order']);
        });

        // Create batch_modules pivot table
        Schema::create('batch_modules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('batch_id');
            $table->unsignedBigInteger('module_id');
            $table->boolean('is_active')->default(true);
            $table->string('custom_title')->nullable();
            $table->text('custom_description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->date('available_from')->nullable();
            $table->date('available_until')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('batch_id')->references('id')->on('batches')->onDelete('cascade');
            $table->foreign('module_id')->references('id')->on('course_modules')->onDelete('cascade');

            // Unique constraint to prevent duplicate module assignments per batch
            $table->unique(['batch_id', 'module_id']);

            // Indexes for better performance
            $table->index(['batch_id', 'is_active']);
            $table->index(['module_id', 'is_active']);
            $table->index(['batch_id', 'sort_order']);
        });

        // Create batch_assignments pivot table
        Schema::create('batch_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('batch_id');
            $table->unsignedBigInteger('assignment_id');
            $table->boolean('is_active')->default(true);
            $table->string('custom_title')->nullable();
            $table->text('custom_description')->nullable();
            $table->date('custom_deadline')->nullable();
            $table->float('custom_mark')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('batch_id')->references('id')->on('batches')->onDelete('cascade');
            $table->foreign('assignment_id')->references('id')->on('assignments')->onDelete('cascade');

            // Unique constraint to prevent duplicate assignment assignments per batch
            $table->unique(['batch_id', 'assignment_id']);

            // Indexes for better performance
            $table->index(['batch_id', 'is_active']);
            $table->index(['assignment_id', 'is_active']);
            $table->index(['batch_id', 'sort_order']);
        });

        // Create batch_quizzes pivot table
        Schema::create('batch_quizzes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('batch_id');
            $table->unsignedBigInteger('quiz_id');
            $table->boolean('is_active')->default(true);
            $table->string('custom_title')->nullable();
            $table->text('custom_description')->nullable();
            $table->json('custom_settings')->nullable()->comment('Custom quiz settings like time_limit, max_attempts, etc.');
            $table->integer('sort_order')->default(0);
            $table->date('available_from')->nullable();
            $table->date('available_until')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('batch_id')->references('id')->on('batches')->onDelete('cascade');
            $table->foreign('quiz_id')->references('id')->on('quizzes')->onDelete('cascade');

            // Unique constraint to prevent duplicate quiz assignments per batch
            $table->unique(['batch_id', 'quiz_id']);

            // Indexes for better performance
            $table->index(['batch_id', 'is_active']);
            $table->index(['quiz_id', 'is_active']);
            $table->index(['batch_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_quizzes');
        Schema::dropIfExists('batch_assignments');
        Schema::dropIfExists('batch_modules');
        Schema::dropIfExists('batch_lessons');
    }
};
