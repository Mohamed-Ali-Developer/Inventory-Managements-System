<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Location;
use App\Models\MedicineBatch;
use App\Models\StockTransfer;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<StockTransfer> */
class StockTransferFactory extends Factory
{
    public function definition(): array
    {
        return [
            'batch_id' => MedicineBatch::factory(),
            'from_location_id' => Location::factory(),
            'to_location_id' => Location::factory(),
            'employee_id' => Employee::factory(),
            'transferred_at' => now(),
        ];
    }
}