<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'site_title',
        'site_description',
        'site_keywords',
        'site_logo',
        'site_favicon',
        'maintenance_mode',
        'contact_email',
        'contact_phone',
        'contact_address',
        'facebook_url',
        'instagram_url',
        'tiktok_url',
        'twitter_url',
        'youtube_url',
        'footer_text',
        'profit_type',
        'profit_value',
    ];

    protected $casts = [
        'maintenance_mode' => 'boolean',
    ];
}