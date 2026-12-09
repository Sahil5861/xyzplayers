<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContentNetwork extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'networks';

    protected $fillable = [
        'name',
        'networks_order',
        'logo',
        'is_content'
    ];
    
    public function sliders()
    {
        return $this->hasMany(ContentSlider::class, 'content_network_id', 'id')->whereNull('deleted_at');
    }
}
