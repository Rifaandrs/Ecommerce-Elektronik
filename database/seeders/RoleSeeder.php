<?php

namespace Database\Seeders;

use App\Models\Role; // Pastikan Model Role sudah dibuat
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Data role yang ingin dibuat
        $roles = [
            ['role_name' => 'admin'],
            ['role_name' => 'user'],
        ];

        // 2. Loop untuk memasukkan data ke SQL
        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['role_name' => $role['role_name']], // Cek jika sudah ada (mencegah duplikat)
                $role
            );
        }
    }
}