<?php

namespace Database\Seeders;

use App\Models\ServiceArea;
use Illuminate\Database\Seeder;

class ServiceAreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            // Jabodetabek
            ['name' => 'Jakarta',    'category' => 'Jabodetabek', 'sort_order' => 1],
            ['name' => 'Bekasi',     'category' => 'Jabodetabek', 'sort_order' => 2],
            ['name' => 'Depok',      'category' => 'Jabodetabek', 'sort_order' => 3],
            ['name' => 'Tangerang',  'category' => 'Jabodetabek', 'sort_order' => 4],
            ['name' => 'Bogor',      'category' => 'Jabodetabek', 'sort_order' => 5],
            // Jawa Barat
            ['name' => 'Karawang',   'category' => 'Jawa Barat',  'sort_order' => 6],
            ['name' => 'Purwakarta', 'category' => 'Jawa Barat',  'sort_order' => 7],
            ['name' => 'Bandung',    'category' => 'Jawa Barat',  'sort_order' => 8],
            ['name' => 'Subang',     'category' => 'Jawa Barat',  'sort_order' => 9],
            ['name' => 'Cianjur',    'category' => 'Jawa Barat',  'sort_order' => 10],
            // Luar Jawa
            ['name' => 'Sumatera',   'category' => 'Luar Jawa',   'sort_order' => 11],
            ['name' => 'Kalimantan', 'category' => 'Luar Jawa',   'sort_order' => 12],
            ['name' => 'Sulawesi',   'category' => 'Luar Jawa',   'sort_order' => 13],
            ['name' => 'Bali & NTT', 'category' => 'Luar Jawa',   'sort_order' => 14],
        ];

        foreach ($areas as $area) {
            ServiceArea::firstOrCreate(['name' => $area['name']], array_merge($area, ['is_active' => true]));
        }
    }
}
