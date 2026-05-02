<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'module_number',
        'module_title',
        'module_description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the course that owns the module.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the lessons for this module.
     */
    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'module_number', 'module_number')
                    ->where('course_id', $this->course_id)
                    ->orderBy('day_number');
    }

    /**
     * Get the full module title with number.
     */
    public function getFullTitleAttribute()
    {
        return "Module {$this->module_number}: {$this->module_title}";
    }

    /**
     * Scope to get active modules.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('module_number');
    }
}
