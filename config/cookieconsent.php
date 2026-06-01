<?php

use Illuminate\Support\Str;

return [

    'url' => [
        'domain' => null,
        'middleware' => [],
        'prefix' => 'cookie-consent',
    ],

    'cookie' => [
        'name' => Str::slug(env('APP_NAME', 'laravel'), '_').'_cookie_consent',
        'duration' => (60 * 24 * 365),
        'domain' => null,
    ],

    // Suppression de 'policy' => null, car 'cookie_policy_url' est utilisé dans le dialogue
    'cookie_policy_url' => '/politique-de-vie-privee', // Assurez-vous d'avoir une route pour cette URL

    'display_type' => 'dialog', // Le type de boîte de dialogue (banner, dialog, etc.)

    'google_analytics' => [
        'id' => env('GOOGLE_ANALYTICS_ID', ""),
        'anonymize_ip' => env('GOOGLE_ANALYTICS_ANONYMIZE_IP', true)
    ],

    // --- SECTION DES GROUPES DE COOKIES (TRÈS IMPORTANTE !) ---
    'categories' => [ 
          
        'essentials' => [
            'label' => 'Cookies essentiels',
            'description' => 'Ces cookies sont nécessaires au bon fonctionnement du site et ne peuvent pas être désactivés. Ils incluent, par exemple, les cookies de session et de sécurité.',
            'cookies' => [], 
        ],
        'analytics' => [
            'label' => 'Cookies d\'analyse',
            'description' => 'Ces cookies nous aident à comprendre comment les visiteurs interagissent avec le site, le nombre de visiteurs, d\'où viennent les visiteurs, et les pages qu\'ils visitent. Cela nous permet d\'améliorer le fonctionnement de notre site web.',
            'cookies' => [], 
        ],
        'marketing' => [
            'label' => 'Cookies marketing',
            'description' => 'Ces cookies sont utilisés pour suivre les visiteurs sur les sites web. Le but est d\'afficher des publicités pertinentes et attrayantes pour l\'utilisateur individuel et donc plus précieuses pour les éditeurs et les annonceurs tiers.',
            'cookies' => [], 
        ],
        'optional' => [
            'label' => 'Cookies de personnalisation',
            'description' => 'Ces cookies permettent d\'améliorer votre expérience sur le site, par exemple en mémorisant vos préférences d\'affichage.',
            'cookies' => [],
        ],
    ],

    // --- CONFIGURATION DES BOUTONS ---
    'accept_all_button' => true,
    'declinable' => true, // Permet à l'utilisateur de refuser
    'settings_button' => true, // Active le bouton "Customize" ou "Gérer les cookies"
];