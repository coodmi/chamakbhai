<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentCourses extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }
    
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the batch this enrollment belongs to.
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * Get the bundle this enrollment came from (if any).
     */
    public function bundle()
    {
        return $this->belongsTo(CourseBundle::class, 'bundle_id');
    }
}
