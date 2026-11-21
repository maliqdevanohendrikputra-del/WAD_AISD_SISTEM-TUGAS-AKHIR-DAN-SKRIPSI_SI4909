<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Kode bawaan (factory) sudah dihapus, ganti dengan ini:
        
        User::create([
            'name' => 'Anisa User',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Admin Sidang',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
        ]);
    }
}