<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanPrice extends Model
{
    use HasFactory;

    protected $table = "plan_prices";
    protected $fillable = [
        'plan_id',
        'payment_type',
        'price',
        'paypal_plan_id',
        'status',
        'days'
    ];

    public function plan()
    {
        return $this->belongsTo(PackagePlan::class, 'plan_id')->where('status', 1)
        ->whereNull('deleted_at');
    }


    public function features()
    {
        return $this->hasMany(PackageFeaturesRelation::class,'plan_price_id');
    }
}
