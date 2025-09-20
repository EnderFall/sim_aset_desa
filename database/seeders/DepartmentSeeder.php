<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Sekretariat Desa',
                'code' => 'SEK',
                'description' => 'Sekretariat dan administrasi desa',
                'is_active' => true
            ],
            [
                'name' => 'Badan Permusyawaratan Desa',
                'code' => 'BPD',
                'description' => 'Badan Permusyawaratan Desa',
                'is_active' => true
            ],
            [
                'name' => 'Lembaga Pemberdayaan Masyarakat',
                'code' => 'LPM',
                'description' => 'Lembaga Pemberdayaan Masyarakat',
                'is_active' => true
            ],
            [
                'name' => 'Pemberdayaan Kesejahteraan Keluarga',
                'code' => 'PKK',
                'description' => 'Pemberdayaan Kesejahteraan Keluarga',
                'is_active' => true
            ],
            [
                'name' => 'Karang Taruna',
                'code' => 'KT',
                'description' => 'Karang Taruna',
                'is_active' => true
            ],
            [
                'name' => 'Posyandu',
                'code' => 'POS',
                'description' => 'Pos Pelayanan Terpadu',
                'is_active' => true
            ],
            [
                'name' => 'BUMDes',
                'code' => 'BUM',
                'description' => 'Badan Usaha Milik Desa',
                'is_active' => true
            ]
        ];

        foreach ($departments as $department) {
            \App\Models\Department::create($department);
        }
    }
}
