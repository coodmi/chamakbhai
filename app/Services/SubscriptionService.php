<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Student;
use App\Models\SubscriptionPlan;
use App\Models\UserSubscription;
use Carbon\Carbon;
use Exception;

class SubscriptionService
{
    /**
     * Create a new subscription for a student.
     */
    public function createSubscription(Student $student, SubscriptionPlan $plan, array $paymentData)
    {
        try {
            // Calculate start and end dates
            $startsAt = now();
            $expiresAt = null;

            if (!$plan->is_lifetime) {
                $expiresAt = $startsAt->copy()->addMonths($plan->duration_months);
            }

            // Create the subscription
            $subscription = UserSubscription::create([
                'student_id' => $student->id,
                'subscription_plan_id' => $plan->id,
                'paid_amount' => $paymentData['amount'],
                'payment_method' => $paymentData['method'] ?? 'sslcommerz',
                'transaction_id' => $paymentData['transaction_id'] ?? null,
                'status' => 'active',
                'starts_at' => $startsAt,
                'expires_at' => $expiresAt,
                'is_lifetime' => $plan->is_lifetime,
            ]);

            return $subscription;
        } catch (Exception $e) {
            throw new Exception('Failed to create subscription: ' . $e->getMessage());
        }
    }

    /**
     * Check if a student has access to a specific course.
     */
    public function hasAccessToCourse(Student $student, $courseId)
    {
        // Check if student has active subscription
        $activeSubscription = $student->activeSubscription;
        
        if ($activeSubscription) {
            $subscriptionPlan = $activeSubscription->subscriptionPlan;
            
            // Check if the subscription plan includes this specific course
            if ($subscriptionPlan->includesCourse($courseId)) {
                return true;
            }
        }

        // Check if student has purchased the specific course
        return $student->studentCourses()
                      ->where('course_id', $courseId)
                      ->exists();
    }

    /**
     * Check if a student has subscription access to a specific course.
     * This method specifically checks subscription-based access only.
     */
    public function hasSubscriptionAccessToCourse(Student $student, $courseId)
    {
        $activeSubscription = $student->activeSubscription;
        
        if (!$activeSubscription) {
            return false;
        }
        
        $subscriptionPlan = $activeSubscription->subscriptionPlan;
        return $subscriptionPlan->includesCourse($courseId);
    }

    /**
     * Get all courses accessible to a student through their active subscription.
     */
    public function getSubscriptionAccessibleCourses(Student $student)
    {
        $activeSubscription = $student->activeSubscription;
        
        if (!$activeSubscription) {
            return collect();
        }
        
        $subscriptionPlan = $activeSubscription->subscriptionPlan;
        
        // If plan includes all courses, return all active courses
        if ($subscriptionPlan->includesAllCourses()) {
            return Course::where('is_active', true)->get();
        }
        
        // Otherwise, return courses specifically included in the plan
        return $subscriptionPlan->activeCourses;
    }

    /**
     * Get subscription status for a student.
     */
    public function getSubscriptionStatus(Student $student)
    {
        $activeSubscription = $student->activeSubscription;

        if (!$activeSubscription) {
            return [
                'has_subscription' => false,
                'status' => 'none',
                'message' => 'No active subscription'
            ];
        }

        if ($activeSubscription->is_lifetime) {
            return [
                'has_subscription' => true,
                'status' => 'lifetime',
                'subscription' => $activeSubscription,
                'message' => 'Lifetime access'
            ];
        }

        $daysRemaining = $activeSubscription->days_remaining;

        if ($daysRemaining <= 0) {
            return [
                'has_subscription' => false,
                'status' => 'expired',
                'subscription' => $activeSubscription,
                'message' => 'Subscription expired'
            ];
        }

        if ($daysRemaining <= 7) {
            return [
                'has_subscription' => true,
                'status' => 'expiring_soon',
                'subscription' => $activeSubscription,
                'days_remaining' => $daysRemaining,
                'message' => "Subscription expires in {$daysRemaining} days"
            ];
        }

        return [
            'has_subscription' => true,
            'status' => 'active',
            'subscription' => $activeSubscription,
            'days_remaining' => $daysRemaining,
            'message' => "Subscription active for {$daysRemaining} more days"
        ];
    }

