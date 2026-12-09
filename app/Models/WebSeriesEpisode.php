<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebSeriesEpisode extends Model
{
    use HasFactory;

    protected $table = 'web_series_episoade';

    protected $fillable = [
        'id',
        'Episoade_Name',
        'episoade_image',
        'episoade_description',
        'episoade_order',
        'season_id',
        'downloadable',
        'type',
        'status',
        'source',
        'url',
        'backup_url',
        'playlist_id',
        'skip_available',
        'intro_start',
        'intro_end'
    ];
}
