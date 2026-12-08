<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->increments('order_id');
            $table->unsignedInteger('medicine_id');
            $table->unsignedInteger('alert_id');
            $table->unsignedInteger('quantity')->nullable();
            $table->unsignedInteger('supplier_id')->nullable();
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('approved_by')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->enum('status', ['pending', 'approved', 'received', 'cancelled'])->default('pending');

            $table->foreign('medicine_id')->references('medicine_id')->on('medicines')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('alert_id')->references('alert_id')->on('order_alerts')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('supplier_id')->references('supplier_id')->on('suppliers')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('created_by')->references('employee_id')->on('employees')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('approved_by')->references('employee_id')->on('employees')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};