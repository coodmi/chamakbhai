<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Models\UserSubscription;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    protected $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->middleware('auth:student');
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * Display the student's subscription management page.
     */
    public function index()
    {
        $student = Auth::guard('student')->user();
        
        // Get current subscription status
        $subscriptionStatus = $this->subscriptionService->getSubscriptionStatus($student);
        
        // Get available subscription plans
        $availablePlans = SubscriptionPlan::active()->ordered()->get();
        
        // Get current subscription details if exists
        $currentSubscription = $student->activeSubscription;
        
        // Get subscription statistics
        $stats = [
            'total_subscriptions' => $student->subscriptions()->count(),
            'active_subscription' => $student->hasActiveSubscription(),
            'days_remaining' => $currentSubscription ? $currentSubscription->days_remaining : 0,
            'total_spent' => $student->subscriptions()->sum('paid_amount'),
        ];
        
        // Get recent subscription activity (last 5)
        $recentActivity = $student->subscriptions()
            ->with('subscriptionPlan')
            ->latest()
            ->take(5)
            ->get();

        return view('frontend.userPanel.student.subscription.index', compact(
            'subscriptionStatus',
            'availablePlans', 
            'currentSubscription',
            'stats',
            'recentActivity',
            'student'
        ));
    }

    /**
     * Display subscription history.
     */
    public function history()
    {
        $student = Auth::guard('student')->user();
        
        $subscriptions = $student->subscriptions()
            ->with('subscriptionPlan')
            ->latest()
            ->paginate(10);

        return view('frontend.userPanel.student.subscription.history', compact('subscriptions', 'student'));
    }

    /**
     * Display upgrade options.
     */
    public function upgrade()
    {
        $student = Auth::guard('student')->user();
        $currentSubscription = $student->activeSubscription;
        
        if (!$currentSubscription) {
            return redirect()->route('subscriptions.plans')
                           ->with('info', 'Please choose a subscription plan to get started.');
        }

        // Get available upgrade plans (higher tier plans)
        $currentPlan = $currentSubscription->subscriptionPlan;
        $upgradePlans = SubscriptionPlan::active()
            ->where('price', '>', $currentPlan->price)
            ->ordered()
            ->get();

        return view('frontend.userPanel.student.subscription.upgrade', compact(
            'currentSubscription',
            'currentPlan',
            'upgradePlans',
            'student'
        ));
    }

    /**
     * Cancel subscription.
     */
    public function cancel(Request $request)
    {
        $student = Auth::guard('student')->user();
        $currentSubscription = $student->activeSubscription;
        
        if (!$currentSubscription) {
            return redirect()->back()
                           ->with('error', 'No active subscription found to cancel.');
        }

        if ($currentSubscription->is_lifetime) {
            return redirect()->back()
                           ->with('error', 'Lifetime subscriptions cannot be cancelled.');
        }

        try {
            // Mark subscription as cancelled but keep it active until expiry
            $currentSubscription->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => $request->input('reason', 'User requested cancellation')
            ]);

            return redirect()->back()
                           ->with('success', 'Your subscription has been cancelled. You will continue to have access until ' . 
                                  $currentSubscription->expires_at->format('M d, Y') . '.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error cancelling subscription. Please try again.');
        }
    }
}
