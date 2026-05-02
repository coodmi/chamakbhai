<?php

return [
    'ga4' => [
        'measurement_id' => env('GA4_MEASUREMENT_ID'),
        'gtm_container_id' => env('GTM_CONTAINER_ID'),
        'debug_mode' => env('GA4_DEBUG_MODE', false),
        'enabled' => env('GA4_TRACKING_ENABLED', true),
        'api_secret' => env('GA4_API_SECRET'),
        
        // Ecommerce settings
        'ecommerce' => [
            'currency' => env('GA4_DEFAULT_CURRENCY', 'BDT'),
            'track_purchases' => env('GA4_TRACK_PURCHASES', true),
            'track_checkout' => env('GA4_TRACK_CHECKOUT', true),
            'track_view_item' => env('GA4_TRACK_VIEW_ITEM', true),
        ],
        
        // Event settings
        'events' => [
            'course_view' => env('GA4_TRACK_COURSE_VIEW', true),
            'course_enrollment' => env('GA4_TRACK_ENROLLMENT', true),
            'video_play' => env('GA4_TRACK_VIDEO_PLAY', true),
            'quiz_completion' => env('GA4_TRACK_QUIZ', true),
        ],
        
        // Custom Events settings
        'custom_events' => [
            'popup_form_submission' => env('GA4_TRACK_POPUP_FORM_SUBMISSION', true),
            'landing_lead_form_submission' => env('GA4_TRACK_LANDING_LEAD_FORM_SUBMISSION', true),
        ]
    ],
    
    // Other analytics providers
    'facebook_pixel' => [
        'id' => env('FACEBOOK_PIXEL_ID'),
        'enabled' => env('FACEBOOK_PIXEL_ENABLED', false),
    ],
    
    'google_ads' => [
        'conversion_id' => env('GOOGLE_ADS_CONVERSION_ID'),
        'enabled' => env('GOOGLE_ADS_ENABLED', false),
    ]
];