<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'event_date',
        'start_time',
        'end_time',
        'venue',
        'category',
        'organizer_id',
        'max_participants',
        'registered_count',
        'registration_fee',
        'requirements',
        'banner_image',
        'status',
        'is_featured',
        'registration_deadline',
        'tags',
    ];

    protected $casts = [
        'event_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'registration_deadline' => 'datetime',
        'registration_fee' => 'decimal:2',
        'is_featured' => 'boolean',
        'tags' => 'array',
    ];

    // Relationships
    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function mediaGallery(): HasMany
    {
        return $this->hasMany(MediaGallery::class);
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    public function waitlist(): HasMany
    {
        return $this->hasMany(Waitlist::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    public function eventShares(): HasMany
    {
        return $this->hasMany(EventShare::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function wishlistedByUsers()
    {
        return $this->belongsToMany(User::class, 'wishlists');
    }

    public function editHistory(): HasMany
    {
        return $this->hasMany(EventEditHistory::class);
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>=', now()->toDateString());
    }

    public function scopePast($query)
    {
        return $query->where('event_date', '<', now()->toDateString());
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    // Helper methods
    public function isUpcoming(): bool
    {
        return $this->event_date >= now()->toDateString();
    }

    public function isPast(): bool
    {
        return $this->event_date < now()->toDateString();
    }

    public function isToday(): bool
    {
        return $this->event_date == now()->toDateString();
    }

    public function hasAvailableSlots(): bool
    {
        return $this->registered_count < $this->max_participants;
    }

    public function getAvailableSlotsAttribute(): int
    {
        return max(0, $this->max_participants - $this->registered_count);
    }

    public function isRegistrationOpen(): bool
    {
        if ($this->registration_deadline) {
            return now() <= $this->registration_deadline && $this->hasAvailableSlots();
        }
        return $this->hasAvailableSlots() && $this->isUpcoming();
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->event_date ? $this->event_date->format('M d, Y') : 'TBD';
    }

    public function getFormattedTimeAttribute(): string
    {
        if (!$this->start_time) {
            return 'TBD';
        }

        $start = Carbon::parse($this->start_time)->format('h:i A');
        $end = $this->end_time ? ' - ' . Carbon::parse($this->end_time)->format('h:i A') : '';
        return $start . $end;
    }

    public function getStatusBadgeAttribute(): string
    {
        $badges = [
            'draft' => 'bg-secondary',
            'published' => 'bg-success',
            'cancelled' => 'bg-danger',
            'completed' => 'bg-primary',
        ];

        return $badges[$this->status] ?? 'bg-secondary';
    }

    public function getCategoryIconAttribute(): string
    {
        $icons = [
            'cultural' => 'fas fa-theater-masks',
            'technical' => 'fas fa-laptop-code',
            'sports' => 'fas fa-running',
            'workshop' => 'fas fa-tools',
            'seminar' => 'fas fa-chalkboard-teacher',
            'other' => 'fas fa-calendar',
        ];

        return $icons[$this->category] ?? 'fas fa-calendar';
    }
}
