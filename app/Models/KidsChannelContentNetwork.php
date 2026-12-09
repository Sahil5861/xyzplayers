<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KidsChannelContentNetwork extends Model
{
    use HasFactory;
    protected $table = 'kids_channel_content_network';
    
    protected $fillable = [
        'show_id','network_id','content_type'
    ];
}
