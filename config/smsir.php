<?php

return [
    'base_url' => env('SMSIR_BASE_URL', 'https://api.sms.ir'),

    'api_key'    => env('SMSIR_API_KEY'),
    'secret_key' => env('SMSIR_SECRET_KEY'),

    'timeout' => 15,
    'retry'   => 3,

    'endpoints' => [
        'token' => '/api/Token',
        'send'  => '/api/v1/Send',
        'verify'=> '/api/v1/Send/Verify',
    ],
];
