<?php

namespace Database\Seeders;

use App\Models\TrustPoint;
use Illuminate\Database\Seeder;

class TrustPointSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'Produksi Sendiri',    'description' => 'Workshop in-house di Karawang dengan mesin sublimasi terkini. Tidak ada perantara, kualitas terjamin.',           'sort_order' => 1],
            ['title' => 'Garansi Produk',      'description' => 'Setiap produk kami bergaransi. Jika ada cacat produksi, kami ganti tanpa pertanyaan.',                          'sort_order' => 2],
            ['title' => 'Legalitas DJKI',      'description' => 'Terdaftar resmi di Direktorat Jenderal Kekayaan Intelektual. Brand kami sah dan terlindungi.',                  'sort_order' => 3],
            ['title' => 'Customer Support',    'description' => 'Tim kami siap membantu dari konsultasi desain hingga after-sales. Respon cepat via WhatsApp.',                  'sort_order' => 4],
        ];

        foreach ($items as $item) {
            TrustPoint::firstOrCreate(['title' => $item['title']], array_merge($item, ['is_active' => true]));
        }
    }
}