    /**
     * Expire subscriptions that have passed their expiration date.
     */
    public function expireSubscriptions()
    {
        $expiredSubscriptions = UserSubscription::where('status', 'active')
            ->where('is_lifetime', false)
            ->where('expires_at', '<=', now())
            ->get();

        foreach ($expiredSubscriptions as $subscription) {
            $subscription->expire();
        }

        return $expiredSubscriptions->count();
    }

    /**
     * Get subscriptions that are expiring soon.
     */
    public function getExpiringSoonSubscriptions($days = 7)
    {
        return UserSubscription::expiringSoon($days)
            ->with(['student', 'subscriptionPlan'])
            ->get();
    }

    /**
     * Renew a subscription.
     */
    public function renewSubscription(UserSubscription $subscription, array $paymentData)
    {
        try {
            $plan = $subscription->subscriptionPlan;
            
            if ($plan->is_lifetime) {
                throw new Exception('Cannot renew lifetime subscription');
            }

            // Calculate new expiration date
            $currentExpiry = $subscription->expires_at ?: now();
            $newExpiry = Carbon::parse($currentExpiry)->addMonths($plan->duration_months);

            // Update subscription
            $subscription->update([
                'expires_at' => $newExpiry,
                'status' => 'active',
                'paid_amount' => $subscription->paid_amount + $paymentData['amount'],
                'transaction_id' => $paymentData['transaction_id'] ?? $subscription->transaction_id,
            ]);

            return $subscription;
        } catch (Exception $e) {
            throw new Exception('Failed to renew subscription: ' . $e->getMessage());
        }
    }

    /**
     * Get subscription analytics.
     */
    public function getAnalytics()
    {
        $totalSubscriptions = UserSubscription::count();
        $activeSubscriptions = UserSubscription::active()->count();
        $expiredSubscriptions = UserSubscription::expired()->count();
        $totalRevenue = UserSubscription::sum('paid_amount');
        $averageRevenue = $totalSubscriptions > 0 ? $totalRevenue / $totalSubscriptions : 0;

        // Monthly revenue for the last 12 months
        $monthlyRevenue = UserSubscription::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(paid_amount) as revenue, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Subscriptions by plan
        $subscriptionsByPlan = UserSubscription::with('subscriptionPlan')
            ->selectRaw('subscription_plan_id, COUNT(*) as count, SUM(paid_amount) as revenue')
            ->groupBy('subscription_plan_id')
            ->get();

        return [
            'total_subscriptions' => $totalSubscriptions,
            'active_subscriptions' => $activeSubscriptions,
            'expired_subscriptions' => $expiredSubscriptions,
            'total_revenue' => $totalRevenue,
            'average_revenue' => $averageRevenue,
            'monthly_revenue' => $monthlyRevenue,
            'subscriptions_by_plan' => $subscriptionsByPlan,
            'expiring_soon' => $this->getExpiringSoonSubscriptions(30)->count(),
        ];
    }

    /**
     * Get course access analytics for subscription plans.
     */
    public function getCourseAccessAnalytics()
    {
        // Plans with all courses access
        $allCoursePlans = SubscriptionPlan::active()
            ->whereDoesntHave('courses')
            ->count();
        
        // Plans with specific course selections
        $specificCoursePlans = SubscriptionPlan::active()
            ->whereHas('courses')
            ->with('courses')
            ->get();
        
        // Most popular courses in subscription plans
        $popularCourses = Course::withCount([
            'subscriptionPlans' => function($query) {
                $query->where('is_active', true);
            }
        ])
        ->where('is_active', true)
        ->orderBy('subscription_plans_count', 'desc')
        ->limit(10)
        ->get();
        
        // Courses not included in any specific subscription plan
        $unassignedCourses = Course::where('is_active', true)
            ->whereDoesntHave('subscriptionPlans')
            ->count();
        
        return [
            'all_courses_plans_count' => $allCoursePlans,
            'specific_courses_plans_count' => $specificCoursePlans->count(),
            'specific_courses_plans' => $specificCoursePlans,
            'popular_courses' => $popularCourses,
            'unassigned_courses_count' => $unassignedCourses,
            'total_active_courses' => Course::where('is_active', true)->count(),
        ];
    }
}
