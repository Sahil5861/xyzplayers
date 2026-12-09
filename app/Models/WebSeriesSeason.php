<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebSeriesSeason extends Model
{
    use HasFactory;

    protected $table = 'web_series_seasons';

    protected $fillable = [
        'id',
        'Session_Name',
        'season_order',
        'status',
        'banner',
        'web_series_id'
    ];

    public function episodes(){
        return $this->hasMany(WebSeriesEpisode::class, 'season_id');
    }

}
