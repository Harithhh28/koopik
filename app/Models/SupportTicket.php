<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupportTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'school_id',
        'created_by',
        'assigned_to',
        'subject',
        'category',
        'description',
        'priority',
        'status',
        'resolved_at',
        'closed_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    // Priority/status badge colours for UI
    public const PRIORITY_COLOURS = [
        'low'    => 'bg-gray-100 text-gray-700',
        'normal' => 'bg-blue-100 text-blue-700',
        'high'   => 'bg-orange-100 text-orange-700',
        'urgent' => 'bg-red-100 text-red-700',
    ];

    public const STATUS_COLOURS = [
        'open'                => 'bg-blue-100 text-blue-700',
        'assigned'            => 'bg-purple-100 text-purple-700',
        'in_progress'         => 'bg-yellow-100 text-yellow-700',
        'waiting_for_school'  => 'bg-orange-100 text-orange-700',
        'resolved'            => 'bg-green-100 text-green-700',
        'closed'              => 'bg-gray-100 text-gray-500',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(TicketReply::class, 'ticket_id');
    }
}
