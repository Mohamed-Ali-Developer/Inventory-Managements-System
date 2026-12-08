<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_items', function (Blueprint $table) {
            $table->increments('sale_item_id');
            $table->unsignedInteger('sale_id');
            $table->unsignedInteger('batch_id');
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 10, 2);

            $table->foreign('sale_id')->references('sale_id')->on('sales')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('batch_id')->references('batch_id')->on('medicine_batches')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};