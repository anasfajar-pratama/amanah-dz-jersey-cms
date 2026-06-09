<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'category', 'image', 'description',
        'price_start', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'price_start' => 'decimal:2',
        'is_active'   => 'boolean',
        'sort_order'  => 'integer',
    ];

    public function calculatorPrices()
    {
        return $this->hasMany(CalculatorPrice::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
