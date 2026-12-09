<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TvShowSeason extends Model
{
    use HasFactory;

    protected $table = 'shows_seasons';

    protected $fillable = [
        'title',
        'show_id',
        'poster',
        'release_year',
        'status'
    ];
}
