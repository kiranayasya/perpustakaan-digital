<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin Perpustakaan',   'email' => 'admin@perpus.com',   'role' => 'admin'],
            ['name' => 'Petugas Perpustakaan', 'email' => 'petugas@perpus.com', 'role' => 'petugas'],
            ['name' => 'Anggota Perpustakaan', 'email' => 'anggota@perpus.com', 'role' => 'anggota'],
        ];

        foreach ($users as $user) {
            User::create([
                'name'     => $user['name'],
                'email'    => $user['email'],
                'password' => Hash::make('password123'),
                'role'     => $user['role'],
            ]);
        }
    }
}

