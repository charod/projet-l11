<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\City;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
  public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(3),
            // Enum state : neuf, occasion, pour_pieces_ou_hs, etc.
            'state' => $this->faker->randomElement(['neuf', 'occasion', 'pour_pieces_ou_hs']),
            'price' => $this->faker->randomFloat(2, 5, 1000), // decimal(10,2)
            'package_size_profile' => $this->faker->randomElement(['small', 'medium', 'large']),
            'is_sold' => 0, // tinyint(1)
            // Enum status : available, pending_payment, sold, shipped...
            'status' => 'available',
            'telephone' => $this->faker->numerify('0#########'),
            'email' => $this->faker->safeEmail(),
            
            // Relations (Clés étrangères)
            'city_id' => City::exists() ? City::inRandomOrder()->first()->id : 1,
            'category_id' => Category::exists() ? Category::inRandomOrder()->first()->id : 1,
            'user_id' => User::factory(), // Crée un nouvel utilisateur par défaut
            
            // Flags Marketing
            'is_featured' => 0,
            'featured_until' => null,
            'is_urgent' => 0,
            'urgent_until' => null,
            
            // Enum type_remise : main_propre, livraison
            'type_remise' => $this->faker->randomElement(['main_propre', 'livraison']),
            
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
    public function sold(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_sold' => 1,
            'status' => 'sold',
        ]);
    }
    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_urgent' => 1,
            'urgent_until' => now()->addDays(7),
        ]);
    }
}
