<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\Student;
use App\Models\Lesson;
use App\Models\Course;
use App\Models\QuizProgress;
use App\Models\UserQuizAttempt;
use App\Models\StudentCourses;
use App\Models\CourseProgress;

class QuizAccessControlService
{
    /**
     * Check if a student can access a specific quiz.
     */
    public function canStudentAccessQuiz(Student $student, Quiz $quiz): array
    {
        $result = [
            'can_access' => false,
            'reason' => '',
            'message' => '',
            'redirect_url' => null,
        ];

        // Check if quiz is active
        if (!$quiz->is_active) {
            $result['reason'] = 'quiz_inactive';
            $result['message'] = 'This quiz is currently not available.';
            return $result;
        }

        // Check course access (enrollment or subscription)
        if (!$this->hasStudentCourseAccess($student, $quiz->course)) {
            $result['reason'] = 'no_course_access';
            $result['message'] = 'You need to purchase this course or have an active subscription to access this quiz.';
            $result['redirect_url'] = route('subscriptions.plans');
            return $result;
        }

        // Check if student has reached maximum attempts
        $progress = QuizProgress::where('student_id', $student->id)
                               ->where('quiz_id', $quiz->id)
                               ->first();

        if ($progress && $progress->attempts_count >= $quiz->max_attempts) {
            $result['reason'] = 'max_attempts_reached';
            $result['message'] = 'You have reached the maximum number of attempts for this quiz.';
            return $result;
        }

        // Check lesson-based prerequisites
        if ($quiz->lesson_id) {
            $prerequisiteCheck = $this->checkLessonPrerequisites($student, $quiz);
            if (!$prerequisiteCheck['can_access']) {
                return $prerequisiteCheck;
            }
        }

        // All checks passed
        $result['can_access'] = true;
        $result['message'] = 'You can access this quiz.';
        return $result;
    }

    /**
     * Check if student has access to the course (purchase or subscription).
     */
    public function hasStudentCourseAccess(Student $student, Course $course): bool
    {
        // Check if student has active subscription
        if ($student->hasActiveSubscription()) {
            return true;
        }

        // Check if student has purchased the course
        return StudentCourses::where('student_id', $student->id)
                            ->where('course_id', $course->id)
                            ->exists();
    }

    /**
     * Check lesson-based prerequisites for quiz access.
     */
    protected function checkLessonPrerequisites(Student $student, Quiz $quiz): array
    {
        $result = [
            'can_access' => false,
            'reason' => '',
            'message' => '',
        ];

        $lesson = $quiz->lesson;
        if (!$lesson) {
            $result['can_access'] = true;
            return $result;
        }

        // Check if the lesson itself is completed
        $lessonProgress = CourseProgress::where('student_id', $student->id)
                                       ->where('lesson_id', $lesson->id)
                                       ->where('is_completed', true)
                                       ->first();

        if (!$lessonProgress) {
            $result['reason'] = 'lesson_not_completed';
            $result['message'] = 'You must complete the lesson before taking this quiz.';
            return $result;
        }

        // Check if previous lessons in the same module are completed
        $previousLessons = Lesson::where('course_id', $quiz->course_id)
                                ->where('module_number', $lesson->module_number)
                                ->where('day_number', '<', $lesson->day_number)
                                ->where('is_active', true)
                                ->get();

        foreach ($previousLessons as $prevLesson) {
            $prevLessonProgress = CourseProgress::where('student_id', $student->id)
                                               ->where('lesson_id', $prevLesson->id)
                                               ->where('is_completed', true)
                                               ->first();

            if (!$prevLessonProgress) {
                $result['reason'] = 'previous_lesson_incomplete';
                $result['message'] = "You must complete Module {$prevLesson->module_number} - Day {$prevLesson->day_number} before accessing this quiz.";
                return $result;
            }

            // Check if previous lesson has a quiz that must be passed
            $prevQuiz = Quiz::where('lesson_id', $prevLesson->id)
                           ->where('is_active', true)
                           ->first();

            if ($prevQuiz) {
                $prevQuizProgress = QuizProgress::where('student_id', $student->id)
                                               ->where('quiz_id', $prevQuiz->id)
                                               ->first();

                if (!$prevQuizProgress || !$prevQuizProgress->is_passed) {
                    $result['reason'] = 'previous_quiz_not_passed';
                    $result['message'] = "You must pass the quiz for Module {$prevLesson->module_number} - Day {$prevLesson->day_number} before accessing this quiz.";
                    return $result;
                }
            }
        }

        $result['can_access'] = true;
        return $result;
    }

    /**
     * Check if a student can access the next lesson based on quiz completion.
     */
    public function canAccessNextLesson(Student $student, Lesson $currentLesson): array
    {
        $result = [
            'can_access' => true,
            'reason' => '',
            'message' => '',
            'required_quiz' => null,
        ];

        // Check if current lesson has a quiz
        $quiz = Quiz::where('lesson_id', $currentLesson->id)
                   ->where('is_active', true)
                   ->first();

        if (!$quiz) {
            return $result; // No quiz, can access next lesson
        }

        // Check if quiz is passed
        $progress = QuizProgress::where('student_id', $student->id)
                               ->where('quiz_id', $quiz->id)
                               ->first();

        if (!$progress || !$progress->is_passed) {
            $result['can_access'] = false;
            $result['reason'] = 'quiz_not_passed';
            $result['message'] = "You must pass the quiz for this lesson before proceeding to the next lesson.";
            $result['required_quiz'] = $quiz;
        }

        return $result;
    }

