<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expiry_alerts', function (Blueprint $table) {
            $table->increments('alert_id');
            $table->unsignedInteger('batch_id');
            $table->enum('alert_type', ['first', 'second']);
            $table->dateTime('triggered_at');
            $table->unsignedInteger('acknowledged_by')->nullable();
            $table->dateTime('acknowledged_at')->nullable();

            $table->foreign('batch_id')->references('batch_id')->on('medicine_batches')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('acknowledged_by')->references('employee_id')->on('employees')->restrictOnDelete()->cascadeOnUpdate();

            $table->unique(['batch_id', 'alert_type']); // one first and one second alert per batch
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expiry_alerts');
    }
};