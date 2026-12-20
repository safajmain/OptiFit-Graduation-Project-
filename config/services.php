
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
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

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

    'cloudinary' => [
        'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
        'api_key' => env('CLOUDINARY_API_KEY'),
        'api_secret' => env('CLOUDINARY_API_SECRET'),
    ],

    'gym_recommendation' => [
        'url' => env(
            'GYM_RECOMMENDATION_URL',
            'http://127.0.0.1:5001'
        ),
        'timeout' => env('GYM_RECOMMENDATION_TIMEOUT', 90),
        'token' => env('GYM_RECOMMENDATION_TOKEN'),
    ],

    // Shaker & Nada AI
    'shaker_nada' => [
        'url' => env('SHAKER_NADA_URL', 'http://127.0.0.1:8000'),
        'internal_token' => env('SHAKER_NADA_INTERNAL_TOKEN'),
        'timeout' => env('SHAKER_NADA_TIMEOUT', 30),
    ],

    'cron' => [
        'secret' => env('CRON_SECRET'),
    ],

];
