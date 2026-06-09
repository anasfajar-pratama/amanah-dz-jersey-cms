<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            ['customer_name' => 'Budi Santoso',    'customer_position' => 'Manager Tim Futsal Karawang', 'review' => 'Jersey yang kami pesan sangat memuaskan! Kualitas bahan top, jahitan rapi, dan warna tidak pudar setelah dicuci berkali-kali. Highly recommended!', 'rating' => 5],
            ['customer_name' => 'Sari Dewi',       'customer_position' => 'Owner Brand Hijab Bandung',   'review' => 'Sudah 3x order hijab printing di sini. Kualitasnya konsisten bagus, pengiriman tepat waktu, dan tim desainnya sangat helpful.', 'rating' => 5],
            ['customer_name' => 'Ahmad Fauzi',     'customer_position' => 'Ketua Komunitas Sepeda',      'review' => 'Kami order jersey untuk komunitas 50 pcs. Hasilnya luar biasa, semua member puas. Pasti balik lagi untuk pesanan berikutnya!', 'rating' => 5],
            ['customer_name' => 'Lina Marlina',    'customer_position' => 'HR Manager PT XYZ',           'review' => 'Seragam kantor kami produksi di sini. Kualitas textile printing bagus, harga sangat kompetitif. Proses komunikasi juga sangat responsif.', 'rating' => 4],
            ['customer_name' => 'Rizky Pratama',   'customer_position' => 'Captain Tim Basket Kampus',   'review' => 'Jersey basket kami keren banget! Desain custom sesuai keinginan, bahan enak dipakai main, dan harganya terjangkau untuk mahasiswa.', 'rating' => 5],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::firstOrCreate(['customer_name' => $testimonial['customer_name']], array_merge($testimonial, ['is_active' => true]));
        }
    }
}
