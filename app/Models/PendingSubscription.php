<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendingSubscription extends Model
{
    use HasFactory;

    protected $table = 'pending_subscriptions';

    protected $fillable = [
        'user_id',
        'plan_id',
        'plan_price_id',
        'paypal_plan_id',
    ];
}