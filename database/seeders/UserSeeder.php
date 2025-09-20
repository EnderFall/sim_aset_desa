<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@desa.com',
                'password' => bcrypt('password'),
                'role_id' => 1, // superadmin
                'department_id' => 1, // Sekretariat Desa
                'phone' => '081234567890',
                'address' => 'Kantor Desa',
                'is_active' => true
            ],
            [
                'name' => 'Admin Desa',
                'email' => 'admin@desa.com',
                'password' => bcrypt('password'),
                'role_id' => 2, // admin
                'department_id' => 1, // Sekretariat Desa
                'phone' => '081234567891',
                'address' => 'Kantor Desa',
                'is_active' => true
            ],
            [
                'name' => 'Staff Administrasi',
                'email' => 'staff@desa.com',
                'password' => bcrypt('password'),
                'role_id' => 3, // staff
                'department_id' => 1, // Sekretariat Desa
                'phone' => '081234567892',
                'address' => 'Kantor Desa',
                'is_active' => true
            ],
            [
                'name' => 'Kepala Desa',
                'email' => 'kepaladesa@desa.com',
                'password' => bcrypt('password'),
                'role_id' => 4, // kepala_desa
                'department_id' => 1, // Sekretariat Desa
                'phone' => '081234567893',
                'address' => 'Kantor Desa',
                'is_active' => true
            ]
        ];

        foreach ($users as $user) {
            \App\Models\User::create($user);
        }
    }
}
