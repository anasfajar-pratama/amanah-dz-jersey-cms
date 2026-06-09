<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $fillable = [
        'eyebrow_text', 'title', 'description',
        'primary_button_text', 'primary_button_link',
        'secondary_button_text', 'secondary_button_link',
        'background_image',
    ];

    public static function getInstance(): self
    {
        return static::firstOrCreate(['id' => 1], [
            'title' => 'Jersey Custom Berkualitas',
        ]);
    }
}
