<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('security_events', function (Blueprint $table) {
            $table->id();
            // nullable = platform-level event
            $table->foreignId('school_id')->nullable()->constrained()->nullOnDelete();
            // e.g. repeated_login_failure, account_lockout, role_change, api_auth_failure
            $table->string('event_type', 60);
            // info, warning, critical
            $table->string('severity')->default('info');
            $table->string('title');
            $table->text('description')->nullable();
            // Source IP (only store if available via application logic, not deep packet inspection)
            $table->string('source_ip', 45)->nullable();
            // Affected user (if applicable) — do NOT store passwords or tokens
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            // Extra context (e.g. attempt count, user_agent) — no sensitive data
            $table->json('metadata')->nullable();
            // new, acknowledged, investigating, resolved
            $table->string('status')->default('new');
            $table->timestamp('occurred_at');
            $table->timestamps();

            $table->index(['school_id', 'occurred_at']);
            $table->index(['severity', 'status']);
            $table->index('event_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('security_events');
    }
};
