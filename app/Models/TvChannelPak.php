<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TvChannelPak extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'language',
        'logo',
        'description',
        'status',
        'order'
    ];

    protected $table = 'tv_channels_pak';
}
