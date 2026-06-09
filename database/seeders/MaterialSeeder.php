<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            ['name' => 'Dry Fit',       'category' => 'jersey',  'description' => 'Bahan ringan dan breathable, cocok untuk olahraga intens.',   'price_start' => 45000, 'sort_order' => 1],
            ['name' => 'Milano',        'category' => 'jersey',  'description' => 'Bahan premium dengan tekstur halus dan nyaman dipakai.',        'price_start' => 55000, 'sort_order' => 2],
            ['name' => 'Paragon',       'category' => 'jersey',  'description' => 'Bahan tebal berkualitas tinggi dengan daya serap baik.',         'price_start' => 60000, 'sort_order' => 3],
            ['name' => 'Voal Premium',  'category' => 'hijab',   'description' => 'Kain voal premium lembut dengan jatuh yang anggun.',             'price_start' => 35000, 'sort_order' => 4],
            ['name' => 'Satin Velvet',  'category' => 'hijab',   'description' => 'Kain satin velvet mewah dengan kilap elegan.',                  'price_start' => 50000, 'sort_order' => 5],
            ['name' => 'Katun Combat',  'category' => 'textile', 'description' => 'Katun combat 100% dengan kenyamanan maksimal.',                 'price_start' => 40000, 'sort_order' => 6],
        ];

        foreach ($materials as $material) {
            Material::firstOrCreate(['name' => $material['name']], array_merge($material, ['is_active' => true]));
        }
    }
}
