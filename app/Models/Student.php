<?php

namespace App\Models;

use App\Traits\HasAvatar;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use HasFactory, Notifiable, HasAvatar;

    protected $guarded = [];

    public function studentCourse(){
        return $this->belongsTo(StudentCourses::class, 'id', 'student_id')->with('course');
    }

    public function studentCourses()
    {
        return $this->hasMany(StudentCourses::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'student_courses', 'student_id', 'course_id');
    }

    public function courseProgress()
    {
        return $this->hasMany(CourseProgress::class);
    }

    public function assignmentFeedbacks()
    {
        return $this->hasMany(AssignmentFeedback::class);
    }

    public function assignmentAnswers()
    {
        return $this->hasMany(AssignmentAnswer::class);
    }

    public function installmentPlans()
    {
        return $this->hasMany(InstallmentPlan::class);
    }

    public function activeInstallmentPlans()
    {
        return $this->hasMany(InstallmentPlan::class)->where('installment_plans.status', 'active');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'email', 'email');
    }

    // Get all installment payments for this student
    public function installmentPayments()
    {
        return $this->hasManyThrough(InstallmentPayment::class, InstallmentPlan::class);
    }

    // Get upcoming payments
    public function upcomingPayments()
    {
        return $this->installmentPayments()
            ->where('installment_payments.status', 'pending')
            ->where('due_date', '>=', now())
            ->orderBy('due_date')
            ->limit(5);
    }

    // Get overdue payments
    public function overduePayments()
    {
        return $this->installmentPayments()
            ->where('installment_payments.status', 'pending')
            ->where('due_date', '<', now());
    }

    /**
     * Get all subscriptions for this student.
     */
    public function subscriptions()
    {
        return $this->hasMany(UserSubscription::class);
    }

    /**
     * Get the active subscription for this student.
     */
    public function activeSubscription()
    {
        return $this->hasOne(UserSubscription::class)
                    ->where('status', 'active')
                    ->where(function ($query) {
                        $query->where('is_lifetime', true)
                              ->orWhere('expires_at', '>', now());
                    })
                    ->latest();
    }

    /**
     * Check if the student has an active subscription.
     */
    public function hasActiveSubscription()
    {
        return $this->activeSubscription()->exists();
    }

    /**
     * Check if the student has access to all courses via subscription.
     */
    public function hasSubscriptionAccess()
    {
        return $this->hasActiveSubscription();
    }

    /**
     * Check if the student has access to a specific course.
     * This includes both subscription and individual course purchases.
     */
    public function hasAccessToCourse($courseId)
    {
        // Check via active subscription
        $activeSubscription = $this->activeSubscription;
        if ($activeSubscription) {
            $subscriptionPlan = $activeSubscription->subscriptionPlan;
            if ($subscriptionPlan->includesCourse($courseId)) {
                return true;
            }
        }
        
        // Check via individual course purchase
        return $this->studentCourses()
                   ->where('course_id', $courseId)
                   ->exists();
    }

    /**
     * Check if the student has subscription access to a specific course.
     * This method only checks subscription-based access, not individual purchases.
     */
    public function hasSubscriptionAccessToCourse($courseId)
    {
        $activeSubscription = $this->activeSubscription;
        if (!$activeSubscription) {
            return false;
        }
        
        $subscriptionPlan = $activeSubscription->subscriptionPlan;
        return $subscriptionPlan->includesCourse($courseId);
    }

    /**
     * Get all courses accessible through the student's active subscription.
     */
    public function getSubscriptionAccessibleCourses()
    {
        $activeSubscription = $this->activeSubscription;
        if (!$activeSubscription) {
            return collect();
        }
        
        $subscriptionPlan = $activeSubscription->subscriptionPlan;
        
        // If plan includes all courses, return all active courses
        if ($subscriptionPlan->includesAllCourses()) {
            return \App\Models\Course::where('is_active', true)->get();
        }
        
        // Otherwise, return courses specifically included in the plan
        return $subscriptionPlan->activeCourses;
    }

    /**
     * Get all quiz attempts for this student.
     */
    public function quizAttempts()
    {
        return $this->hasMany(UserQuizAttempt::class);
    }

    /**
     * Get quiz progress records for this student.
     */
    public function quizProgress()
    {
        return $this->hasMany(QuizProgress::class);
    }

    /**
     * Get quiz attempts for a specific quiz.
     */
    public function quizAttemptsForQuiz($quizId)
    {
        return $this->quizAttempts()->where('quiz_id', $quizId);
    }

    /**
     * Get quiz progress for a specific quiz.
     */
    public function quizProgressForQuiz($quizId)
    {
        return $this->quizProgress()->where('quiz_id', $quizId)->first();
    }

    /**
     * Get the course bundles that this student has purchased.
     * This relationship works through the student_courses table using the bundle_id field.
     */
    public function courseBundles()
    {
        return $this->belongsToMany(CourseBundle::class, 'student_courses', 'student_id', 'bundle_id')
                    ->whereNotNull('student_courses.bundle_id')
                    ->distinct();
    }

    /**
     * Check if the student owns a specific bundle.
     */
    public function ownsBundle($bundleId)
    {
        return $this->courseBundles()->where('course_bundles.id', $bundleId)->exists();
    }

    /**
     * Check if student has passed a specific quiz.
     */
    public function hasPassedQuiz($quizId)
    {
        $progress = $this->quizProgressForQuiz($quizId);
        return $progress && $progress->is_passed;
    }

    /**
     * Get the notification settings for this student.
     */
    public function notificationSettings()
    {
        return $this->hasOne(StudentNotificationSettings::class);
    }

    /**
     * Get the billing information for this student.
     */
    public function billingInformation()
    {
        return $this->hasOne(StudentBillingInformation::class);
    }

    /**
     * Get or create notification settings for this student.
     */
    public function getOrCreateNotificationSettings()
    {
        return $this->notificationSettings()->firstOrCreate([
            'student_id' => $this->id
        ], [
            'course_announcements' => true,
            'assignment_deadlines' => true,
            'payment_reminders' => true,
        ]);
    }

    /**
     * Get or create billing information for this student.
     */
    public function getOrCreateBillingInformation()
    {
        return $this->billingInformation()->firstOrCreate([
            'student_id' => $this->id
        ]);
    }
}
