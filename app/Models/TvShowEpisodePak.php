<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TvShowEpisodePak extends Model
{
    use HasFactory;

    protected $table = 'shows_episodes_pak';
    protected $fillable = [
        'title',
        'episode_number',
        'episoade_order',
        'season_id',
        'video_url',
        'status',
        'streaming_type',
        'description',
        'thumbnail',
        'duration','playlist_id','release_date'
    ];
}
