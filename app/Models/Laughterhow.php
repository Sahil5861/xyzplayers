<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Laughterhow extends Model
{
    use HasFactory;

    protected $table = 'laughter_show';

    protected $fillable = [
        'name','banner','description','release_date','status','index','movie_order','source_type','youtube_trailer','movie_url',
        'backup_url','genres','countries'
    ];

    use SoftDeletes;    
}
