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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook' => [
            'secret' => env('STRIPE_WEBHOOK_SECRET'),
            'tolerance' => 300, // 5 minutes
        ],
    ],    
 'boxtal_v1' => [
        'base_url' => env('BOXTAL_V1_BASE_URL'),
        'access_key' => env('BOXTAL_V1_ACCESS_KEY'),
        'secret_key' => env('BOXTAL_V1_SECRET_KEY'),
    ],

    'boxtal_auth' => [ // Nouvelle section
        'base_url' => env('BOXTAL_AUTH_BASE_URL'),
    ],

    'boxtal_v3' => [
        'base_url' => env('BOXTAL_V3_BASE_URL'),
        'access_key' => env('BOXTAL_V3_ACCESS_KEY'),
        'secret_key' => env('BOXTAL_V3_SECRET_KEY'),
        'webhook_secret' => env('BOXTAL_V3_WEBHOOK_SECRET'),
    ],

    'perspective' => [
        'key' => env('PERSPECTIVE_API_KEY'),
    ],    
    
    'pusher' => [
        'key' => env('PUSHER_APP_KEY'),
        'secret' => env('PUSHER_APP_SECRET'),
        'app_id' => env('PUSHER_APP_ID'),
        'options' => [
            'cluster' => env('PUSHER_APP_CLUSTER', 'mt1'),
            'useTLS' => env('VITE_PUSHER_SCHEME', 'https') === 'https',
        ],
    ],
'didit' => [
    'key' => env('DIDIT_API_KEY'),
    'base_url' => env('DIDIT_BASE_URL', 'https://api.didit.me/v2'),
    'workflows' => [
        'custom' => env('DIDIT_WORKFLOW_CUSTOM'),
        'age' => env('DIDIT_WORKFLOW_AGE'),
        'biometric' => env('DIDIT_WORKFLOW_BIOMETRIC'),
    ],
],

'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

    'facebook' => [
        'client_id' => env('FACEBOOK_CLIENT_ID'),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
        'redirect' => env('FACEBOOK_REDIRECT_URI'),
    ],

    'apple' => [
        'client_id' => env('APPLE_CLIENT_ID'),
        'client_secret' => env('APPLE_CLIENT_SECRET_KEY'), // Peut être le chemin du fichier .p8 ou le contenu
        'redirect' => env('APPLE_REDIRECT_URI'),
        'key_id' => env('APPLE_KEY_ID'),
        'team_id' => env('APPLE_TEAM_ID'),
    ],

   

];
