<?php

namespace Database\Factories;

use App\Models\DamageRecord;
use App\Models\Employee;
use App\Models\MedicineBatch;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<DamageRecord> */
class DamageRecordFactory extends Factory
{
    public function definition(): array
    {
        return [
            'batch_id' => MedicineBatch::factory(),
            'employee_id' => Employee::factory(),
            'count_item_id' => null,
            'quantity' => fake()->numberBetween(1, 100),
            'reason' => fake()->randomElement(['broken', 'expired', 'wrong_storage_temperature', 'lost', 'other']),
            'recorded_at' => now(),
        ];
    }
}