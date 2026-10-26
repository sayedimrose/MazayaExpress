<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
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

    'ebay' => [
        'client_id' => env('EBAY_CLIENT_ID'),
        'client_secret' => env('EBAY_CLIENT_SECRET'),
    ],

    'msgat' => [
        'base_url' => env('MSGAT_BASE_URL', 'https://www.msegat.com/gw/sendsms.php'),
        'username' => env('MSGAT_USERNAME', ''),
        'api_key' => env('MSGAT_API_KEY', ''),
        'sender' => env('MSGAT_SENDER', 'Mazaya Food'),
        'enabled' => env('MSGAT_ENABLED', false),
    ],

    'moyasar' => [
        'publishable_key' => env('MOYASAR_PUBLISHABLE_KEY', ''),
        'secret_key' => env('MOYASAR_SECRET_KEY', ''),
        'mode' => env('MOYASAR_MODE', 'test'),
        'currency' => env('MOYASAR_CURRENCY', 'SAR'),
    ],

    /*
    | Firebase Cloud Messaging (mobile push). Drop the service-account JSON at
    | storage/app/firebase/service-account.json — FCM_CREDENTIALS can override
    | the path and FCM_PROJECT_ID the project id (otherwise read from the JSON).
    */
    'fcm' => [
        'credentials' => env('FCM_CREDENTIALS', ''),
        'project_id' => env('FCM_PROJECT_ID', ''),
    ],

];
