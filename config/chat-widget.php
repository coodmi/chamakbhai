<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Chat Widget Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for the floating chat widget.
    | Update these values with your actual contact information.
    |
    */

    'enabled' => env('CHAT_WIDGET_ENABLED', true),

    'contacts' => [
        'whatsapp' => [
            'enabled' => env('WHATSAPP_ENABLED', true),
            'phone' => env('WHATSAPP_PHONE', '+8801234567890'),
            'message' => env('WHATSAPP_MESSAGE', 'Hello! I need help with your courses.'),
        ],

        'telegram' => [
            'enabled' => env('TELEGRAM_ENABLED', true),
            'username' => env('TELEGRAM_USERNAME', 'your_telegram_username'),
            'channel' => env('TELEGRAM_CHANNEL', null), // Use either username or channel
        ],

        'messenger' => [
            'enabled' => env('MESSENGER_ENABLED', true),
            'page_id' => env('MESSENGER_PAGE_ID', 'your_facebook_page_id'),
        ],
    ],

    'position' => [
        'bottom' => env('CHAT_WIDGET_BOTTOM', '80px'),
        'right' => env('CHAT_WIDGET_RIGHT', '20px'),
    ],

    'styling' => [
        'primary_color' => env('CHAT_WIDGET_PRIMARY_COLOR', '#9144ff'),
        'secondary_color' => env('CHAT_WIDGET_SECONDARY_COLOR', '#7c3aed'),
    ],
];
