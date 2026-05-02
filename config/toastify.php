<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Toastify CDN links
    |--------------------------------------------------------------------------
    |
    | Here you may specify the CDN links for the toastify library.
    |
    */

    'cdn' => [
        'js' => 'https://unpkg.com/toastify-js@1.12.0/src/toastify.js',
        'css' => 'https://unpkg.com/toastify-js@1.12.0/src/toastify.css',
    ],

    /*
    |--------------------------------------------------------------------------
    | Toastify Toastifiers Options
    |--------------------------------------------------------------------------
    |
    | Here you may specify the toastifiers options for the toastify library.
    | Each toastifier will be available as a method in the Toastify facade.
    |
    */

    'toastifiers' => [
        'toast' => [
            'style' => [
                'color' => '#fff',
                'background' => '#182433',
            ],
        ],
        'error' => [
            'style' => [
                'color' => '#fff',
                'background' => "linear-gradient(to right, #FF512F 0%, #DD2476  51%, #FF512F  100%)",
            ],
        ],
        'success' => [
            'style' => [
                'color' => '#fff',
                'background' => "linear-gradient(to right, #00b09b, #96c93d)",
            ],
        ],
        'info' => [
            'style' => [
                'color' => '#fff',
                'background' => '#4299e1',
            ],
        ],
        'warning' => [
            'style' => [
                'color' => '#fff',
                'background' => '#f76707',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Toastify Default Options
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default options for the toastify library.
    |
    */

    'defaults' => [
        'gravity' => 'toastify-top',
        'position' => 'right',
    ],
];
