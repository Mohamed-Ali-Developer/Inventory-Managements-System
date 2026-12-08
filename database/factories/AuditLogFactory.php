<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AuditLog> */
class AuditLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'action' => fake()->word(),
            'table_name' => fake()->word(),
            'record_id' => fake()->numberBetween(1, 1000),
            'old_values' => null,
            'new_values' => null,
            'created_at' => now(),
        ];
    }
}