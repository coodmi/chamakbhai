<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'course_id',
        'source_batch_id',
        'content_settings',
        'customization_options',
        'is_global',
        'is_active',
        'created_by',
        'usage_count',
    ];

    protected $casts = [
        'content_settings' => 'array',
        'customization_options' => 'array',
        'is_global' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the course this template belongs to.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the source batch this template was created from.
     */
    public function sourceBatch()
    {
        return $this->belongsTo(Batch::class, 'source_batch_id');
    }

    /**
     * Get the user who created this template.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get batches created from this template.
     */
    public function createdBatches()
    {
        return $this->hasMany(Batch::class, 'template_source_batch_id', 'source_batch_id');
    }

    /**
     * Increment the usage count.
     */
    public function incrementUsage()
    {
        $this->increment('usage_count');
    }

    /**
     * Scope to get only active templates.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get global templates.
     */
    public function scopeGlobal($query)
    {
        return $query->where('is_global', true);
    }

    /**
     * Scope to get templates for a specific course.
     */
    public function scopeForCourse($query, $courseId)
    {
        return $query->where(function ($q) use ($courseId) {
            $q->where('course_id', $courseId)
              ->orWhere('is_global', true);
        });
    }

    /**
     * Scope to order by usage count (most used first).
     */
    public function scopePopular($query)
    {
        return $query->orderBy('usage_count', 'desc');
    }
}
