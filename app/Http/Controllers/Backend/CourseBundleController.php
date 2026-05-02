<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseBundle;
use App\Models\BundleFaq;
use App\Models\BundleFeaturePoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CourseBundleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bundles = CourseBundle::with(['courses', 'creator'])
                              ->ordered()
                              ->paginate(15);

        return view('backend.pages.course-bundles.index', compact('bundles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::where('is_active', true)
                        ->orderBy('title')
                        ->get();

        return view('backend.pages.course-bundles.create', compact('courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'is_featured' => 'boolean',
            'sort_order' => 'integer|min:0',
            'courses' => 'required|array|min:2',
            'courses.*' => 'exists:courses,id',
        ]);

        $bundle = CourseBundle::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'discount_price' => $request->discount_price,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $request->sort_order ?? 0,
            'created_by' => Auth::id(),
        ]);

        // Attach courses to bundle
        $courseData = [];
        foreach ($request->courses as $index => $courseId) {
            $courseData[$courseId] = ['sort_order' => $index];
        }
        $bundle->courses()->attach($courseData);

        return redirect()->route('admin.course-bundles.index')
                        ->with('success', 'Course bundle created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CourseBundle $courseBundle)
    {
        $courseBundle->load(['courses', 'creator', 'faqs', 'featurePoints']);

        return view('backend.pages.course-bundles.show', compact('courseBundle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CourseBundle $courseBundle)
    {
        $courses = Course::where('is_active', true)
                        ->orderBy('title')
                        ->get();

        $courseBundle->load('courses');

        return view('backend.pages.course-bundles.edit', compact('courseBundle', 'courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CourseBundle $courseBundle)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer|min:0',
            'courses' => 'required|array|min:2',
            'courses.*' => 'exists:courses,id',
        ]);

        $courseBundle->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'discount_price' => $request->discount_price,
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $request->sort_order ?? 0,
        ]);

        // Sync courses with bundle
        $courseData = [];
        foreach ($request->courses as $index => $courseId) {
            $courseData[$courseId] = ['sort_order' => $index];
        }
        $courseBundle->courses()->sync($courseData);

        return redirect()->route('admin.course-bundles.index')
                        ->with('success', 'Course bundle updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CourseBundle $courseBundle)
    {
        $courseBundle->courses()->detach();
        $courseBundle->delete();

        return redirect()->route('admin.course-bundles.index')
                        ->with('success', 'Course bundle deleted successfully.');
    }

    /**
     * Toggle bundle status.
     */
    public function toggleStatus(CourseBundle $courseBundle)
    {
        $courseBundle->update([
            'is_active' => !$courseBundle->is_active
        ]);

        $status = $courseBundle->is_active ? 'activated' : 'deactivated';

        return redirect()->back()
                        ->with('success', "Course bundle {$status} successfully.");
    }

    // Bundle FAQ Management

    /**
     * Display a listing of FAQs for a specific bundle.
     */
    public function faqIndex(CourseBundle $courseBundle)
    {
        $faqs = $courseBundle->faqs()->ordered()->get();
        return view('backend.pages.course-bundles.faq.index', compact('courseBundle', 'faqs'));
    }

    /**
     * Show the form for creating a new FAQ.
     */
    public function faqCreate(CourseBundle $courseBundle)
    {
        return view('backend.pages.course-bundles.faq.create', compact('courseBundle'));
    }

    /**
     * Store a newly created FAQ in storage.
     */
    public function faqStore(Request $request, CourseBundle $courseBundle)
    {
        $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        BundleFaq::create([
            'course_bundle_id' => $courseBundle->id,
            'question' => $request->question,
            'answer' => $request->answer,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()->route('admin.course-bundles.faq.index', $courseBundle)
                        ->with('success', 'FAQ created successfully.');
    }

    /**
     * Show the form for editing the specified FAQ.
     */
    public function faqEdit(CourseBundle $courseBundle, BundleFaq $faq)
    {
        // Ensure the FAQ belongs to this bundle
        if ($faq->course_bundle_id !== $courseBundle->id) {
            abort(404);
        }

        return view('backend.pages.course-bundles.faq.edit', compact('courseBundle', 'faq'));
    }

    /**
     * Update the specified FAQ in storage.
     */
    public function faqUpdate(Request $request, CourseBundle $courseBundle, BundleFaq $faq)
    {
        // Ensure the FAQ belongs to this bundle
        if ($faq->course_bundle_id !== $courseBundle->id) {
            abort(404);
        }

        $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $faq->update([
            'question' => $request->question,
            'answer' => $request->answer,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()->route('admin.course-bundles.faq.index', $courseBundle)
                        ->with('success', 'FAQ updated successfully.');
    }

    /**
     * Remove the specified FAQ from storage.
     */
    public function faqDestroy(CourseBundle $courseBundle, BundleFaq $faq)
    {
        // Ensure the FAQ belongs to this bundle
        if ($faq->course_bundle_id !== $courseBundle->id) {
            abort(404);
        }

        $faq->delete();

        return redirect()->route('admin.course-bundles.faq.index', $courseBundle)
                        ->with('success', 'FAQ deleted successfully.');
    }

    // Bundle Feature Points Management

    /**
     * Display a listing of feature points for a specific bundle.
     */
    public function featurePointIndex(CourseBundle $courseBundle)
    {
        $featurePoints = $courseBundle->featurePoints()->ordered()->get();
        return view('backend.pages.course-bundles.feature-points.index', compact('courseBundle', 'featurePoints'));
    }

    /**
     * Show the form for creating a new feature point.
     */
    public function featurePointCreate(CourseBundle $courseBundle)
    {
        return view('backend.pages.course-bundles.feature-points.create', compact('courseBundle'));
    }

    /**
     * Store a newly created feature point in storage.
     */
    public function featurePointStore(Request $request, CourseBundle $courseBundle)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        BundleFeaturePoint::create([
            'course_bundle_id' => $courseBundle->id,
            'title' => $request->title,
            'description' => $request->description,
            'icon' => $request->icon,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()->route('admin.course-bundles.feature-points.index', $courseBundle)
                        ->with('success', 'Feature point created successfully.');
    }

    /**
     * Show the form for editing the specified feature point.
     */
    public function featurePointEdit(CourseBundle $courseBundle, BundleFeaturePoint $featurePoint)
    {
        // Ensure the feature point belongs to this bundle
        if ($featurePoint->course_bundle_id !== $courseBundle->id) {
            abort(404);
        }

        return view('backend.pages.course-bundles.feature-points.edit', compact('courseBundle', 'featurePoint'));
    }

    /**
     * Update the specified feature point in storage.
     */
    public function featurePointUpdate(Request $request, CourseBundle $courseBundle, BundleFeaturePoint $featurePoint)
    {
        // Ensure the feature point belongs to this bundle
        if ($featurePoint->course_bundle_id !== $courseBundle->id) {
            abort(404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $featurePoint->update([
            'title' => $request->title,
            'description' => $request->description,
            'icon' => $request->icon,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()->route('admin.course-bundles.feature-points.index', $courseBundle)
                        ->with('success', 'Feature point updated successfully.');
    }

    /**
     * Remove the specified feature point from storage.
     */
    public function featurePointDestroy(CourseBundle $courseBundle, BundleFeaturePoint $featurePoint)
    {
        // Ensure the feature point belongs to this bundle
        if ($featurePoint->course_bundle_id !== $courseBundle->id) {
            abort(404);
        }

        $featurePoint->delete();

        return redirect()->route('admin.course-bundles.feature-points.index', $courseBundle)
                        ->with('success', 'Feature point deleted successfully.');
    }
}
