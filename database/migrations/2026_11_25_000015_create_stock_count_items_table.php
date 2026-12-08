<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_count_items', function (Blueprint $table) {
            $table->increments('count_item_id');
            $table->unsignedInteger('count_id');
            $table->unsignedInteger('batch_id');
            $table->unsignedInteger('system_quantity');
            $table->unsignedInteger('actual_quantity');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->unsignedInteger('approved_by')->nullable();
            $table->dateTime('approved_at')->nullable();

            $table->foreign('count_id')->references('count_id')->on('stock_counts')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('batch_id')->references('batch_id')->on('medicine_batches')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('approved_by')->references('employee_id')->on('employees')->restrictOnDelete()->cascadeOnUpdate();

            $table->unique(['count_id', 'batch_id']); // a batch appears once per count
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_count_items');
    }
};