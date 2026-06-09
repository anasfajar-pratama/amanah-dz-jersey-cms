<?php

namespace Database\Seeders;

use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class WebsiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        WebsiteSetting::updateOrCreate(['id' => 1], [
            'site_name'       => 'Amanah DZ Jersey Pro',
            'tagline'         => 'Produsen Jersey Custom, Textile & Hijab Printing Terpercaya',
            'meta_title'      => 'Amanah DZ Jersey Pro — Produsen Jersey Custom & Textile Printing',
            'meta_description'=> 'Produsen jersey custom, kain printing, dan hijab printing premium. Kualitas terbaik, harga transparan, pengerjaan amanah dan bergaransi. Melayani seluruh Indonesia.',
            'whatsapp_primary'=> '6281318988499',
            'email'           => 'kebunkembangkode@gmail.com',
            'address'         => 'Perum Kebon Kembang Asri Blok C2/3A',
            'instagram_url'   => 'https://instagram.com/amanahdz',
            'copyright_text'  => '© ' . date('Y') . ' Amanah DZ Jersey Pro. All rights reserved.',
        ]);
    }
}
