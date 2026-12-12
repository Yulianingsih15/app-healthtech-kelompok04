<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'user1@harapanmedika.com'],
            [
                'name' => 'Ikhsan',
                'password' => 'User123',
                'role' => User::ROLE_USER1,
            ]
        );

        User::updateOrCreate(
            ['email' => 'user2@harapanmedika.com'],
            [
                'name' => 'Ginting',
                'password' => 'User123',
                'role' => User::ROLE_USER2,
            ]
        );
    }
}
