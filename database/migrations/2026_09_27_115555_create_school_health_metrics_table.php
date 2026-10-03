<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_health_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->decimal('uptime_percentage', 5, 2)->default(0);
            $table->unsignedInteger('avg_response_time_ms')->default(0);
            $table->unsignedInteger('total_requests')->default(0);
            $table->unsignedInteger('error_count')->default(0);
            $table->unsignedInteger('transactions_count')->default(0);
            $table->decimal('sales_amount', 12, 2)->default(0);
            $table->timestamps();

            $table->unique(['school_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_health_metrics');
    }
};
