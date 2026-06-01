<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'username' => $this->faker->unique()->userName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password'), // Toujours hasher pour éviter les erreurs d'auth
            'phone' => $this->faker->phoneNumber(),
            
            // Adresse et localisation
            'address_line1' => $this->faker->streetAddress(),
            'address_line2' => $this->faker->secondaryAddress(),
            'city_name' => $this->faker->city(),
            'postal_code' => $this->faker->postcode(),
            'country_code' => 'FR', // Par défaut selon ta structure
            
            // Statuts et types
            'profile_type' => 'particulier', // Valeur par défaut
            'is_kyc_verified' => 0,
            'is_admin' => 0,
            'is_banned' => 0,
            'banned_reason' => null,
            
            // Stripe et Paiements
            'stripe_account_id' => null,
            'stripe_id' => 'cus_' . Str::random(14),
            'pm_type' => 'visa',
            'pm_last_four' => '4242',
            
            // Social Auth (Optionnel)
            'provider' => null,
            'provider_id' => null,
            
            // Sécurité et divers
            'avatar' => null,
            'email_verified_at' => now(),
            'last_seen' => now(),
            'remember_token' => Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * État : Utilisateur Administrateur
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_admin' => 1,
            'profile_type' => 'professionnel',
        ]);
    }

    /**
     * État : Utilisateur vérifié par Stripe (KYC)
     */
    public function kycVerified(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_kyc_verified' => 1,
            'stripe_account_id' => 'acct_' . Str::random(16),
        ]);
    }

    /**
     * État : Utilisateur banni
     */
    public function banned(string $reason = 'Violation des CGU'): static
    {
        return $this->state(fn (array $attributes) => [
            'is_banned' => 1,
            'banned_reason' => $reason,
        ]);
    }
}