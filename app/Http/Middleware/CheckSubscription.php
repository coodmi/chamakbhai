<?php

namespace App\Http\Middleware;

use App\Services\SubscriptionService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    protected $subscriptionService;
    
    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated as student
        if (!Auth::guard('student')->check()) {
            return redirect()->route('student.login')
                           ->with('error', 'Please log in to access courses.');
        }

        $student = Auth::guard('student')->user();

        // Get course ID from various possible route parameters
        $courseId = $request->route('course') 
                   ?? $request->route('courseId') 
                   ?? $request->route('id');
        
        if ($courseId) {
            // Use SubscriptionService to check course-specific access
            if (!$this->subscriptionService->hasAccessToCourse($student, $courseId)) {
                return redirect()->route('subscriptions.plans')
                           ->with('error', 'You need an active subscription that includes this course or must purchase it individually to access it.');
            }
        } else {
            // For general course access without specific course ID, check if student has any active subscription
            if (!$student->hasActiveSubscription()) {
                return redirect()->route('subscriptions.plans')
                           ->with('error', 'You need an active subscription to access courses.');
            }
        }

        return $next($request);
    }
}
