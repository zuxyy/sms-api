<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Providers
    |--------------------------------------------------------------------------
    |
    | Map provider keys stored in `projects.provider` / `sms_messages.provider`
    | to provider classes. Adding a new provider should be a config change only.
    |
    */
    'providers' => [
        'fake' => \App\Sms\Providers\FakeSmsProvider::class,
        'eskiz' => \App\Sms\Providers\EskizProvider::class,
        'playmobile' => \App\Sms\Providers\PlaymobileProvider::class,
    ],

    'default_provider' => 'fake',

    /*
    |--------------------------------------------------------------------------
    | API limits
    |--------------------------------------------------------------------------
    */
    'rate_limit_per_minute' => (int) env('SMS_RATE_LIMIT_PER_MINUTE', 60),
    'max_phones_per_request' => (int) env('SMS_MAX_PHONES_PER_REQUEST', 100),

    /*
    |--------------------------------------------------------------------------
    | Provider HTTP settings (placeholders for real integrations)
    |--------------------------------------------------------------------------
    */
    'http_timeout_seconds' => (int) env('SMS_HTTP_TIMEOUT_SECONDS', 10),

    /*
    |--------------------------------------------------------------------------
    | API response exposure
    |--------------------------------------------------------------------------
    |
    | Prevent leaking provider internals / secrets in public API responses.
    |
    */
    'expose_message' => (bool) env('SMS_EXPOSE_MESSAGE', true),
    'expose_provider_response' => (bool) env('SMS_EXPOSE_PROVIDER_RESPONSE', false),
    'provider_response_mask_keys' => [
        'api_key',
        'apikey',
        'authorization',
        'bearer',
        'key',
        'password',
        'secret',
        'signature',
        'token',
    ],
];

