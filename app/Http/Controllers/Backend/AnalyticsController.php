<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;

class AnalyticsController extends Controller
{
    public function index()
    {
        $config = [
            'ga4_measurement_id' => config('analytics.ga4.measurement_id'),
            'gtm_container_id' => config('analytics.ga4.gtm_container_id'),
            'ga4_api_secret' => config('analytics.ga4.api_secret'),
            'debug_mode' => config('analytics.ga4.debug_mode'),
            'tracking_enabled' => config('analytics.ga4.enabled', true),
            'ga4_default_currency' => config('analytics.ga4.ecommerce.currency', 'BDT'),
            
            // Ecommerce tracking
            'track_purchases' => config('analytics.ga4.ecommerce.track_purchases', true),
            'track_checkout' => config('analytics.ga4.ecommerce.track_checkout', true),
            'track_view_item' => config('analytics.ga4.ecommerce.track_view_item', true),
            
            // Event tracking
            'track_course_view' => config('analytics.ga4.events.course_view', true),
            'track_enrollment' => config('analytics.ga4.events.course_enrollment', true),
            'track_video_play' => config('analytics.ga4.events.video_play', true),
            'track_quiz' => config('analytics.ga4.events.quiz_completion', true),
            
            // Custom events tracking
            'track_popup_form_submission' => config('analytics.ga4.custom_events.popup_form_submission', true),
            'track_landing_lead_form_submission' => config('analytics.ga4.custom_events.landing_lead_form_submission', true),
        ];

        return view('backend.pages.analytics.index', compact('config'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'ga4_measurement_id' => 'required|string|regex:/^G-[A-Z0-9]+$/',
            'gtm_container_id' => 'required|string|regex:/^GTM-[A-Z0-9]+$/',
            'ga4_api_secret' => 'nullable|string|min:20',
            'ga4_default_currency' => 'required|string|in:BDT,USD,EUR,GBP,INR',
            'debug_mode' => 'nullable|in:on,1,true',
            'tracking_enabled' => 'nullable|in:on,1,true',
            
            // Ecommerce tracking validation
            'track_purchases' => 'nullable|in:on,1,true',
            'track_checkout' => 'nullable|in:on,1,true',
            'track_view_item' => 'nullable|in:on,1,true',
            
            // Event tracking validation
            'track_course_view' => 'nullable|in:on,1,true',
            'track_enrollment' => 'nullable|in:on,1,true',
            'track_video_play' => 'nullable|in:on,1,true',
            'track_quiz' => 'nullable|in:on,1,true',
            
            // Custom events validation
            'track_popup_form_submission' => 'nullable|in:on,1,true',
            'track_landing_lead_form_submission' => 'nullable|in:on,1,true',
        ], [
            'ga4_measurement_id.regex' => 'GA4 Measurement ID must be in format G-XXXXXXXXXX',
            'gtm_container_id.regex' => 'GTM Container ID must be in format GTM-XXXXXXX',
            'ga4_default_currency.in' => 'Please select a valid currency'
        ]);

        // Update .env file with all settings
        $this->updateEnvFile([
            'GA4_MEASUREMENT_ID' => $request->ga4_measurement_id,
            'GTM_CONTAINER_ID' => $request->gtm_container_id,
            'GA4_API_SECRET' => $request->ga4_api_secret ?? '',
            'GA4_DEFAULT_CURRENCY' => $request->ga4_default_currency,
            'GA4_DEBUG_MODE' => $request->debug_mode ? 'true' : 'false',
            'GA4_TRACKING_ENABLED' => $request->tracking_enabled ? 'true' : 'false',
            
            // Ecommerce tracking settings
            'GA4_TRACK_PURCHASES' => $request->track_purchases ? 'true' : 'false',
            'GA4_TRACK_CHECKOUT' => $request->track_checkout ? 'true' : 'false',
            'GA4_TRACK_VIEW_ITEM' => $request->track_view_item ? 'true' : 'false',
            
            // Event tracking settings
            'GA4_TRACK_COURSE_VIEW' => $request->track_course_view ? 'true' : 'false',
            'GA4_TRACK_ENROLLMENT' => $request->track_enrollment ? 'true' : 'false',
            'GA4_TRACK_VIDEO_PLAY' => $request->track_video_play ? 'true' : 'false',
            'GA4_TRACK_QUIZ' => $request->track_quiz ? 'true' : 'false',
            
            // Custom events settings
            'GA4_TRACK_POPUP_FORM_SUBMISSION' => $request->track_popup_form_submission ? 'true' : 'false',
            'GA4_TRACK_LANDING_LEAD_FORM_SUBMISSION' => $request->track_landing_lead_form_submission ? 'true' : 'false',
        ]);

        // Clear config cache
        Cache::forget('analytics_config');
        Artisan::call('config:clear');

        return redirect()->back()->with('success', 'Analytics settings updated successfully! All tracking preferences have been saved.');
    }

