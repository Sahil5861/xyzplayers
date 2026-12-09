<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = "payments";

    protected $fillable = [
        'user_id',
        'subscription_id',
        'paypal_transaction_id',
        'amount',
        'currency',
        'status',
        'payment_date'
    ];


    public function user()
    {
        return $this->belongsTo(ClientUser::class, 'user_id');
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class, 'subscription_id');
    }
}
