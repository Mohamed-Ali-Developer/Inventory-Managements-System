<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemDataSeeder extends Seeder
{
    public function run(): void
    {
        // DB-10: System employee (no user row, cannot log in)
        DB::table('employees')->updateOrInsert(
            ['employee_id' => 1],
            ['name' => 'System', 'role' => 'system']
        );

        // DB-13: used for stock-count surplus shipments
        DB::table('suppliers')->updateOrInsert(
            ['supplier_id' => 1],
            ['name' => 'Stock Count Adjustment', 'phone' => 'N/A']
        );

        // DB-14: settings
        $settings = [
            'expiry_alert_days' => '60',
            'expiry_second_alert_days' => '30',
            'controlled_monthly_limit' => '50',
        ];

        foreach ($settings as $key => $value) {
            DB::table('settings')->insertOrIgnore([
                'setting_key' => $key,
                'setting_value' => $value
            ]);
        }
    }
}