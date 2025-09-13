<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class MediaGallery extends Model
{
    use HasFactory;

    protected $table = 'media_gallery';

    protected $fillable = [
        'event_id',
        'file_url',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'original_name',
        'caption',
        'description',
        'uploaded_by',
        'is_featured',
        'sort_order',
        'status',
        'rejection_reason',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'file_size' => 'integer',
    ];

    // Relationships
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Scopes
    public function scopeImages($query)
    {
        return $query->where('file_type', 'image');
    }

    public function scopeVideos($query)
    {
        return $query->where('file_type', 'video');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }

    // Helper methods
    public function isImage(): bool
    {
        return $this->file_type === 'image';
    }

    public function isVideo(): bool
    {
        return $this->file_type === 'video';
    }

    public function getFileUrlAttribute($value): string
    {
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        return Storage::url($value);
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->isImage()) {
            // For images, return the same URL (you could implement thumbnail generation here)
            return $this->file_url;
        } elseif ($this->isVideo()) {
            // For videos, return a default video thumbnail
            return asset('images/video-thumbnail.png');
        }

        return asset('images/file-thumbnail.png');
    }

    public function getFileIconAttribute(): string
    {
        $icons = [
            'image' => 'fas fa-image',
            'video' => 'fas fa-video',
            'document' => 'fas fa-file-alt',
        ];

        return $icons[$this->file_type] ?? 'fas fa-file';
    }
}
