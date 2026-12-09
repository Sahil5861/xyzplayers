<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TvShowPak extends Model
{
    use HasFactory;

    protected $table = 'tv_shows_pak';

    protected $fillable = [
        'name',
        'tv_channel_id',
        'thumbnail',
        'genre',
        'countries',
        'description',
        'status',
        'order'
    ];
}
