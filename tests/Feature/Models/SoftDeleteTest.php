<?php

namespace Tests\Feature\Models;

use App\Models\Employee;
use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SoftDeleteTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_db_5_sale_still_returns_soft_deleted_employee(): void
    {
        $employee = Employee::factory()->create(['name' => 'Ahmed Seller']);
        $sale = Sale::factory()->create(['employee_id' => $employee->employee_id]);
        $employee->delete() ;

        $freshSale = $sale->fresh();

        $this->assertNotNull($freshSale->employee);
        $this->assertEquals($employee->employee_id, $freshSale->employee->employee_id);
        $this->assertEquals('Ahmed Seller', $freshSale->employee->name);
    }

    public function test_soft_deleted_employee_is_hidden_from_normal_queries_but_visible_with_trashed(): void
    {
        $employee = Employee::factory()->create();
        $employeeId = $employee->employee_id;

        $employee->delete();

        $this->assertNull(Employee::find($employeeId));
        $this->assertNotNull(Employee::withTrashed()->find($employeeId));
    }
}
