<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->increments('shipment_id');
            $table->unsignedInteger('supplier_id');
            $table->unsignedInteger('received_by');
            $table->unsignedInteger('order_id')->nullable();
            $table->dateTime('received_at');

            $table->foreign('supplier_id')->references('supplier_id')->on('suppliers')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('received_by')->references('employee_id')->on('employees')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('order_id')->references('order_id')->on('purchase_orders')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};