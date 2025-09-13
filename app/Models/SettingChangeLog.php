<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SettingChangeLog extends Model
{
    protected $fillable = [
        'category',
        'changes',
        'changed_by',
    ];

    protected $casts = [
        'changes' => 'array',
    ];

    /**
     * Get the user who made the change
     */
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    /**
     * Get category icon
     */
    public function getCategoryIconAttribute()
    {
        return match($this->category) {
            'general' => 'fas fa-cog text-primary',
            'security' => 'fas fa-shield-alt text-danger',
            'email' => 'fas fa-envelope text-info',
            'sms' => 'fas fa-sms text-warning',
            'appearance' => 'fas fa-palette text-success',
            'system' => 'fas fa-server text-secondary',
            default => 'fas fa-cog text-muted',
        };
    }

    /**
     * Get category label
     */
    public function getCategoryLabelAttribute()
    {
        return match($this->category) {
            'general' => 'General Settings',
            'security' => 'Security Settings',
            'email' => 'Email Settings',
            'sms' => 'SMS Settings',
            'appearance' => 'Appearance Settings',
            'system' => 'System Settings',
            default => 'Unknown Category',
        };
    }
}
