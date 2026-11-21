<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Anisa User',
                'email' => 'user@gmail.com',
                'password' => Hash::make('password123'),
                // 'role' => 'user', -> (Opsional: aktifkan baris ini jika tabel users di database kamu punya kolom 'role')
            ],
            [
                'name' => 'Admin Sidang',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('password123'),
                // 'role' => 'admin',
            ]
        ]);
    }
}