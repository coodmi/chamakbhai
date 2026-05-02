<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\Quiz;
use App\Models\StudentCourses;
use App\Models\Batch;
use App\Services\AccessControlService;
use Illuminate\Support\Collection;

class BatchAccessControlService extends AccessControlService
{
    /**
     * Get accessible lessons for a student based on their batch enrollment.
     */
    public function getAccessibleLessonsForBatch(Student $student, int $courseId): Collection
    {
        $enrollment = $this->getStudentEnrollment($student, $courseId);
        
        if (!$enrollment || !$enrollment->batch_id) {
            return collect();
        }

        $batch = $enrollment->batch;
        
        if (!$batch) {
            return collect();
        }

        // Get lessons assigned to the student's batch
        return $batch->availableLessons()
                    ->ordered()
                    ->get()
                    ->map(function ($batchLesson) {
                        $lesson = $batchLesson->lesson;
                        
                        // Add batch-specific customizations
                        $lesson->batch_title = $batchLesson->effective_title;
                        $lesson->batch_description = $batchLesson->effective_description;
                        $lesson->batch_available_from = $batchLesson->available_from;
                        $lesson->batch_available_until = $batchLesson->available_until;
                        $lesson->batch_sort_order = $batchLesson->sort_order;
                        
                        return $lesson;
                    });
    }

    /**
     * Get accessible modules for a student based on their batch enrollment.
     */
    public function getAccessibleModulesForBatch(Student $student, int $courseId): Collection
    {
        $enrollment = $this->getStudentEnrollment($student, $courseId);
        
        if (!$enrollment || !$enrollment->batch_id) {
            return collect();
        }

        $batch = $enrollment->batch;
        
        if (!$batch) {
            return collect();
        }

        // Get modules assigned to the student's batch
        return $batch->availableModules()
                    ->ordered()
                    ->get()
                    ->map(function ($batchModule) {
                        $module = $batchModule->module;
                        
                        // Add batch-specific customizations
                        $module->batch_title = $batchModule->effective_title;
                        $module->batch_description = $batchModule->effective_description;
                        $module->batch_available_from = $batchModule->available_from;
                        $module->batch_available_until = $batchModule->available_until;
                        $module->batch_sort_order = $batchModule->sort_order;
                        
                        return $module;
                    });
    }

    /**
     * Get accessible assignments for a student based on their batch enrollment.
     */
    public function getAccessibleAssignmentsForBatch(Student $student, int $courseId): Collection
    {
        $enrollment = $this->getStudentEnrollment($student, $courseId);
        
        if (!$enrollment || !$enrollment->batch_id) {
            return collect();
        }

        $batch = $enrollment->batch;
        
        if (!$batch) {
            return collect();
        }

        // Get assignments assigned to the student's batch
        return $batch->availableAssignments()
                    ->ordered()
                    ->get()
                    ->map(function ($batchAssignment) {
                        $assignment = $batchAssignment->assignment;
                        
                        // Add batch-specific customizations
                        $assignment->batch_title = $batchAssignment->effective_title;
                        $assignment->batch_description = $batchAssignment->effective_description;
                        $assignment->batch_deadline = $batchAssignment->effective_deadline;
                        $assignment->batch_mark = $batchAssignment->effective_mark;
                        $assignment->batch_sort_order = $batchAssignment->sort_order;
                        
                        return $assignment;
                    });
    }

    /**
     * Get accessible quizzes for a student based on their batch enrollment.
     */
    public function getAccessibleQuizzesForBatch(Student $student, int $courseId): Collection
    {
        $enrollment = $this->getStudentEnrollment($student, $courseId);
        
        if (!$enrollment || !$enrollment->batch_id) {
            return collect();
        }

        $batch = $enrollment->batch;
        
        if (!$batch) {
            return collect();
        }

        // Get quizzes assigned to the student's batch
        return $batch->availableQuizzes()
                    ->ordered()
                    ->get()
                    ->map(function ($batchQuiz) {
                        $quiz = $batchQuiz->quiz;
                        
                        // Add batch-specific customizations
                        $quiz->batch_title = $batchQuiz->effective_title;
                        $quiz->batch_description = $batchQuiz->effective_description;
                        $quiz->batch_settings = $batchQuiz->effective_settings;
                        $quiz->batch_available_from = $batchQuiz->available_from;
                        $quiz->batch_available_until = $batchQuiz->available_until;
                        $quiz->batch_sort_order = $batchQuiz->sort_order;
                        
                        return $quiz;
                    });
    }

