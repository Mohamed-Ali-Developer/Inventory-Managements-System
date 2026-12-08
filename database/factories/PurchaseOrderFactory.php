<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Medicine;
use App\Models\OrderAlert;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PurchaseOrder> */
class PurchaseOrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'medicine_id' => Medicine::factory(),
            'alert_id' => OrderAlert::factory(),
            'quantity' => fake()->numberBetween(1, 1000),
            'supplier_id' => Supplier::factory(),
            'created_by' => Employee::factory(),
            'approved_by' => null,
            'approved_at' => null,
            'status' => 'pending',
        ];
    }
}