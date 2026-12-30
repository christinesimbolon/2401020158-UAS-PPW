<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Dua akun uji: admin dan pembaca.
     * Password disimpan dalam bentuk hash (bcrypt).
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ruang.test'],
            [
                'name' => 'Admin Fasilitas',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pembaca@ruang.test'],
            [
                'name' => 'Pembaca Ruang',
                'password' => Hash::make('pembaca123'),
                'role' => 'pembaca',
            ]
        );
    }
}
