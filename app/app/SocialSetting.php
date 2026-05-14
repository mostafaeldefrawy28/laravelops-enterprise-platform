<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SocialSetting extends Model
{
    protected $table = 'social_settings';

    protected $fillable = [
        'twitter_timeline_url',
    ];
}
