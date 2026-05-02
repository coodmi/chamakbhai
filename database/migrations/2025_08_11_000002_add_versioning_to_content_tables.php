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
        // Add versioning and source tracking to lessons table
        Schema::table('lessons', function (Blueprint $table) {
            $table->integer('version')->default(1)->after('duration_minutes');
            $table->unsignedBigInteger('source_lesson_id')->nullable()->after('version')->comment('Original lesson this was copied from');
            $table->unsignedBigInteger('created_by_batch_id')->nullable()->after('source_lesson_id')->comment('Batch that created this lesson version');
            
            // Foreign key for source lesson
            $table->foreign('source_lesson_id')->references('id')->on('lessons')->onDelete('set null');
            $table->foreign('created_by_batch_id')->references('id')->on('batches')->onDelete('set null');
            
            // Index for better performance
            $table->index(['source_lesson_id']);
            $table->index(['created_by_batch_id']);
            $table->index(['course_id', 'version']);
        });

        // Add versioning and source tracking to course_modules table
        Schema::table('course_modules', function (Blueprint $table) {
            $table->integer('version')->default(1)->after('sort_order');
            $table->unsignedBigInteger('source_module_id')->nullable()->after('version')->comment('Original module this was copied from');
            $table->unsignedBigInteger('created_by_batch_id')->nullable()->after('source_module_id')->comment('Batch that created this module version');
            
            // Foreign key for source module
            $table->foreign('source_module_id')->references('id')->on('course_modules')->onDelete('set null');
            $table->foreign('created_by_batch_id')->references('id')->on('batches')->onDelete('set null');
            
            // Index for better performance
            $table->index(['source_module_id']);
            $table->index(['created_by_batch_id']);
            $table->index(['course_id', 'version']);
        });

        // Add versioning and source tracking to assignments table
        Schema::table('assignments', function (Blueprint $table) {
            $table->integer('version')->default(1)->after('mark');
            $table->unsignedBigInteger('source_assignment_id')->nullable()->after('version')->comment('Original assignment this was copied from');
            $table->unsignedBigInteger('created_by_batch_id')->nullable()->after('source_assignment_id')->comment('Batch that created this assignment version');
            
            // Foreign key for source assignment
            $table->foreign('source_assignment_id')->references('id')->on('assignments')->onDelete('set null');
            $table->foreign('created_by_batch_id')->references('id')->on('batches')->onDelete('set null');
            
            // Index for better performance
            $table->index(['source_assignment_id']);
            $table->index(['created_by_batch_id']);
            $table->index(['course_id', 'version']);
        });

        // Add versioning and source tracking to quizzes table
        Schema::table('quizzes', function (Blueprint $table) {
            $table->integer('version')->default(1)->after('sort_order');
            $table->unsignedBigInteger('source_quiz_id')->nullable()->after('version')->comment('Original quiz this was copied from');
            $table->unsignedBigInteger('created_by_batch_id')->nullable()->after('source_quiz_id')->comment('Batch that created this quiz version');
            
            // Foreign key for source quiz
            $table->foreign('source_quiz_id')->references('id')->on('quizzes')->onDelete('set null');
            $table->foreign('created_by_batch_id')->references('id')->on('batches')->onDelete('set null');
            
            // Index for better performance
            $table->index(['source_quiz_id']);
            $table->index(['created_by_batch_id']);
            $table->index(['course_id', 'version']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropForeign(['source_quiz_id']);
            $table->dropForeign(['created_by_batch_id']);
            $table->dropIndex(['source_quiz_id']);
            $table->dropIndex(['created_by_batch_id']);
            $table->dropIndex(['course_id', 'version']);
            $table->dropColumn(['version', 'source_quiz_id', 'created_by_batch_id']);
        });

        Schema::table('assignments', function (Blueprint $table) {
            $table->dropForeign(['source_assignment_id']);
            $table->dropForeign(['created_by_batch_id']);
            $table->dropIndex(['source_assignment_id']);
            $table->dropIndex(['created_by_batch_id']);
            $table->dropIndex(['course_id', 'version']);
            $table->dropColumn(['version', 'source_assignment_id', 'created_by_batch_id']);
        });

        Schema::table('course_modules', function (Blueprint $table) {
            $table->dropForeign(['source_module_id']);
            $table->dropForeign(['created_by_batch_id']);
            $table->dropIndex(['source_module_id']);
            $table->dropIndex(['created_by_batch_id']);
            $table->dropIndex(['course_id', 'version']);
            $table->dropColumn(['version', 'source_module_id', 'created_by_batch_id']);
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->dropForeign(['source_lesson_id']);
            $table->dropForeign(['created_by_batch_id']);
            $table->dropIndex(['source_lesson_id']);
            $table->dropIndex(['created_by_batch_id']);
            $table->dropIndex(['course_id', 'version']);
            $table->dropColumn(['version', 'source_lesson_id', 'created_by_batch_id']);
        });
    }
};
