<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $casts = [
        'is_locked' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function topics()
    {
        return $this->hasMany(LessionTopic::class, 'lession_id', 'id');
    }

    public function progress()
    {
        return $this->belongsTo(CourseProgress::class, 'id', 'lesson_id');
    }

    public function quiz()
    {
        return $this->hasOne(Quiz::class, 'lesson_id')->where('is_active', true);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'lesson_id');
    }

    /**
     * Check if lesson is accessible to a student
     */
    public function isAccessibleTo($student)
    {
        // If lesson is not locked, it's accessible to everyone
        if (!$this->getAttribute('is_locked')) {
            return true;
        }

        // If lesson is locked, check if student has purchased the course or has subscription
        if ($student && method_exists($student, 'hasActiveSubscription') && $student->hasActiveSubscription()) {
            return true;
        }

        // Check if student has purchased this specific course
        if ($student) {
            return $student->studentCourses()->where('course_id', $this->getAttribute('course_id'))->exists();
        }

        return false;
    }

    /**
     * Get lesson completion status for a student
     */
    public function getCompletionStatusFor($student)
    {
        if (!$student) {
            return null;
        }

        return CourseProgress::where('student_id', $student->getAttribute('id'))
            ->where('lesson_id', $this->getAttribute('id'))
            ->first();
    }

    /**
     * Check if lesson is completed by a student
     */
    public function isCompletedBy($student)
    {
        $progress = $this->getCompletionStatusFor($student);
        return $progress && $progress->getAttribute('is_completed');
    }
}
