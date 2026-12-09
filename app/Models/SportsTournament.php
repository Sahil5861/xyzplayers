<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SportsTournament extends Model
{
    use HasFactory;

    protected $table = 'sports_tournaments';

    protected $fillable = [
        'title',
        'logo',
        'sports_category_id',
        'description',
        'countries',
        'status',
    ];
}
