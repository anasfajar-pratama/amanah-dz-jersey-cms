<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    protected $table = 'about_us';

    protected $fillable = [
        'title', 'description', 'legal_description',
        'workshop_image', 'badge_text', 'production_text',
    ];

    public static function getInstance(): self
    {
        return static::firstOrCreate(['id' => 1], [
            'title' => 'Tentang Kami',
            'description' => 'Produsen jersey custom dan textile printing terpercaya.',
        ]);
    }
}
