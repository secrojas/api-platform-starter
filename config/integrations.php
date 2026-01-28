<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Use Mock Services
    |--------------------------------------------------------------------------
    |
    | When enabled, mock implementations will be used instead of real external
    | service integrations. This is useful for local development and testing.
    |
    */
    'use_mocks' => env('USE_MOCK_SERVICES', true),

    /*
    |--------------------------------------------------------------------------
    | External User Service
    |--------------------------------------------------------------------------
    |
    | Configuration for the external user service integration.
    |
    */
    'external_user' => [
        'url' => env('EXTERNAL_USER_SERVICE_URL', 'https://api.external.com'),
        'key' => env('EXTERNAL_USER_SERVICE_KEY', ''),
        'timeout' => env('EXTERNAL_USER_SERVICE_TIMEOUT', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Notification Service
    |--------------------------------------------------------------------------
    |
    | Configuration for the notification service integration.
    |
    */
    'notification' => [
        'url' => env('NOTIFICATION_SERVICE_URL', 'https://notifications.external.com'),
        'key' => env('NOTIFICATION_SERVICE_KEY', ''),
        'timeout' => env('NOTIFICATION_SERVICE_TIMEOUT', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Service
    |--------------------------------------------------------------------------
    |
    | Configuration for the payment service integration.
    |
    */
    'payment' => [
        'url' => env('PAYMENT_SERVICE_URL', 'https://payments.external.com'),
        'key' => env('PAYMENT_SERVICE_KEY', ''),
        'timeout' => env('PAYMENT_SERVICE_TIMEOUT', 30),
    ],
];
