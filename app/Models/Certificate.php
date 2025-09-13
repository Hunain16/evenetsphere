<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_id',
        'certificate_number',
        'certificate_url',
        'type',
        'description',
        'issued_at',
        'issued_by',
        'is_downloaded',
        'downloaded_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'downloaded_at' => 'datetime',
        'is_downloaded' => 'boolean',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    // Scopes
    public function scopeIssued($query)
    {
        return $query->whereNotNull('issued_at');
    }

    public function scopePending($query)
    {
        return $query->whereNull('issued_at');
    }

    // Helper methods
    public function isIssued(): bool
    {
        return !is_null($this->issued_at);
    }

    public function isPending(): bool
    {
        return is_null($this->issued_at);
    }

    public function getStatusBadgeAttribute(): string
    {
        if ($this->isIssued()) {
            return 'bg-success';
        } else {
            return 'bg-warning';
        }
    }

    public function getStatusAttribute(): string
    {
        return $this->isIssued() ? 'issued' : 'pending';
    }

    public function getDownloadUrlAttribute(): string
    {
        return route('certificates.download', $this);
    }

    public function getVerificationUrlAttribute(): string
    {
        return route('certificates.verify', $this->verification_code);
    }
}
