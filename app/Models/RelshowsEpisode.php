<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RelshowsEpisode extends Model
{
    use HasFactory;

    protected $table = 'rel_episodes';

    protected $fillable = [
        'title',
        'show_id',
        'episode_order',
        'episode_image',
        'episode_description',
        'url',
        'backup_url',
        'downloadable',
        'type',
        'status',
        'source'
    ];
}
