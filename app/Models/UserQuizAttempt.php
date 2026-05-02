<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class UserQuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'quiz_id',
        'attempt_number',
        'score',
        'total_questions',
        'correct_answers',
        'is_passed',
        'started_at',
        'completed_at',
        'time_taken_seconds',
        'answers',
    ];

    protected $casts = [
        'is_passed' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'answers' => 'array',
    ];

    /**
     * Get the student that owns the attempt.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the quiz that owns the attempt.
     */
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Calculate and set the score for this attempt.
     */
    public function calculateScore()
    {
        if (!$this->answers || !is_array($this->answers)) {
            return 0;
        }

        $quiz = $this->quiz;
        $questions = $quiz->questions;
        $totalPoints = 0;
        $earnedPoints = 0;
        $correctAnswers = 0;

        foreach ($questions as $question) {
            $totalPoints += $question->points;
            
            // Find the answer for this question in the attempt
            $userAnswer = collect($this->answers)->firstWhere('question_id', $question->id);
            
            if ($userAnswer && isset($userAnswer['answer_ids'])) {
                $answerIds = is_array($userAnswer['answer_ids']) ? $userAnswer['answer_ids'] : [$userAnswer['answer_ids']];
                
                if ($question->isAnswerCorrect($answerIds)) {
                    $earnedPoints += $question->points;
                    $correctAnswers++;
                }
            }
        }

        $this->total_questions = $questions->count();
        $this->correct_answers = $correctAnswers;
        
        // Calculate percentage score
        $this->score = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100, 2) : 0;
        
        // Check if passed
        $this->is_passed = $this->score >= $quiz->passing_score;
        
        $this->save();

        return $this->score;
    }

    /**
     * Mark the attempt as completed.
     */
    public function markCompleted()
    {
        $this->completed_at = now();
        
        // Calculate time taken if started_at is set
        if ($this->started_at) {
            $this->time_taken_seconds = $this->started_at->diffInSeconds($this->completed_at);
        }
        
        $this->calculateScore();
        $this->save();

        // Update quiz progress
        $this->updateQuizProgress();

        // Update lesson access based on quiz completion
        $progressTrackingService = app(\App\Services\QuizProgressTrackingService::class);
        $progressTrackingService->updateLessonAccess($this->student, $this->quiz);

        // Fire event to check certificate eligibility if quiz is passed
        if ($this->is_passed && $this->quiz->course) {
            event(new \App\Events\CourseCompletionEvent($this->student, $this->quiz->course, 'quiz'));
        }
    }

    /**
     * Update the quiz progress record.
     */
    public function updateQuizProgress()
    {
        $progress = QuizProgress::firstOrCreate(
            [
                'student_id' => $this->student_id,
                'quiz_id' => $this->quiz_id,
            ],
            [
                'is_completed' => false,
                'is_passed' => false,
                'best_score' => 0,
                'attempts_count' => 0,
            ]
        );

        // Update progress
        $progress->is_completed = true;
        $progress->attempts_count = $this->quiz->attemptsForStudent($this->student_id)->count();
        
        // Update best score
        if ($this->score > $progress->best_score) {
            $progress->best_score = $this->score;
        }

        // Update passed status and timestamp
        if ($this->is_passed && !$progress->is_passed) {
            $progress->is_passed = true;
            $progress->passed_at = $this->completed_at;
        }

        // Update attempt timestamps
        if (!$progress->first_attempt_at) {
            $progress->first_attempt_at = $this->started_at;
        }
        $progress->last_attempt_at = $this->completed_at;

        $progress->save();
    }

    /**
     * Get formatted time taken.
     */
    public function getFormattedTimeTaken()
    {
        if (!$this->time_taken_seconds) {
            return 'N/A';
        }

        $minutes = floor($this->time_taken_seconds / 60);
        $seconds = $this->time_taken_seconds % 60;

        if ($minutes > 0) {
            return $minutes . 'm ' . $seconds . 's';
        }

        return $seconds . 's';
    }

    /**
     * Get the percentage score.
     */
    public function getScorePercentage()
    {
        return $this->score . '%';
    }

    /**
     * Check if the attempt is in progress.
     */
    public function isInProgress()
    {
        return $this->started_at && !$this->completed_at;
    }

    /**
     * Check if the attempt is completed.
     */
    public function isCompleted()
    {
        return $this->completed_at !== null;
    }

    /**
     * Get detailed results for this attempt.
     */
    public function getDetailedResults()
    {
        if (!$this->answers || !is_array($this->answers)) {
            return [];
        }

        $quiz = $this->quiz;
        $questions = $quiz->questions()->with('answers')->get();
        $results = [];

        foreach ($questions as $question) {
            $userAnswer = collect($this->answers)->firstWhere('question_id', $question->id);
            $userAnswerIds = [];
            
            if ($userAnswer && isset($userAnswer['answer_ids'])) {
                $userAnswerIds = is_array($userAnswer['answer_ids']) ? $userAnswer['answer_ids'] : [$userAnswer['answer_ids']];
            }

            $isCorrect = $question->isAnswerCorrect($userAnswerIds);
            
            $results[] = [
                'question' => $question->question,
                'type' => $question->type,
                'points' => $question->points,
                'user_answers' => $question->answers()->whereIn('id', $userAnswerIds)->pluck('answer')->toArray(),
                'correct_answers' => $question->correctAnswers()->pluck('answer')->toArray(),
                'is_correct' => $isCorrect,
                'points_earned' => $isCorrect ? $question->points : 0,
            ];
        }

        return $results;
    }

    /**
     * Scope to get completed attempts.
     */
    public function scopeCompleted($query)
    {
        return $query->whereNotNull('completed_at');
    }

    /**
     * Scope to get in-progress attempts.
     */
    public function scopeInProgress($query)
    {
        return $query->whereNotNull('started_at')->whereNull('completed_at');
    }

    /**
     * Scope to get passed attempts.
     */
    public function scopePassed($query)
    {
        return $query->where('is_passed', true);
    }

    /**
     * Scope to get failed attempts.
     */
    public function scopeFailed($query)
    {
        return $query->where('is_passed', false);
    }
}
