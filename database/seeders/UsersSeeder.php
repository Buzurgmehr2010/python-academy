<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public const SEEDED_USER_EMAIL = 'admin@python-academy.test';

    public function run(): void
    {
        User::query()
            ->where('email', 'user@test.com')
            ->delete();

        User::firstOrCreate(
            ['email' => self::SEEDED_USER_EMAIL],
            [
                'name' => 'Python Academy Admin',
                'password' => Hash::make('password'),
            ]
        );
    }
}
