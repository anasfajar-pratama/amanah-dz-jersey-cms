<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            WebsiteSettingSeeder::class,
            HeroSectionSeeder::class,
            CertificationSeeder::class,
            AboutUsSeeder::class,
            StatisticSeeder::class,
            ServiceSeeder::class,
            MaterialSeeder::class,
            CalculatorSeeder::class,
            PortfolioSeeder::class,
            TestimonialSeeder::class,
            ServiceAreaSeeder::class,
            TrustPointSeeder::class,
            ContactSeeder::class,
        ]);
    }
}
