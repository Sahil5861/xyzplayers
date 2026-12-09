<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PackagePlan extends Model
{
    use HasFactory;
    use SoftDeletes;


    protected $table = "packages_plan";

    protected $fillable = [
        'name',
        'short_desc'
    ];

    // PackagePlan.php
    public function packageFeatures()
    {
        return $this->hasMany(PackageFeaturesRelation::class, 'package_id');
    }

    public function planPrices()
    {
        return $this->hasMany(PlanPrice::class, 'plan_id');
    }

    public function features()
    {
        return $this->hasMany(PackageFeaturesRelation::class, 'package_id');
    }
}
