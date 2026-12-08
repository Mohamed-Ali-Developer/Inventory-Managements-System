<?php

namespace Tests\Feature\Models;

use App\Models\StockCountItem;
use Tests\TestCase;

class StockCountItemTest extends TestCase
{
    public function test_discrepancy_returns_negative_number_on_shortage(): void
    {
        $item = StockCountItem::factory()->make([
            'system_quantity' => 100,
            'actual_quantity' => 95,
        ]);

        $this->assertSame(-5, $item->discrepancy);
    }

    public function test_discrepancy_returns_positive_number_on_surplus(): void
    {
        $item = StockCountItem::factory()->make([
            'system_quantity' => 100,
            'actual_quantity' => 108,
        ]);

        $this->assertSame(8, $item->discrepancy);
    }

    public function test_discrepancy_returns_zero_when_quantities_match(): void
    {
        $item = StockCountItem::factory()->make([
            'system_quantity' => 100,
            'actual_quantity' => 100,
        ]);

        $this->assertSame(0, $item->discrepancy);
    }
}