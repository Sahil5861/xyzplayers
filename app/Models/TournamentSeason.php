<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TournamentSeason extends Model
{
    use HasFactory;

    protected $table = 'tournament_seasons';

    protected $fillable = [
        'season_order',
        'season_title',
        'sports_tournament_id',
        'logo',
        'start_date',
        'end_date',
        'description',
        'status'
    ];
}
