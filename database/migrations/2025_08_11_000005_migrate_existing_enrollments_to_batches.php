<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Course;
use App\Models\Batch;
use App\Models\StudentCourses;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // This migration will assign existing student enrollments to appropriate batches
        // and create default batch content for existing batches
        
        $this->assignExistingEnrollmentsToBatches();
        $this->createDefaultBatchContentForExistingBatches();
    }

    /**
     * Assign existing student enrollments to batches.
     */
    protected function assignExistingEnrollmentsToBatches()
    {
        // Get all enrollments without batch assignments
        $enrollmentsWithoutBatch = StudentCourses::whereNull('batch_id')->get();

        echo "Processing " . $enrollmentsWithoutBatch->count() . " enrollments without batch assignments...\n";

        foreach ($enrollmentsWithoutBatch as $enrollment) {
            try {
                $course = Course::find($enrollment->course_id);

                if (!$course) {
                    echo "Warning: Course {$enrollment->course_id} not found for enrollment {$enrollment->id}. Skipping.\n";
                    continue;
                }

                // Get or create active batch for the course
                $activeBatch = $course->activeBatch;

                if (!$activeBatch) {
                    // Create first batch for the course
                    $activeBatch = Batch::create([
                        'course_id' => $course->id,
                        'batch_number' => 1,
                        'name' => "Batch #1 - {$course->title}",
                        'description' => 'Initial batch created during migration',
                        'start_date' => $course->start_date ?? now(),
                        'end_date' => $course->end_date,
                        'max_students' => 1000, // Large capacity for migration
                        'is_active' => true,
                        'status' => 'active',
                        'content_strategy' => 'inherit_course',
                        'created_by' => 1, // Assume admin user ID 1
                    ]);
                    echo "Created new batch {$activeBatch->id} for course {$course->title}\n";
                }

                // Assign enrollment to batch
                $enrollment->update(['batch_id' => $activeBatch->id]);
                echo "Assigned enrollment {$enrollment->id} to batch {$activeBatch->id}\n";

            } catch (Exception $e) {
                echo "Error processing enrollment {$enrollment->id}: " . $e->getMessage() . "\n";
            }
        }
    }

    /**
     * Create default batch content for existing batches.
     */
    protected function createDefaultBatchContentForExistingBatches()
    {
        $batches = Batch::all();

        echo "Processing " . $batches->count() . " batches for content creation...\n";

        foreach ($batches as $batch) {
            try {
                $course = $batch->course;

                if (!$course) {
                    echo "Warning: Course not found for batch {$batch->id}. Skipping.\n";
                    continue;
                }

                // Check if batch already has content
                if ($batch->batchLessons()->exists() ||
                    $batch->batchModules()->exists() ||
                    $batch->batchAssignments()->exists() ||
                    $batch->batchQuizzes()->exists()) {
                    echo "Batch {$batch->id} already has content. Skipping.\n";
                    continue; // Skip if batch already has content
                }

                $contentCreated = 0;

                // Create batch lessons from course lessons
                $lessons = $course->lessons()->where('is_active', true)
                                 ->orderBy('module_number')
                                 ->orderBy('day_number')
                                 ->get();

                foreach ($lessons as $index => $lesson) {
                    DB::table('batch_lessons')->insert([
                        'batch_id' => $batch->id,
                        'lesson_id' => $lesson->id,
                        'is_active' => true,
                        'sort_order' => $index + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $contentCreated++;
                }

                // Create batch modules from course modules
                $modules = $course->modules()->active()->ordered()->get();

                foreach ($modules as $index => $module) {
                    DB::table('batch_modules')->insert([
                        'batch_id' => $batch->id,
                        'module_id' => $module->id,
                        'is_active' => true,
                        'sort_order' => $index + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $contentCreated++;
                }

                // Create batch assignments from course assignments
                $assignments = $course->assignments()->where('is_active', true)->get();

                foreach ($assignments as $index => $assignment) {
                    DB::table('batch_assignments')->insert([
                        'batch_id' => $batch->id,
                        'assignment_id' => $assignment->id,
                        'is_active' => true,
                        'sort_order' => $index + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $contentCreated++;
                }

                // Create batch quizzes from course quizzes
                $quizzes = $course->quizzes()->where('is_active', true)
                                 ->orderBy('sort_order')
                                 ->get();

                foreach ($quizzes as $index => $quiz) {
                    DB::table('batch_quizzes')->insert([
                        'batch_id' => $batch->id,
                        'quiz_id' => $quiz->id,
                        'is_active' => true,
                        'sort_order' => $index + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $contentCreated++;
                }

                if ($contentCreated > 0) {
                    echo "Created {$contentCreated} content associations for batch {$batch->id} ({$course->title})\n";
                } else {
                    echo "No content found for course {$course->title} (batch {$batch->id})\n";
                }

            } catch (Exception $e) {
                echo "Error processing batch {$batch->id}: " . $e->getMessage() . "\n";
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove batch assignments from student enrollments
        StudentCourses::whereNotNull('batch_id')->update(['batch_id' => null]);
        
        // Remove all batch content associations
        DB::table('batch_lessons')->truncate();
        DB::table('batch_modules')->truncate();
        DB::table('batch_assignments')->truncate();
        DB::table('batch_quizzes')->truncate();
    }
};
