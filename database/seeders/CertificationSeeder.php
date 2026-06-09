<?php

namespace Database\Seeders;

use App\Models\Certification;
use Illuminate\Database\Seeder;

class CertificationSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'Terdaftar DJKI', 'subtitle' => 'Hak Kekayaan Intelektual', 'sort_order' => 1],
            ['title' => 'Workshop Sendiri', 'subtitle' => 'Produksi In-House', 'sort_order' => 2],
            ['title' => 'Amanah & Bergaransi', 'subtitle' => 'Garansi Produk', 'sort_order' => 3],
            ['title' => 'Melayani Seluruh Indonesia', 'subtitle' => 'Pengiriman Nasional', 'sort_order' => 4],
        ];

        foreach ($items as $item) {
            Certification::firstOrCreate(['title' => $item['title']], array_merge($item, ['is_active' => true]));
        }
    }
}
