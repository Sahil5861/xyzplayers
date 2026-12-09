<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientUser extends Model
{
    use HasFactory;

    protected $table = "clientusers";

    protected $fillable = [
        'name',
        'created_by',
        'email',
        'password',
        'real_password',
        'mobile',
        'login_pin',
        'login_pin_app',
        'over18_pin',
        'has_demo_plan',
        'demo_minutes',
        'remaining_minutes'
    ];
}
