<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceFeature;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name'              => 'Jersey Custom',
                'slug'              => 'jersey-custom',
                'category'          => 'jersey',
                'short_description' => 'Jersey custom full print sublimasi, desain bebas, cocok untuk tim olahraga, komunitas, dan event.',
                'tag'               => 'POPULAR',
                'is_featured'       => true,
                'sort_order'        => 1,
                'features'          => ['Free desain sampai deal', 'Full print sublimasi', 'Revisi tanpa batas', 'Bahan berkualitas premium', 'MOQ mulai 6 pcs'],
            ],
            [
                'name'              => 'Textile Printing',
                'slug'              => 'textile-printing',
                'category'          => 'textile',
                'short_description' => 'Cetak kain tekstil dengan teknologi printing terkini. Cocok untuk seragam, merchandise, dan fashion.',
                'tag'               => 'NEW',
                'is_featured'       => true,
                'sort_order'        => 2,
                'features'          => ['Printing resolusi tinggi', 'Warna tajam dan tahan lama', 'Berbagai pilihan bahan', 'Harga kompetitif'],
            ],
            [
                'name'              => 'Hijab Printing',
                'slug'              => 'hijab-printing',
                'category'          => 'hijab',
                'short_description' => 'Hijab printing custom dengan motif eksklusif. Bahan voal premium, satin velvet, dan berbagai pilihan kain berkualitas.',
                'tag'               => 'BEST VALUE',
                'is_featured'       => true,
                'sort_order'        => 3,
                'features'          => ['Bahan voal premium & satin', 'Motif full print custom', 'Jahitan rapi dan kuat', 'Harga grosir tersedia'],
            ],
        ];

        foreach ($services as $serviceData) {
            $features = $serviceData['features'];
            unset($serviceData['features']);

            $service = Service::firstOrCreate(['slug' => $serviceData['slug']], array_merge($serviceData, ['is_active' => true]));

            foreach ($features as $i => $feature) {
                ServiceFeature::firstOrCreate(
                    ['service_id' => $service->id, 'feature_text' => $feature],
                    ['sort_order' => $i + 1]
                );
            }
        }
    }
}
