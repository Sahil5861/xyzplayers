<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageFeaturesRelation extends Model
{
    use HasFactory;

    protected $table = "package_feature_relation";

    protected $fillable = [
        'package_id',
        'feature_id',
        'plan_price_id',
        'short_desc',
        'payment_type'
    ];

    public function planPrice()
    {
        return $this->belongsTo(PlanPrice::class, 'plan_price_id');
    }

    public function feature()
    {
        return $this->belongsTo(PackageFeatures::class, 'feature_id');
    }
}
