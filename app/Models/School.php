<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class School extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'code',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'country',
        'status',
        'api_token',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    // -----------------------------------------------------------------
    // Relationships
    // -----------------------------------------------------------------

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function heartbeats(): HasMany
    {
        return $this->hasMany(SchoolHeartbeat::class);
    }

    public function latestHeartbeat(): HasOne
    {
        return $this->hasOne(SchoolHeartbeat::class)->latestOfMany('recorded_at');
    }

    public function healthMetrics(): HasMany
    {
        return $this->hasMany(SchoolHealthMetric::class);
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }

    public function securityEvents(): HasMany
    {
        return $this->hasMany(SecurityEvent::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    // -----------------------------------------------------------------
    // Computed / helper methods
    // -----------------------------------------------------------------

    /**
     * Derive current school status from the latest heartbeat.
     * ONLINE   — heartbeat < 5 min ago, all checks healthy
     * DEGRADED — heartbeat < 5 min ago but some checks degraded
     * OFFLINE  — no heartbeat in the last 10 minutes
     */
    public function getDerivedStatusAttribute(): string
    {
        $hb = $this->latestHeartbeat;

        if (! $hb) {
            return 'offline';
        }

        if ($hb->recorded_at->diffInMinutes(now()) > 10) {
            return 'offline';
        }

        if ($hb->status === 'maintenance') {
            return 'maintenance';
        }

        if ($hb->api_status !== 'healthy' || $hb->db_status !== 'healthy') {
            return 'degraded';
        }

        return 'online';
    }

    /**
     * Generate a unique API token for heartbeat authentication.
     */
    public function generateApiToken(): string
    {
        $token = Str::random(60);
        $this->update(['api_token' => $token]);
        return $token;
    }

    // -----------------------------------------------------------------
    // Scopes
    // -----------------------------------------------------------------

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
