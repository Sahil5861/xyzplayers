<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $table = 'subscriptions';

    protected $fillable = [
        'user_id',
        'login_pin',
        'login_pin_app',

        // Plan Mapping
        'plan_id',
        'plan_price_id',

        // PayPal
        'paypal_subscription_id',
        'paypal_plan_id',
        'paypal_first_order_id',

        // Card Vault Details
        'vault_id',
        'vault_customer_id',
        'card_brand',
        'card_last4',
        'card_expiry',

        // Status
        'status',

        // Billing Info
        'start_date',
        'next_billing_date',
        'last_payment_date',

        // Renewal Tracking
        'billing_cycle',
        'amount',
        'currency',

        'paypal_network_transaction_id',
        'paypal_network_transaction_network',
        'paypal_network_transaction_date',
        'last_renewal_attempt_at',
        'renewal_failed_count',
        'last_renewal_error',

        // Control
        'is_auto_renew',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'next_billing_date' => 'datetime',
        'last_payment_date' => 'datetime',
        'last_renewal_attempt_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(ClientUser::class, 'user_id');
    }


    // 🔗 Plan Relation
    public function plan()
    {
        return $this->belongsTo(PackagePlan::class, 'plan_id');
    }


    // 🔗 Plan Price Relation
    public function planPrice()
    {
        return $this->belongsTo(PlanPrice::class, 'plan_price_id');
    }


    public function payments()
    {
        return $this->hasMany(Payment::class, 'subscription_id');
    }
}
