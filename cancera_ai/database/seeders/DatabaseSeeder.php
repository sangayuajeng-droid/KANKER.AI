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
        // 1. Akun ADMIN Spesial
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@cancera.ai',
            'password' => Hash::make('password123'),
            'usertype' => 'admin', // Levelnya Admin
        ]);

        // 2. Akun User Biasa (Untuk Tes)
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password123'),
            'usertype' => 'user', // Levelnya User
        ]);

        // 3. Panggil Seeder Artikel
        $this->call([
            ArticleSeeder::class,
        ]);
    }
}