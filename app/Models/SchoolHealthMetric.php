<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolHealthMetric extends Model
{
    protected $fillable = [
        'school_id',
        'date',
        'uptime_percentage',
        'avg_response_time_ms',
        'total_requests',
        'error_count',
        'transactions_count',
        'sales_amount',
    ];

    protected $casts = [
        'date' => 'date',
        'uptime_percentage' => 'decimal:2',
        'sales_amount' => 'decimal:2',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
