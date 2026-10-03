<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_heartbeats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            // Derived status from health check data
            $table->string('status')->default('online'); // online, degraded, offline, maintenance
            $table->string('api_status')->default('healthy'); // healthy, degraded, down
            $table->string('db_status')->default('healthy'); // healthy, degraded, down
            $table->unsignedInteger('response_time_ms')->nullable();
            $table->unsignedInteger('active_users')->default(0);
            $table->string('app_version', 30)->nullable();
            // Additional metrics from the school system
            $table->json('metadata')->nullable();
            // When this heartbeat was recorded (may differ from created_at if buffered)
            $table->timestamp('recorded_at');
            $table->timestamps();

            $table->index(['school_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_heartbeats');
    }
};
