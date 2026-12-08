<?php

namespace Tests\Feature\Seeders;

use Database\Seeders\SystemDataSeeder;
use Tests\TestCase;

class SystemDataSeederTest extends TestCase
{
    public function test_db_10_system_employee_exists_and_has_no_user_row(): void
    {
        $this->assertDatabaseHas('employees', [
            'employee_id' => 1,
            'name' => 'System',
            'role' => 'system',
        ]);

        $this->assertDatabaseMissing('users', [
            'employee_id' => 1,
        ]);
    }

    public function test_db_13_stock_count_adjustment_supplier_exists(): void
    {
        $this->assertDatabaseHas('suppliers', [
            'supplier_id' => 1,
            'name' => 'Stock Count Adjustment',
        ]);
    }

    public function test_db_14_default_system_settings_exist(): void
    {
        $this->assertDatabaseHas('settings', [
            'setting_key' => 'expiry_alert_days',
            'setting_value' => '60',
        ]);

        $this->assertDatabaseHas('settings', [
            'setting_key' => 'expiry_second_alert_days',
            'setting_value' => '30',
        ]);

        $this->assertDatabaseHas('settings', [
            'setting_key' => 'controlled_monthly_limit',
            'setting_value' => '50',
        ]);
    }

    public function test_system_data_seeder_is_idempotent(): void
    {
        $this->seed(SystemDataSeeder::class);

        $this->assertDatabaseCount('employees', 1);
        $this->assertDatabaseCount('suppliers', 1);
        $this->assertDatabaseCount('settings', 3);
    }

    public function test_db_14_seeder_does_not_overwrite_ceo_modified_setting(): void
    {
        \Illuminate\Support\Facades\DB::table('settings')
            ->where('setting_key', 'expiry_alert_days')
            ->update(['setting_value' => '90']);

        $this->seed(\Database\Seeders\SystemDataSeeder::class);

        $this->assertDatabaseHas('settings', [
            'setting_key' => 'expiry_alert_days',
            'setting_value' => '90',
        ]);
    }
}
