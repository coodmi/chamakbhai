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
        // Drop existing quizzes table if it exists
        Schema::dropIfExists('quizzes');

        // Create comprehensive quizzes table
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_id');
            $table->unsignedBigInteger('lesson_id')->nullable(); // Quiz can be assigned to specific lesson
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('time_limit_minutes')->nullable(); // Time limit in minutes
            $table->integer('max_attempts')->default(3); // Maximum attempts allowed
            $table->integer('passing_score')->default(70); // Passing score percentage
            $table->boolean('randomize_questions')->default(false);
            $table->boolean('show_results_immediately')->default(true);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->foreign('lesson_id')->references('id')->on('lessons')->onDelete('cascade');

            // Indexes for better performance
            $table->index(['course_id', 'is_active']);
            $table->index(['lesson_id', 'is_active']);
        });

        // Create quiz questions table
        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quiz_id');
            $table->text('question');
            $table->enum('type', ['multiple_choice', 'true_false'])->default('multiple_choice');
            $table->integer('points')->default(1);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('quiz_id')->references('id')->on('quizzes')->onDelete('cascade');

            // Index for better performance
            $table->index(['quiz_id', 'is_active']);
        });

        // Create quiz answers table
        Schema::create('quiz_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('question_id');
            $table->text('answer');
            $table->boolean('is_correct')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('question_id')->references('id')->on('quiz_questions')->onDelete('cascade');

            // Index for better performance
            $table->index(['question_id']);
        });

        // Create user quiz attempts table
        Schema::create('user_quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('quiz_id');
            $table->integer('attempt_number');
            $table->integer('score')->nullable(); // Score achieved
            $table->integer('total_questions');
            $table->integer('correct_answers')->default(0);
            $table->boolean('is_passed')->default(false);
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->integer('time_taken_seconds')->nullable();
            $table->json('answers')->nullable(); // Store user answers
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('quiz_id')->references('id')->on('quizzes')->onDelete('cascade');

            // Unique constraint to prevent duplicate attempts
            $table->unique(['student_id', 'quiz_id', 'attempt_number']);

            // Indexes for better performance
            $table->index(['student_id', 'quiz_id']);
            $table->index(['quiz_id', 'is_passed']);
        });

        // Create quiz progress table to track lesson unlocking
        Schema::create('quiz_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('quiz_id');
            $table->boolean('is_completed')->default(false);
            $table->boolean('is_passed')->default(false);
            $table->integer('best_score')->default(0);
            $table->integer('attempts_count')->default(0);
            $table->timestamp('first_attempt_at')->nullable();
            $table->timestamp('last_attempt_at')->nullable();
            $table->timestamp('passed_at')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('quiz_id')->references('id')->on('quizzes')->onDelete('cascade');

            // Unique constraint
            $table->unique(['student_id', 'quiz_id']);

            // Indexes for better performance
            $table->index(['student_id', 'is_passed']);
            $table->index(['quiz_id', 'is_completed']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_progress');
        Schema::dropIfExists('user_quiz_attempts');
        Schema::dropIfExists('quiz_answers');
        Schema::dropIfExists('quiz_questions');
        Schema::dropIfExists('quizzes');
    }
};
