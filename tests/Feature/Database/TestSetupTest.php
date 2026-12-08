<?php

namespace Tests\Feature\Database;

use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TestSetupTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $this->assertEquals('medicine_inventory_test', DB::connection()->getDatabaseName());
        $this->assertDatabaseHas('employees', [
            'employee_id' => 1,
            'role' => 'system',
        ]);
    }
}
