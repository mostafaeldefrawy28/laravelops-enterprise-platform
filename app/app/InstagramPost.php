<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class InstagramPost extends Model
{
    protected $table = 'instagram_posts';

    protected $fillable = [
        'url',
        'image',
    ];
}
