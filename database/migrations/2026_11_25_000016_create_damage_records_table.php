<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('damage_records', function (Blueprint $table) {
            $table->increments('damage_id');
            $table->unsignedInteger('batch_id');
            $table->unsignedInteger('employee_id');
            $table->unsignedInteger('count_item_id')->nullable()->unique();
            $table->unsignedInteger('quantity');
            $table->enum('reason', ['broken', 'expired', 'wrong_storage_temperature', 'lost', 'other']);
            $table->dateTime('recorded_at');

            $table->foreign('batch_id')->references('batch_id')->on('medicine_batches')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('employee_id')->references('employee_id')->on('employees')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('count_item_id')->references('count_item_id')->on('stock_count_items')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('damage_records');
    }
};