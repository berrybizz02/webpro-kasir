<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('user')->updateOrInsert(
            ['email' => 'superadmin@kasir.com'],
            [
                'nama' => 'Super Admin',
                'role' => '2',
                'status' => 1,
                'hp' => '081234567890',
                'password' => Hash::make('superadmin123'),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}