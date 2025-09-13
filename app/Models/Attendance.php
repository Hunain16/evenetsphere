<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendance';

    protected $fillable = [
        'user_id',
        'event_id',
        'registration_id',
        'attended',
        'check_in_time',
        'check_out_time',
        'scanned_by',
        'notes',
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

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function scannedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scanned_by');
    }

    protected $casts = [
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'attended' => 'boolean',
    ];

    // Scopes
    public function scopePresent($query)
    {
        return $query->where('attended', true);
    }

    public function scopeAbsent($query)
    {
        return $query->where('attended', false);
    }

    // Helper methods
    public function isPresent(): bool
    {
        return $this->attended === true;
    }

    public function isAbsent(): bool
    {
        return $this->attended === false;
    }

    public function hasCheckedOut(): bool
    {
        return !is_null($this->check_out_time);
    }

    public function getDurationAttribute(): ?string
    {
        if ($this->check_in_time && $this->check_out_time) {
            $duration = $this->check_out_time->diffInMinutes($this->check_in_time);
            $hours = floor($duration / 60);
            $minutes = $duration % 60;

            if ($hours > 0) {
                return "{$hours}h {$minutes}m";
            }
            return "{$minutes}m";
        }

        return null;
    }

    public function getStatusBadgeAttribute(): string
    {
        if ($this->attended) {
            return $this->hasCheckedOut() ? 'bg-info' : 'bg-success';
        }
        return 'bg-danger';
    }

    public function getStatusTextAttribute(): string
    {
        if ($this->attended) {
            return $this->hasCheckedOut() ? 'Checked Out' : 'Present';
        }
        return 'Absent';
    }
}
