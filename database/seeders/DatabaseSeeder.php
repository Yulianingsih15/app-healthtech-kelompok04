<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Admin (akses penuh)
        User::updateOrCreate(
            ['email' => 'admin@healthtech.test'],
            [
                'name'     => 'Administrator',
                'password' => 'admin123',
                'role'     => User::ROLE_ADMIN,
            ]
        );

        // Akun User (akses terbatas)
        User::updateOrCreate(
            ['email' => 'user@healthtech.test'],
            [
                'name'     => 'Petugas',
                'password' => 'user123',
                'role'     => User::ROLE_USER,
            ]
        );
    }
}
