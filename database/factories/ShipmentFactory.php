<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Shipment;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Shipment> */
class ShipmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'supplier_id' => Supplier::factory(),
            'received_by' => Employee::factory(),
            'order_id' => null,
            'received_at' => now(),
        ];
    }
}