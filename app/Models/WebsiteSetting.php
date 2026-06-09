<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'site_name', 'tagline', 'logo', 'favicon',
        'meta_title', 'meta_description',
        'whatsapp_primary', 'email', 'address',
        'instagram_url', 'facebook_url', 'tiktok_url', 'youtube_url',
        'copyright_text',
    ];

    public static function getInstance(): self
    {
        return static::firstOrCreate(['id' => 1], [
            'site_name' => 'Amanah DZ Jersey Pro',
        ]);
    }
}
