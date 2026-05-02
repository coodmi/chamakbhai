<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\StudentCourses;
use App\Models\Course;
use App\Models\Batch;
use Illuminate\Support\Facades\DB;

class CleanupBatchData extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'batch:cleanup 
                           {--dry-run : Show what would be cleaned without making changes}
                           {--fix-orphaned : Fix orphaned enrollments by removing them}
                           {--create-missing-content : Create content for batches without content}';

    /**
     * The console command description.
     */
    protected $description = 'Clean up batch system data issues';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Batch System Cleanup Tool');
        $this->info('==========================');

        if ($this->option('dry-run')) {
            $this->info('DRY RUN MODE - No changes will be made');
            $this->newLine();
        }

        $this->analyzeIssues();

        if ($this->option('fix-orphaned')) {
            $this->fixOrphanedEnrollments();
        }

        if ($this->option('create-missing-content')) {
            $this->createMissingBatchContent();
        }

        $this->info('Cleanup completed.');
    }

    /**
     * Analyze current issues in the batch system.
     */
    protected function analyzeIssues()
    {
        $this->info('Analyzing batch system issues...');

        // Find orphaned enrollments (enrollments with non-existent courses)
        $orphanedEnrollments = StudentCourses::whereNotIn('course_id', 
            Course::pluck('id')
        )->get();

        // Find enrollments without batch assignments
        $enrollmentsWithoutBatch = StudentCourses::whereNull('batch_id')
            ->whereIn('course_id', Course::pluck('id'))
            ->get();

        // Find batches without content
        $batchesWithoutContent = Batch::whereDoesntHave('batchLessons')
            ->whereDoesntHave('batchModules')
            ->whereDoesntHave('batchAssignments')
            ->whereDoesntHave('batchQuizzes')
            ->get();

        // Find batches with non-existent courses
        $orphanedBatches = Batch::whereNotIn('course_id', Course::pluck('id'))->get();

        $this->table(['Issue Type', 'Count', 'Action Available'], [
            ['Orphaned Enrollments (missing courses)', $orphanedEnrollments->count(), '--fix-orphaned'],
            ['Enrollments without Batch', $enrollmentsWithoutBatch->count(), 'Run batch:migrate'],
            ['Batches without Content', $batchesWithoutContent->count(), '--create-missing-content'],
            ['Orphaned Batches (missing courses)', $orphanedBatches->count(), '--fix-orphaned'],
        ]);

        if ($orphanedEnrollments->count() > 0) {
            $this->warn('Orphaned enrollments found:');
            foreach ($orphanedEnrollments as $enrollment) {
                $this->line("  - Enrollment {$enrollment->id}: Course {$enrollment->course_id} (missing)");
            }
        }

        if ($batchesWithoutContent->count() > 0) {
            $this->warn('Batches without content:');
            foreach ($batchesWithoutContent as $batch) {
                $course = $batch->course;
                $courseName = $course ? $course->title : 'Unknown Course';
                $this->line("  - Batch {$batch->id}: {$courseName}");
            }
        }

        if ($orphanedBatches->count() > 0) {
            $this->warn('Orphaned batches found:');
            foreach ($orphanedBatches as $batch) {
                $this->line("  - Batch {$batch->id}: Course {$batch->course_id} (missing)");
            }
        }
    }

    /**
     * Fix orphaned enrollments and batches.
     */
    protected function fixOrphanedEnrollments()
    {
        $this->info('Fixing orphaned data...');

        // Remove orphaned enrollments
        $orphanedEnrollments = StudentCourses::whereNotIn('course_id', Course::pluck('id'));
        $orphanedCount = $orphanedEnrollments->count();

        if ($orphanedCount > 0) {
            if (!$this->option('dry-run')) {
                $orphanedEnrollments->delete();
                $this->info("Removed {$orphanedCount} orphaned enrollments");
            } else {
                $this->info("Would remove {$orphanedCount} orphaned enrollments");
            }
        }

        // Remove orphaned batches
        $orphanedBatches = Batch::whereNotIn('course_id', Course::pluck('id'));
        $orphanedBatchCount = $orphanedBatches->count();

        if ($orphanedBatchCount > 0) {
            if (!$this->option('dry-run')) {
                // First remove batch content associations
                $batchIds = $orphanedBatches->pluck('id');
                DB::table('batch_lessons')->whereIn('batch_id', $batchIds)->delete();
                DB::table('batch_modules')->whereIn('batch_id', $batchIds)->delete();
                DB::table('batch_assignments')->whereIn('batch_id', $batchIds)->delete();
                DB::table('batch_quizzes')->whereIn('batch_id', $batchIds)->delete();
                
                // Then remove the batches
                $orphanedBatches->delete();
                $this->info("Removed {$orphanedBatchCount} orphaned batches");
            } else {
                $this->info("Would remove {$orphanedBatchCount} orphaned batches");
            }
        }
    }

    /**
     * Create missing batch content.
     */
    protected function createMissingBatchContent()
    {
        $this->info('Creating missing batch content...');

        $batchesWithoutContent = Batch::whereDoesntHave('batchLessons')
            ->whereDoesntHave('batchModules')
            ->whereDoesntHave('batchAssignments')
            ->whereDoesntHave('batchQuizzes')
            ->with('course')
            ->get();

        $contentCreated = 0;

        foreach ($batchesWithoutContent as $batch) {
            $course = $batch->course;
            
            if (!$course) {
                $this->warn("Batch {$batch->id} has no associated course. Skipping.");
                continue;
            }

            if ($this->option('dry-run')) {
                $this->info("Would create content for batch {$batch->id} ({$course->title})");
                continue;
            }

            $batchContentCreated = 0;

            // Create batch lessons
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
                $batchContentCreated++;
            }

            // Create batch modules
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
                $batchContentCreated++;
            }

            // Create batch assignments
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
                $batchContentCreated++;
            }

            // Create batch quizzes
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
                $batchContentCreated++;
            }

            if ($batchContentCreated > 0) {
                $this->info("Created {$batchContentCreated} content items for batch {$batch->id} ({$course->title})");
                $contentCreated += $batchContentCreated;
            } else {
                $this->warn("No content available for course {$course->title} (batch {$batch->id})");
            }
        }

        if (!$this->option('dry-run')) {
            $this->info("Total content items created: {$contentCreated}");
        }
    }
}
