<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movie extends Model
{
    use HasFactory;

    protected $table = 'movies';

    protected $fillable = [
        'name',
        'banner',
        'description',
        'release_date',
        'status',
        'index',
        'movie_order',
        'is_recent',
        'recent_data',
        'source_type',
        'youtube_trailer',
        'movie_url',
        'backup_url',
        'poster',
        'genres',
        'countries',
    ];

    use SoftDeletes;

    public function genres(){
        return $this->belongsToMany(Genre::class, 'movie_genres', 'movie_id', 'genre_id');
    }
    public function networks(){
        return $this->belongsToMany(ContentNetwork::class, 'movie_content_network', 'movie_id', 'network_id');
    }
}
