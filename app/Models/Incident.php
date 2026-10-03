<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incident extends Model
{
    use HasFactory;

    protected $fillable = [
        'incident_number',
        'school_id',
        'reported_by',
        'assigned_to',
        'category',
        'severity',
        'title',
        'description',
        'status',
        'resolution_notes',
        'resolved_at',
        'closed_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public const SEVERITY_COLOURS = [
        'low'      => 'bg-blue-100 text-blue-700',
        'medium'   => 'bg-yellow-100 text-yellow-700',
        'high'     => 'bg-orange-100 text-orange-700',
        'critical' => 'bg-red-100 text-red-700',
    ];

    public const STATUS_COLOURS = [
        'open'          => 'bg-blue-100 text-blue-700',
        'investigating' => 'bg-yellow-100 text-yellow-700',
        'in_progress'   => 'bg-purple-100 text-purple-700',
        'resolved'      => 'bg-green-100 text-green-700',
        'closed'        => 'bg-gray-100 text-gray-500',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
