<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssetCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Peralatan Kantor',
                'code' => 'PK',
                'description' => 'Peralatan dan perlengkapan kantor',
                'is_active' => true
            ],
            [
                'name' => 'Kendaraan',
                'code' => 'KD',
                'description' => 'Kendaraan operasional desa',
                'is_active' => true
            ],
            [
                'name' => 'Peralatan Pertanian',
                'code' => 'PP',
                'description' => 'Peralatan untuk kegiatan pertanian',
                'is_active' => true
            ],
            [
                'name' => 'Peralatan Kesehatan',
                'code' => 'KS',
                'description' => 'Peralatan kesehatan dan medis',
                'is_active' => true
            ],
            [
                'name' => 'Peralatan Olahraga',
                'code' => 'OR',
                'description' => 'Peralatan olahraga dan rekreasi',
                'is_active' => true
            ],
            [
                'name' => 'Peralatan Keamanan',
                'code' => 'KM',
                'description' => 'Peralatan keamanan dan keselamatan',
                'is_active' => true
            ],
            [
                'name' => 'Peralatan Komunikasi',
                'code' => 'PC',
                'description' => 'Peralatan komunikasi dan teknologi',
                'is_active' => true
            ],
            [
                'name' => 'Furniture',
                'code' => 'FR',
                'description' => 'Furniture dan perabotan',
                'is_active' => true
            ]
        ];

        foreach ($categories as $category) {
            \App\Models\AssetCategory::create($category);
        }
    }
}
