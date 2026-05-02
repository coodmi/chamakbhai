<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Course;
use App\Models\CourseProgress;
use App\Models\QuizProgress;
use App\Models\AssignmentFeedback;
use App\Models\Assignment;
use App\Models\Quiz;
use App\Models\Lesson;

class CertificateCompletionService
{
    /**
     * Check if a student is eligible for a certificate for a specific course
     */
    public function isEligibleForCertificate(Student $student, Course $course): bool
    {
        // Check if student has access to the course
        if (!$this->hasAccessToCourse($student, $course)) {
            return false;
        }

        // Check all completion criteria
        $criteria = $this->getCompletionCriteria($student, $course);
        
        return $criteria['all_lessons_completed'] && 
               $criteria['all_quizzes_passed'] && 
               $criteria['all_assignments_passed'];
    }

    /**
     * Get detailed completion criteria for a student and course
     */
    public function getCompletionCriteria(Student $student, Course $course): array
    {
        return [
            'all_lessons_completed' => $this->areAllLessonsCompleted($student, $course),
            'all_quizzes_passed' => $this->areAllQuizzesPassed($student, $course),
            'all_assignments_passed' => $this->areAllAssignmentsPassed($student, $course),
            'lesson_details' => $this->getLessonCompletionDetails($student, $course),
            'quiz_details' => $this->getQuizCompletionDetails($student, $course),
            'assignment_details' => $this->getAssignmentCompletionDetails($student, $course),
            'completion_percentage' => $this->getOverallCompletionPercentage($student, $course),
            'completion_date' => $this->getCompletionDate($student, $course)
        ];
    }

    /**
     * Check if student has access to the course
     */
    protected function hasAccessToCourse(Student $student, Course $course): bool
    {
        // Check if student has purchased the course
        $hasPurchased = $student->studentCourses()
            ->where('course_id', $course->id)
            ->exists();

        if ($hasPurchased) {
            return true;
        }

        // Check if student has active subscription
        if (method_exists($student, 'hasActiveSubscription') && $student->hasActiveSubscription()) {
            return true;
        }

        return false;
    }

    /**
     * Check if all lessons are completed (100% video watch time)
     */
    protected function areAllLessonsCompleted(Student $student, Course $course): bool
    {
        $activeLessons = $course->lessons()->where('is_active', true)->get();
        
        if ($activeLessons->isEmpty()) {
            return true; // No lessons to complete
        }

        $completedLessons = CourseProgress::where('student_id', $student->id)
            ->whereIn('lesson_id', $activeLessons->pluck('id'))
            ->where('is_completed', true)
            ->count();

        return $completedLessons === $activeLessons->count();
    }

    /**
     * Check if all quizzes are passed
     */
    protected function areAllQuizzesPassed(Student $student, Course $course): bool
    {
        $activeQuizzes = $course->quizzes()->where('is_active', true)->get();
        
        if ($activeQuizzes->isEmpty()) {
            return true; // No quizzes to pass
        }

        $passedQuizzes = QuizProgress::where('student_id', $student->id)
            ->whereIn('quiz_id', $activeQuizzes->pluck('id'))
            ->where('is_passed', true)
            ->count();

        return $passedQuizzes === $activeQuizzes->count();
    }

    /**
     * Check if all assignments are passed (graded with passing score)
     */
    protected function areAllAssignmentsPassed(Student $student, Course $course): bool
    {
        $activeAssignments = $course->assignments()->where('is_active', true)->get();
        
        if ($activeAssignments->isEmpty()) {
            return true; // No assignments to pass
        }

        $passedAssignments = 0;
        
        foreach ($activeAssignments as $assignment) {
            $feedback = AssignmentFeedback::where('assignment_id', $assignment->id)
                ->where('student_id', $student->id)
                ->where('message_type', 'grade')
                ->whereNotNull('mark')
                ->first();

            if ($feedback && $this->isAssignmentPassed($feedback, $assignment)) {
                $passedAssignments++;
            }
        }

        return $passedAssignments === $activeAssignments->count();
    }

    /**
     * Check if an assignment is passed based on feedback and assignment criteria
     */
    protected function isAssignmentPassed(AssignmentFeedback $feedback, Assignment $assignment): bool
    {
        // Default passing criteria: 60% of total marks
        $passingPercentage = 60;
        $totalMarks = $assignment->mark ?? 10;
        $passingMarks = ($totalMarks * $passingPercentage) / 100;
        
        return $feedback->mark >= $passingMarks;
    }

    /**
     * Get lesson completion details
     */
    protected function getLessonCompletionDetails(Student $student, Course $course): array
    {
        $activeLessons = $course->lessons()->where('is_active', true)->get();
        $completedLessons = CourseProgress::where('student_id', $student->id)
            ->whereIn('lesson_id', $activeLessons->pluck('id'))
            ->where('is_completed', true)
            ->get();

        return [
            'total_lessons' => $activeLessons->count(),
            'completed_lessons' => $completedLessons->count(),
            'completion_percentage' => $activeLessons->count() > 0 
                ? round(($completedLessons->count() / $activeLessons->count()) * 100, 2) 
                : 100,
            'completed_lesson_ids' => $completedLessons->pluck('lesson_id')->toArray()
        ];
    }

