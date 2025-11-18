<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_email' => $this->faker->safeEmail(),
            'amount' => $this->faker->randomFloat(2, 10, 500), // price between 10.00 and 500.00
            'is_shipped' => $this->faker->boolean(30), // 30% chance of being true
        ];
    }
}
