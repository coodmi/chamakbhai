<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CourseBundle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BundleController extends Controller
{
    /**
     * Display a listing of course bundles.
     */
    public function index()
    {
        $bundles = CourseBundle::active()->with('courses')->ordered()->get();

        return view('frontend.bundles.index', compact('bundles'));
    }

    /**
     * Show bundle details page.
     */
    public function show(CourseBundle $bundle)
    {
        if (!$bundle->is_active) {
            abort(404);
        }

        $bundle->load([
            'courses.trainers.trainer',
            'courses.reviews',
            'courses.lessons',
            'courses.category',
            'faqs',
            'featurePoints'
        ]);

        return view('frontend.bundles.details', compact('bundle'));
    }

    /**
     * Show bundle checkout page.
     */
    public function checkout(CourseBundle $bundle)
    {
        if (!$bundle->is_active) {
            return redirect()->route('bundles.index')
                           ->with('error', 'This bundle is not available.');
        }

        return view('frontend.bundles.checkout', compact('bundle'));
    }

    /**
     * Process bundle purchase.
     */
    public function purchase(Request $request, CourseBundle $bundle)
    {
        if (!$bundle->is_active) {
            return redirect()->route('bundles.index')
                           ->with('error', 'This bundle is not available.');
        }

        // Validate request
        $request->validate([
            'payment_method' => 'required|string',
        ]);

        // Check if user is authenticated
        if (!Auth::guard('student')->check()) {
            return redirect()->route('student.login')
                           ->with('error', 'Please login to purchase this bundle.');
        }

        $student = Auth::guard('student')->user();

        // Check if student already owns this bundle
        if ($student->ownsBundle($bundle->id)) {
            return redirect()->route('bundles.show', $bundle)
                           ->with('info', 'You already own this bundle.');
        }

        // Redirect to payment processing
        return redirect()->route('bundle.payment', $bundle)
                        ->with('bundle_purchase_data', [
                            'bundle_id' => $bundle->id,
                            'student_id' => $student->id,
                            'amount' => $bundle->effective_price,
                            'payment_method' => $request->payment_method,
                        ]);
    }
}
