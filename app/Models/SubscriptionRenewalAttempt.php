<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionRenewalAttempt extends Model
{
    protected $fillable = [
        'subscription_id',
        'renewal_key',
        'paypal_order_id',
        'paypal_capture_id',
        'amount',
        'currency',
        'status',
        'error_message',
        'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }
}