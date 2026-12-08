<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transfers', function (Blueprint $table) {
            $table->increments('transfer_id');
            $table->unsignedInteger('batch_id');
            $table->unsignedInteger('from_location_id');
            $table->unsignedInteger('to_location_id');
            $table->unsignedInteger('employee_id');
            $table->dateTime('transferred_at');

            $table->foreign('batch_id')->references('batch_id')->on('medicine_batches')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('from_location_id')->references('location_id')->on('locations')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('to_location_id')->references('location_id')->on('locations')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('employee_id')->references('employee_id')->on('employees')->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transfers');
    }
};