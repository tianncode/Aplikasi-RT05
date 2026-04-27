<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kependudukan.test'],
            [
                'name'      => 'Administrator',
                'email'     => 'admin@kependudukan.test',
                'password'  => Hash::make('password'),
                'role'      => 'admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@kependudukan.test'],
            [
                'name'      => 'Petugas Kelurahan',
                'email'     => 'petugas@kependudukan.test',
                'password'  => Hash::make('password'),
                'role'      => 'petugas',
                'is_active' => true,
            ]
        );
    }
}
