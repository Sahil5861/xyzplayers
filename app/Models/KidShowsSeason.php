<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KidShowsSeason extends Model
{
    use HasFactory;

    protected $table = 'kids_shows_seasons';

    protected $fillable = [
        'season_name',
        'season_order',
        'status',
        'banner',
        'show_id'
    ];
}
