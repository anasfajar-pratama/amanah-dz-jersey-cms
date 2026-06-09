<?php

namespace App\Services;

use App\Models\CalculatorDiscount;
use App\Models\CalculatorPrice;
use App\Models\Material;
use App\Models\Service;

class PriceCalculatorService
{
    public function calculate(int $serviceId, int $materialId, int $quantity): array
    {
        $price = CalculatorPrice::where('service_id', $serviceId)
            ->where('material_id', $materialId)
            ->where('is_active', true)
            ->first();

        if (!$price) {
            return [
                'success'        => false,
                'message'        => 'Kombinasi layanan dan bahan tidak tersedia.',
                'base_price'     => 0,
                'discount'       => 0,
                'discount_pct'   => 0,
                'total'          => 0,
                'price_per_item' => 0,
            ];
        }

        $basePrice   = (float) $price->base_price;
        $totalBefore = $basePrice * $quantity;

        // Get applicable discount
        $discount = CalculatorDiscount::where('min_qty', '<=', $quantity)
            ->where('is_active', true)
            ->orderByDesc('min_qty')
            ->first();

        $discountPct    = $discount ? (float) $discount->discount_percentage : 0;
        $discountAmount = $totalBefore * ($discountPct / 100);
        $total          = $totalBefore - $discountAmount;
        $pricePerItem   = $quantity > 0 ? $total / $quantity : 0;

        return [
            'success'        => true,
            'base_price'     => $basePrice,
            'qty'            => $quantity,
            'discount_pct'   => $discountPct,
            'discount'       => $discountAmount,
            'total'          => $total,
            'price_per_item' => $pricePerItem,
        ];
    }

    public function getDiscountTiers(): array
    {
        return CalculatorDiscount::active()->get()->toArray();
    }
}
