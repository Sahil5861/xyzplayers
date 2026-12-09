<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{

    protected $table = 'enquries';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'message',
        'type',
        'loginEmail',
        'status'
    ];
}