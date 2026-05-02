<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'is_template' => 'boolean',
        'enrollment_starts_at' => 'datetime',
        'enrollment_ends_at' => 'datetime',
    ];

    /**
     * Get the course that owns the batch.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the student enrollments for this batch.
     */
    public function studentCourses()
    {
        return $this->hasMany(StudentCourses::class);
    }

    /**
     * Get the students enrolled in this batch.
     */
    public function students()
    {
        return $this->hasManyThrough(Student::class, StudentCourses::class, 'batch_id', 'id', 'id', 'student_id');
    }

    /**
     * Get the count of enrolled students in this batch.
     */
    public function getEnrolledCountAttribute()
    {
        return $this->studentCourses()->count();
    }

    /**
     * Get the remaining capacity for this batch.
     */
    public function getRemainingCapacityAttribute()
    {
        return $this->max_students - $this->enrolled_count;
    }

    /**
     * Check if the batch is full.
     */
    public function isFull()
    {
        return $this->enrolled_count >= $this->max_students;
    }

    /**
     * Scope to get only active batches.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get batches for a specific course.
     */
    public function scopeForCourse($query, $courseId)
    {
        return $query->where('course_id', $courseId);
    }

    // ========== NEW BATCH CONTENT RELATIONSHIPS ==========

    /**
     * Get the lessons assigned to this batch.
     */
    public function batchLessons()
    {
        return $this->hasMany(BatchLesson::class);
    }

    /**
     * Get the active lessons assigned to this batch.
     */
    public function activeLessons()
    {
        return $this->batchLessons()->active()->with('lesson');
    }

    /**
     * Get the available lessons assigned to this batch.
     */
    public function availableLessons()
    {
        return $this->batchLessons()->available()->with('lesson');
    }

    /**
     * Get the modules assigned to this batch.
     */
    public function batchModules()
    {
        return $this->hasMany(BatchModule::class);
    }

    /**
     * Get the active modules assigned to this batch.
     */
    public function activeModules()
    {
        return $this->batchModules()->active()->with('module');
    }

    /**
     * Get the available modules assigned to this batch.
     */
    public function availableModules()
    {
        return $this->batchModules()->available()->with('module');
    }

    /**
     * Get the assignments assigned to this batch.
     */
    public function batchAssignments()
    {
        return $this->hasMany(BatchAssignment::class);
    }

    /**
     * Get the active assignments assigned to this batch.
     */
    public function activeAssignments()
    {
        return $this->batchAssignments()->active()->with('assignment');
    }

    /**
     * Get the available assignments assigned to this batch.
     */
    public function availableAssignments()
    {
        return $this->batchAssignments()->available()->with('assignment');
    }

    /**
     * Get the quizzes assigned to this batch.
     */
    public function batchQuizzes()
    {
        return $this->hasMany(BatchQuiz::class);
    }

    /**
     * Get the active quizzes assigned to this batch.
     */
    public function activeQuizzes()
    {
        return $this->batchQuizzes()->active()->with('quiz');
    }

    /**
     * Get the available quizzes assigned to this batch.
     */
    public function availableQuizzes()
    {
        return $this->batchQuizzes()->available()->with('quiz');
    }

    // ========== TEMPLATE AND VERSIONING RELATIONSHIPS ==========

    /**
     * Get the template source batch if this batch was created from a template.
     */
    public function templateSource()
    {
        return $this->belongsTo(Batch::class, 'template_source_batch_id');
    }

    /**
     * Get batches that were created using this batch as a template.
     */
    public function templatedBatches()
    {
        return $this->hasMany(Batch::class, 'template_source_batch_id');
    }

    /**
     * Get the user who created this batch.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ========== HELPER METHODS ==========

    /**
     * Get all content assigned to this batch.
     */
    public function getAllContent()
    {
        return [
            'lessons' => $this->availableLessons()->ordered()->get(),
            'modules' => $this->availableModules()->ordered()->get(),
            'assignments' => $this->availableAssignments()->ordered()->get(),
            'quizzes' => $this->availableQuizzes()->ordered()->get(),
        ];
    }

    /**
     * Get content statistics for this batch.
     */
    public function getContentStats()
    {
        return [
            'total_lessons' => $this->batchLessons()->count(),
            'active_lessons' => $this->batchLessons()->active()->count(),
            'total_modules' => $this->batchModules()->count(),
            'active_modules' => $this->batchModules()->active()->count(),
            'total_assignments' => $this->batchAssignments()->count(),
            'active_assignments' => $this->batchAssignments()->active()->count(),
            'total_quizzes' => $this->batchQuizzes()->count(),
            'active_quizzes' => $this->batchQuizzes()->active()->count(),
        ];
    }

    /**
     * Check if this batch can be used as a template.
     */
    public function canBeTemplate()
    {
        return $this->status === 'completed' || $this->is_template;
    }

    /**
     * Scope to get template batches.
     */
    public function scopeTemplates($query)
    {
        return $query->where('is_template', true);
    }

    /**
     * Scope to get batches by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
