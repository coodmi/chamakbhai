<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\UserSubscription;
use App\Models\Student;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class UserSubscriptionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of user subscriptions.
     */
    public function index(Request $request)
    {
        $query = UserSubscription::with(['student', 'subscriptionPlan']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by subscription plan
        if ($request->filled('plan_id')) {
            $query->where('subscription_plan_id', $request->plan_id);
        }

        // Search by student name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $subscriptions = $query->latest()->paginate(15);
        $plans = SubscriptionPlan::active()->get();

        return view('backend.pages.subscriptions.index', compact('subscriptions', 'plans'));
    }

    /**
     * Display the specified subscription.
     */
    public function show(UserSubscription $subscription)
    {
        $subscription->load(['student', 'subscriptionPlan']);
        return view('backend.pages.subscriptions.show', compact('subscription'));
    }

    /**
     * Show analytics dashboard.
     */
    public function analytics()
    {
        $totalSubscriptions = UserSubscription::count();
        $activeSubscriptions = UserSubscription::active()->count();
        $expiredSubscriptions = UserSubscription::expired()->count();
        $totalRevenue = UserSubscription::sum('paid_amount');
        
        // Monthly revenue for the last 12 months
        $monthlyRevenue = UserSubscription::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(paid_amount) as revenue')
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

        // Expiring soon (next 30 days)
        $expiringSoon = UserSubscription::expiringSoon(30)->count();

        return view('backend.pages.subscriptions.analytics', compact(
            'totalSubscriptions',
            'activeSubscriptions', 
            'expiredSubscriptions',
            'totalRevenue',
            'monthlyRevenue',
            'subscriptionsByPlan',
            'expiringSoon'
        ));
    }

    /**
     * Cancel a subscription.
     */
    public function cancel(Request $request, UserSubscription $subscription)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500'
        ]);

        try {
            $subscription->cancel($request->reason);

            return redirect()->back()
                           ->with('success', 'Subscription cancelled successfully.');
        } catch (Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error cancelling subscription: ' . $e->getMessage());
        }
    }

    /**
     * Reactivate a subscription.
     */
    public function reactivate(UserSubscription $subscription)
    {
        try {
            // Only allow reactivation if not expired
            if ($subscription->is_expired) {
                return redirect()->back()
                               ->with('error', 'Cannot reactivate expired subscription.');
            }

            $subscription->activate();

            return redirect()->back()
                           ->with('success', 'Subscription reactivated successfully.');
        } catch (Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error reactivating subscription: ' . $e->getMessage());
        }
    }

    /**
     * Extend a subscription.
     */
    public function extend(Request $request, UserSubscription $subscription)
    {
        $request->validate([
            'extend_months' => 'required|integer|min:1|max:24'
        ]);

        try {
            if ($subscription->is_lifetime) {
                return redirect()->back()
                               ->with('error', 'Cannot extend lifetime subscription.');
            }

            $currentExpiry = $subscription->expires_at ?: now();
            $newExpiry = Carbon::parse($currentExpiry)->addMonths($request->extend_months);

            $subscription->update([
                'expires_at' => $newExpiry,
                'status' => 'active'
            ]);

            return redirect()->back()
                           ->with('success', "Subscription extended by {$request->extend_months} months.");
        } catch (Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error extending subscription: ' . $e->getMessage());
        }
    }

    /**
     * Get subscriptions expiring soon.
     */
    public function expiringSoon()
    {
        $subscriptions = UserSubscription::expiringSoon(30)
            ->with(['student', 'subscriptionPlan'])
            ->paginate(15);

        return view('backend.pages.subscriptions.expiring-soon', compact('subscriptions'));
    }
}
