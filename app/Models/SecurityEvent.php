<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecurityEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'event_type',
        'severity',
        'title',
        'description',
        'source_ip',
        'user_id',
        'metadata',
        'status',
        'occurred_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'occurred_at' => 'datetime',
    ];

    public const SEVERITY_COLOURS = [
        'info'     => 'bg-blue-100 text-blue-700',
        'warning'  => 'bg-yellow-100 text-yellow-700',
        'critical' => 'bg-red-100 text-red-700',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function affectedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
