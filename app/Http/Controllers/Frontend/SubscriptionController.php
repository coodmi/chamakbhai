<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    protected $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * Display subscription plans.
     */
    public function plans()
    {
        $plans = SubscriptionPlan::active()->ordered()->with('courses')->get();

        $subscriptionStatus = null;
        if (Auth::guard('student')->check()) {
            $student = Auth::guard('student')->user();
            $subscriptionStatus = $this->subscriptionService->getSubscriptionStatus($student);
        }

        return view('frontend.subscriptions.plans', compact('plans', 'subscriptionStatus'));
    }

    /**
     * Display subscription plan details.
     */
    public function details(SubscriptionPlan $plan)
    {
        if (!$plan->is_active) {
            return redirect()->route('subscriptions.plans')
                           ->with('error', 'This subscription plan is not available.');
        }

        // Get courses accessible with this subscription plan
        if ($plan->includesAllCourses()) {
            // If plan includes all courses, get all active courses
            $courses = \App\Models\Course::with(['trainers.trainer', 'reviews', 'category', 'lessons'])
                ->where('is_active', 1)
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            // If plan has specific courses, get only those courses
            $courses = $plan->activeCourses()->with(['trainers.trainer', 'reviews', 'category', 'lessons'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // Calculate course statistics
        $courseStats = [
            'total_courses' => $courses->count(),
            'total_lessons' => $courses->sum(function($course) {
                return $course->lessons->count();
            }),
            'total_duration' => $courses->sum(function($course) {
                return $course->lessons->where('is_active', true)->sum('duration_minutes');
            }),
            'categories' => $courses->pluck('category.name')->filter()->unique()->count(),
        ];

        // Get subscription status for current user
        $subscriptionStatus = null;
        $currentSubscription = null;
        if (Auth::guard('student')->check()) {
            $student = Auth::guard('student')->user();
            $subscriptionStatus = $this->subscriptionService->getSubscriptionStatus($student);
            $currentSubscription = $student->activeSubscription;
        }

        return view('frontend.subscriptions.details', compact(
            'plan',
            'courses',
            'courseStats',
            'subscriptionStatus',
            'currentSubscription'
        ));
    }

    /**
     * Show subscription checkout page.
     */
    public function checkout(SubscriptionPlan $plan)
    {
        if (!$plan->is_active) {
            return redirect()->route('subscriptions.plans')
                           ->with('error', 'This subscription plan is not available.');
        }

        return view('frontend.subscriptions.checkout', compact('plan'));
    }

    /**
     * Handle subscription purchase.
     */
    public function purchase(Request $request, SubscriptionPlan $plan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
        ]);

        if (!$plan->is_active) {
            return redirect()->route('subscriptions.plans')
                           ->with('error', 'This subscription plan is not available.');
        }

        // Check if user is not logged in and email already exists
        if (!auth('student')->check()) {
            $existingStudent = \App\Models\Student::where('email', $request->email)->first();
            if ($existingStudent) {
                return redirect()->back()
                    ->with('error', 'An account with this email already exists. Please login to continue with your subscription.')
                    ->withInput();
            }
        }

        // Store subscription data in session for payment processing
        session([
            'subscription_purchase' => [
                'plan_id' => $plan->id,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'amount' => $plan->effective_price,
            ]
        ]);

        // Redirect to payment gateway
        return redirect()->route('subscription.payment', $plan);
    }



    /**
     * Show subscription renewal page.
     */
    public function renew(SubscriptionPlan $plan)
    {
        if (!Auth::guard('student')->check()) {
            return redirect()->route('student.login')
                           ->with('error', 'Please log in to renew your subscription.');
        }

        $student = Auth::guard('student')->user();
        $currentSubscription = $student->activeSubscription;

        if (!$currentSubscription || $currentSubscription->is_lifetime) {
            return redirect()->route('subscriptions.plans')
                           ->with('error', 'No renewable subscription found.');
        }

        return view('frontend.subscriptions.renew', compact('plan', 'currentSubscription'));
    }



    /**
     * Handle bundle purchase.
     */
    public function bundlePurchase(Request $request, CourseBundle $bundle)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
        ]);

        if (!$bundle->is_active) {
            return redirect()->route('subscriptions.plans')
                           ->with('error', 'This bundle is not available.');
        }

        // Check if user is not logged in and email already exists
        if (!auth('student')->check()) {
            $existingStudent = \App\Models\Student::where('email', $request->email)->first();
            if ($existingStudent) {
                return redirect()->back()
                    ->with('error', 'An account with this email already exists. Please login to continue with your bundle purchase.')
                    ->withInput();
            }
        }

        // Store bundle data in session for payment processing
        session([
            'bundle_purchase' => [
                'bundle_id' => $bundle->id,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'amount' => $bundle->effective_price,
            ]
        ]);

        // Redirect to payment gateway (you'll need to implement this)
        return redirect()->route('bundle.payment', $bundle);
    }
}
