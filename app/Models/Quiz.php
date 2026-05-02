<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'lesson_id',
        'title',
        'description',
        'time_limit_minutes',
        'max_attempts',
        'passing_score',
        'randomize_questions',
        'show_results_immediately',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'randomize_questions' => 'boolean',
        'show_results_immediately' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the course that owns the quiz.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the lesson that owns the quiz (if assigned to specific lesson).
     */
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Get the questions for the quiz.
     */
    public function questions()
    {
        return $this->hasMany(QuizQuestion::class)->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Get all questions including inactive ones.
     */
    public function allQuestions()
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('sort_order');
    }

    /**
     * Get the quiz attempts.
     */
    public function attempts()
    {
        return $this->hasMany(UserQuizAttempt::class);
    }

    /**
     * Get the quiz progress records.
     */
    public function progress()
    {
        return $this->hasMany(QuizProgress::class);
    }

    /**
     * Get quiz attempts for a specific student.
     */
    public function attemptsForStudent($studentId)
    {
        return $this->attempts()->where('student_id', $studentId)->orderBy('attempt_number');
    }

    /**
     * Get quiz progress for a specific student.
     */
    public function progressForStudent($studentId)
    {
        return $this->progress()->where('student_id', $studentId)->first();
    }

    /**
     * Check if a student can take the quiz.
     */
    public function canStudentTakeQuiz($student)
    {
        $accessControlService = app(\App\Services\QuizAccessControlService::class);
        $accessResult = $accessControlService->canStudentAccessQuiz($student, $this);

        return $accessResult['can_access'];
    }

    /**
     * Get detailed access information for a student.
     */
    public function getStudentAccessInfo($student)
    {
        $accessControlService = app(\App\Services\QuizAccessControlService::class);
        return $accessControlService->canStudentAccessQuiz($student, $this);
    }

    /**
     * Check if student has access to the course.
     */
    public function hasStudentAccess($student)
    {
        // Check if student has active subscription
        if ($student->hasActiveSubscription()) {
            return true;
        }

        // Check if student has purchased the course
        return $student->studentCourses()->where('course_id', $this->course_id)->exists();
    }

    /**
     * Check if previous content is completed (for lesson-based quizzes).
     */
    public function isPreviousContentCompleted($student)
    {
        if (!$this->lesson_id) {
            return true;
        }

        $lesson = $this->lesson;
        if (!$lesson) {
            return true;
        }

        // Get all lessons in the same module that come before this lesson
        $previousLessons = Lesson::where('course_id', $this->course_id)
            ->where('module_number', $lesson->module_number)
            ->where('day_number', '<', $lesson->day_number)
            ->get();

        // Check if all previous lessons' quizzes are passed (if they have quizzes)
        foreach ($previousLessons as $prevLesson) {
            $prevQuiz = Quiz::where('lesson_id', $prevLesson->id)->where('is_active', true)->first();
            if ($prevQuiz) {
                $progress = $prevQuiz->progressForStudent($student->id);
                if (!$progress || !$progress->is_passed) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Get the next available attempt number for a student.
     */
    public function getNextAttemptNumber($studentId)
    {
        $lastAttempt = $this->attempts()
            ->where('student_id', $studentId)
            ->orderBy('attempt_number', 'desc')
            ->first();

        return $lastAttempt ? $lastAttempt->attempt_number + 1 : 1;
    }

    /**
     * Calculate total points for the quiz.
     */
    public function getTotalPoints()
    {
        return $this->questions()->sum('points');
    }

    /**
     * Get quiz statistics.
     */
    public function getStatistics()
    {
        $totalAttempts = $this->attempts()->count();
        $passedAttempts = $this->attempts()->where('is_passed', true)->count();
        $averageScore = $this->attempts()->whereNotNull('score')->avg('score');

        return [
            'total_attempts' => $totalAttempts,
            'passed_attempts' => $passedAttempts,
            'pass_rate' => $totalAttempts > 0 ? round(($passedAttempts / $totalAttempts) * 100, 2) : 0,
            'average_score' => $averageScore ? round($averageScore, 2) : 0,
        ];
    }

    /**
     * Scope to get active quizzes.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get quizzes for a specific course.
     */
    public function scopeForCourse($query, $courseId)
    {
        return $query->where('course_id', $courseId);
    }

    /**
     * Scope to get lesson-based quizzes.
     */
    public function scopeLessonBased($query)
    {
        return $query->whereNotNull('lesson_id');
    }

    /**
     * Scope to get course-level quizzes.
     */
    public function scopeCourseLevel($query)
    {
        return $query->whereNull('lesson_id');
    }
}
