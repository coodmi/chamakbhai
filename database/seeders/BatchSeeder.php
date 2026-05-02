<?php

namespace Database\Seeders;

use App\Models\Batch;
use App\Models\Course;
use App\Models\StudentCourses;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Get all courses
            $courses = Course::all();

            foreach ($courses as $course) {
                $batchNumber = $course->batch_no ?? 1;

                // Check if batch already exists for this course
                $existingBatch = Batch::where('course_id', $course->id)
                    ->where('batch_number', $batchNumber)
                    ->where('is_active', true)
                    ->first();

                if ($existingBatch) {
                    $this->command->info("Batch #{$batchNumber} already exists for course: {$course->title}");
                    $batch = $existingBatch;
                } else {
                    // Create initial batch for each course
                    $batch = Batch::create([
                        'name' => "Batch #{$batchNumber} - " . $course->title,
                        'course_id' => $course->id,
                        'batch_number' => $batchNumber,
                        'start_date' => $course->start_date,
                        'end_date' => null,
                        'max_students' => 50,
                        'is_active' => true,
                    ]);

                    $this->command->info("Created batch #{$batch->batch_number} for course: {$course->title}");
                }

                // Assign existing enrollments to this batch (only those without batch_id)
                $updatedCount = StudentCourses::where('course_id', $course->id)
                    ->whereNull('batch_id')
                    ->update(['batch_id' => $batch->id]);

                if ($updatedCount > 0) {
                    $this->command->info("Assigned {$updatedCount} enrollments to batch #{$batch->batch_number}");
                }
            }

            $this->command->info('Batch seeding completed successfully!');
        });
    }
}
