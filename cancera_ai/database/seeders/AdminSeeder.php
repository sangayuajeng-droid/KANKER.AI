<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // Penting: Panggil Model User
use Illuminate\Support\Facades\Hash; // Penting: Untuk enkripsi password

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Cancera',
            'email' => 'admin@cancera.com',
            'password' => Hash::make('password123'),
            'role' => 'admin', 
        ]);
    }
}