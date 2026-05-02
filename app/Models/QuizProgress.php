<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'quiz_id',
        'is_completed',
        'is_passed',
        'best_score',
        'attempts_count',
        'first_attempt_at',
        'last_attempt_at',
        'passed_at',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'is_passed' => 'boolean',
        'first_attempt_at' => 'datetime',
        'last_attempt_at' => 'datetime',
        'passed_at' => 'datetime',
    ];

    /**
     * Get the student that owns the progress.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the quiz that owns the progress.
     */
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Get all attempts for this progress record.
     */
    public function attempts()
    {
        return $this->hasMany(UserQuizAttempt::class, 'quiz_id', 'quiz_id')
                    ->where('student_id', $this->student_id);
    }

    /**
     * Get the best attempt for this progress record.
     */
    public function bestAttempt()
    {
        return $this->hasOne(UserQuizAttempt::class, 'quiz_id', 'quiz_id')
                    ->where('student_id', $this->student_id)
                    ->orderBy('score', 'desc');
    }

    /**
     * Get the latest attempt for this progress record.
     */
    public function latestAttempt()
    {
        return $this->hasOne(UserQuizAttempt::class, 'quiz_id', 'quiz_id')
                    ->where('student_id', $this->student_id)
                    ->latest();
    }

    /**
     * Check if student can make another attempt.
     */
    public function canMakeAnotherAttempt()
    {
        $quiz = $this->quiz;
        
        // If already passed, no more attempts needed
        if ($this->is_passed) {
            return false;
        }

        // Check if max attempts reached
        return $this->attempts_count < $quiz->max_attempts;
    }

    /**
     * Get remaining attempts.
     */
    public function getRemainingAttempts()
    {
        $quiz = $this->quiz;
        return max(0, $quiz->max_attempts - $this->attempts_count);
    }

    /**
     * Get progress status text.
     */
    public function getStatusText()
    {
        if ($this->is_passed) {
            return 'Passed';
        }

        if ($this->is_completed) {
            if ($this->canMakeAnotherAttempt()) {
                return 'Failed - Can Retry';
            } else {
                return 'Failed - Max Attempts Reached';
            }
        }

        return 'Not Started';
    }

    /**
     * Get progress status color class.
     */
    public function getStatusColorClass()
    {
        if ($this->is_passed) {
            return 'text-success';
        }

        if ($this->is_completed) {
            if ($this->canMakeAnotherAttempt()) {
                return 'text-warning';
            } else {
                return 'text-danger';
            }
        }

        return 'text-muted';
    }

    /**
     * Get formatted best score.
     */
    public function getFormattedBestScore()
    {
        return $this->best_score . '%';
    }

    /**
     * Scope to get completed progress records.
     */
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    /**
     * Scope to get passed progress records.
     */
    public function scopePassed($query)
    {
        return $query->where('is_passed', true);
    }

    /**
     * Scope to get failed progress records.
     */
    public function scopeFailed($query)
    {
        return $query->where('is_completed', true)->where('is_passed', false);
    }

    /**
     * Scope to get progress records for a specific student.
     */
    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * Scope to get progress records for a specific quiz.
     */
    public function scopeForQuiz($query, $quizId)
    {
        return $query->where('quiz_id', $quizId);
    }
}
