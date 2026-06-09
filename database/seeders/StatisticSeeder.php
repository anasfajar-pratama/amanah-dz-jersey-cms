<?php

namespace Database\Seeders;

use App\Models\Statistic;
use Illuminate\Database\Seeder;

class StatisticSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['value' => '10.000+', 'label' => 'Jersey Diproduksi', 'sort_order' => 1],
            ['value' => '500+',    'label' => 'Pelanggan Puas',    'sort_order' => 2],
            ['value' => '5+',      'label' => 'Tahun Pengalaman',  'sort_order' => 3],
            ['value' => '34',      'label' => 'Provinsi Dikirim',  'sort_order' => 4],
        ];

        foreach ($items as $item) {
            Statistic::firstOrCreate(['label' => $item['label']], array_merge($item, ['is_active' => true]));
        }
    }
}
