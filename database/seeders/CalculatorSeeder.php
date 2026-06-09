<?php

namespace Database\Seeders;

use App\Models\CalculatorDiscount;
use App\Models\CalculatorPrice;
use App\Models\Material;
use App\Models\Service;
use Illuminate\Database\Seeder;

class CalculatorSeeder extends Seeder
{
    public function run(): void
    {
        // Discount tiers
        $discounts = [
            ['min_qty' => 24,  'discount_percentage' => 5],
            ['min_qty' => 50,  'discount_percentage' => 10],
            ['min_qty' => 100, 'discount_percentage' => 15],
            ['min_qty' => 200, 'discount_percentage' => 20],
        ];

        foreach ($discounts as $discount) {
            CalculatorDiscount::firstOrCreate(['min_qty' => $discount['min_qty']], array_merge($discount, ['is_active' => true]));
        }

        // Base prices per service + material combo
        $jerseyService  = Service::where('slug', 'jersey-custom')->first();
        $textileService = Service::where('slug', 'textile-printing')->first();
        $hijabService   = Service::where('slug', 'hijab-printing')->first();

        $dryFit  = Material::where('name', 'Dry Fit')->first();
        $milano  = Material::where('name', 'Milano')->first();
        $paragon = Material::where('name', 'Paragon')->first();
        $voal    = Material::where('name', 'Voal Premium')->first();
        $satin   = Material::where('name', 'Satin Velvet')->first();
        $katun   = Material::where('name', 'Katun Combat')->first();

        $prices = [];

        if ($jerseyService) {
            if ($dryFit)  $prices[] = ['service_id' => $jerseyService->id, 'material_id' => $dryFit->id,  'base_price' => 45000];
            if ($milano)  $prices[] = ['service_id' => $jerseyService->id, 'material_id' => $milano->id,  'base_price' => 55000];
            if ($paragon) $prices[] = ['service_id' => $jerseyService->id, 'material_id' => $paragon->id, 'base_price' => 60000];
        }

        if ($textileService) {
            if ($katun)  $prices[] = ['service_id' => $textileService->id, 'material_id' => $katun->id,  'base_price' => 40000];
            if ($milano) $prices[] = ['service_id' => $textileService->id, 'material_id' => $milano->id, 'base_price' => 52000];
        }

        if ($hijabService) {
            if ($voal)  $prices[] = ['service_id' => $hijabService->id, 'material_id' => $voal->id,  'base_price' => 35000];
            if ($satin) $prices[] = ['service_id' => $hijabService->id, 'material_id' => $satin->id, 'base_price' => 50000];
        }

        foreach ($prices as $price) {
            CalculatorPrice::firstOrCreate(
                ['service_id' => $price['service_id'], 'material_id' => $price['material_id']],
                array_merge($price, ['is_active' => true])
            );
        }
    }
}
