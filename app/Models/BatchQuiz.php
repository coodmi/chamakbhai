<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchQuiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'quiz_id',
        'is_active',
        'custom_title',
        'custom_description',
        'custom_settings',
        'sort_order',
        'available_from',
        'available_until',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'custom_settings' => 'array',
        'available_from' => 'date',
        'available_until' => 'date',
    ];

    /**
     * Get the batch that owns this quiz assignment.
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * Get the quiz that is assigned to the batch.
     */
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Get the effective title (custom or original).
     */
    public function getEffectiveTitleAttribute()
    {
        return $this->custom_title ?: $this->quiz->title;
    }

    /**
     * Get the effective description (custom or original).
     */
    public function getEffectiveDescriptionAttribute()
    {
        return $this->custom_description ?: $this->quiz->description;
    }

    /**
     * Get the effective settings (custom merged with original).
     */
    public function getEffectiveSettingsAttribute()
    {
        $originalSettings = [
            'time_limit_minutes' => $this->quiz->time_limit_minutes,
            'max_attempts' => $this->quiz->max_attempts,
            'passing_score' => $this->quiz->passing_score,
            'randomize_questions' => $this->quiz->randomize_questions,
            'show_results_immediately' => $this->quiz->show_results_immediately,
        ];

        return array_merge($originalSettings, $this->custom_settings ?: []);
    }

    /**
     * Check if the quiz is currently available.
     */
    public function isAvailable()
    {
        $now = now()->toDateString();
        
        if ($this->available_from && $now < $this->available_from) {
            return false;
        }
        
        if ($this->available_until && $now > $this->available_until) {
            return false;
        }
        
        return $this->is_active;
    }

    /**
     * Scope to get only active batch quizzes.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get available batch quizzes.
     */
    public function scopeAvailable($query)
    {
        $now = now()->toDateString();
        
        return $query->where('is_active', true)
                    ->where(function ($q) use ($now) {
                        $q->whereNull('available_from')
                          ->orWhere('available_from', '<=', $now);
                    })
                    ->where(function ($q) use ($now) {
                        $q->whereNull('available_until')
                          ->orWhere('available_until', '>=', $now);
                    });
    }

    /**
     * Scope to order by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
