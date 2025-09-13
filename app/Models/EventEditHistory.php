<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventEditHistory extends Model
{
    protected $fillable = [
        'event_id',
        'user_id',
        'changes',
        'edited_at',
    ];

    protected $casts = [
        'changes' => 'array',
        'edited_at' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
