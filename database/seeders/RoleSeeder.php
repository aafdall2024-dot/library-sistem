<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['id' => 1, 'nama_role' => 'admin'],
            ['id' => 2, 'nama_role' => 'petugas'],
            ['id' => 3, 'nama_role' => 'anggota'],
        ];

        foreach ($roles as $role) {
            // updateOrInsert: aman dijalankan berulang, tidak membuat data ganda
            DB::table('role')->updateOrInsert(
                ['id' => $role['id']],
                ['nama_role' => $role['nama_role']]
            );
        }
    }
}