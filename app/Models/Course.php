<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function trainers()
    {
        return $this->hasMany(CourseTrainer::class, 'course_id')->with('trainer');
    }

    public function support_trainers()
    {
        return $this->hasMany(CourseSupportTrainer::class, 'course_id')->with('support_trainer');
    }

    public function projects()
    {
        return $this->hasMany(CourseProject::class, 'course_id');
    }

    public function whatYouGets()
    {
        return $this->hasMany(CourseWhatYouGet::class, 'course_id');
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'course_id');
    }

    public function modules()
    {
        return $this->hasMany(CourseModule::class, 'course_id')->ordered();
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'course_id');
    }

    public function activeQuizzes()
    {
        return $this->hasMany(Quiz::class, 'course_id')->where('is_active', true)->orderBy('sort_order');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'course_id');
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class, 'course_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'course_id');
    }

    public function studentCourse(){
        return $this->belongsTo(StudentCourses::class, 'id', 'course_id');
    }
    public function whatYouGetCourses()
    {
        return $this->hasOne(WhatYouGetCourse::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all batches for this course.
     */
    public function batches()
    {
        return $this->hasMany(Batch::class);
    }

    /**
     * Get the active batch for this course.
     */
    public function activeBatch()
    {
        return $this->hasOne(Batch::class)->where('is_active', true);
    }

    /**
     * Get the current batch number for this course.
     */
    public function getCurrentBatchNumberAttribute()
    {
        $activeBatch = $this->activeBatch;
        return $activeBatch ? $activeBatch->batch_number : ($this->batch_no ?? 1);
    }

    /**
     * Get total enrolled students across all batches.
     */
    public function getTotalEnrolledStudentsAttribute()
    {
        return $this->studentCourses()->count();
    }

    /**
     * Get enrolled students in the current active batch.
     */
    public function getCurrentBatchEnrolledStudentsAttribute()
    {
        $activeBatch = $this->activeBatch;
        return $activeBatch ? $activeBatch->enrolled_count : 0;
    }

    /**
     * Get all student courses (enrollments) for this course.
     */
    public function studentCourses()
    {
        return $this->hasMany(StudentCourses::class, 'course_id');
    }

    /**
     * Get course progress for a specific student
     */
    public function getProgressForStudent($student)
    {
        if (!$student) {
            return [
                'total_lessons' => 0,
                'completed_lessons' => 0,
                'progress_percentage' => 0,
                'completed_lesson_ids' => []
            ];
        }

        $totalLessons = $this->lessons()->where('is_active', true)->count();

        $completedLessons = CourseProgress::where('student_id', $student->id)
            ->whereIn('lesson_id', $this->lessons()->where('is_active', true)->pluck('id'))
            ->where('is_completed', true)
            ->get();

        $completedCount = $completedLessons->count();
        $progressPercentage = $totalLessons > 0 ? round(($completedCount / $totalLessons) * 100) : 0;

        return [
            'total_lessons' => $totalLessons,
            'completed_lessons' => $completedCount,
            'progress_percentage' => $progressPercentage,
            'completed_lesson_ids' => $completedLessons->pluck('lesson_id')->toArray()
        ];
    }

    /**
     * Get accessible lessons for a student (considering access control)
     */
    public function getAccessibleLessonsForStudent($student)
    {
        return $this->lessons()
            ->where('is_active', true)
            ->get()
            ->filter(function ($lesson) use ($student) {
                return $lesson->isAccessibleTo($student);
            });
    }

    /**
     * Get next lesson for a student
     */
    public function getNextLessonForStudent($student)
    {
        $accessibleLessons = $this->getAccessibleLessonsForStudent($student);
        $completedLessonIds = $this->getProgressForStudent($student)['completed_lesson_ids'];

        // Find first uncompleted accessible lesson
        foreach ($accessibleLessons as $lesson) {
            if (!in_array($lesson->id, $completedLessonIds)) {
                return $lesson;
            }
        }

        // If all accessible lessons are completed, return the last one
        return $accessibleLessons->last();
    }

    /**
     * Check if course is completed by student
     */
    public function isCompletedByStudent($student)
    {
        $progress = $this->getProgressForStudent($student);
        return $progress['progress_percentage'] >= 100;
    }

    /**
     * Get course completion certificate eligibility
     */
    public function isCertificateEligible($student)
    {
        // Course must be completed and student must have access
        if (!$this->isCompletedByStudent($student)) {
            return false;
        }

        // Check if student has purchased the course or has subscription
        $hasAccess = false;

        if ($student->hasActiveSubscription()) {
            $hasAccess = true;
        }

        $purchasedCourse = $student->studentCourses()->where('course_id', $this->getAttribute('id'))->exists();
        if ($purchasedCourse) {
            $hasAccess = true;
        }

        return $hasAccess;
    }

    /**
     * Get estimated completion time for course
     */
    public function getEstimatedCompletionTime()
    {
        $totalMinutes = $this->lessons()
            ->where('is_active', true)
            ->whereNotNull('duration_minutes')
            ->sum('duration_minutes');

        if ($totalMinutes == 0) {
            return 'Duration not specified';
        }

        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        if ($hours > 0) {
            return $hours . 'h ' . ($minutes > 0 ? $minutes . 'm' : '');
        } else {
            return $minutes . 'm';
        }
    }

    /**
     * Get lessons grouped by modules with module titles.
     */
    public function getLessonsGroupedByModulesWithTitles()
    {
        $lessons = $this->lessons()->with(['topics', 'quiz' => function($query) {
            $query->where('is_active', true);
        }])->orderBy('module_number')->orderBy('day_number')->get();
        $modules = $this->modules()->get()->keyBy('module_number');

        $groupedLessons = $lessons->groupBy('module_number');
        $result = [];

        foreach ($groupedLessons as $moduleNumber => $moduleLessons) {
            $module = $modules->get($moduleNumber);
            $result[] = [
                'module_number' => $moduleNumber,
                'module_title' => $module ? $module->module_title : null,
                'full_title' => $module ? $module->full_title : "Module {$moduleNumber}",
                'module_description' => $module ? $module->module_description : null,
                'lessons' => $moduleLessons
            ];
        }

        return collect($result);
    }

    /**
     * Get the subscription plans that include this course.
     */
    public function subscriptionPlans()
    {
        return $this->belongsToMany(SubscriptionPlan::class, 'subscription_plan_courses')
                    ->withTimestamps();
    }

    /**
     * Get active subscription plans that include this course.
     */
    public function activeSubscriptionPlans()
    {
        return $this->belongsToMany(SubscriptionPlan::class, 'subscription_plan_courses')
                    ->where('subscription_plans.is_active', true)
                    ->withTimestamps();
    }

    /**
     * Check if this course is included in any active subscription plan.
     */
    public function isIncludedInActiveSubscriptionPlans()
    {
        // Check if course is specifically included in any active plan
        $specificPlanCount = $this->activeSubscriptionPlans()->count();
        
        // Check if there are any active plans with no specific courses (meaning all courses)
        $allCoursePlansCount = SubscriptionPlan::active()
            ->whereDoesntHave('courses')
            ->count();
        
        return $specificPlanCount > 0 || $allCoursePlansCount > 0;
    }

    /**
     * Get the bundles that include this course.
     */
    public function bundles()
    {
        return $this->belongsToMany(CourseBundle::class, 'course_bundle_courses')
                    ->withPivot('sort_order')
                    ->orderBy('course_bundle_courses.sort_order');
    }

    /**
     * Get the course level with fallback logic.
     */
    public function getCourseLevelAttribute()
    {
        // If level field exists, use it
        if (isset($this->attributes['level']) && !empty($this->attributes['level'])) {
            return $this->attributes['level'];
        }

        // Fallback logic based on course complexity
        $lessonCount = $this->lessons()->count();
        $moduleCount = $this->total_module ?? 0;

        if ($lessonCount >= 50 || $moduleCount >= 8) {
            return 'Advanced';
        } elseif ($lessonCount >= 20 || $moduleCount >= 4) {
            return 'Intermediate';
        }

        return 'Beginner';
    }

    /**
     * Get the primary instructor name.
     */
    public function getPrimaryInstructorAttribute()
    {
        $trainer = $this->trainers->first()?->trainer;

        if ($trainer) {
            return trim($trainer->first_name . ' ' . $trainer->last_name);
        }

        return 'Expert Instructor';
    }
}
