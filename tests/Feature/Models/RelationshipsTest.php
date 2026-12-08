<?php

namespace Tests\Feature\Models;

use App\Models\DamageRecord;
use App\Models\Employee;
use App\Models\MedicineBatch;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Shipment;
use App\Models\StockCountItem;
use App\Models\User;
use Tests\TestCase;

class RelationshipsTest extends TestCase
{
    public function test_sale_returns_its_exact_items(): void
    {
        $sale = Sale::factory()->create();
        $otherSale = Sale::factory()->create();

        $expectedItems = SaleItem::factory()->count(2)->create(['sale_id' => $sale->sale_id]);
        SaleItem::factory()->create(['sale_id' => $otherSale->sale_id]);

        $actualIds = $sale->items->pluck('sale_item_id')->all();
        $expectedIds = $expectedItems->pluck('sale_item_id')->all();

        $this->assertEqualsCanonicalizing($expectedIds, $actualIds);
    }

    public function test_shipment_returns_its_exact_batches(): void
    {
        $shipment = Shipment::factory()->create();
        $otherShipment = Shipment::factory()->create();

        $expectedBatches = MedicineBatch::factory()->count(2)->create(['shipment_id' => $shipment->shipment_id]);
        MedicineBatch::factory()->create(['shipment_id' => $otherShipment->shipment_id]);

        $actualIds = $shipment->medicineBatches->pluck('batch_id')->all();
        $expectedIds = $expectedBatches->pluck('batch_id')->all();

        $this->assertEqualsCanonicalizing($expectedIds, $actualIds);
    }

    public function test_stock_count_item_returns_its_damage_record(): void
    {
        $item = StockCountItem::factory()->create();
        $damageRecord = DamageRecord::factory()->create([
            'count_item_id' => $item->count_item_id,
        ]);

        $this->assertNotNull($item->damageRecord);
        $this->assertEquals($damageRecord->damage_id, $item->damageRecord->damage_id);
    }

    public function test_user_returns_its_employee(): void
    {
        $employee = Employee::factory()->create();
        $user = User::factory()->create(['employee_id' => $employee->employee_id]);

        $this->assertNotNull($user->employee);
        $this->assertEquals($employee->employee_id, $user->employee->employee_id);
    }
}