    /**
     * Get the next accessible lesson for a student in a course.
     */
    public function getNextAccessibleLesson(Student $student, Course $course): ?Lesson
    {
        $lessons = $course->lessons()
                         ->where('is_active', true)
                         ->orderBy('module_number')
                         ->orderBy('day_number')
                         ->get();

        foreach ($lessons as $lesson) {
            // Check if lesson is completed
            $lessonProgress = CourseProgress::where('student_id', $student->id)
                                           ->where('lesson_id', $lesson->id)
                                           ->where('is_completed', true)
                                           ->first();

            if (!$lessonProgress) {
                // This lesson is not completed, check if it's accessible
                if ($this->isLessonAccessible($student, $lesson)) {
                    return $lesson;
                }
            } else {
                // Lesson is completed, check if its quiz is passed (if exists)
                $quiz = Quiz::where('lesson_id', $lesson->id)
                           ->where('is_active', true)
                           ->first();

                if ($quiz) {
                    $quizProgress = QuizProgress::where('student_id', $student->id)
                                               ->where('quiz_id', $quiz->id)
                                               ->first();

                    if (!$quizProgress || !$quizProgress->is_passed) {
                        return $lesson; // Need to complete the quiz
                    }
                }
            }
        }

        return null; // All lessons are completed
    }

    /**
     * Check if a specific lesson is accessible to a student.
     */
    public function isLessonAccessible(Student $student, Lesson $lesson): bool
    {
        // Check course access
        if (!$this->hasStudentCourseAccess($student, $lesson->course)) {
            return false;
        }

        // Check if previous lessons are completed
        $previousLessons = Lesson::where('course_id', $lesson->course_id)
                                ->where('module_number', '<=', $lesson->module_number)
                                ->where(function ($query) use ($lesson) {
                                    $query->where('module_number', '<', $lesson->module_number)
                                          ->orWhere(function ($q) use ($lesson) {
                                              $q->where('module_number', $lesson->module_number)
                                                ->where('day_number', '<', $lesson->day_number);
                                          });
                                })
                                ->where('is_active', true)
                                ->get();

        foreach ($previousLessons as $prevLesson) {
            $accessCheck = $this->canAccessNextLesson($student, $prevLesson);
            if (!$accessCheck['can_access']) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get comprehensive access report for a student and course.
     */
    public function getCourseAccessReport(Student $student, Course $course): array
    {
        $lessons = $course->lessons()
                         ->where('is_active', true)
                         ->orderBy('module_number')
                         ->orderBy('day_number')
                         ->get();

        $report = [
            'course_access' => $this->hasStudentCourseAccess($student, $course),
            'total_lessons' => $lessons->count(),
            'accessible_lessons' => 0,
            'completed_lessons' => 0,
            'lessons_with_quizzes' => 0,
            'passed_quizzes' => 0,
            'failed_quizzes' => 0,
            'pending_quizzes' => 0,
            'next_lesson' => null,
            'blocked_by_quiz' => null,
            'lessons' => [],
        ];

        foreach ($lessons as $lesson) {
            $lessonData = [
                'lesson_id' => $lesson->id,
                'module_number' => $lesson->module_number,
                'day_number' => $lesson->day_number,
                'is_accessible' => $this->isLessonAccessible($student, $lesson),
                'is_completed' => false,
                'has_quiz' => false,
                'quiz_status' => null,
                'quiz_score' => null,
            ];

            // Check lesson completion
            $lessonProgress = CourseProgress::where('student_id', $student->id)
                                           ->where('lesson_id', $lesson->id)
                                           ->where('is_completed', true)
                                           ->first();

            if ($lessonProgress) {
                $lessonData['is_completed'] = true;
                $report['completed_lessons']++;
            }

            if ($lessonData['is_accessible']) {
                $report['accessible_lessons']++;
            }

            // Check quiz
            $quiz = Quiz::where('lesson_id', $lesson->id)
                       ->where('is_active', true)
                       ->first();

            if ($quiz) {
                $lessonData['has_quiz'] = true;
                $report['lessons_with_quizzes']++;

                $quizProgress = QuizProgress::where('student_id', $student->id)
                                           ->where('quiz_id', $quiz->id)
                                           ->first();

                if ($quizProgress) {
                    if ($quizProgress->is_passed) {
                        $lessonData['quiz_status'] = 'passed';
                        $lessonData['quiz_score'] = $quizProgress->best_score;
                        $report['passed_quizzes']++;
                    } else {
                        $lessonData['quiz_status'] = 'failed';
                        $lessonData['quiz_score'] = $quizProgress->best_score;
                        $report['failed_quizzes']++;
                    }
                } else {
                    $lessonData['quiz_status'] = 'pending';
                    $report['pending_quizzes']++;
                }
            }

            $report['lessons'][] = $lessonData;
        }

        // Find next lesson and blocking quiz
        $report['next_lesson'] = $this->getNextAccessibleLesson($student, $course);
        
        return $report;
    }
}