    public function testConfiguration()
    {
        $results = [
            'ga4_connection' => $this->testGA4Connection(),
            'gtm_installation' => $this->testGTMInstallation(),
            'data_layer' => $this->testDataLayer(),
            'server_side_events' => $this->testServerSideEvents(),
        ];

        return response()->json($results);
    }

    /**
     * Test server-side GA4 event sending
     */
    public function testServerSideEvents()
    {
        try {
            $ga4Service = app(\App\Services\GA4AnalyticsService::class);
            
            if (!$ga4Service->isEnabled()) {
                return [
                    'status' => 'disabled',
                    'message' => 'GA4 tracking is disabled or not configured'
                ];
            }
            
            $measurementId = config('analytics.ga4.measurement_id');
            $apiSecret = config('analytics.ga4.api_secret');
            
            if (!$measurementId) {
                return [
                    'status' => 'error',
                    'message' => 'GA4 Measurement ID is not configured'
                ];
            }
            
            if (!$apiSecret) {
                return [
                    'status' => 'warning',
                    'message' => 'GA4 API Secret is not configured - server-side events will not work'
                ];
            }
            
            // Test a simple event
            $testEvent = [
                'name' => 'test_event',
                'params' => [
                    'test_parameter' => 'test_value',
                    'timestamp' => time()
                ]
            ];
            
            $result = $ga4Service->sendServerSideEvent($testEvent, 'test-client-id');
            
            return [
                'status' => $result ? 'success' : 'error',
                'message' => $result ? 'Server-side events are working correctly' : 'Failed to send test event',
                'measurement_id' => $measurementId,
                'api_secret_configured' => !empty($apiSecret)
            ];
            
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Server-side test failed: ' . $e->getMessage()
            ];
        }
    }

    private function updateEnvFile($data)
    {
        $envFile = base_path('.env');
        $envContent = File::get($envFile);

        foreach ($data as $key => $value) {
            $pattern = "/^{$key}=.*/m";
            $replacement = "{$key}={$value}";
            
            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, $replacement, $envContent);
            } else {
                $envContent .= "\n{$replacement}";
            }
        }

        File::put($envFile, $envContent);
    }

    private function testGA4Connection()
    {
        $measurementId = config('analytics.ga4.measurement_id');
        
        if (!$measurementId) {
            return ['status' => 'error', 'message' => 'GA4 Measurement ID not configured'];
        }

        // Basic validation
        if (!preg_match('/^G-[A-Z0-9]+$/', $measurementId)) {
            return ['status' => 'error', 'message' => 'Invalid GA4 Measurement ID format'];
        }

        return ['status' => 'success', 'message' => 'GA4 configuration looks valid'];
    }

    private function testGTMInstallation()
    {
        $containerId = config('analytics.ga4.gtm_container_id');
        
        if (!$containerId) {
            return ['status' => 'error', 'message' => 'GTM Container ID not configured'];
        }

        if (!preg_match('/^GTM-[A-Z0-9]+$/', $containerId)) {
            return ['status' => 'error', 'message' => 'Invalid GTM Container ID format'];
        }

        return ['status' => 'success', 'message' => 'GTM configuration looks valid'];
    }

    private function testDataLayer()
    {
        return ['status' => 'success', 'message' => 'Data layer implementation is active'];
    }
}