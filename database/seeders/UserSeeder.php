<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        User::create([
            'username' => 'petugas',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas'
        ]);

        User::create([
            'username' => 'peminjam',
            'password' => Hash::make('peminjam123'),
            'role' => 'peminjam'
        ]);
    }
}
