<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Utilisateur Banni
        User::create([
            'name'              => 'Utilisateur Banni',
            'username'          => 'user_banni',
            'email'             => 'banned@test.com',
            'password'          => Hash::make('password123'),
            'phone'             => '0601020304', // Ajouté
            'address_line1'     => '10 Rue du Test',
            'city_name'         => 'Paris',
            'postal_code'       => '75001',
            'country_code'      => 'FR',
            'profile_type'      => 'particulier',
            'is_kyc_verified'   => 0,
            'is_admin'          => 0,
            'is_banned'         => true,
            'banned_reason'     => 'Tentatives répétées de vente d’animaux.',
            'email_verified_at' => now(),
        ]);

        // 2. Utilisateur Standard
        User::create([
            'name'              => 'Jean Dupont',
            'username'          => 'jean_dupont',
            'email'             => 'user@test.com',
            'password'          => Hash::make('password123'),
            'phone'             => '0605060708', // Ajouté
            'address_line1'     => '20 Avenue des Champs',
            'city_name'         => 'Lyon',
            'postal_code'       => '69001',
            'country_code'      => 'FR',
            'profile_type'      => 'particulier',
            'is_kyc_verified'   => 1,
            'is_admin'          => 0,
            'is_banned'         => false,
            'email_verified_at' => now(),
        ]);
        
        $this->command->info('UserSeeder : 2 utilisateurs créés avec succès.');
    }
}