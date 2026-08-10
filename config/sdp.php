<?php
declare(strict_types=1);

/** The carrier-billing SDP (Service Delivery Platform) integration — vendor-agnostic by design. */
return [
    'driver'     => env('SDP_DRIVER', 'mock'),
    'base_url'   => rtrim((string) env('SDP_BASE_URL', ''), '/'),
    'app_id'     => env('SDP_APP_ID'),
    'app_key'    => env('SDP_APP_KEY'),
    'app_secret' => env('SDP_APP_SECRET'),
    'password'   => env('SDP_PASSWORD'),
    'product_id' => env('SDP_PRODUCT_ID'),
    'amount'     => (float) env('SDP_DAILY_AMOUNT', 2.78),
    'currency'   => env('SDP_CURRENCY', 'BDT'),
    'timeout'    => (int) env('SDP_TIMEOUT', 15),
    'webhook'    => [
        'secret' => env('SDP_WEBHOOK_SECRET'),
        'ips'    => array_values(array_filter(array_map('trim', explode(',', (string) env('SDP_WEBHOOK_IPS'))))),
    ],
    'sms' => [
        'shortcode' => env('SDP_SHORTCODE', '16216'),
        'stop_word' => env('SDP_STOP_KEYWORD', 'STOP'),
    ],
    'grace_hours'  => (int) env('SUB_GRACE_HOURS', 48),
    'period_hours' => (int) env('SUB_PERIOD_HOURS', 24),
];
