<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->increments('sale_id');
            $table->unsignedInteger('employee_id');
            $table->unsignedInteger('customer_id');
            $table->dateTime('sale_date');
            $table->decimal('total', 12, 2);
            $table->string('note', 255)->nullable();

            $table->foreign('employee_id')->references('employee_id')->on('employees')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('customer_id')->references('customer_id')->on('customers')->restrictOnDelete()->cascadeOnUpdate();

            $table->index(['customer_id', 'sale_date']); // monthly controlled limit (CTL-3)
            $table->index('sale_date');                  // 12-hour sales report
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};