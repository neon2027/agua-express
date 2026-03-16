<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'type' => fake()->randomElement(['gallon', 'jug', 'refill']),
            'size_label' => fake()->randomElement(['5L', '10L', '20L']),
            'price' => fake()->randomFloat(2, 25, 200),
            'is_available' => true,
        ];
    }
}
