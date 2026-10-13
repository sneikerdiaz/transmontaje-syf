<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteContent extends Model
{
    protected $fillable = [
        'logo_path',
        'contact_email',
        'contact_phone',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'youtube_url',
    ];

    public static function defaults(): array
    {
        return [
            'logo_path' => '',
            'contact_email' => '',
            'contact_phone' => '',
            'facebook_url' => '',
            'twitter_url' => '',
            'instagram_url' => '',
            'youtube_url' => '',
        ];
    }
}
