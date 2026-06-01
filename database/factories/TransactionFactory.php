<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TransactionFactory extends Factory
{
    

    public function definition(): array
    {
        $articlePrice = $this->faker->numberBetween(1000, 50000); // En centimes pour coller à Stripe
        $shippingPrice = 490;
        $serviceFee = 99;

        return [
            'payment_intent_id' => 'pi_' . Str::random(24),
            'article_id' => Article::factory(),
            'offer_id' => null,
            'buyer_id' => User::factory(),
            'seller_id' => User::factory(),
            'amount' => ($articlePrice + $shippingPrice + $serviceFee) / 100, // decimal(10,2)
            'article_price' => $articlePrice, // int(11)
            'validation_code' => strtoupper(Str::random(6)),
            'transfer_id' => null,
            'transfer_amount' => null,
            'status' => 'pending',
            'shipping_method' => 'Mondial Relay',
            'boxtal_offer_id' => Str::random(10),
            'shipping_price' => $shippingPrice,
            'shipping_address' => $this->faker->streetAddress(),
            'shipping_city' => $this->faker->city(),
            'shipping_postal_code' => $this->faker->postcode(),
            'shipping_country' => 'FR',
            'service_fee' => $serviceFee,
        ];
    }

    public function succeeded(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'succeeded',
            'transfer_id' => 'tr_' . Str::random(24),
            'transfer_amount' => $attributes['amount'] * 0.9, // Simulation commission
        ]);
    }
}