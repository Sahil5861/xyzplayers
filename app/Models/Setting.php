<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'sitename',
        'demo_minutes',
        'status',
    ];

    protected $casts = [
        'demo_minutes' => 'integer',
        'status' => 'boolean',
    ];
}