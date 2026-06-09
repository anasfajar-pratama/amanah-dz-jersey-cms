<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalculatorDiscount extends Model
{
    protected $fillable = ['min_qty', 'discount_percentage', 'is_active'];

    protected $casts = [
        'min_qty'             => 'integer',
        'discount_percentage' => 'decimal:2',
        'is_active'           => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderByDesc('min_qty');
    }
}
