<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\StockCount;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<StockCount> */
class StockCountFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'counted_at' => now(),
        ];
    }
}