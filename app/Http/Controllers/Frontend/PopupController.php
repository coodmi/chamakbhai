<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Popup;
use App\Models\LandingLead;
use App\Models\LandingPage;
use App\Models\Course;
use App\Services\GA4AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class PopupController extends Controller
{
    /**
     * Get active popups for current page
     */
    public function getActivePopups(Request $request)
    {
        // Get current route - could be route name or actual URL path
        $currentRoute = $request->get('route');
        
        // If no route provided, get from current request
        if (!$currentRoute) {
            $currentRoute = request()->getPathInfo();
        }
        
        $popups = Popup::active()
                      ->forCurrentPage($currentRoute)
                      ->get()
                      ->map(function ($popup) {
                          return $popup->display_config;
                      });

        return response()->json([
            'success' => true,
            'popups' => $popups
        ]);
    }

    /**
     * Track popup view
     */
    public function trackView(Request $request, $popupId)
    {
        $popup = Popup::find($popupId);
        
        if ($popup) {
            $popup->incrementViews();
        }

        return response()->json(['success' => true]);
    }

    /**
     * Handle popup lead submission
     */
    public function submitLead(Request $request, $popupId)
    {
        $popup = Popup::find($popupId);
        
        if (!$popup || !$popup->include_lead_form) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid popup or form not enabled'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'message' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please fill in all required fields correctly.',
                'errors' => $validator->errors()
            ], 422);
        }

        // Create lead entry
        $lead = new LandingLead();
        $lead->name = $request->name;
        $lead->email = $request->email;
        $lead->whatsapp_number = $request->whatsapp_number;
        $lead->message = $request->message;
        $lead->source = 'popup';
        $lead->popup_id = $popupId;
        $lead->ip_address = $request->ip();
        $lead->user_agent = $request->userAgent();
        $lead->save();

        // Increment popup submissions
        $popup->incrementSubmissions();

        // Send GA4 event for popup form submission
        try {
            $ga4Service = app(GA4AnalyticsService::class);
            
            // Prepare lead data for GA4
            $leadData = [
                'name' => $request->name,
                'email' => $request->email,
                'whatsapp_number' => $request->whatsapp_number,
                'message' => $request->message
            ];
            
            // Prepare page context data
            $pageData = [
                'page_url' => $request->header('referer', $request->url()),
                'page_title' => $request->input('page_title', ''),
                'page_type' => $this->determinePageType($request),
                'referrer' => $request->header('referer', ''),
                'utm_source' => $request->input('utm_source'),
                'utm_medium' => $request->input('utm_medium'),
                'utm_campaign' => $request->input('utm_campaign'),
                'utm_term' => $request->input('utm_term'),
                'utm_content' => $request->input('utm_content')
            ];
            
            // Try to extract course and landing page context
            $this->enrichPageContext($pageData, $request);
            
            // Send GA4 event
            $ga4Service->sendPopupFormSubmissionEvent($popup, $leadData, $pageData);
            
        } catch (\Exception $e) {
            // Log the error but don't fail the form submission
            \Log::error('GA4 Popup Form Submission Event Failed', [
                'popup_id' => $popupId,
                'error' => $e->getMessage()
            ]);
        }

        // Determine response based on thank you page settings
        $responseData = [
            'success' => true,
            'message' => $popup->success_message
        ];
        
        // Add GA4 event data for client-side tracking (GTM fallback)
        if (config('analytics.ga4.custom_events.popup_form_submission', true)) {
            $responseData['ga4_event'] = [
                'event' => 'popup_form_submission',
                'popup_id' => (string) $popup->id,
                'popup_title' => $popup->title,
                'form_source' => 'popup',
                'lead_name' => $request->name,
                'lead_email' => $request->email,
                'lead_phone' => $request->whatsapp_number,
                'page_url' => $pageData['page_url'] ?? '',
                'page_title' => $pageData['page_title'] ?? '',
                'page_type' => $pageData['page_type'] ?? 'unknown',
                'course_id' => $pageData['course_id'] ?? '',
                'course_name' => $pageData['course_name'] ?? '',
                'landing_page_slug' => $pageData['landing_page_slug'] ?? '',
                'utm_source' => $pageData['utm_source'] ?? '',
                'utm_medium' => $pageData['utm_medium'] ?? '',
                'utm_campaign' => $pageData['utm_campaign'] ?? '',
                'referrer' => $pageData['referrer'] ?? '',
                'submission_timestamp' => now()->toISOString()
            ];
        }
        
        if ($popup->use_custom_thank_you_page) {
            $responseData['redirect_url'] = route('popup.thankyou', $popup->id);
            return response()->json($responseData);
        } else {
            return response()->json($responseData);
        }
    }

    /**
     * Show thank you page
     */
    public function thankYou(Popup $popup)
    {
        if (!$popup->use_custom_thank_you_page) {
            abort(404);
        }

        return view('frontend.popup.thank-you', compact('popup'));
    }

    /**
     * Determine the page type based on the request
     */
    private function determinePageType(Request $request)
    {
        $referer = $request->header('referer', '');
        $currentUrl = $request->input('current_url', $referer);
        
        if (strpos($currentUrl, '/landing/') !== false) {
            return 'landing_page';
        } elseif (strpos($currentUrl, '/course-details/') !== false) {
            return 'course_details';
        } elseif (strpos($currentUrl, '/courses') !== false) {
            return 'course_listing';
        } elseif (strpos($currentUrl, '/blog') !== false) {
            return 'blog';
        } else {
            return 'general';
        }
    }

    /**
     * Enrich page context with course and landing page data
     */
    private function enrichPageContext(array &$pageData, Request $request)
    {
        $referer = $request->header('referer', '');
        $currentUrl = $request->input('current_url', $referer);
        
        // Extract landing page context
        if (preg_match('/\/landing\/([^\/?]+)/', $currentUrl, $matches)) {
            $landingSlug = $matches[1];
            $landingPage = LandingPage::with('course')->where('slug', $landingSlug)->first();
            
            if ($landingPage) {
                $pageData['landing_page_slug'] = $landingSlug;
                $pageData['page_title'] = $landingPage->display_title;
                
                if ($landingPage->course) {
                    $pageData['course_id'] = $landingPage->course->id;
                    $pageData['course_name'] = $landingPage->course->title;
                }
            }
        }
        
        // Extract course details context
        elseif (preg_match('/\/course-details\/(\d+)\//', $currentUrl, $matches)) {
            $courseId = $matches[1];
            $course = Course::find($courseId);
            
            if ($course) {
                $pageData['course_id'] = $course->id;
                $pageData['course_name'] = $course->title;
                $pageData['page_title'] = $course->title;
            }
        }
        
        // Add any additional context from request
        if ($request->filled('page_title') && empty($pageData['page_title'])) {
            $pageData['page_title'] = $request->input('page_title');
        }
    }
}
