<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RelShow extends Model
{
    use HasFactory;

    protected $table = 'rel_shows';

    protected $fillable = [
        'rel_order',
        'title',
        'channel_id',
        'thumbnail',
        'genre',
        'countries',
        'description',
        'status'
    ];
}
