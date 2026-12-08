<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_alerts', function (Blueprint $table) {
            $table->increments('alert_id');
            $table->unsignedInteger('medicine_id');
            $table->enum('reason', ['low_stock', 'rejected_sale']);
            $table->unsignedInteger('current_stock');
            $table->dateTime('triggered_at');
            $table->unsignedInteger('acknowledged_by')->nullable();
            $table->dateTime('acknowledged_at')->nullable();

            $table->foreign('medicine_id')->references('medicine_id')->on('medicines')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('acknowledged_by')->references('employee_id')->on('employees')->restrictOnDelete()->cascadeOnUpdate();

            $table->index(['medicine_id', 'acknowledged_at']); // "is there an open alert?" (ORD-5)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_alerts');
    }
};