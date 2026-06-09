<?php

namespace Database\Seeders;

use App\Models\AboutUs;
use Illuminate\Database\Seeder;

class AboutUsSeeder extends Seeder
{
    public function run(): void
    {
        AboutUs::updateOrCreate(['id' => 1], [
            'title'            => 'Tentang Amanah DZ Jersey Pro',
            'description'      => '<strong>Amanah DZ Jersey Pro</strong> adalah produsen jersey custom, textile printing, dan hijab printing yang telah berpengalaman melayani pelanggan dari seluruh Indonesia. Kami berkomitmen menghadirkan produk berkualitas dengan harga yang jujur dan transparan.',
            'legal_description'=> 'Amanah DZ Jersey Pro terdaftar secara resmi di DJKI (Direktorat Jenderal Kekayaan Intelektual) sebagai merek dagang yang sah dan terlindungi.',
            'badge_text'       => '5+ Tahun Berpengalaman',
            'production_text'  => 'Workshop sendiri di Karawang — produksi full in-house dengan mesin sublimasi terkini',
        ]);
    }
}
