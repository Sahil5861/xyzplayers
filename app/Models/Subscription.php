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

        // 🔗 Plan Mapping
        'plan_id',
        'plan_price_id',

        // 🔗 PayPal
        'paypal_subscription_id',
        'paypal_plan_id',

        // 📊 Status
        'status',

        // 💰 Billing Info
        'start_date',
        'next_billing_date',
        'last_payment_date',

        // 🔁 Renewal tracking
        'billing_cycle',
        'amount',
        'currency',

        // 🔄 Control
        'is_auto_renew',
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
