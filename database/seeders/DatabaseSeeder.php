<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun untuk Admin Utama
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@gmail.com',
            'role'     => 'admin',
            'password' => Hash::make('password'),
        ]);

        // 2. Akun untuk User
        User::create([
            'name'     => 'User',
            'email'    => 'user@gmail.com',
            'role'     => 'user',
            'password' => Hash::make('password'),
        ]);
    }
}