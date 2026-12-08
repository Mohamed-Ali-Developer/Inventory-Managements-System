<?php

namespace Database\Factories;

use App\Models\ExpiryAlert;
use App\Models\MedicineBatch;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ExpiryAlert> */
class ExpiryAlertFactory extends Factory
{
    public function definition(): array
    {
        return [
            'batch_id' => MedicineBatch::factory(),
            'alert_type' => 'first',
            'triggered_at' => now(),
            'acknowledged_by' => null,
            'acknowledged_at' => null,
        ];
    }
}