    /**
     * Get quiz completion details
     */
    protected function getQuizCompletionDetails(Student $student, Course $course): array
    {
        $activeQuizzes = $course->quizzes()->where('is_active', true)->get();
        $passedQuizzes = QuizProgress::where('student_id', $student->id)
            ->whereIn('quiz_id', $activeQuizzes->pluck('id'))
            ->where('is_passed', true)
            ->get();

        return [
            'total_quizzes' => $activeQuizzes->count(),
            'passed_quizzes' => $passedQuizzes->count(),
            'completion_percentage' => $activeQuizzes->count() > 0 
                ? round(($passedQuizzes->count() / $activeQuizzes->count()) * 100, 2) 
                : 100,
            'passed_quiz_ids' => $passedQuizzes->pluck('quiz_id')->toArray()
        ];
    }

    /**
     * Get assignment completion details
     */
    protected function getAssignmentCompletionDetails(Student $student, Course $course): array
    {
        $activeAssignments = $course->assignments()->where('is_active', true)->get();
        $passedAssignments = [];

        foreach ($activeAssignments as $assignment) {
            $feedback = AssignmentFeedback::where('assignment_id', $assignment->id)
                ->where('student_id', $student->id)
                ->where('message_type', 'grade')
                ->whereNotNull('mark')
                ->first();

            if ($feedback && $this->isAssignmentPassed($feedback, $assignment)) {
                $passedAssignments[] = $assignment->id;
            }
        }

        return [
            'total_assignments' => $activeAssignments->count(),
            'passed_assignments' => count($passedAssignments),
            'completion_percentage' => $activeAssignments->count() > 0 
                ? round((count($passedAssignments) / $activeAssignments->count()) * 100, 2) 
                : 100,
            'passed_assignment_ids' => $passedAssignments
        ];
    }

    /**
     * Get overall completion percentage
     */
    protected function getOverallCompletionPercentage(Student $student, Course $course): float
    {
        $lessonDetails = $this->getLessonCompletionDetails($student, $course);
        $quizDetails = $this->getQuizCompletionDetails($student, $course);
        $assignmentDetails = $this->getAssignmentCompletionDetails($student, $course);

        // Calculate weighted average (equal weight for each component)
        $totalComponents = 0;
        $totalPercentage = 0;

        if ($lessonDetails['total_lessons'] > 0) {
            $totalComponents++;
            $totalPercentage += $lessonDetails['completion_percentage'];
        }

        if ($quizDetails['total_quizzes'] > 0) {
            $totalComponents++;
            $totalPercentage += $quizDetails['completion_percentage'];
        }

        if ($assignmentDetails['total_assignments'] > 0) {
            $totalComponents++;
            $totalPercentage += $assignmentDetails['completion_percentage'];
        }

        return $totalComponents > 0 ? round($totalPercentage / $totalComponents, 2) : 100;
    }

    /**
     * Get completion date (when all criteria were met)
     */
    protected function getCompletionDate(Student $student, Course $course): ?string
    {
        if (!$this->isEligibleForCertificate($student, $course)) {
            return null;
        }

        // Get the latest completion date from all components
        $latestDates = [];

        // Latest lesson completion
        $latestLessonCompletion = CourseProgress::where('student_id', $student->id)
            ->whereIn('lesson_id', $course->lessons()->where('is_active', true)->pluck('id'))
            ->where('is_completed', true)
            ->latest('completed_at')
            ->first();

        if ($latestLessonCompletion) {
            $latestDates[] = $latestLessonCompletion->completed_at;
        }

        // Latest quiz pass
        $latestQuizPass = QuizProgress::where('student_id', $student->id)
            ->whereIn('quiz_id', $course->quizzes()->where('is_active', true)->pluck('id'))
            ->where('is_passed', true)
            ->latest('passed_at')
            ->first();

        if ($latestQuizPass) {
            $latestDates[] = $latestQuizPass->passed_at;
        }

        // Latest assignment grade
        $activeAssignments = $course->assignments()->where('is_active', true)->pluck('id');
        $latestAssignmentGrade = AssignmentFeedback::where('student_id', $student->id)
            ->whereIn('assignment_id', $activeAssignments)
            ->where('message_type', 'grade')
            ->whereNotNull('mark')
            ->latest('created_at')
            ->first();

        if ($latestAssignmentGrade) {
            $latestDates[] = $latestAssignmentGrade->created_at;
        }

        if (empty($latestDates)) {
            return null;
        }

        return max($latestDates)->format('Y-m-d H:i:s');
    }
}
