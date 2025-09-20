<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'superadmin',
                'display_name' => 'Super Admin',
                'description' => 'Akses penuh ke seluruh sistem termasuk restore data yang dihapus',
                'permissions' => [
                    'asset.create', 'asset.read', 'asset.update', 'asset.delete', 'asset.restore',
                    'transaction.create', 'transaction.read', 'transaction.update', 'transaction.delete', 'transaction.restore', 'transaction.approve',
                    'disposition.create', 'disposition.read', 'disposition.update', 'disposition.delete', 'disposition.restore', 'disposition.approve',
                    'user.create', 'user.read', 'user.update', 'user.delete', 'user.restore',
                    'role.create', 'role.read', 'role.update', 'role.delete',
                    'department.create', 'department.read', 'department.update', 'department.delete',
                    'category.create', 'category.read', 'category.update', 'category.delete',
                    'report.read', 'setting.update'
                ]
            ],
            [
                'name' => 'admin',
                'display_name' => 'Admin',
                'description' => 'Akses ke seluruh aplikasi kecuali restore data dan setting umum',
                'permissions' => [
                    'asset.create', 'asset.read', 'asset.update', 'asset.delete',
                    'transaction.create', 'transaction.read', 'transaction.update', 'transaction.delete', 'transaction.approve',
                    'disposition.create', 'disposition.read', 'disposition.update', 'disposition.delete', 'disposition.approve',
                    'user.create', 'user.read', 'user.update', 'user.delete',
                    'role.read',
                    'department.create', 'department.read', 'department.update', 'department.delete',
                    'category.create', 'category.read', 'category.update', 'category.delete',
                    'report.read'
                ]
            ],
            [
                'name' => 'staff',
                'display_name' => 'Staff',
                'description' => 'Akses terbatas untuk input dan lihat data aset',
                'permissions' => [
                    'asset.create', 'asset.read', 'asset.update',
                    'transaction.create', 'transaction.read',
                    'disposition.create', 'disposition.read',
                    'report.read'
                ]
            ],
            [
                'name' => 'kepala_desa',
                'display_name' => 'Kepala Desa',
                'description' => 'Akses untuk approval dan monitoring',
                'permissions' => [
                    'asset.read',
                    'transaction.read', 'transaction.approve',
                    'disposition.read', 'disposition.approve',
                    'report.read'
                ]
            ]
        ];

        foreach ($roles as $role) {
            \App\Models\Role::create($role);
        }
    }
}
