<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PakanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $data = [
            [
                'code' => 'FEED001',
                'name' => 'BR-1',
                'brand' => 'Charoen Pokphand',
                'feed_type' => 'starter',
                'protein_percent' => 21.00,
                'description' => 'Pakan ayam fase starter untuk mendukung pertumbuhan awal dan perkembangan tubuh ayam.',
                'is_active' => true,
            ],
            [
                'code' => 'FEED002',
                'name' => 'BR-2',
                'brand' => 'Charoen Pokphand',
                'feed_type' => 'grower',
                'protein_percent' => 19.00,
                'description' => 'Pakan ayam fase grower untuk mendukung pertumbuhan tulang, otot, dan perkembangan tubuh.',
                'is_active' => true,
            ],
            [
                'code' => 'FEED003',
                'name' => 'Pakan Pre Layer',
                'brand' => 'Japfa Comfeed',
                'feed_type' => 'pre_layer',
                'protein_percent' => 17.00,
                'description' => 'Pakan ayam menjelang masa produksi telur untuk mempersiapkan kebutuhan nutrisi sebelum memasuki fase bertelur.',
                'is_active' => true,
            ],
            [
                'code' => 'FEED004',
                'name' => 'Pakan Layer',
                'brand' => 'Japfa Comfeed',
                'feed_type' => 'layer',
                'protein_percent' => 17.50,
                'description' => 'Pakan ayam petelur pada masa produksi untuk membantu memenuhi kebutuhan nutrisi dan menjaga produktivitas telur.',
                'is_active' => true,
            ],
            [
                'code' => 'FEED005',
                'name' => 'Layer Feed Premium',
                'brand' => 'Charoen Pokphand',
                'feed_type' => 'layer',
                'protein_percent' => 18.00,
                'description' => 'Pakan ayam petelur dengan kandungan protein untuk mendukung pemeliharaan dan produksi telur.',
                'is_active' => true,
            ],
            [
                'code' => 'FEED006',
                'name' => 'Pakan Starter Premium',
                'brand' => 'Japfa Comfeed',
                'feed_type' => 'starter',
                'protein_percent' => 22.00,
                'description' => 'Pakan untuk ayam fase awal pertumbuhan dengan kandungan protein yang mendukung perkembangan ayam.',
                'is_active' => true,
            ],
            [
                'code' => 'FEED007',
                'name' => 'Pakan Grower Premium',
                'brand' => 'Charoen Pokphand',
                'feed_type' => 'grower',
                'protein_percent' => 18.50,
                'description' => 'Pakan ayam fase pertumbuhan untuk mendukung perkembangan fisik sebelum memasuki masa produksi.',
                'is_active' => true,
            ],
            [
                'code' => 'FEED008',
                'name' => 'Pakan Layer Cadangan',
                'brand' => 'Lokal',
                'feed_type' => 'layer',
                'protein_percent' => 17.00,
                'description' => 'Stok pakan cadangan untuk kebutuhan ayam petelur pada masa produksi.',
                'is_active' => false,
            ],
        ];

        foreach ($data as $item) {
            DB::table('feeds')->updateOrInsert(
                ['code' => $item['code']],
                array_merge($item, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
