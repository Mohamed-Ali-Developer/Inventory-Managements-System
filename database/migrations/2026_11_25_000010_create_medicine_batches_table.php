<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_batches', function (Blueprint $table) {
            $table->increments('batch_id');
            $table->unsignedInteger('shipment_id');
            $table->unsignedInteger('medicine_id');
            $table->unsignedInteger('location_id');
            $table->string('batch_number', 50)->unique();
            $table->date('expiry_date');
            $table->unsignedInteger('received_quantity');
            $table->unsignedInteger('quantity');
            $table->enum('status', ['active', 'expired'])->default('active');
            $table->softDeletes();

            $table->foreign('shipment_id')->references('shipment_id')->on('shipments')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('medicine_id')->references('medicine_id')->on('medicines')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('location_id')->references('location_id')->on('locations')->restrictOnDelete()->cascadeOnUpdate();

            $table->index(['medicine_id', 'status', 'expiry_date']); // FEFO and stock checks
            $table->index('expiry_date');                             // expiry alerts
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_batches');
    }
};