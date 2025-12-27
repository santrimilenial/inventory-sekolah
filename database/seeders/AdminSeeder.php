<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sekolah.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Tambahkan staf contoh
        User::create([
            'name' => 'Staf 1',
            'email' => 'staf1@sekolah.com',
            'password' => Hash::make('password123'),
            'role' => 'staf',
        ]);
    }
}