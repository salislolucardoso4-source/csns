<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('users')->upsert([
            [
                'name' => 'Super Administrator',
                'email' => 'admin@company-it.test',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'phone' => '6281200000001',
                'is_active' => true,
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Rina Sales Executive',
                'email' => 'sales@company-it.test',
                'password' => Hash::make('password123'),
                'role' => 'sales',
                'phone' => '6281200000002',
                'is_active' => true,
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Budi Content Editor',
                'email' => 'editor@company-it.test',
                'password' => Hash::make('password123'),
                'role' => 'editor',
                'phone' => '6281200000003',
                'is_active' => true,
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['email'], ['name', 'role', 'phone', 'is_active', 'updated_at']);
    }
}
