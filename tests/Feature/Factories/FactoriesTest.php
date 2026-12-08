<?php

namespace Tests\Feature\Factories;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\DamageRecord;
use App\Models\Employee;
use App\Models\ExpiryAlert;
use App\Models\Location;
use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\OrderAlert;
use App\Models\PurchaseOrder;
use App\Models\Report;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use App\Models\Shipment;
use App\Models\StockCount;
use App\Models\StockCountItem;
use App\Models\StockTransfer;
use App\Models\Supplier;
use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FactoriesTest extends TestCase
{
    public static function modelProvider(): array
    {
        return [
            'AuditLog' => [AuditLog::class],
            'Customer' => [Customer::class],
            'DamageRecord' => [DamageRecord::class],
            'Employee' => [Employee::class],
            'ExpiryAlert' => [ExpiryAlert::class],
            'Location' => [Location::class],
            'Medicine' => [Medicine::class],
            'MedicineBatch' => [MedicineBatch::class],
            'OrderAlert' => [OrderAlert::class],
            'PurchaseOrder' => [PurchaseOrder::class],
            'Report' => [Report::class],
            'Sale' => [Sale::class],
            'SaleItem' => [SaleItem::class],
            'Setting' => [Setting::class],
            'Shipment' => [Shipment::class],
            'StockCount' => [StockCount::class],
            'StockCountItem' => [StockCountItem::class],
            'StockTransfer' => [StockTransfer::class],
            'Supplier' => [Supplier::class],
            'User' => [User::class],
        ];
    }

    #[DataProvider('modelProvider')]
    public function test_factory_creates_a_valid_record(string $modelClass): void
    {
        $model = $modelClass::factory()->create();

        $this->assertModelExists($model, "Factory failed for model: {$modelClass}");
    }
}