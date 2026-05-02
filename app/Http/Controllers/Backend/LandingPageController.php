<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LandingPageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = LandingPage::with('course');

        // Filter by course
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('custom_title', 'like', '%' . $search . '%')
                  ->orWhere('slug', 'like', '%' . $search . '%')
                  ->orWhereHas('course', function($courseQuery) use ($search) {
                      $courseQuery->where('title', 'like', '%' . $search . '%');
                  });
            });
        }

        $pages = $query->latest()->paginate(15)->appends($request->query());

        // Get courses for filter dropdown
        $courses = Course::orderBy('title')->get(['id', 'title']);

        return view('backend.pages.landing-pages.index', compact('pages', 'courses'));
    }

    public function create()
    {
        $courses = Course::orderBy('title')->get(['id','title']);
        return view('backend.pages.landing-pages.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'slug' => ['nullable','string','max:255','unique:landing_pages,slug'],
            'custom_title' => ['nullable','string','max:255'],
            'custom_description' => ['nullable','string'],
            'custom_thumbnail' => ['nullable','image','mimes:jpeg,png,jpg,gif,webp','max:2048'],
            'highlights' => ['nullable','array'],
            'highlights.*' => ['nullable','string','max:255'],
            'cta_text' => ['nullable','string','max:100'],
            'cta_url' => ['nullable','url'],
            'redirect_url' => ['nullable','url'],
            'is_active' => ['nullable','boolean'],
            // Enhanced content management fields
            'hero_badge_text' => ['nullable','string','max:255'],
            'hero_subtitle' => ['nullable','string'],
            'lead_form_title' => ['nullable','string','max:255'],
            'lead_form_subtitle' => ['nullable','string'],
            'lead_form_button_text' => ['nullable','string','max:100'],
            'lead_form_privacy_text' => ['nullable','string'],
            'lead_form_badge' => ['nullable','string','max:100'],
            'benefits_section_title' => ['nullable','string','max:255'],
            'benefits_section_subtitle' => ['nullable','string'],
            'benefits_content' => ['nullable','array'],
            'benefits_content.*.icon' => ['nullable','string','max:100'],
            'benefits_content.*.title' => ['nullable','string','max:255'],
            'benefits_content.*.description' => ['nullable','string'],
            'testimonials_section_title' => ['nullable','string','max:255'],
            'testimonials_section_subtitle' => ['nullable','string'],
            'custom_testimonials' => ['nullable','array'],
            'custom_testimonials.*.name' => ['nullable','string','max:255'],
            'custom_testimonials.*.designation' => ['nullable','string','max:255'],
            'custom_testimonials.*.message' => ['nullable','string'],
            'instructor_section_title' => ['nullable','string','max:255'],
            'instructor_section_subtitle' => ['nullable','string'],
            'instructor_highlights' => ['nullable','array'],
            'faq_section_title' => ['nullable','string','max:255'],
            'faq_section_subtitle' => ['nullable','string'],
            'custom_faqs' => ['nullable','array'],
            'custom_faqs.*.question' => ['nullable','string','max:500'],
            'custom_faqs.*.answer' => ['nullable','string'],
            'final_cta_title' => ['nullable','string','max:255'],
            'final_cta_subtitle' => ['nullable','string'],
            'final_cta_button_text' => ['nullable','string','max:100'],
            // Mobile bottom bar customization
            'mobile_bar_custom_text' => ['nullable','string','max:255'],
            'mobile_bar_button_text' => ['nullable','string','max:100'],
            'mobile_bar_show_price' => ['nullable','boolean'],
            'mobile_bar_price_format' => ['nullable','string','max:255'],
        ]);

        if (isset($data['highlights'])) {
            $data['highlights'] = array_values(array_filter($data['highlights']));
        }

        // Clean up array fields
        if (isset($data['benefits_content'])) {
            $data['benefits_content'] = array_values(array_filter($data['benefits_content'], function($item) {
                return !empty($item['title']) || !empty($item['description']);
            }));
        }

        if (isset($data['custom_testimonials'])) {
            $data['custom_testimonials'] = array_values(array_filter($data['custom_testimonials'], function($item) {
                return !empty($item['name']) || !empty($item['message']);
            }));
        }

        if (isset($data['custom_faqs'])) {
            $data['custom_faqs'] = array_values(array_filter($data['custom_faqs'], function($item) {
                return !empty($item['question']) || !empty($item['answer']);
            }));
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['mobile_bar_show_price'] = $request->boolean('mobile_bar_show_price');

        // Handle thumbnail upload
        if ($request->hasFile('custom_thumbnail')) {
            try {
                $file = $request->file('custom_thumbnail');
                $filename = 'landing_' . time() . '.' . $file->getClientOriginalExtension();

                // Move to public/images directory (same as existing course images)
                $destinationPath = public_path('images');

                if (!is_writable($destinationPath)) {
                    // Fallback to Laravel storage system
                    $path = $file->storeAs('public/landing-thumbnails', $filename);
                    $data['custom_thumbnail'] = asset('storage/landing-thumbnails/' . $filename);
                } else {
                    $file->move($destinationPath, $filename);
                    $data['custom_thumbnail'] = asset('images/' . $filename);
                }
            } catch (\Exception $e) {
                return back()->withErrors(['custom_thumbnail' => 'Failed to upload thumbnail: ' . $e->getMessage()]);
            }
        }

        LandingPage::create($data);
        $this->setSuccessMessage('Landing page created successfully.');
        return redirect()->route('admin.landing-pages.index');
    }

    public function edit(LandingPage $landing_page)
    {
        $courses = Course::orderBy('title')->get(['id','title']);
        return view('backend.pages.landing-pages.edit', [
            'page' => $landing_page,
            'courses' => $courses,
        ]);
    }

    public function update(Request $request, LandingPage $landing_page)
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'slug' => ['nullable','string','max:255', Rule::unique('landing_pages','slug')->ignore($landing_page->id)],
            'custom_title' => ['nullable','string','max:255'],
            'custom_description' => ['nullable','string'],
            'custom_thumbnail' => ['nullable','image','mimes:jpeg,png,jpg,gif,webp','max:2048'],
            'highlights' => ['nullable','array'],
            'highlights.*' => ['nullable','string','max:255'],
            'cta_text' => ['nullable','string','max:100'],
            'cta_url' => ['nullable','url'],
            'redirect_url' => ['nullable','url'],
            'is_active' => ['nullable','boolean'],
            // Enhanced content management fields
            'hero_badge_text' => ['nullable','string','max:255'],
            'hero_subtitle' => ['nullable','string'],
            'lead_form_title' => ['nullable','string','max:255'],
            'lead_form_subtitle' => ['nullable','string'],
            'lead_form_button_text' => ['nullable','string','max:100'],
            'lead_form_privacy_text' => ['nullable','string'],
            'lead_form_badge' => ['nullable','string','max:100'],
            'benefits_section_title' => ['nullable','string','max:255'],
            'benefits_section_subtitle' => ['nullable','string'],
            'benefits_content' => ['nullable','array'],
            'benefits_content.*.icon' => ['nullable','string','max:100'],
            'benefits_content.*.title' => ['nullable','string','max:255'],
            'benefits_content.*.description' => ['nullable','string'],
            'testimonials_section_title' => ['nullable','string','max:255'],
            'testimonials_section_subtitle' => ['nullable','string'],
            'custom_testimonials' => ['nullable','array'],
            'custom_testimonials.*.name' => ['nullable','string','max:255'],
            'custom_testimonials.*.designation' => ['nullable','string','max:255'],
            'custom_testimonials.*.message' => ['nullable','string'],
            'instructor_section_title' => ['nullable','string','max:255'],
            'instructor_section_subtitle' => ['nullable','string'],
            'instructor_highlights' => ['nullable','array'],
            'faq_section_title' => ['nullable','string','max:255'],
            'faq_section_subtitle' => ['nullable','string'],
            'custom_faqs' => ['nullable','array'],
            'custom_faqs.*.question' => ['nullable','string','max:500'],
            'custom_faqs.*.answer' => ['nullable','string'],
            'final_cta_title' => ['nullable','string','max:255'],
            'final_cta_subtitle' => ['nullable','string'],
            'final_cta_button_text' => ['nullable','string','max:100'],
            // Mobile bottom bar customization
            'mobile_bar_custom_text' => ['nullable','string','max:255'],
            'mobile_bar_button_text' => ['nullable','string','max:100'],
            'mobile_bar_show_price' => ['nullable','boolean'],
            'mobile_bar_price_format' => ['nullable','string','max:255'],
        ]);

        if (isset($data['highlights'])) {
            $data['highlights'] = array_values(array_filter($data['highlights']));
        }

        // Clean up array fields
        if (isset($data['benefits_content'])) {
            $data['benefits_content'] = array_values(array_filter($data['benefits_content'], function($item) {
                return !empty($item['title']) || !empty($item['description']);
            }));
        }

        if (isset($data['custom_testimonials'])) {
            $data['custom_testimonials'] = array_values(array_filter($data['custom_testimonials'], function($item) {
                return !empty($item['name']) || !empty($item['message']);
            }));
        }

        if (isset($data['custom_faqs'])) {
            $data['custom_faqs'] = array_values(array_filter($data['custom_faqs'], function($item) {
                return !empty($item['question']) || !empty($item['answer']);
            }));
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['mobile_bar_show_price'] = $request->boolean('mobile_bar_show_price');

        // Handle thumbnail upload
        if ($request->hasFile('custom_thumbnail')) {
            try {
                // Delete old thumbnail if exists
                if ($landing_page->custom_thumbnail) {
                    $oldFilename = basename($landing_page->custom_thumbnail);
                    $oldPath = public_path('images/' . $oldFilename);
                    if (file_exists($oldPath) && strpos($oldFilename, 'landing_') === 0) {
                        unlink($oldPath);
                    }
                }

                $file = $request->file('custom_thumbnail');
                $filename = 'landing_' . time() . '.' . $file->getClientOriginalExtension();

                // Move to public/images directory (same as existing course images)
                $destinationPath = public_path('images');

                if (!is_writable($destinationPath)) {
                    // Fallback to Laravel storage system
                    $path = $file->storeAs('public/landing-thumbnails', $filename);
                    $data['custom_thumbnail'] = asset('storage/landing-thumbnails/' . $filename);
                } else {
                    $file->move($destinationPath, $filename);
                    $data['custom_thumbnail'] = asset('images/' . $filename);
                }
            } catch (\Exception $e) {
                return back()->withErrors(['custom_thumbnail' => 'Failed to upload thumbnail: ' . $e->getMessage()]);
            }
        }

        $landing_page->update($data);
        $this->setSuccessMessage('Landing page updated successfully.');
        return redirect()->route('admin.landing-pages.index');
    }

    public function destroy(LandingPage $landing_page)
    {
        $landing_page->delete();
        $this->setSuccessMessage('Landing page deleted.');
        return redirect()->route('admin.landing-pages.index');
    }
}

