<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\Student;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\QuizProgress;
use App\Models\UserQuizAttempt;
use App\Models\CourseProgress;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class QuizProgressTrackingService
{
    /**
     * Update lesson access based on quiz completion.
     */
    public function updateLessonAccess(Student $student, Quiz $quiz): void
    {
        if (!$quiz->lesson_id) {
            return; // Course-level quiz, doesn't affect lesson access
        }

        $quizProgress = QuizProgress::where('student_id', $student->id)
                                   ->where('quiz_id', $quiz->id)
                                   ->first();

        if (!$quizProgress || !$quizProgress->is_passed) {
            return; // Quiz not passed, no access changes
        }

        // Find the next lesson in sequence
        $currentLesson = $quiz->lesson;
        $nextLesson = $this->getNextLessonInSequence($currentLesson);

        if ($nextLesson) {
            // Check if next lesson should be unlocked
            $this->checkAndUnlockNextLesson($student, $nextLesson);
        }
    }

    /**
     * Get the next lesson in sequence after the given lesson.
     */
    protected function getNextLessonInSequence(Lesson $currentLesson): ?Lesson
    {
        // First, try to find the next day in the same module
        $nextLesson = Lesson::where('course_id', $currentLesson->course_id)
                           ->where('module_number', $currentLesson->module_number)
                           ->where('day_number', '>', $currentLesson->day_number)
                           ->where('is_active', true)
                           ->orderBy('day_number')
                           ->first();

        if ($nextLesson) {
            return $nextLesson;
        }

        // If no next day in current module, find first day of next module
        return Lesson::where('course_id', $currentLesson->course_id)
                    ->where('module_number', '>', $currentLesson->module_number)
                    ->where('is_active', true)
                    ->orderBy('module_number')
                    ->orderBy('day_number')
                    ->first();
    }

    /**
     * Check if next lesson should be unlocked and unlock it.
     */
    protected function checkAndUnlockNextLesson(Student $student, Lesson $nextLesson): void
    {
        // Check if all prerequisites for the next lesson are met
        $prerequisites = $this->getLessonPrerequisites($nextLesson);
        
        foreach ($prerequisites as $prerequisite) {
            if (!$this->isPrerequisiteMet($student, $prerequisite)) {
                return; // Prerequisite not met, don't unlock
            }
        }

        // All prerequisites met, lesson is accessible
        // Note: We don't need to explicitly "unlock" lessons as access is determined dynamically
        // This method serves as a validation point for access control
    }

    /**
     * Get prerequisites for a lesson (previous lessons and their quizzes).
     */
    protected function getLessonPrerequisites(Lesson $lesson): array
    {
        $prerequisites = [];

        // Get all previous lessons in the same course
        $previousLessons = Lesson::where('course_id', $lesson->course_id)
                                ->where('is_active', true)
                                ->where(function ($query) use ($lesson) {
                                    $query->where('module_number', '<', $lesson->module_number)
                                          ->orWhere(function ($q) use ($lesson) {
                                              $q->where('module_number', $lesson->module_number)
                                                ->where('day_number', '<', $lesson->day_number);
                                          });
                                })
                                ->orderBy('module_number')
                                ->orderBy('day_number')
                                ->get();

        foreach ($previousLessons as $prevLesson) {
            $prerequisites[] = [
                'type' => 'lesson_completion',
                'lesson_id' => $prevLesson->id,
                'lesson' => $prevLesson,
            ];

            // Check if previous lesson has a quiz
            $quiz = Quiz::where('lesson_id', $prevLesson->id)
                       ->where('is_active', true)
                       ->first();

            if ($quiz) {
                $prerequisites[] = [
                    'type' => 'quiz_completion',
                    'quiz_id' => $quiz->id,
                    'quiz' => $quiz,
                ];
            }
        }

        return $prerequisites;
    }

    /**
     * Check if a specific prerequisite is met by the student.
     */
    protected function isPrerequisiteMet(Student $student, array $prerequisite): bool
    {
        switch ($prerequisite['type']) {
            case 'lesson_completion':
                return CourseProgress::where('student_id', $student->id)
                                    ->where('lesson_id', $prerequisite['lesson_id'])
                                    ->where('is_completed', true)
                                    ->exists();

            case 'quiz_completion':
                return QuizProgress::where('student_id', $student->id)
                                  ->where('quiz_id', $prerequisite['quiz_id'])
                                  ->where('is_passed', true)
                                  ->exists();

            default:
                return false;
        }
    }

    /**
     * Get comprehensive progress statistics for a student and course.
     */
    public function getCourseProgressStatistics(Student $student, Course $course): array
    {
        $lessons = $course->lessons()->where('is_active', true)->get();
        $quizzes = $course->quizzes()->where('is_active', true)->get();

        // Lesson statistics
        $completedLessons = CourseProgress::where('student_id', $student->id)
                                         ->whereIn('lesson_id', $lessons->pluck('id'))
                                         ->where('is_completed', true)
                                         ->count();

        // Quiz statistics
        $quizAttempts = UserQuizAttempt::where('student_id', $student->id)
                                      ->whereIn('quiz_id', $quizzes->pluck('id'))
                                      ->completed()
                                      ->get();

        $passedQuizzes = QuizProgress::where('student_id', $student->id)
                                    ->whereIn('quiz_id', $quizzes->pluck('id'))
                                    ->where('is_passed', true)
                                    ->count();

        $totalQuizScore = $quizAttempts->sum('score');
        $averageQuizScore = $quizAttempts->count() > 0 ? round($totalQuizScore / $quizAttempts->count(), 2) : 0;

        return [
            'course_id' => $course->id,
            'course_title' => $course->title,
            'total_lessons' => $lessons->count(),
            'completed_lessons' => $completedLessons,
            'lesson_completion_percentage' => $lessons->count() > 0 ? round(($completedLessons / $lessons->count()) * 100, 2) : 0,
            'total_quizzes' => $quizzes->count(),
            'passed_quizzes' => $passedQuizzes,
            'quiz_pass_percentage' => $quizzes->count() > 0 ? round(($passedQuizzes / $quizzes->count()) * 100, 2) : 0,
            'total_quiz_attempts' => $quizAttempts->count(),
            'average_quiz_score' => $averageQuizScore,
            'total_study_time' => $this->calculateTotalStudyTime($student, $course),
            'course_completion_percentage' => $this->calculateOverallCourseCompletion($student, $course),
            'next_milestone' => $this->getNextMilestone($student, $course),
        ];
    }

    /**
     * Calculate total study time for a student in a course.
     */
    protected function calculateTotalStudyTime(Student $student, Course $course): int
    {
        // Get all quiz attempts for time calculation
        $quizAttempts = UserQuizAttempt::where('student_id', $student->id)
                                      ->whereHas('quiz', function ($query) use ($course) {
                                          $query->where('course_id', $course->id);
                                      })
                                      ->completed()
                                      ->get();

        $totalQuizTime = $quizAttempts->sum('time_taken_seconds');

        // Add estimated lesson viewing time (if available)
        $completedLessons = CourseProgress::where('student_id', $student->id)
                                         ->whereHas('lesson', function ($query) use ($course) {
                                             $query->where('course_id', $course->id);
                                         })
                                         ->where('is_completed', true)
                                         ->with('lesson')
                                         ->get();

        $totalLessonTime = $completedLessons->sum(function ($progress) {
            return ($progress->lesson->duration_minutes ?? 0) * 60; // Convert to seconds
        });

        return $totalQuizTime + $totalLessonTime;
    }

    /**
     * Calculate overall course completion percentage.
     */
    protected function calculateOverallCourseCompletion(Student $student, Course $course): float
    {
        $lessons = $course->lessons()->where('is_active', true)->get();
        $quizzes = $course->quizzes()->where('is_active', true)->get();

        $totalItems = $lessons->count() + $quizzes->count();
        
        if ($totalItems === 0) {
            return 100.0;
        }

        $completedLessons = CourseProgress::where('student_id', $student->id)
                                         ->whereIn('lesson_id', $lessons->pluck('id'))
                                         ->where('is_completed', true)
                                         ->count();

        $passedQuizzes = QuizProgress::where('student_id', $student->id)
                                    ->whereIn('quiz_id', $quizzes->pluck('id'))
                                    ->where('is_passed', true)
                                    ->count();

        $completedItems = $completedLessons + $passedQuizzes;

        return round(($completedItems / $totalItems) * 100, 2);
    }

    /**
     * Get the next milestone for a student in a course.
     */
    protected function getNextMilestone(Student $student, Course $course): ?array
    {
        // Find the next incomplete lesson or unpassed quiz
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
                return [
                    'type' => 'lesson',
                    'id' => $lesson->id,
                    'title' => "Module {$lesson->module_number} - Day {$lesson->day_number}",
                    'description' => 'Complete this lesson to continue your progress',
                ];
            }

            // Check if lesson has a quiz that needs to be passed
            $quiz = Quiz::where('lesson_id', $lesson->id)
                       ->where('is_active', true)
                       ->first();

            if ($quiz) {
                $quizProgress = QuizProgress::where('student_id', $student->id)
                                           ->where('quiz_id', $quiz->id)
                                           ->first();

                if (!$quizProgress || !$quizProgress->is_passed) {
                    return [
                        'type' => 'quiz',
                        'id' => $quiz->id,
                        'title' => $quiz->title,
                        'description' => 'Pass this quiz to unlock the next lesson',
                    ];
                }
            }
        }

        return null; // Course completed
    }

    /**
     * Generate a detailed progress report for a student.
     */
    public function generateProgressReport(Student $student, Course $course): array
    {
        $statistics = $this->getCourseProgressStatistics($student, $course);
        
        $lessons = $course->lessons()
                         ->where('is_active', true)
                         ->orderBy('module_number')
                         ->orderBy('day_number')
                         ->get();

        $detailedProgress = [];

        foreach ($lessons as $lesson) {
            $lessonProgress = CourseProgress::where('student_id', $student->id)
                                           ->where('lesson_id', $lesson->id)
                                           ->first();

            $quiz = Quiz::where('lesson_id', $lesson->id)
                       ->where('is_active', true)
                       ->first();

            $quizProgress = null;
            if ($quiz) {
                $quizProgress = QuizProgress::where('student_id', $student->id)
                                           ->where('quiz_id', $quiz->id)
                                           ->first();
            }

            $detailedProgress[] = [
                'lesson_id' => $lesson->id,
                'module_number' => $lesson->module_number,
                'day_number' => $lesson->day_number,
                'lesson_completed' => $lessonProgress ? $lessonProgress->is_completed : false,
                'lesson_completed_at' => $lessonProgress ? $lessonProgress->updated_at : null,
                'has_quiz' => $quiz !== null,
                'quiz_id' => $quiz ? $quiz->id : null,
                'quiz_title' => $quiz ? $quiz->title : null,
                'quiz_passed' => $quizProgress ? $quizProgress->is_passed : false,
                'quiz_best_score' => $quizProgress ? $quizProgress->best_score : null,
                'quiz_attempts' => $quizProgress ? $quizProgress->attempts_count : 0,
                'quiz_last_attempt' => $quizProgress ? $quizProgress->last_attempt_at : null,
            ];
        }

        return [
            'statistics' => $statistics,
            'detailed_progress' => $detailedProgress,
            'generated_at' => now(),
        ];
    }

    /**
     * Get student's quiz performance analytics.
     */
    public function getQuizPerformanceAnalytics(Student $student, Course $course = null): array
    {
        $query = UserQuizAttempt::where('student_id', $student->id)->completed();

        if ($course) {
            $query->whereHas('quiz', function ($q) use ($course) {
                $q->where('course_id', $course->id);
            });
        }

        $attempts = $query->with('quiz')->get();

        $analytics = [
            'total_attempts' => $attempts->count(),
            'passed_attempts' => $attempts->where('is_passed', true)->count(),
            'failed_attempts' => $attempts->where('is_passed', false)->count(),
            'average_score' => $attempts->avg('score') ?? 0,
            'highest_score' => $attempts->max('score') ?? 0,
            'lowest_score' => $attempts->min('score') ?? 0,
            'total_time_spent' => $attempts->sum('time_taken_seconds'),
            'average_time_per_attempt' => $attempts->avg('time_taken_seconds') ?? 0,
            'performance_trend' => $this->calculatePerformanceTrend($attempts),
            'subject_performance' => $this->getSubjectPerformance($attempts),
        ];

        return $analytics;
    }

    /**
     * Calculate performance trend over time.
     */
    protected function calculatePerformanceTrend($attempts): array
    {
        $monthlyScores = $attempts->groupBy(function ($attempt) {
            return $attempt->completed_at->format('Y-m');
        })->map(function ($monthAttempts) {
            return [
                'average_score' => $monthAttempts->avg('score'),
                'attempts_count' => $monthAttempts->count(),
            ];
        });

        return $monthlyScores->toArray();
    }

    /**
     * Get performance by subject/course.
     */
    protected function getSubjectPerformance($attempts): array
    {
        return $attempts->groupBy('quiz.course.title')->map(function ($courseAttempts) {
            return [
                'attempts_count' => $courseAttempts->count(),
                'average_score' => $courseAttempts->avg('score'),
                'pass_rate' => ($courseAttempts->where('is_passed', true)->count() / $courseAttempts->count()) * 100,
            ];
        })->toArray();
    }
}
