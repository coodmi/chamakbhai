<?php

namespace App\Events;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CourseCompletionEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $student;
    public $course;
    public $completionType; // 'lesson', 'quiz', 'assignment'

    /**
     * Create a new event instance.
     */
    public function __construct(Student $student, Course $course, string $completionType)
    {
        $this->student = $student;
        $this->course = $course;
        $this->completionType = $completionType;
    }
}
