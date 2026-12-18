<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // AKUN ADMIN
        User::updateOrCreate(
            ['email' => 'admin@qilmacoffee.com'],
            [
                'name' => 'Admin Qilma Coffee',
                'password' => Hash::make('QilmaAdmin123!'),
                'role' => 'admin',
            ]
        );

        // AKUN KASIR
        User::updateOrCreate(
            ['email' => 'kasir@qilmacoffee.com'],
            [
                'name' => 'Kasir Qilma Coffee',
                'password' => Hash::make('QilmaKasir123!'),
                'role' => 'kasir',
            ]
        );
    }
}