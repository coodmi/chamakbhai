<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\UserQuizAttempt;
use App\Models\QuizProgress;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class QuizAttemptService
{
    /**
     * Start a new quiz attempt for a student.
     */
    public function startAttempt(Quiz $quiz, Student $student)
    {
        return DB::transaction(function () use ($quiz, $student) {
            // Get the next attempt number
            $attemptNumber = $quiz->getNextAttemptNumber($student->id);

            // Create the attempt record
            $attempt = UserQuizAttempt::create([
                'student_id' => $student->id,
                'quiz_id' => $quiz->id,
                'attempt_number' => $attemptNumber,
                'total_questions' => $quiz->questions()->count(),
                'started_at' => now(),
                'answers' => [],
            ]);

            // Update or create progress record
            $progress = QuizProgress::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'quiz_id' => $quiz->id,
                ],
                [
                    'is_completed' => false,
                    'is_passed' => false,
                    'best_score' => 0,
                    'attempts_count' => 0,
                ]
            );

            // Update first attempt timestamp if this is the first attempt
            if (!$progress->first_attempt_at) {
                $progress->first_attempt_at = now();
                $progress->save();
            }

            return $attempt;
        });
    }

    /**
     * Get questions for a quiz attempt (with randomization if enabled).
     */
    public function getQuestionsForAttempt(Quiz $quiz, UserQuizAttempt $attempt)
    {
        $questions = $quiz->questions()->with('answers')->get();

        // Randomize questions if enabled
        if ($quiz->randomize_questions) {
            $questions = $questions->shuffle();
        }

        // Format questions for display
        return $questions->map(function ($question) use ($quiz) {
            $answers = $question->answers;
            
            // Randomize answers for multiple choice questions
            if ($question->type === 'multiple_choice') {
                $answers = $answers->shuffle();
            }

            return [
                'id' => $question->id,
                'question' => $question->question,
                'type' => $question->type,
                'points' => $question->points,
                'answers' => $answers->map(function ($answer) {
                    return [
                        'id' => $answer->id,
                        'answer' => $answer->answer,
                    ];
                }),
            ];
        });
    }

    /**
     * Submit a quiz attempt.
     */
    public function submitAttempt(UserQuizAttempt $attempt, array $answers)
    {
        return DB::transaction(function () use ($attempt, $answers) {
            // Format and store answers
            $formattedAnswers = $this->formatAnswers($answers);
            
            $attempt->answers = $formattedAnswers;
            $attempt->completed_at = now();
            
            // Calculate time taken
            if ($attempt->started_at) {
                $attempt->time_taken_seconds = $attempt->started_at->diffInSeconds($attempt->completed_at);
            }

            // Calculate score
            $attempt->calculateScore();
            $attempt->save();

            // Update progress
            $attempt->updateQuizProgress();

            return $attempt;
        });
    }

    /**
     * Format answers for storage.
     */
    protected function formatAnswers(array $answers)
    {
        $formatted = [];

        foreach ($answers as $questionId => $answerData) {
            if (is_array($answerData)) {
                // Multiple answers (checkboxes)
                $formatted[] = [
                    'question_id' => (int) $questionId,
                    'answer_ids' => array_map('intval', $answerData),
                ];
            } else {
                // Single answer (radio button)
                $formatted[] = [
                    'question_id' => (int) $questionId,
                    'answer_ids' => [(int) $answerData],
                ];
            }
        }

        return $formatted;
    }

    /**
     * Get quiz statistics for a student.
     */
    public function getStudentQuizStatistics(Student $student, Quiz $quiz = null)
    {
        $query = $student->quizAttempts()->completed();

        if ($quiz) {
            $query->where('quiz_id', $quiz->id);
        }

        $attempts = $query->get();

        return [
            'total_attempts' => $attempts->count(),
            'passed_attempts' => $attempts->where('is_passed', true)->count(),
            'average_score' => $attempts->avg('score') ?? 0,
            'best_score' => $attempts->max('score') ?? 0,
            'total_time_minutes' => round($attempts->sum('time_taken_seconds') / 60, 2),
        ];
    }

    /**
     * Check if student can access next lesson based on quiz completion.
     */
    public function canAccessNextLesson(Student $student, $courseId, $moduleNumber, $dayNumber)
    {
        // Get the current lesson
        $currentLesson = \App\Models\Lesson::where('course_id', $courseId)
                                          ->where('module_number', $moduleNumber)
                                          ->where('day_number', $dayNumber)
                                          ->first();

        if (!$currentLesson) {
            return true;
        }

        // Check if current lesson has a quiz
        $quiz = $currentLesson->quiz;
        if (!$quiz) {
            return true; // No quiz, can access next lesson
        }

        // Check if student has passed the quiz
        $progress = $quiz->progressForStudent($student->id);
        return $progress && $progress->is_passed;
    }

    /**
     * Get next available lesson for a student in a course.
     */
    public function getNextAvailableLesson(Student $student, $courseId)
    {
        $lessons = \App\Models\Lesson::where('course_id', $courseId)
                                   ->where('is_active', true)
                                   ->orderBy('module_number')
                                   ->orderBy('day_number')
                                   ->get();

        foreach ($lessons as $lesson) {
            // Check if lesson has a quiz
            $quiz = $lesson->quiz;
            
            if ($quiz) {
                $progress = $quiz->progressForStudent($student->id);
                if (!$progress || !$progress->is_passed) {
                    // This lesson's quiz is not passed, so this is the next available lesson
                    return $lesson;
                }
            }
        }

        // All lessons are accessible
        return null;
    }

    /**
     * Get quiz completion status for a course.
     */
    public function getCourseQuizProgress(Student $student, $courseId)
    {
        $quizzes = Quiz::where('course_id', $courseId)
                      ->where('is_active', true)
                      ->with('lesson')
                      ->get();

        $progress = [];

        foreach ($quizzes as $quiz) {
            $quizProgress = $quiz->progressForStudent($student->id);
            
            $progress[] = [
                'quiz_id' => $quiz->id,
                'quiz_title' => $quiz->title,
                'lesson_id' => $quiz->lesson_id,
                'lesson_title' => $quiz->lesson ? "Module {$quiz->lesson->module_number} - Day {$quiz->lesson->day_number}" : 'Course Level',
                'is_completed' => $quizProgress ? $quizProgress->is_completed : false,
                'is_passed' => $quizProgress ? $quizProgress->is_passed : false,
                'best_score' => $quizProgress ? $quizProgress->best_score : 0,
                'attempts_count' => $quizProgress ? $quizProgress->attempts_count : 0,
                'max_attempts' => $quiz->max_attempts,
                'can_attempt' => $quiz->canStudentTakeQuiz($student),
            ];
        }

        return $progress;
    }

    /**
     * Reset quiz progress for a student (admin function).
     */
    public function resetQuizProgress(Student $student, Quiz $quiz)
    {
        return DB::transaction(function () use ($student, $quiz) {
            // Delete all attempts
            UserQuizAttempt::where('student_id', $student->id)
                          ->where('quiz_id', $quiz->id)
                          ->delete();

            // Delete progress record
            QuizProgress::where('student_id', $student->id)
                       ->where('quiz_id', $quiz->id)
                       ->delete();

            return true;
        });
    }

    /**
     * Get leaderboard for a quiz.
     */
    public function getQuizLeaderboard(Quiz $quiz, $limit = 10)
    {
        return UserQuizAttempt::where('quiz_id', $quiz->id)
                             ->with('student')
                             ->where('is_passed', true)
                             ->orderBy('score', 'desc')
                             ->orderBy('time_taken_seconds', 'asc')
                             ->limit($limit)
                             ->get()
                             ->map(function ($attempt) {
                                 return [
                                     'student_name' => $attempt->student->name,
                                     'score' => $attempt->score,
                                     'time_taken' => $attempt->getFormattedTimeTaken(),
                                     'completed_at' => $attempt->completed_at->format('M d, Y'),
                                 ];
                             });
    }

    /**
     * Export student quiz results.
     */
    public function exportStudentResults(Student $student, $courseId = null)
    {
        $query = $student->quizAttempts()->with(['quiz.course', 'quiz.lesson'])->completed();

        if ($courseId) {
            $query->whereHas('quiz', function ($q) use ($courseId) {
                $q->where('course_id', $courseId);
            });
        }

        $attempts = $query->orderBy('completed_at', 'desc')->get();

        $csvData = [];
        $csvData[] = [
            'Quiz Title',
            'Course',
            'Lesson',
            'Attempt Number',
            'Score (%)',
            'Status',
            'Completed At',
            'Time Taken',
        ];

        foreach ($attempts as $attempt) {
            $csvData[] = [
                $attempt->quiz->title,
                $attempt->quiz->course->title,
                $attempt->quiz->lesson ? "Module {$attempt->quiz->lesson->module_number} - Day {$attempt->quiz->lesson->day_number}" : 'Course Level',
                $attempt->attempt_number,
                $attempt->score,
                $attempt->is_passed ? 'Passed' : 'Failed',
                $attempt->completed_at->format('Y-m-d H:i:s'),
                $attempt->getFormattedTimeTaken(),
            ];
        }

        return $csvData;
    }
}
