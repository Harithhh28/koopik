<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            // NULL actor = system-generated action
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            // School context (NULL = platform-level action)
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete();
            // Dot-notation action e.g. school.created, user.role_changed
            $table->string('action', 80);
            // Polymorphic target (what was acted upon)
            $table->string('target_type', 80)->nullable();
            $table->unsignedBigInteger('target_id')->nullable();
            $table->string('description');
            $table->string('ip_address', 45)->nullable();
            // Extra context — no passwords, tokens or sensitive personal data
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['actor_id', 'created_at']);
            $table->index(['school_id', 'created_at']);
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
