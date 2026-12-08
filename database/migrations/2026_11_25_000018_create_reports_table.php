<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->increments('report_id');
            $table->enum('report_type', ['inventory', 'sales']);
            $table->dateTime('period_start');
            $table->dateTime('period_end');
            $table->string('file_path');
            $table->json('data');
            $table->dateTime('generated_at');
            $table->softDeletes();

            $table->index(['report_type', 'generated_at']); // dashboard: latest report per type
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};