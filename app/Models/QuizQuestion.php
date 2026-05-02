<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'question',
        'type',
        'points',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the quiz that owns the question.
     */
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Get the answers for the question.
     */
    public function answers()
    {
        return $this->hasMany(QuizAnswer::class, 'question_id')->orderBy('sort_order');
    }

    /**
     * Get the correct answers for the question.
     */
    public function correctAnswers()
    {
        return $this->hasMany(QuizAnswer::class, 'question_id')->where('is_correct', true);
    }

    /**
     * Get the first correct answer (for single correct answer questions).
     */
    public function correctAnswer()
    {
        return $this->hasOne(QuizAnswer::class, 'question_id')->where('is_correct', true);
    }

    /**
     * Check if the provided answer(s) are correct.
     */
    public function isAnswerCorrect($answerIds)
    {
        if (!is_array($answerIds)) {
            $answerIds = [$answerIds];
        }

        $correctAnswerIds = $this->correctAnswers()->pluck('id')->toArray();
        
        // Sort both arrays to compare
        sort($answerIds);
        sort($correctAnswerIds);

        return $answerIds === $correctAnswerIds;
    }

    /**
     * Get question with shuffled answers (if needed).
     */
    public function getQuestionWithAnswers($shuffle = false)
    {
        $answers = $this->answers;
        
        if ($shuffle) {
            $answers = $answers->shuffle();
        }

        return [
            'id' => $this->id,
            'question' => $this->question,
            'type' => $this->type,
            'points' => $this->points,
            'answers' => $answers->map(function ($answer) {
                return [
                    'id' => $answer->id,
                    'answer' => $answer->answer,
                    // Don't include is_correct in the response for security
                ];
            }),
        ];
    }

    /**
     * Validate question data.
     */
    public function validateQuestion()
    {
        $errors = [];

        // Check if question has text
        if (empty(trim($this->question))) {
            $errors[] = 'Question text is required.';
        }

        // Check if question has answers
        $answersCount = $this->answers()->count();
        if ($answersCount < 2) {
            $errors[] = 'Question must have at least 2 answers.';
        }

        // Check if question has at least one correct answer
        $correctAnswersCount = $this->correctAnswers()->count();
        if ($correctAnswersCount === 0) {
            $errors[] = 'Question must have at least one correct answer.';
        }

        // For true/false questions, ensure exactly 2 answers
        if ($this->type === 'true_false' && $answersCount !== 2) {
            $errors[] = 'True/False questions must have exactly 2 answers.';
        }

        // For true/false questions, ensure exactly 1 correct answer
        if ($this->type === 'true_false' && $correctAnswersCount !== 1) {
            $errors[] = 'True/False questions must have exactly 1 correct answer.';
        }

        return $errors;
    }

    /**
     * Get question statistics.
     */
    public function getStatistics()
    {
        // This would require tracking individual question performance
        // For now, return basic info
        return [
            'total_answers' => $this->answers()->count(),
            'correct_answers' => $this->correctAnswers()->count(),
            'points' => $this->points,
            'type' => $this->type,
        ];
    }

    /**
     * Scope to get active questions.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get questions by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to get questions ordered by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
