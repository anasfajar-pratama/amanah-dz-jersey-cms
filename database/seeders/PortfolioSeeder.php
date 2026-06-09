<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $portfolios = [
            ['title' => 'Jersey Futsal Persija Jakarta',  'slug' => 'jersey-futsal-persija',  'category' => 'jersey',  'description' => 'Produksi 50 pcs jersey futsal full print sublimasi untuk tim Persija Jakarta.',  'is_featured' => true,  'sort_order' => 1],
            ['title' => 'Jersey Basket Universitas X',    'slug' => 'jersey-basket-universitas', 'category' => 'jersey',  'description' => 'Produksi 30 pcs jersey basket untuk tim kampus.',                            'is_featured' => true,  'sort_order' => 2],
            ['title' => 'Hijab Printing OOTD Collection', 'slug' => 'hijab-ootd-collection',   'category' => 'hijab',   'description' => 'Koleksi hijab printing motif floral eksklusif untuk brand lokal.',             'is_featured' => true,  'sort_order' => 3],
            ['title' => 'Seragam Textile Kantor ABC',     'slug' => 'seragam-kantor-abc',      'category' => 'textile', 'description' => 'Produksi 100 pcs seragam kantor berbahan katun combat berkualitas.',           'is_featured' => false, 'sort_order' => 4],
            ['title' => 'Jersey Komunitas Sepeda Jabar',  'slug' => 'jersey-komunitas-sepeda', 'category' => 'jersey',  'description' => 'Jersey komunitas sepeda dengan desain elegan dan bahan Dry Fit premium.',      'is_featured' => false, 'sort_order' => 5],
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::firstOrCreate(['slug' => $portfolio['slug']], array_merge($portfolio, ['is_active' => true]));
        }
    }
}
