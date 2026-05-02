<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentNotificationSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_announcements',
        'assignment_deadlines',
        'payment_reminders',
    ];

    protected $casts = [
        'course_announcements' => 'boolean',
        'assignment_deadlines' => 'boolean',
        'payment_reminders' => 'boolean',
    ];

    /**
     * Get the student that owns the notification settings.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
