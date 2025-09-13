<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'type',
        'priority',
        'target_audience',
        'event_id',
        'created_by',
        'published_at',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'target_audience' => 'array',
    ];

    // Relationships
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    });
    }

    public function scopePublished($query)
    {
        return $query->where('published_at', '<=', now());
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeForAudience($query, $audience)
    {
        return $query->where(function ($q) use ($audience) {
            $q->whereJsonContains('target_audience', $audience)
              ->orWhereJsonContains('target_audience', 'all');
        });
    }

    // Helper methods
    public function isActive(): bool
    {
        return $this->is_active &&
               ($this->expires_at === null || $this->expires_at->isFuture());
    }

    public function isPublished(): bool
    {
        return $this->published_at && $this->published_at->isPast();
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function getPriorityBadgeAttribute(): string
    {
        $badges = [
            'low' => 'bg-secondary',
            'normal' => 'bg-primary',
            'high' => 'bg-warning',
            'urgent' => 'bg-danger',
        ];

        return $badges[$this->priority] ?? 'bg-secondary';
    }

    public function getTypeBadgeAttribute(): string
    {
        $badges = [
            'general' => 'bg-info',
            'event' => 'bg-success',
            'system' => 'bg-warning',
            'emergency' => 'bg-danger',
        ];

        return $badges[$this->type] ?? 'bg-info';
    }

    public function getStatusAttribute(): string
    {
        if (!$this->is_active) {
            return 'inactive';
        }

        if (!$this->isPublished()) {
            return 'scheduled';
        }

        if ($this->isExpired()) {
            return 'expired';
        }

        return 'active';
    }

    public function getStatusBadgeAttribute(): string
    {
        $badges = [
            'active' => 'bg-success',
            'scheduled' => 'bg-info',
            'expired' => 'bg-secondary',
            'inactive' => 'bg-danger',
        ];

        return $badges[$this->status] ?? 'bg-secondary';
    }
}
