<?php

namespace Database\Factories;

use App\Models\Medicine;
use App\Models\OrderAlert;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrderAlert> */
class OrderAlertFactory extends Factory
{
    public function definition(): array
    {
        return [
            'medicine_id' => Medicine::factory(),
            'reason' => fake()->randomElement(['low_stock', 'rejected_sale']),
            'current_stock' => fake()->numberBetween(0, 100),
            'triggered_at' => now(),
            'acknowledged_by' => null,
            'acknowledged_at' => null,
        ];
    }
}