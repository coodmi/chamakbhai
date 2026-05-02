<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Course;
use App\Models\StudentCourses;
use Illuminate\Support\Facades\DB;
use Exception;

class BatchService
{
    /**
     * Create a new batch for a course.
     * Automatically deactivates the current active batch.
     */
    public function createBatch(Course $course, array $data)
    {
        return DB::transaction(function () use ($course, $data) {
            // Deactivate current active batch
            $this->deactivateCurrentBatch($course);

            // Get the next batch number
            $nextBatchNumber = $this->getNextBatchNumber($course);

            // Create new batch
            $batch = Batch::create([
                'name' => "Batch #{$nextBatchNumber} - " . $course->title,
                'course_id' => $course->id,
                'batch_number' => $nextBatchNumber,
                'start_date' => $data['start_date'] ?? null,
                'end_date' => $data['end_date'] ?? null,
                'max_students' => $data['max_students'] ?? 50,
                'is_active' => true,
            ]);

            return $batch;
        });
    }

    /**
     * Deactivate the current active batch for a course.
     */
    public function deactivateCurrentBatch(Course $course)
    {
        return Batch::where('course_id', $course->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);
    }

    /**
     * Activate a specific batch (deactivates others for the same course).
     */
    public function activateBatch(Batch $batch)
    {
        return DB::transaction(function () use ($batch) {
            // Deactivate all other batches for this course
            Batch::where('course_id', $batch->course_id)
                ->where('id', '!=', $batch->id)
                ->update(['is_active' => false]);

            // Activate the specified batch
            $batch->update(['is_active' => true]);

            return $batch;
        });
    }

    /**
     * Get the next batch number for a course.
     */
    public function getNextBatchNumber(Course $course)
    {
        $lastBatch = Batch::where('course_id', $course->id)
            ->orderBy('batch_number', 'desc')
            ->first();

        return $lastBatch ? $lastBatch->batch_number + 1 : 1;
    }

    /**
     * Assign a student enrollment to the active batch.
     */
    public function assignEnrollmentToBatch(StudentCourses $enrollment)
    {
        $course = $enrollment->course;
        $activeBatch = $course->activeBatch;

        if (!$activeBatch) {
            // Create first batch if none exists
            $activeBatch = $this->createBatch($course, [
                'max_students' => 50,
                'start_date' => $course->start_date,
            ]);
        }

        // Check if batch has capacity
        if ($activeBatch->isFull()) {
            throw new Exception('The current batch is full. Cannot enroll more students.');
        }

        // Assign enrollment to batch
        $enrollment->update(['batch_id' => $activeBatch->id]);

        return $enrollment;
    }

    /**
     * Get batch statistics for a course.
     */
    public function getBatchStatistics(Course $course)
    {
        $batches = $course->batches()
            ->withCount('studentCourses')
            ->orderBy('batch_number', 'desc')
            ->get();
        $activeBatch = $course->activeBatch;
        $totalEnrollments = $course->studentCourses()->count();

        return [
            'total_batches' => $batches->count(),
            'active_batch' => $activeBatch,
            'total_enrollments' => $totalEnrollments,
            'batches' => $batches,
            'current_batch_enrollments' => $activeBatch ? $activeBatch->enrolled_count : 0,
        ];
    }

    /**
     * Update batch details.
     */
    public function updateBatch(Batch $batch, array $data)
    {
        $batch->update([
            'start_date' => $data['start_date'] ?? $batch->start_date,
            'end_date' => $data['end_date'] ?? $batch->end_date,
            'max_students' => $data['max_students'] ?? $batch->max_students,
        ]);

        return $batch;
    }

    /**
     * Check if a course can accept new enrollments.
     */
    public function canAcceptEnrollment(Course $course)
    {
        $activeBatch = $course->activeBatch;
        
        if (!$activeBatch) {
            return true; // Can create new batch
        }

        return !$activeBatch->isFull();
    }

    /**
     * Get enrollment capacity information for a course.
     */
    public function getEnrollmentCapacity(Course $course)
    {
        $activeBatch = $course->activeBatch;
        
        if (!$activeBatch) {
            return [
                'has_active_batch' => false,
                'can_enroll' => true,
                'remaining_capacity' => null,
                'max_students' => null,
                'enrolled_count' => 0,
            ];
        }

        return [
            'has_active_batch' => true,
            'can_enroll' => !$activeBatch->isFull(),
            'remaining_capacity' => $activeBatch->remaining_capacity,
            'max_students' => $activeBatch->max_students,
            'enrolled_count' => $activeBatch->enrolled_count,
        ];
    }
}
