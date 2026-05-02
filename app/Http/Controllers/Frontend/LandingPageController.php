<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\LandingLead;
use App\Models\LandingPage;
use App\Services\GA4AnalyticsService;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function show($slug)
    {
        $page = LandingPage::with([
            'course.modules',
            'course.reviews',
            'course.trainers.trainer',
            'course.support_trainers.support_trainer'
        ])->where('slug', $slug)->where('is_active', true)->firstOrFail();

        // Pull computed average rating and counts
        $reviews = $page->course->reviews;
        $averageRating = $reviews->avg('rating');
        $reviewCount = $reviews->count();
        $modulesCount = $page->course->modules()->count();
        $lessonsCount = $page->course->lessons()->count();

        return view('frontend.landing.show', compact('page','averageRating','reviewCount','modulesCount','lessonsCount'));
    }

    public function submitLead(Request $request, $slug)
    {
        $page = LandingPage::with('course')->where('slug', $slug)->where('is_active', true)->firstOrFail();

        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','string','email','max:255'],
            'whatsapp_number' => ['required','string','max:30'],
        ]);

        $lead = LandingLead::create([
            'landing_page_id' => $page->id,
            'course_id' => $page->course_id,
            'name' => $data['name'],
            'email' => $data['email'],
            'whatsapp_number' => $data['whatsapp_number'],
            'utm_source' => $request->input('utm_source'),
            'utm_medium' => $request->input('utm_medium'),
            'utm_campaign' => $request->input('utm_campaign'),
            'utm_term' => $request->input('utm_term'),
            'utm_content' => $request->input('utm_content'),
        ]);

        // Send GA4 event for landing page lead form submission
        try {
            $ga4Service = app(GA4AnalyticsService::class);
            
            // Prepare lead data for GA4
            $leadData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'whatsapp_number' => $data['whatsapp_number']
            ];
            
            // Prepare page context data
            $pageData = [
                'page_url' => $request->url(),
                'page_title' => $page->custom_title ?? $page->course->title,
                'referrer' => $request->header('referer', ''),
                'utm_source' => $request->input('utm_source'),
                'utm_medium' => $request->input('utm_medium'),
                'utm_campaign' => $request->input('utm_campaign'),
                'utm_term' => $request->input('utm_term'),
                'utm_content' => $request->input('utm_content')
            ];
            
            // Send GA4 event
            $ga4Service->sendLandingLeadFormSubmissionEvent($page, $leadData, $pageData);
            
        } catch (\Exception $e) {
            // Log the error but don't fail the form submission
            \Log::error('GA4 Landing Lead Form Submission Event Failed', [
                'landing_page_id' => $page->id,
                'error' => $e->getMessage()
            ]);
        }

        // Determine response based on page settings
        $responseData = [
            'success' => true,
            'message' => 'Thank you! We will contact you shortly.',
            'redirect_url' => $page->redirect_url ?: route('landing.thankyou', $page->slug)
        ];
        
        // Add GA4 event data for client-side tracking (GTM fallback)
        if (config('analytics.ga4.custom_events.landing_lead_form_submission', true)) {
            $responseData['ga4_event'] = [
                'event' => 'landing_lead_form_submission',
                'landing_page_id' => (string) $page->id,
                'landing_page_slug' => $page->slug,
                'landing_page_title' => $page->custom_title ?? $page->course->title,
                'form_source' => 'landing_page',
                'lead_name' => $data['name'],
                'lead_email' => $data['email'],
                'lead_phone' => $data['whatsapp_number'],
                'course_id' => (string) $page->course_id,
                'course_name' => $page->course->title ?? '',
                'course_category' => $page->course->category->name ?? 'Online Courses',
                'page_url' => $request->url(),
                'page_title' => $page->custom_title ?? $page->course->title,
                'page_type' => 'landing_page',
                'utm_source' => $request->input('utm_source') ?? '',
                'utm_medium' => $request->input('utm_medium') ?? '',
                'utm_campaign' => $request->input('utm_campaign') ?? '',
                'utm_term' => $request->input('utm_term') ?? '',
                'utm_content' => $request->input('utm_content') ?? '',
                'referrer' => $request->header('referer', ''),
                'submission_timestamp' => now()->toISOString()
            ];
        }
        
        // Check if this is an AJAX request
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($responseData);
        }
        
        // Default to redirect for regular form submission
        $redirect = $page->redirect_url ?: route('landing.thankyou', $page->slug);
        return redirect($redirect)->with('success', 'Thank you! We will contact you shortly.');
    }

    public function thankYou($slug)
    {
        $page = LandingPage::with('course')->where('slug', $slug)->firstOrFail();
        return view('frontend.landing.thank-you', compact('page'));
    }
}

