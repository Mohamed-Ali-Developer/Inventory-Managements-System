<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\Shipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MedicineBatch> */
class MedicineBatchFactory extends Factory
{
    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 1000);

        return [
            'shipment_id' => Shipment::factory(),
            'medicine_id' => Medicine::factory(),
            'location_id' => Location::factory(),
            'batch_number' => fake()->unique()->bothify('BATCH-########'),
            'expiry_date' => fake()->dateTimeBetween('+1 month', '+5 years')->format('Y-m-d'),
            'received_quantity' => $quantity,
            'quantity' => $quantity,
            'status' => 'active',
        ];
    }
}