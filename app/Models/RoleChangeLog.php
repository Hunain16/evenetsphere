<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoleChangeLog extends Model
{
    protected $fillable = [
        'user_id',
        'old_role',
        'new_role',
        'action',
        'reason',
        'changed_by',
    ];

    /**
     * Get the user whose role was changed
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who made the change
     */
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    /**
     * Get action icon
     */
    public function getActionIconAttribute()
    {
        return match($this->action) {
            'role_changed' => 'fas fa-user-cog text-primary',
            'suspended' => 'fas fa-user-slash text-danger',
            'unsuspended' => 'fas fa-user-check text-success',
            'deleted' => 'fas fa-user-times text-danger',
            default => 'fas fa-user text-secondary',
        };
    }

    /**
     * Get action label
     */
    public function getActionLabelAttribute()
    {
        return match($this->action) {
            'role_changed' => 'Role Changed',
            'suspended' => 'User Suspended',
            'unsuspended' => 'User Unsuspended',
            'deleted' => 'User Deleted',
            default => 'Unknown Action',
        };
    }
}
