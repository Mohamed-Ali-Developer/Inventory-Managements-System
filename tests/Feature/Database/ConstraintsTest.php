<?php

namespace Tests\Feature\Database;

use App\Models\Employee;
use App\Models\MedicineBatch;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ConstraintsTest extends TestCase
{
    public function test_db_8_duplicate_batch_number_is_rejected(): void
    {
        MedicineBatch::factory()->create(['batch_number' => 'BATCH-001']);

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('batch_number_unique');

        MedicineBatch::factory()->create(['batch_number' => 'BATCH-001']);
    }

    public function test_db_8_soft_deleted_batch_still_blocks_duplicate_batch_number(): void
    {
        $batch = MedicineBatch::factory()->create(['batch_number' => 'BATCH-002']);
        $batch->delete();

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('batch_number_unique');

        MedicineBatch::factory()->create(['batch_number' => 'BATCH-002']);
    }

    public function test_one_user_per_employee_is_enforced(): void
    {
        $employee = Employee::factory()->create();
        User::factory()->create(['employee_id' => $employee->employee_id]);

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('users_employee_id_unique');

        User::factory()->create(['employee_id' => $employee->employee_id]);
    }

    public function test_db_9_missing_required_column_is_rejected(): void
    {
        $this->expectException(QueryException::class);
        $this->expectExceptionMessage("doesn't have a default value");

        DB::table('suppliers')->insert([
            'phone' => '01000000000',
        ]);
    }

    public function test_invalid_employee_role_enum_is_rejected(): void
    {
        $this->expectException(QueryException::class);
        $this->expectExceptionMessage("Data truncated for column 'role'");

        DB::table('employees')->insert([
            'name' => 'Test Employee',
            'role' => 'super_hacker'
        ]);
    }

    public function test_foreign_key_restrict_blocks_force_deleting_employee_with_sales(): void
    {
        $employee = Employee::factory()->create();
        Sale::factory()->create(['employee_id' => $employee->employee_id]);

        // Soft delete succeeds because it only updates deleted_at
        $employee->delete();
        $this->assertSoftDeleted($employee);

        // Force delete triggers MySQL ON DELETE RESTRICT
        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('foreign key constraint fails');

        $employee->forceDelete();
    }

    public function test_unsigned_quantity_rejects_negative_values(): void
    {
        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('Out of range value');

        MedicineBatch::factory()->create(['quantity' => -1]);
    }
}