<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Role harus dibuat lebih dulu
        $this->call(RoleSeeder::class);

        // Akun admin default (jangan dipakai di production dengan password ini)
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@library.com'],
            [
                'name'       => 'Admin',
                'password'   => Hash::make('admin12345'),
                'role_id'    => 1,
                'status'     => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}