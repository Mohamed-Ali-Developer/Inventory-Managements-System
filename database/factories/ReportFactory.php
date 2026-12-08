<?php

namespace Database\Factories;

use App\Models\Report;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Report> */
class ReportFactory extends Factory
{
    public function definition(): array
    {
        $periodEnd = now();

        return [
            'report_type' => fake()->randomElement(['inventory', 'sales']),
            'period_start' => $periodEnd->copy()->subDay(),
            'period_end' => $periodEnd,
            'file_path' => 'reports/'.fake()->uuid().'.json',
            'data' => [],
            'generated_at' => $periodEnd,
        ];
    }
}