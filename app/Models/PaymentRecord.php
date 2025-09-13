<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentRecord extends Model
{
    protected $fillable = [
        'user_id',
        'item_type',
        'item_id',
        'amount',
        'currency',
        'payment_method',
        'status',
        'transaction_id',
        'payment_details',
        'processed_at',
    ];

    protected $casts = [
        'payment_details' => 'array',
        'processed_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    /**
     * Get the user who made the payment
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the related item (event or certificate)
     */
    public function item()
    {
        if ($this->item_type === 'event_registration') {
            return $this->belongsTo(Event::class, 'item_id');
        } elseif ($this->item_type === 'certificate') {
            return $this->belongsTo(Event::class, 'item_id');
        }

        return null;
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            'pending' => 'badge-warning',
            'completed' => 'badge-success',
            'failed' => 'badge-danger',
            'refunded' => 'badge-info',
            default => 'badge-secondary',
        };
    }

    /**
     * Get payment method icon
     */
    public function getPaymentMethodIconAttribute()
    {
        return match($this->payment_method) {
            'credit_card' => 'fas fa-credit-card',
            'debit_card' => 'fas fa-credit-card',
            'paypal' => 'fab fa-paypal',
            'bank_transfer' => 'fas fa-university',
            default => 'fas fa-money-bill',
        };
    }

    /**
     * Get formatted amount
     */
    public function getFormattedAmountAttribute()
    {
        return '$' . number_format($this->amount, 2);
    }
}
