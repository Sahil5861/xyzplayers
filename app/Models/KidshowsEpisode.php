<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KidshowsEpisode extends Model
{
    use HasFactory;

    protected $table = 'kids_shows_episodes';

    protected $fillable = [
        'Episoade_Name','episoade_image','episoade_description','episoade_order','season_id','downloadable','type','status',
        'source','duration','playlist_id','backup_url','skip_available','intro_start','intro_end',
        'url'
    ];
}
