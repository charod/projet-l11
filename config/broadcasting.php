<?php

return [

    'default' => env('BROADCAST_DRIVER', 'pusher'),

    'connections' => [

        'pusher' => [
            'driver' => 'pusher',
            'key' => env('PUSHER_APP_KEY'),
            'secret' => env('PUSHER_APP_SECRET'),
            'app_id' => env('PUSHER_APP_ID'),
            'options' => [
                'cluster' => env('PUSHER_APP_CLUSTER', 'mt1'),
                'useTLS' => env('VITE_PUSHER_SCHEME', 'https') === 'https',
                'host' => env('PUSHER_HOST', "ws-" . env('PUSHER_APP_CLUSTER') . ".pusher.com"),
                'port' => env('PUSHER_PORT', 80), // HTTP = 80
                'scheme' => env('VITE_PUSHER_SCHEME', 'http'),
            ],
        ],

        'log' => [
            'driver' => 'log',
        ],

        'null' => [
            'driver' => 'null',
        ],

    ],

];
