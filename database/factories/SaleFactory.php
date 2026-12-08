<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Sale> */
class SaleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'customer_id' => Customer::factory(),
            'sale_date' => now(),
            'total' => fake()->randomFloat(2, 0, 10000),
            'note' => null,
        ];
    }
}