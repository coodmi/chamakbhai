<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GA4AnalyticsService
{
    /**
     * Generate begin_checkout event data for server-side tracking
     */
    public function generateBeginCheckoutEvent($course, $amount, $currency = 'BDT', $couponCode = null, $paymentType = 'full')
    {
        $eventData = [
            'event' => 'begin_checkout',
            'ecommerce' => [
                'currency' => $currency,
                'value' => round($amount, 2),
                'items' => [
                    [
                        'item_id' => (string) $course->id,
                        'item_name' => $course->title,
                        'affiliation' => 'E-Learning Platform',
                        'item_brand' => 'Course Provider',
                        'item_category' => $course->category->name ?? 'Online Courses',
                        'item_category2' => $course->type ?? 'recorded',
                        'item_category3' => $paymentType,
                        'price' => round($amount, 2),
                        'quantity' => 1
                    ]
                ]
            ]
        ];

        // Add coupon information if available
        if ($couponCode) {
            $eventData['ecommerce']['coupon'] = $couponCode;
            $eventData['ecommerce']['items'][0]['coupon'] = $couponCode;
        }

        return $eventData;
    }

    /**
     * Generate add_payment_info event data
     */
    public function generateAddPaymentInfoEvent($course, $amount, $currency = 'BDT', $paymentType = 'Credit Card', $couponCode = null)
    {
        $eventData = [
            'event' => 'add_payment_info',
            'ecommerce' => [
                'currency' => $currency,
                'value' => round($amount, 2),
                'payment_type' => $paymentType,
                'items' => [
                    [
                        'item_id' => (string) $course->id,
                        'item_name' => $course->title,
                        'affiliation' => 'E-Learning Platform',
                        'item_brand' => 'Course Provider',
                        'item_category' => $course->category->name ?? 'Online Courses',
                        'item_category2' => $course->type ?? 'recorded',
                        'price' => round($amount, 2),
                        'quantity' => 1
                    ]
                ]
            ]
        ];

        if ($couponCode) {
            $eventData['ecommerce']['coupon'] = $couponCode;
            $eventData['ecommerce']['items'][0]['coupon'] = $couponCode;
        }

        return $eventData;
    }

    /**
     * Generate purchase event data (enhanced version of existing)
     */
    public function generatePurchaseEvent(Order $order)
    {
        $course = $order->course;
        
        return [
            'event' => 'purchase',
            'ecommerce' => [
                'transaction_id' => $order->transaction_id,
                'value' => round($order->amount, 2),
                'tax' => 0,
                'shipping' => 0,
                'currency' => $order->currency ?? 'BDT',
                'coupon' => $order->coupon_code ?? 'NO_COUPON',
                'items' => [
                    [
                        'item_id' => (string) $order->course_id,
                        'item_name' => $course->title ?? 'Course',
                        'affiliation' => 'E-Learning Platform',
                        'coupon' => $order->coupon_code ?? 'NO_COUPON',
                        'discount' => $order->discount_amount ?? 0,
                        'index' => 0,
                        'item_brand' => 'Course Provider',
                        'item_category' => $course->category->name ?? 'Online Courses',
                        'item_category2' => $course->type ?? 'recorded',
                        'item_category3' => $order->payment_type ?? 'full',
                        'price' => round($order->amount, 2),
                        'quantity' => 1
                    ]
                ]
            ]
        ];
    }

    /**
     * Generate view_item event data
     */
    public function generateViewItemEvent($course, $amount = null, $currency = 'BDT')
    {
        $price = $amount ?? $course->price;
        
        return [
            'event' => 'view_item',
            'ecommerce' => [
                'currency' => $currency,
                'value' => round($price, 2),
                'items' => [
                    [
                        'item_id' => (string) $course->id,
                        'item_name' => $course->title,
                        'affiliation' => 'E-Learning Platform',
                        'item_brand' => 'Course Provider',
                        'item_category' => $course->category->name ?? 'Online Courses',
                        'item_category2' => $course->type ?? 'recorded',
                        'price' => round($price, 2),
                        'quantity' => 1
                    ]
                ]
            ]
        ];
    }

    /**
     * Send server-side event to GA4 via Measurement Protocol
     */
    public function sendServerSideEvent($eventData, $clientId = null, $measurementId = null)
    {
        try {
            $measurementId = $measurementId ?: config('analytics.ga4.measurement_id');
            $apiSecret = config('analytics.ga4.api_secret');
            
            if (!$measurementId || !$apiSecret) {
                if (config('analytics.ga4.debug_mode')) {
                    Log::warning('GA4 Server-side tracking skipped: Missing Measurement ID or API Secret');
                }
                return false;
            }

            $clientId = $clientId ?: $this->generateClientId();
            
            $payload = [
                'client_id' => $clientId,
                'events' => [$eventData]
            ];

            $url = 'https://www.google-analytics.com/mp/collect';
            $params = [
                'measurement_id' => $measurementId,
                'api_secret' => $apiSecret
            ];

            $response = Http::timeout(10)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($url, $payload, $params);

            if ($response->successful()) {
                if (config('analytics.ga4.debug_mode')) {
                    Log::info('GA4 Server-side Event Sent Successfully', [
                        'event' => $eventData['name'] ?? 'unknown',
                        'client_id' => $clientId,
                        'status' => $response->status()
                    ]);
                }
                return true;
            } else {
                Log::error('GA4 Server-side Event Failed', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                    'event' => $eventData['name'] ?? 'unknown'
                ]);
                return false;
            }
            
        } catch (\Exception $e) {
            Log::error('GA4 Server-side Event Exception', [
                'error' => $e->getMessage(),
                'event' => $eventData['name'] ?? 'unknown'
            ]);
            return false;
        }
    }

    /**
     * Send server-side event with proper GA4 format
     */
    public function sendGA4Event($eventName, $eventParams, $clientId = null)
    {
        $eventData = [
            'name' => $eventName,
            'params' => $eventParams
        ];

        return $this->sendServerSideEvent($eventData, $clientId);
    }

    /**
     * Send purchase event via server-side
     */
    public function sendServerSidePurchase(Order $order, $clientId = null)
    {
        if (!config('analytics.ga4.ecommerce.track_purchases', true)) {
            return false;
        }

        $course = $order->course;
        
        $eventParams = [
            'currency' => $order->currency ?? 'BDT',
            'transaction_id' => $order->transaction_id,
            'value' => (float) $order->amount,
            'tax' => 0.0,
            'shipping' => 0.0,
            'items' => [
                [
                    'item_id' => (string) $order->course_id,
                    'item_name' => $course->title ?? 'Course',
                    'affiliation' => 'E-Learning Platform',
                    'coupon' => $order->coupon_code ?? '',
                    'discount' => (float) ($order->discount_amount ?? 0),
                    'index' => 0,
                    'item_brand' => 'Course Provider',
                    'item_category' => $course->category->name ?? 'Online Courses',
                    'item_category2' => $course->type ?? 'recorded',
                    'item_category3' => $order->payment_type ?? 'full',
                    'price' => (float) $order->amount,
                    'quantity' => 1
                ]
            ]
        ];

        if ($order->coupon_code) {
            $eventParams['coupon'] = $order->coupon_code;
        }

        return $this->sendGA4Event('purchase', $eventParams, $clientId);
    }

    /**
     * Send begin_checkout event via server-side
     */
    public function sendServerSideBeginCheckout($course, $amount, $currency = 'BDT', $couponCode = null, $paymentType = 'full', $clientId = null)
    {
        if (!config('analytics.ga4.ecommerce.track_checkout', true)) {
            return false;
        }

        $eventParams = [
            'currency' => $currency,
            'value' => (float) $amount,
            'items' => [
                [
                    'item_id' => (string) $course->id,
                    'item_name' => $course->title,
                    'affiliation' => 'E-Learning Platform',
                    'item_brand' => 'Course Provider',
                    'item_category' => $course->category->name ?? 'Online Courses',
                    'item_category2' => $course->type ?? 'recorded',
                    'item_category3' => $paymentType,
                    'price' => (float) $amount,
                    'quantity' => 1
                ]
            ]
        ];

        if ($couponCode) {
            $eventParams['coupon'] = $couponCode;
            $eventParams['items'][0]['coupon'] = $couponCode;
        }

        return $this->sendGA4Event('begin_checkout', $eventParams, $clientId);
    }

    /**
     * Send add_payment_info event via server-side
     */
    public function sendServerSideAddPaymentInfo($course, $amount, $currency = 'BDT', $paymentType = 'Credit Card', $couponCode = null, $clientId = null)
    {
        $eventParams = [
            'currency' => $currency,
            'value' => (float) $amount,
            'payment_type' => $paymentType,
            'items' => [
                [
                    'item_id' => (string) $course->id,
                    'item_name' => $course->title,
                    'affiliation' => 'E-Learning Platform',
                    'item_brand' => 'Course Provider',
                    'item_category' => $course->category->name ?? 'Online Courses',
                    'item_category2' => $course->type ?? 'recorded',
                    'price' => (float) $amount,
                    'quantity' => 1
                ]
            ]
        ];

        if ($couponCode) {
            $eventParams['coupon'] = $couponCode;
            $eventParams['items'][0]['coupon'] = $couponCode;
        }

        return $this->sendGA4Event('add_payment_info', $eventParams, $clientId);
    }

    /**
     * Send view_item event via server-side
     */
    public function sendServerSideViewItem($course, $amount = null, $currency = 'BDT', $clientId = null)
    {
        if (!config('analytics.ga4.ecommerce.track_view_item', true)) {
            return false;
        }

        $price = $amount ?? $course->price;
        
        $eventParams = [
            'currency' => $currency,
            'value' => (float) $price,
            'items' => [
                [
                    'item_id' => (string) $course->id,
                    'item_name' => $course->title,
                    'affiliation' => 'E-Learning Platform',
                    'item_brand' => 'Course Provider',
                    'item_category' => $course->category->name ?? 'Online Courses',
                    'item_category2' => $course->type ?? 'recorded',
                    'price' => (float) $price,
                    'quantity' => 1
                ]
            ]
        ];

        return $this->sendGA4Event('view_item', $eventParams, $clientId);
    }

    /**
     * Send course enrollment event via server-side
     */
    public function sendServerSideCourseEnrollment($course, $studentId, $clientId = null)
    {
        if (!config('analytics.ga4.events.course_enrollment', true)) {
            return false;
        }

        $eventParams = [
            'course_id' => (string) $course->id,
            'course_name' => $course->title,
            'course_category' => $course->category->name ?? 'Online Courses',
            'course_type' => $course->type ?? 'recorded',
            'student_id' => (string) $studentId,
            'enrollment_date' => now()->toISOString()
        ];

        return $this->sendGA4Event('course_enrollment', $eventParams, $clientId);
    }

    /**
     * Generate a client ID for server-side events
     */
    private function generateClientId()
    {
        return Str::uuid()->toString();
    }

    /**
     * Get client ID from request or session
     */
    public function getClientId()
    {
        // Try to get from session first
        if (session()->has('ga4_client_id')) {
            return session('ga4_client_id');
        }

        // Try to get from cookie
        if (request()->hasCookie('_ga')) {
            $gaCookie = request()->cookie('_ga');
            // GA cookie format: GA1.2.clientId
            $parts = explode('.', $gaCookie);
            if (count($parts) >= 3) {
                $clientId = $parts[2] . '.' . ($parts[3] ?? time());
                session(['ga4_client_id' => $clientId]);
                return $clientId;
            }
        }

        // Generate new client ID
        $clientId = $this->generateClientId();
        session(['ga4_client_id' => $clientId]);
        
        return $clientId;
    }

    /**
     * Send purchase event via server-side (alias for sendServerSidePurchase)
     */
    public function sendPurchaseEvent(Order $order, $clientId = null)
    {
        return $this->sendServerSidePurchase($order, $clientId);
    }

    /**
     * Send subscription purchase event via server-side
     */
    public function sendSubscriptionPurchaseEvent($plan, $amount, $transactionId, $clientId = null)
    {
        if (!config('analytics.ga4.ecommerce.track_purchases', true)) {
            return false;
        }

        $eventParams = [
            'currency' => 'BDT',
            'transaction_id' => $transactionId,
            'value' => (float) $amount,
            'tax' => 0.0,
            'shipping' => 0.0,
            'items' => [
                [
                    'item_id' => 'subscription_' . $plan->id,
                    'item_name' => $plan->name . ' Subscription',
                    'affiliation' => 'E-Learning Platform',
                    'item_brand' => 'Subscription Service',
                    'item_category' => 'Subscription',
                    'item_category2' => $plan->type ?? 'monthly',
                    'item_category3' => 'subscription',
                    'price' => (float) $amount,
                    'quantity' => 1
                ]
            ]
        ];

        return $this->sendGA4Event('purchase', $eventParams, $clientId);
    }

    /**
     * Send bundle purchase event via server-side
     */
    public function sendBundlePurchaseEvent($bundle, $amount, $transactionId, $clientId = null)
    {
        if (!config('analytics.ga4.ecommerce.track_purchases', true)) {
            return false;
        }

        $items = [];
        foreach ($bundle->courses as $index => $course) {
            $items[] = [
                'item_id' => (string) $course->id,
                'item_name' => $course->title,
                'affiliation' => 'E-Learning Platform',
                'item_brand' => 'Course Provider',
                'item_category' => 'Course Bundle',
                'item_category2' => $course->category->name ?? 'Online Courses',
                'item_category3' => 'bundle',
                'price' => (float) ($course->price ?? 0),
                'quantity' => 1,
                'index' => $index
            ];
        }

        $eventParams = [
            'currency' => 'BDT',
            'transaction_id' => $transactionId,
            'value' => (float) $amount,
            'tax' => 0.0,
            'shipping' => 0.0,
            'items' => $items
        ];

        return $this->sendGA4Event('purchase', $eventParams, $clientId);
    }

    /**
     * Send popup form submission event via server-side
     */
    public function sendPopupFormSubmissionEvent($popup, $leadData, $pageData = [], $clientId = null)
    {
        if (!config('analytics.ga4.custom_events.popup_form_submission', true)) {
            return false;
        }

        $eventParams = [
            'popup_id' => (string) $popup->id,
            'popup_title' => $popup->title,
            'form_source' => 'popup',
            'lead_name' => $leadData['name'] ?? '',
            'lead_email' => $leadData['email'] ?? '',
            'lead_phone' => $leadData['whatsapp_number'] ?? '',
            'page_url' => $pageData['page_url'] ?? request()->url(),
            'page_title' => $pageData['page_title'] ?? '',
            'page_type' => $pageData['page_type'] ?? 'unknown',
            'referrer' => $pageData['referrer'] ?? request()->header('referer', ''),
            'user_agent' => request()->userAgent(),
            'ip_address' => request()->ip(),
            'submission_timestamp' => now()->toISOString()
        ];

        // Add course information if available
        if (isset($pageData['course_id']) && $pageData['course_id']) {
            $eventParams['course_id'] = (string) $pageData['course_id'];
        }
        if (isset($pageData['course_name']) && $pageData['course_name']) {
            $eventParams['course_name'] = $pageData['course_name'];
        }

        // Add landing page information if available
        if (isset($pageData['landing_page_slug']) && $pageData['landing_page_slug']) {
            $eventParams['landing_page_slug'] = $pageData['landing_page_slug'];
        }

        // Add UTM parameters if available
        if (isset($pageData['utm_source']) && $pageData['utm_source']) {
            $eventParams['utm_source'] = $pageData['utm_source'];
        }
        if (isset($pageData['utm_medium']) && $pageData['utm_medium']) {
            $eventParams['utm_medium'] = $pageData['utm_medium'];
        }
        if (isset($pageData['utm_campaign']) && $pageData['utm_campaign']) {
            $eventParams['utm_campaign'] = $pageData['utm_campaign'];
        }

        return $this->sendGA4Event('popup_form_submission', $eventParams, $clientId);
    }

    /**
     * Send landing page lead form submission event via server-side
     */
    public function sendLandingLeadFormSubmissionEvent($page, $leadData, $pageData = [], $clientId = null)
    {
        if (!config('analytics.ga4.custom_events.landing_lead_form_submission', true)) {
            return false;
        }

        $eventParams = [
            'landing_page_id' => (string) $page->id,
            'landing_page_slug' => $page->slug,
            'landing_page_title' => $page->custom_title ?? $page->course->title,
            'form_source' => 'landing_page',
            'lead_name' => $leadData['name'] ?? '',
            'lead_email' => $leadData['email'] ?? '',
            'lead_phone' => $leadData['whatsapp_number'] ?? '',
            'course_id' => (string) $page->course_id,
            'course_name' => $page->course->title ?? '',
            'course_category' => $page->course->category->name ?? 'Online Courses',
            'page_url' => $pageData['page_url'] ?? request()->url(),
            'page_title' => $pageData['page_title'] ?? '',
            'page_type' => 'landing_page',
            'referrer' => $pageData['referrer'] ?? request()->header('referer', ''),
            'user_agent' => request()->userAgent(),
            'ip_address' => request()->ip(),
            'submission_timestamp' => now()->toISOString()
        ];

        // Add UTM parameters if available
        if (isset($pageData['utm_source']) && $pageData['utm_source']) {
            $eventParams['utm_source'] = $pageData['utm_source'];
        }
        if (isset($pageData['utm_medium']) && $pageData['utm_medium']) {
            $eventParams['utm_medium'] = $pageData['utm_medium'];
        }
        if (isset($pageData['utm_campaign']) && $pageData['utm_campaign']) {
            $eventParams['utm_campaign'] = $pageData['utm_campaign'];
        }
        if (isset($pageData['utm_term']) && $pageData['utm_term']) {
            $eventParams['utm_term'] = $pageData['utm_term'];
        }
        if (isset($pageData['utm_content']) && $pageData['utm_content']) {
            $eventParams['utm_content'] = $pageData['utm_content'];
        }

        return $this->sendGA4Event('landing_lead_form_submission', $eventParams, $clientId);
    }

    /**
     * Check if GA4 tracking is enabled
     */
    public function isEnabled()
    {
        return config('analytics.ga4.enabled', true) && 
               config('analytics.ga4.measurement_id') && 
               config('analytics.ga4.gtm_container_id');
    }
}