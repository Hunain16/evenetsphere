<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Waitlist extends Model
{
    protected $table = 'waitlist';

    protected $fillable = [
        'event_id',
        'user_id',
        'position',
        'status',
        'promoted_at',
        'expires_at',
        'notes',
    ];

    protected $casts = [
        'promoted_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    // Relationships
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Accessors
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'waiting' => 'bg-warning',
            'promoted' => 'bg-success',
            'expired' => 'bg-secondary',
            'cancelled' => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}
