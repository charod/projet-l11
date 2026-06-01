<?php

return [
    'title' => 'OkazDuCoin respecte votre vie privée',
    'intro' => 'Pour rendre votre expérience sur OkazDuCoin la plus agréable possible, nous utilisons des cookies pour assurer le bon fonctionnement du site et analyser notre audience.',
    'link' => 'Consultez notre <a href=":url" class="text-decoration-underline">politique de confidentialité</a> pour en savoir plus.',

    'essentials' => 'Cookies essentiels uniquement',
    'all' => 'Tout accepter',
    'customize' => 'Personnaliser mes choix',
    'manage' => 'Gérer les cookies',
    'details' => [
        'more' => 'Voir le détail',
        'less' => 'Masquer le détail',
    ],
    'save' => 'Enregistrer mes préférences',
    'cookie' => 'Cookie',
    'purpose' => 'Usage',
    'duration' => 'Durée de conservation',
    'year' => 'an|ans',
    'day' => 'jour|jours',
    'hour' => 'heure|heures',
    'minute' => 'minute|minutes',

    'categories' => [
        'essentials' => [
            'title' => 'Fonctionnement (Obligatoire)',
            'description' => 'Ces cookies sont indispensables pour vous connecter à votre compte, sécuriser vos transactions et garantir la stabilité d\'OkazDuCoin.',
        ],
        'analytics' => [
            'title' => 'Statistiques et Audience',
            'description' => 'Nous aide à comprendre comment vous utilisez le site (quelles pages vous visitez, quels objets vous intéressent) afin d\'améliorer nos services.',
        ],
        'optional' => [
            'title' => 'Préférences utilisateur',
            'description' => 'Permet de mémoriser vos filtres de recherche ou vos préférences d\'affichage pour vos prochaines visites.',
        ],
    ],

    'defaults' => [
        'consent' => 'Mémorise vos choix en matière de cookies pour ne pas vous reposer la question.',
        'session' => 'Permet de maintenir votre connexion active pendant que vous naviguez.',
        'csrf' => 'Sécurité : empêche des tiers de soumettre des formulaires à votre insu.',
        '_ga' => 'Google Analytics : Distingue les utilisateurs de manière anonyme.',
        '_ga_ID' => 'Google Analytics : Maintient l\'état de votre session actuelle.',
        '_gid' => 'Google Analytics : Utilisé pour identifier un visiteur sur 24h.',
        '_gat' => 'Google Analytics : Limite le nombre de requêtes pour ne pas ralentir le site.',
    ],
];