<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Article;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{


    public function definition(): array
    {
        return [
            'article_id' => Article::factory(),
            'offer_id' => null,
            'user_id' => User::factory(), // L'acheteur
            'seller_id' => function (array $attributes) {
                return Article::find($attributes['article_id'])->user_id;
            },
            'total_amount' => $this->faker->randomFloat(2, 20, 500),
            'status' => 'paid', // paid, shipped, delivered, cancelled
            'has_dispute' => 0, // tinyint(1)
            'transaction_id' => 'pi_' . Str::random(24), // Souvent lié au payment_intent_id
        ];
    }

    /**
     * État spécifique pour une commande avec litige actif
     */
    public function inDispute(): static
    {
        return $this->state(fn (array $attributes) => [
            'has_dispute' => 1,
            'status' => 'shipped', // Le litige arrive souvent après l'envoi
        ]);
    }
}