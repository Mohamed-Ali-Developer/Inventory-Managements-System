<?php

namespace Database\Factories;

use App\Models\MedicineBatch;
use App\Models\StockCount;
use App\Models\StockCountItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<StockCountItem> */
class StockCountItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'count_id' => StockCount::factory(),
            'batch_id' => MedicineBatch::factory(),
            'system_quantity' => fake()->numberBetween(0, 1000),
            'actual_quantity' => fake()->numberBetween(0, 1000),
            'status' => 'pending',
            'approved_by' => null,
            'approved_at' => null,
        ];
    }
}