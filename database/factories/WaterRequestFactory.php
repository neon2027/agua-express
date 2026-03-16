<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\User;
use App\Models\WaterRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WaterRequest>
 */
class WaterRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'branch_id' => Branch::factory(),
            'delivery_address' => fake()->streetAddress().', '.fake()->city().', Albay',
            'quantity' => fake()->numberBetween(1, 10),
            'container_size' => fake()->randomElement(['5L', '10L', '20L']),
            'notes' => fake()->optional()->sentence(),
            'status' => fake()->randomElement(['pending', 'confirmed', 'delivering', 'delivered', 'cancelled']),
        ];
    }

    public function pending(): static
    {
        return $this->state(['status' => 'pending']);
    }

    public function delivered(): static
    {
        return $this->state(['status' => 'delivered']);
    }
}
