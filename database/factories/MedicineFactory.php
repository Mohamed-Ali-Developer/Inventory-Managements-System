<?php

namespace Database\Factories;

use App\Models\Medicine;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Medicine> */
class MedicineFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'is_controlled' => fake()->boolean(),
            'unit_price' => fake()->randomFloat(2, 0.5, 999),
            'reorder_level' => fake()->numberBetween(1, 100),
        ];
    }
}