<?php

namespace App\Models;

use App\Traits\HasAvatar;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Trainer extends Authenticatable
{
    use HasFactory, Notifiable, HasAvatar;

    protected $guarded = [];

    public function getFullNameAttribute() // notice that the attribute name is in CamelCase.
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getNameAttribute()
    {
        // If name field exists and is not empty, use it; otherwise use first_name + last_name
        return $this->attributes['name'] ?? ($this->first_name . ' ' . $this->last_name);
    }

    public function course()
    {
        return $this->hasMany(Course::class, 'course_id');
    }

    /**
     * Get the course trainers relationship (courses assigned to this trainer)
     */
    public function courseTrainers()
    {
        return $this->hasMany(CourseTrainer::class, 'trainer_id');
    }

    /**
     * Get courses through the course trainers pivot table
     */
    public function courses()
    {
        return $this->hasManyThrough(Course::class, CourseTrainer::class, 'trainer_id', 'id', 'id', 'course_id');
    }

    /**
     * Get lessons for courses assigned to this trainer
     */
    public function lessons()
    {
        return $this->hasManyThrough(Lesson::class, CourseTrainer::class, 'trainer_id', 'course_id', 'id', 'course_id');
    }

    /**
     * Get assignments for courses assigned to this trainer
     */
    public function assignments()
    {
        return $this->hasManyThrough(Assignment::class, CourseTrainer::class, 'trainer_id', 'course_id', 'id', 'course_id');
    }
}
