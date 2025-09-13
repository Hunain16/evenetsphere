<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DownloadHistory extends Model
{
    protected $fillable = [
        'user_id',
        'event_id',
        'file_type',
        'file_path',
        'certificate_id',
        'registration_id',
        'downloaded_at',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'downloaded_at' => 'datetime',
    ];

    /**
     * Get the user who downloaded the file
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the event associated with the download
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the certificate if this is a certificate download
     */
    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificate::class);
    }

    /**
     * Get the registration if this is an invoice download
     */
    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    /**
     * Get file size in human readable format
     */
    public function getFileSizeAttribute()
    {
        if (!$this->file_path || !\Storage::disk('public')->exists($this->file_path)) {
            return 'N/A';
        }

        $bytes = \Storage::disk('public')->size($this->file_path);
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Check if file still exists
     */
    public function getFileExistsAttribute()
    {
        return $this->file_path && \Storage::disk('public')->exists($this->file_path);
    }

    /**
     * Get file type icon
     */
    public function getFileTypeIconAttribute()
    {
        return match($this->file_type) {
            'certificate' => 'fas fa-certificate text-success',
            'invoice' => 'fas fa-file-invoice text-primary',
            'report' => 'fas fa-chart-bar text-info',
            default => 'fas fa-file text-secondary',
        };
    }

    /**
     * Get file type label
     */
    public function getFileTypeLabelAttribute()
    {
        return match($this->file_type) {
            'certificate' => 'Certificate',
            'invoice' => 'Invoice',
            'report' => 'Report',
            default => 'File',
        };
    }
}
