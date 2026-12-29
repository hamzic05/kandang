<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $data = [
            [
                'code' => 'MED001',
                'name' => 'Vitamin Ayam',
                'type' => 'vitamin',
                'brand' => 'Medion',
                'form' => 'liquid',
                'stock_unit' => 'ml',
                'description' => 'Vitamin tambahan untuk membantu menjaga kesehatan dan daya tahan tubuh ayam.',
                'is_active' => true,
            ],
            [
                'code' => 'MED002',
                'name' => 'Vaksin ND',
                'type' => 'vaccine',
                'brand' => 'Medion',
                'form' => 'liquid',
                'stock_unit' => 'dose',
                'description' => 'Vaksin untuk membantu mencegah penyakit Newcastle Disease pada ayam.',
                'is_active' => true,
            ],
            [
                'code' => 'MED003',
                'name' => 'Vaksin Gumboro',
                'type' => 'vaccine',
                'brand' => 'Medion',
                'form' => 'powder',
                'stock_unit' => 'dose',
                'description' => 'Vaksin untuk pencegahan penyakit Gumboro atau Infectious Bursal Disease.',
                'is_active' => true,
            ],
            [
                'code' => 'MED004',
                'name' => 'Elektrolit',
                'type' => 'supplement',
                'brand' => 'Medion',
                'form' => 'powder',
                'stock_unit' => 'gram',
                'description' => 'Suplemen elektrolit untuk membantu menjaga keseimbangan cairan tubuh ayam.',
                'is_active' => true,
            ],
            [
                'code' => 'MED005',
                'name' => 'Antibiotik Ternak',
                'type' => 'medicine',
                'brand' => 'Generic',
                'form' => 'powder',
                'stock_unit' => 'gram',
                'description' => 'Obat untuk penanganan infeksi bakteri sesuai petunjuk dokter hewan.',
                'is_active' => true,
            ],
            [
                'code' => 'MED006',
                'name' => 'Vitamin B Kompleks',
                'type' => 'vitamin',
                'brand' => 'Generic',
                'form' => 'tablet',
                'stock_unit' => 'tablet',
                'description' => 'Vitamin B kompleks untuk membantu memenuhi kebutuhan vitamin ayam.',
                'is_active' => true,
            ],
            [
                'code' => 'MED007',
                'name' => 'Vitamin C',
                'type' => 'vitamin',
                'brand' => 'Generic',
                'form' => 'powder',
                'stock_unit' => 'gram',
                'description' => 'Vitamin tambahan untuk mendukung kondisi tubuh ayam saat mengalami stres.',
                'is_active' => true,
            ],
            [
                'code' => 'MED008',
                'name' => 'Obat Cacing',
                'type' => 'medicine',
                'brand' => 'Generic',
                'form' => 'liquid',
                'stock_unit' => 'ml',
                'description' => 'Obat untuk penanganan infestasi cacing pada ayam sesuai petunjuk penggunaan.',
                'is_active' => true,
            ],
            [
                'code' => 'MED009',
                'name' => 'Probiotik Ternak',
                'type' => 'supplement',
                'brand' => 'Generic',
                'form' => 'liquid',
                'stock_unit' => 'ml',
                'description' => 'Suplemen probiotik untuk membantu menjaga kesehatan pencernaan ayam.',
                'is_active' => true,
            ],
            [
                'code' => 'MED010',
                'name' => 'Antiseptik Kandang',
                'type' => 'medicine',
                'brand' => 'Generic',
                'form' => 'liquid',
                'stock_unit' => 'ml',
                'description' => 'Cairan antiseptik untuk kebutuhan sanitasi dan kebersihan kandang.',
                'is_active' => false,
            ],
        ];

        foreach ($data as $item) {
            DB::table('medicines')->updateOrInsert(
                ['code' => $item['code']],
                array_merge($item, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
