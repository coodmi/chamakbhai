<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Course;
use App\Models\StudentCourses;
use App\Models\BatchLesson;
use App\Models\BatchModule;
use App\Models\BatchAssignment;
use App\Models\BatchQuiz;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class BatchMigrationService
{
    /**
     * Migrate existing enrollments to the new batch system.
     */
    public function migrateExistingEnrollments(): array
    {
        $results = [
            'enrollments_migrated' => 0,
            'batches_created' => 0,
            'content_associations_created' => 0,
            'errors' => [],
        ];

        try {
            DB::transaction(function () use (&$results) {
                // Get all enrollments without batch assignments
                $enrollmentsWithoutBatch = StudentCourses::whereNull('batch_id')
                                                       ->with('course')
                                                       ->get();

                foreach ($enrollmentsWithoutBatch as $enrollment) {
                    try {
                        $this->assignEnrollmentToBatch($enrollment, $results);
                    } catch (Exception $e) {
                        $results['errors'][] = "Failed to migrate enrollment {$enrollment->id}: " . $e->getMessage();
                        Log::error("Batch migration error for enrollment {$enrollment->id}", [
                            'error' => $e->getMessage(),
                            'enrollment' => $enrollment->toArray()
                        ]);
                    }
                }
            });
        } catch (Exception $e) {
            $results['errors'][] = "Migration transaction failed: " . $e->getMessage();
            Log::error("Batch migration transaction failed", ['error' => $e->getMessage()]);
        }

        return $results;
    }

    /**
     * Assign a single enrollment to an appropriate batch.
     */
    protected function assignEnrollmentToBatch(StudentCourses $enrollment, array &$results)
    {
        $course = $enrollment->course;

        if (!$course) {
            // Log the issue and skip this enrollment
            Log::warning("Course {$enrollment->course_id} not found for enrollment {$enrollment->id}. This enrollment will be skipped.");
            throw new Exception("Course {$enrollment->course_id} not found for enrollment {$enrollment->id}. Consider running 'php artisan batch:cleanup --fix-orphaned' to remove orphaned enrollments.");
        }

        // Get or create active batch for the course
        $activeBatch = $course->activeBatch;
        
        if (!$activeBatch) {
            $activeBatch = $this->createInitialBatchForCourse($course);
            $results['batches_created']++;
        }

        // Check if batch has capacity
        if ($activeBatch->isFull()) {
            // Create new batch if current is full
            $activeBatch = $this->createNextBatchForCourse($course);
            $results['batches_created']++;
        }

        // Assign enrollment to batch
        $enrollment->update(['batch_id' => $activeBatch->id]);
        $results['enrollments_migrated']++;

        // Ensure batch has content
        if (!$this->batchHasContent($activeBatch)) {
            $this->createDefaultBatchContent($activeBatch);
            $results['content_associations_created']++;
        }
    }

    /**
     * Create initial batch for a course.
     */
    protected function createInitialBatchForCourse(Course $course): Batch
    {
        return Batch::create([
            'course_id' => $course->id,
            'batch_number' => 1,
            'name' => "Batch #1 - {$course->title}",
            'description' => 'Initial batch created during system migration',
            'start_date' => $course->start_date ?? now(),
            'end_date' => $course->end_date,
            'max_students' => 1000, // Large capacity for migration
            'is_active' => true,
            'status' => 'active',
            'content_strategy' => 'inherit_course',
            'created_by' => 1, // System migration
        ]);
    }

    /**
     * Create next batch for a course when current is full.
     */
    protected function createNextBatchForCourse(Course $course): Batch
    {
        // Deactivate current active batch
        $course->batches()->where('is_active', true)->update(['is_active' => false]);

        // Get next batch number
        $nextBatchNumber = $course->batches()->max('batch_number') + 1;

        return Batch::create([
            'course_id' => $course->id,
            'batch_number' => $nextBatchNumber,
            'name' => "Batch #{$nextBatchNumber} - {$course->title}",
            'description' => 'Batch created during migration due to capacity limits',
            'start_date' => now(),
            'end_date' => $course->end_date,
            'max_students' => 1000,
            'is_active' => true,
            'status' => 'active',
            'content_strategy' => 'inherit_course',
            'created_by' => 1,
        ]);
    }

    /**
     * Check if batch has any content.
     */
    protected function batchHasContent(Batch $batch): bool
    {
        return $batch->batchLessons()->exists() ||
               $batch->batchModules()->exists() ||
               $batch->batchAssignments()->exists() ||
               $batch->batchQuizzes()->exists();
    }

    /**
     * Create default batch content from course content.
     */
    protected function createDefaultBatchContent(Batch $batch)
    {
        $course = $batch->course;

        // Create batch lessons
        $lessons = $course->lessons()->where('is_active', true)
                         ->orderBy('module_number')
                         ->orderBy('day_number')
                         ->get();

        foreach ($lessons as $index => $lesson) {
            BatchLesson::create([
                'batch_id' => $batch->id,
                'lesson_id' => $lesson->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Create batch modules
        $modules = $course->modules()->active()->ordered()->get();

        foreach ($modules as $index => $module) {
            BatchModule::create([
                'batch_id' => $batch->id,
                'module_id' => $module->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Create batch assignments
        $assignments = $course->assignments()->where('is_active', true)->get();

        foreach ($assignments as $index => $assignment) {
            BatchAssignment::create([
                'batch_id' => $batch->id,
                'assignment_id' => $assignment->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Create batch quizzes
        $quizzes = $course->quizzes()->where('is_active', true)
                         ->orderBy('sort_order')
                         ->get();

        foreach ($quizzes as $index => $quiz) {
            BatchQuiz::create([
                'batch_id' => $batch->id,
                'quiz_id' => $quiz->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }

    /**
     * Validate migration integrity.
     */
    public function validateMigration(): array
    {
        $results = [
            'total_enrollments' => StudentCourses::count(),
            'enrollments_with_batch' => StudentCourses::whereNotNull('batch_id')->count(),
            'enrollments_without_batch' => StudentCourses::whereNull('batch_id')->count(),
            'total_batches' => Batch::count(),
            'batches_with_content' => 0,
            'batches_without_content' => 0,
            'orphaned_batch_content' => [],
        ];

        // Check batches with/without content
        $batches = Batch::all();
        foreach ($batches as $batch) {
            if ($this->batchHasContent($batch)) {
                $results['batches_with_content']++;
            } else {
                $results['batches_without_content']++;
            }
        }

        // Check for orphaned batch content
        $orphanedLessons = BatchLesson::whereDoesntHave('batch')->count();
        $orphanedModules = BatchModule::whereDoesntHave('batch')->count();
        $orphanedAssignments = BatchAssignment::whereDoesntHave('batch')->count();
        $orphanedQuizzes = BatchQuiz::whereDoesntHave('batch')->count();

        if ($orphanedLessons > 0) $results['orphaned_batch_content'][] = "Lessons: {$orphanedLessons}";
        if ($orphanedModules > 0) $results['orphaned_batch_content'][] = "Modules: {$orphanedModules}";
        if ($orphanedAssignments > 0) $results['orphaned_batch_content'][] = "Assignments: {$orphanedAssignments}";
        if ($orphanedQuizzes > 0) $results['orphaned_batch_content'][] = "Quizzes: {$orphanedQuizzes}";

        return $results;
    }

    /**
     * Rollback migration (for testing purposes).
     */
    public function rollbackMigration(): array
    {
        $results = [
            'enrollments_reset' => 0,
            'batch_content_removed' => 0,
            'errors' => [],
        ];

        try {
            DB::transaction(function () use (&$results) {
                // Reset enrollment batch assignments
                $updated = StudentCourses::whereNotNull('batch_id')->update(['batch_id' => null]);
                $results['enrollments_reset'] = $updated;

                // Remove batch content associations
                $lessonsRemoved = BatchLesson::count();
                $modulesRemoved = BatchModule::count();
                $assignmentsRemoved = BatchAssignment::count();
                $quizzesRemoved = BatchQuiz::count();

                BatchLesson::truncate();
                BatchModule::truncate();
                BatchAssignment::truncate();
                BatchQuiz::truncate();

                $results['batch_content_removed'] = $lessonsRemoved + $modulesRemoved + $assignmentsRemoved + $quizzesRemoved;
            });
        } catch (Exception $e) {
            $results['errors'][] = "Rollback failed: " . $e->getMessage();
            Log::error("Batch migration rollback failed", ['error' => $e->getMessage()]);
        }

        return $results;
    }

    /**
     * Create sample batch templates for common use cases.
     */
    public function createSampleTemplates(): array
    {
        // This would create some default templates for common batch configurations
        // Implementation would depend on specific requirements
        return ['message' => 'Sample templates creation not implemented yet'];
    }
}
