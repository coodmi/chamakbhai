<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'assignment_id',
        'is_active',
        'custom_title',
        'custom_description',
        'custom_deadline',
        'custom_mark',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'custom_deadline' => 'date',
        'custom_mark' => 'float',
    ];

    /**
     * Get the batch that owns this assignment.
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * Get the assignment that is assigned to the batch.
     */
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    /**
     * Get the effective title (custom or original).
     */
    public function getEffectiveTitleAttribute()
    {
        return $this->custom_title ?: $this->assignment->title;
    }

    /**
     * Get the effective description (custom or original).
     */
    public function getEffectiveDescriptionAttribute()
    {
        return $this->custom_description ?: $this->assignment->content;
    }

    /**
     * Get the effective deadline (custom or original).
     */
    public function getEffectiveDeadlineAttribute()
    {
        return $this->custom_deadline ?: $this->assignment->deadline;
    }

    /**
     * Get the effective mark (custom or original).
     */
    public function getEffectiveMarkAttribute()
    {
        return $this->custom_mark ?: $this->assignment->mark;
    }

    /**
     * Check if the assignment is currently available.
     */
    public function isAvailable()
    {
        return $this->is_active;
    }

    /**
     * Check if the assignment is overdue.
     */
    public function isOverdue()
    {
        $deadline = $this->effective_deadline;
        return $deadline && now()->toDateString() > $deadline;
    }

    /**
     * Scope to get only active batch assignments.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get available batch assignments.
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
