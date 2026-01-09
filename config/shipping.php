<?php

return [
     'default_sender_address_line' => env('DEFAULT_SENDER_ADDRESS_LINE', 'Adresse de la rue par défaut'),
    // Définition des profils de colis (utilisés par Article)
    'package_profiles' => [
        'small' => [
            'label' => 'Petit (Ex: livre, petit vêtement)',
            'length_cm' => 20,
            'width_cm' => 15,
            'height_cm' => 5,
            'weight_kg' => 0.5,
        ],
        'medium' => [
            'label' => 'Moyen (Ex: chaussures, petit appareil)',
            'length_cm' => 30,
            'width_cm' => 20,
            'height_cm' => 10,
            'weight_kg' => 2,
        ],
        'large' => [
            'label' => 'Grand (Ex: console, manteau)',
            'length_cm' => 40,
            'width_cm' => 30,
            'height_cm' => 20,
            'weight_kg' => 5,
        ],
        'xlarge' => [
            'label' => 'Très Grand (Ex: écran, gros vêtement)',
            'length_cm' => 60,
            'width_cm' => 40,
            'height_cm' => 30,
            'weight_kg' => 10,
        ],
   
    ],
];