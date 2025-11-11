<?php

return [
    'stripe' => [
        'public_key' => env('STRIPE_PUBLIC_KEY'),
        'secret_key' => env('STRIPE_SECRET_KEY'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
    ],

    'payment_methods' => [
        'card' => [
            'enabled' => true,
            'instant_verification' => true,
        ],
        'ewallet' => [
            'enabled' => true,
            'instant_verification' => false,
        ],
        'bank_transfer' => [
            'enabled' => true,
            'instant_verification' => false,
        ],
        'installment' => [
            'enabled' => true,
            'instant_verification' => false,
        ],
    ],

    'verification_timeout' => 3600, // 1 hour in seconds
    'max_retry_attempts' => 3,
    'webhook_timeout' => 300, // 5 minutes
];
