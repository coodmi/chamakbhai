<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\SubscriptionPlan;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Exception;

class SubscriptionPlanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of subscription plans.
     */
    public function index()
    {
        $plans = SubscriptionPlan::ordered()->paginate(10);
        return view('backend.pages.subscription-plans.index', compact('plans'));
    }

    /**
     * Show the form for creating a new subscription plan.
     */
    public function create()
    {
        return view('backend.pages.subscription-plans.create');
    }

    /**
     * Store a newly created subscription plan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'duration_months' => 'nullable|integer|min:1',
            'is_lifetime' => 'boolean',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        try {
            $data = $request->all();
            $data['slug'] = Str::slug($request->name);
            
            // Handle lifetime plans
            if ($request->has('is_lifetime') && $request->is_lifetime) {
                $data['duration_months'] = null;
                $data['is_lifetime'] = true;
            } else {
                $data['is_lifetime'] = false;
            }

            // Convert features array to proper format
            if ($request->has('features') && is_array($request->features)) {
                $data['features'] = array_filter($request->features);
            }

            SubscriptionPlan::create($data);

            return redirect()->route('admin.subscription-plans.index')
                           ->with('success', 'Subscription plan created successfully.');
        } catch (Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Error creating subscription plan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified subscription plan.
     */
    public function show(SubscriptionPlan $subscriptionPlan)
    {
        $subscriptionPlan->load(['userSubscriptions.student', 'activeSubscriptions', 'courses']);
        $plan = $subscriptionPlan;
        $activeSubscriptions = $subscriptionPlan->activeSubscriptions;
        
        // Get course access information
        $includedCourses = $plan->courses;
        $totalActiveCourses = Course::where('is_active', true)->count();
        $accessType = $plan->includesAllCourses() ? 'all' : 'selected';
        
        return view('backend.pages.subscription-plans.show', compact(
            'plan', 
            'activeSubscriptions', 
            'includedCourses', 
            'totalActiveCourses', 
            'accessType'
        ));
    }

    /**
     * Show the form for editing the specified subscription plan.
     */
    public function edit(SubscriptionPlan $subscriptionPlan)
    {
        $plan = $subscriptionPlan;
        return view('backend.pages.subscription-plans.edit', compact('plan'));
    }

    /**
     * Update the specified subscription plan.
     */
    public function update(Request $request, SubscriptionPlan $subscriptionPlan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'duration_months' => 'nullable|integer|min:1',
            'is_lifetime' => 'boolean',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        try {
            $data = $request->all();
            
            // Handle lifetime plans
            if ($request->has('is_lifetime') && $request->is_lifetime) {
                $data['duration_months'] = null;
                $data['is_lifetime'] = true;
            } else {
                $data['is_lifetime'] = false;
            }

            // Convert features array to proper format
            if ($request->has('features') && is_array($request->features)) {
                $data['features'] = array_filter($request->features);
            }

            $subscriptionPlan->update($data);

            return redirect()->route('admin.subscription-plans.index')
                           ->with('success', 'Subscription plan updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Error updating subscription plan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified subscription plan.
     */
    public function destroy(SubscriptionPlan $subscriptionPlan)
    {
        try {
            // Check if plan has active subscriptions
            if ($subscriptionPlan->activeSubscriptions()->count() > 0) {
                return redirect()->back()
                               ->with('error', 'Cannot delete plan with active subscriptions.');
            }

            $subscriptionPlan->delete();

            return redirect()->route('admin.subscription-plans.index')
                           ->with('success', 'Subscription plan deleted successfully.');
        } catch (Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error deleting subscription plan: ' . $e->getMessage());
        }
    }

    /**
     * Toggle the active status of a subscription plan.
     */
    public function toggleStatus(SubscriptionPlan $subscriptionPlan)
    {
        try {
            $subscriptionPlan->update([
                'is_active' => !$subscriptionPlan->is_active
            ]);

            $status = $subscriptionPlan->is_active ? 'activated' : 'deactivated';
            
            return redirect()->back()
                           ->with('success', "Subscription plan {$status} successfully.");
        } catch (Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error updating subscription plan status: ' . $e->getMessage());
        }
    }

    /**
     * Show the course management page for a subscription plan.
     */
    public function manageCourses(SubscriptionPlan $subscriptionPlan)
    {
        $plan = $subscriptionPlan;
        $plan->load('courses');
        
        // Get all active courses
        $allCourses = Course::where('is_active', true)
            ->with(['category', 'trainers.trainer'])
            ->orderBy('title')
            ->get();
        
        // Get currently selected course IDs
        $selectedCourseIds = $plan->courses->pluck('id')->toArray();
        
        return view('backend.pages.subscription-plans.manage-courses', compact(
            'plan', 
            'allCourses', 
            'selectedCourseIds'
        ));
    }

    /**
     * Update the courses for a subscription plan.
     */
    public function updateCourses(Request $request, SubscriptionPlan $subscriptionPlan)
    {
        $request->validate([
            'course_ids' => 'nullable|array',
            'course_ids.*' => 'exists:courses,id',
            'access_type' => 'required|in:all_courses,selected_courses'
        ]);

        try {
            if ($request->access_type === 'all_courses') {
                // Remove all specific course associations (empty means all courses)
                $subscriptionPlan->courses()->detach();
                $message = 'Subscription plan updated to include all courses.';
            } else {
                // Sync specific courses
                $courseIds = $request->course_ids ?? [];
                $subscriptionPlan->courses()->sync($courseIds);
                
                $courseCount = count($courseIds);
                $message = "Subscription plan updated to include {$courseCount} specific courses.";
            }

            return redirect()->route('admin.subscription-plans.manage-courses', $subscriptionPlan)
                           ->with('success', $message);
        } catch (Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error updating courses: ' . $e->getMessage());
        }
    }

    /**
     * Get course analytics for subscription plans.
     */
    public function courseAnalytics()
    {
        $subscriptionService = new SubscriptionService();
        $analytics = $subscriptionService->getCourseAccessAnalytics();
        
        return view('backend.pages.subscription-plans.course-analytics', compact('analytics'));
    }

    /**
     * AJAX endpoint to search courses.
     */
    public function searchCourses(Request $request)
    {
        $query = $request->get('q', '');
        
        $courses = Course::where('is_active', true)
            ->where('title', 'like', '%' . $query . '%')
            ->with(['category'])
            ->limit(20)
            ->get()
            ->map(function ($course) {
                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'category' => $course->category->name ?? 'Uncategorized',
                    'price' => $course->formatted_price ?? '৳0',
                ];
            });
        
        return response()->json($courses);
    }
}
