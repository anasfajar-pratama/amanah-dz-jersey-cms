<?php

namespace Database\Seeders;

use App\Models\HeroSection;
use Illuminate\Database\Seeder;

class HeroSectionSeeder extends Seeder
{
    public function run(): void
    {
        HeroSection::updateOrCreate(['id' => 1], [
            'eyebrow_text'          => 'Produsen Jersey Custom #1',
            'title'                 => 'Jersey Custom & Textile Printing',
            'description'           => 'Kami memproduksi jersey custom, kain printing, dan hijab printing dengan kualitas premium. Workshop sendiri, harga transparan, dan pengerjaan bergaransi.',
            'primary_button_text'   => 'Order Sekarang',
            'primary_button_link'   => '#kontak',
            'secondary_button_text' => 'Lihat Layanan',
            'secondary_button_link' => '#layanan',
        ]);
    }
}
