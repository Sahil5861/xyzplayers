<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KidsShow extends Model
{
    use HasFactory;

    protected $table = 'kids_shows';

    protected $fillable = [
        'name',
        'kid_channel_id',
        'thumbnail',
        'countries',
        'description',
        'status',
        'order',
        'genre'
    ];
}
