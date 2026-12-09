<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TournamentMatches extends Model
{
    use HasFactory;

    protected $table = 'tournament_matches';

    protected $fillable = [
        'match_order',
        'match_title',
        'tournament_season_id',
        'match_type',
        'match_date',
        'match_time',
        'streaming_info',
        'video_url',
        'backup_url',
        'stream_type',
        'thumbnail_url',
        'description',
        'status'
    ];
}
