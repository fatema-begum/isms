<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'institution_name',
        'establish_year',
        'email',
        'contact',
        'address',
        'logo',
        'avatar_icon',
        'facebook_link',
        'twitter_link',
        'youtube_link',
        'instagram_link',
    ];
}
