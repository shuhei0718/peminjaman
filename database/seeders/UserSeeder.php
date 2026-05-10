<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Penting untuk memanggil model User
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Peminjaman',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
        ]);
    }
}