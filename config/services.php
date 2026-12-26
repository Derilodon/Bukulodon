<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'openlibrary' => [
        'base_url' => env('OPEN_LIBRARY_BASE_URL', 'https://openlibrary.org'),
        'covers_url' => env('OPEN_LIBRARY_COVERS_URL', 'https://covers.openlibrary.org'),
        'user_agent' => env('OPEN_LIBRARY_USER_AGENT', 'Bukulodon/1.0 (local development)'),
        'timeout' => (int) env('OPEN_LIBRARY_TIMEOUT', 10),
        'retry_times' => (int) env('OPEN_LIBRARY_RETRY_TIMES', 2),
        'retry_sleep_ms' => (int) env('OPEN_LIBRARY_RETRY_SLEEP_MS', 300),
        'cache_ttl' => [
            'search' => (int) env('OPEN_LIBRARY_SEARCH_CACHE_TTL', 900),
            'work' => (int) env('OPEN_LIBRARY_WORK_CACHE_TTL', 21600),
            'author' => (int) env('OPEN_LIBRARY_AUTHOR_CACHE_TTL', 86400),
        ],
    ],

];