    /**
     * Check if a student has access to a specific lesson through their batch.
     */
    public function checkBatchLessonAccess(Student $student, int $lessonId): array
    {
        $lesson = Lesson::find($lessonId);
        
        if (!$lesson) {
            return [
                'has_access' => false,
                'reason' => 'lesson_not_found',
                'lesson' => null
            ];
        }

        $enrollment = $this->getStudentEnrollment($student, $lesson->course_id);
        
        if (!$enrollment || !$enrollment->batch_id) {
            return [
                'has_access' => false,
                'reason' => 'not_enrolled_in_batch',
                'lesson' => $lesson
            ];
        }

        $batch = $enrollment->batch;
        $batchLesson = $batch->batchLessons()->where('lesson_id', $lessonId)->first();
        
        if (!$batchLesson) {
            return [
                'has_access' => false,
                'reason' => 'lesson_not_in_batch',
                'lesson' => $lesson,
                'batch' => $batch
            ];
        }

        if (!$batchLesson->isAvailable()) {
            return [
                'has_access' => false,
                'reason' => 'lesson_not_available',
                'lesson' => $lesson,
                'batch' => $batch,
                'available_from' => $batchLesson->available_from,
                'available_until' => $batchLesson->available_until
            ];
        }

        return [
            'has_access' => true,
            'reason' => 'batch_access',
            'lesson' => $lesson,
            'batch' => $batch,
            'batch_lesson' => $batchLesson
        ];
    }

    /**
     * Check if a student has access to a specific assignment through their batch.
     */
    public function checkBatchAssignmentAccess(Student $student, int $assignmentId): array
    {
        $assignment = Assignment::find($assignmentId);
        
        if (!$assignment) {
            return [
                'has_access' => false,
                'reason' => 'assignment_not_found',
                'assignment' => null
            ];
        }

        $enrollment = $this->getStudentEnrollment($student, $assignment->course_id);
        
        if (!$enrollment || !$enrollment->batch_id) {
            return [
                'has_access' => false,
                'reason' => 'not_enrolled_in_batch',
                'assignment' => $assignment
            ];
        }

        $batch = $enrollment->batch;
        $batchAssignment = $batch->batchAssignments()->where('assignment_id', $assignmentId)->first();
        
        if (!$batchAssignment) {
            return [
                'has_access' => false,
                'reason' => 'assignment_not_in_batch',
                'assignment' => $assignment,
                'batch' => $batch
            ];
        }

        if (!$batchAssignment->isAvailable()) {
            return [
                'has_access' => false,
                'reason' => 'assignment_not_available',
                'assignment' => $assignment,
                'batch' => $batch
            ];
        }

        return [
            'has_access' => true,
            'reason' => 'batch_access',
            'assignment' => $assignment,
            'batch' => $batch,
            'batch_assignment' => $batchAssignment
        ];
    }

    /**
     * Check if a student has access to a specific quiz through their batch.
     */
    public function checkBatchQuizAccess(Student $student, int $quizId): array
    {
        $quiz = Quiz::find($quizId);
        
        if (!$quiz) {
            return [
                'has_access' => false,
                'reason' => 'quiz_not_found',
                'quiz' => null
            ];
        }

        $enrollment = $this->getStudentEnrollment($student, $quiz->course_id);
        
        if (!$enrollment || !$enrollment->batch_id) {
            return [
                'has_access' => false,
                'reason' => 'not_enrolled_in_batch',
                'quiz' => $quiz
            ];
        }

        $batch = $enrollment->batch;
        $batchQuiz = $batch->batchQuizzes()->where('quiz_id', $quizId)->first();
        
        if (!$batchQuiz) {
            return [
                'has_access' => false,
                'reason' => 'quiz_not_in_batch',
                'quiz' => $quiz,
                'batch' => $batch
            ];
        }

        if (!$batchQuiz->isAvailable()) {
            return [
                'has_access' => false,
                'reason' => 'quiz_not_available',
                'quiz' => $quiz,
                'batch' => $batch,
                'available_from' => $batchQuiz->available_from,
                'available_until' => $batchQuiz->available_until
            ];
        }

        return [
            'has_access' => true,
            'reason' => 'batch_access',
            'quiz' => $quiz,
            'batch' => $batch,
            'batch_quiz' => $batchQuiz
        ];
    }

    /**
     * Get student's enrollment for a course.
     */
    protected function getStudentEnrollment(Student $student, int $courseId): ?StudentCourses
    {
        return StudentCourses::where('student_id', $student->id)
                           ->where('course_id', $courseId)
                           ->with('batch')
                           ->first();
    }

    /**
     * Get all accessible content for a student in a course based on their batch.
     */
    public function getAllAccessibleContentForBatch(Student $student, int $courseId): array
    {
        return [
            'lessons' => $this->getAccessibleLessonsForBatch($student, $courseId),
            'modules' => $this->getAccessibleModulesForBatch($student, $courseId),
            'assignments' => $this->getAccessibleAssignmentsForBatch($student, $courseId),
            'quizzes' => $this->getAccessibleQuizzesForBatch($student, $courseId),
        ];
    }

    /**
     * Get student's batch information for a course.
     */
    public function getStudentBatchInfo(Student $student, int $courseId): ?array
    {
        $enrollment = $this->getStudentEnrollment($student, $courseId);
        
        if (!$enrollment || !$enrollment->batch_id) {
            return null;
        }

        $batch = $enrollment->batch;
        
        return [
            'batch' => $batch,
            'enrollment' => $enrollment,
            'content_stats' => $batch->getContentStats(),
            'batch_status' => $batch->status,
            'is_active' => $batch->is_active,
        ];
    }
}
