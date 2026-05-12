<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Progress;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProgressSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()
            ->where('email', UsersSeeder::SEEDED_USER_EMAIL)
            ->first() ?? User::query()->first();

        if (! $user) {
            return;
        }

        foreach (Lesson::all() as $lesson) {
            Progress::firstOrCreate(
                ['user_id' => $user->id, 'lesson_id' => $lesson->id],
                ['completed' => rand(0, 1)]
            );
        }
    }
}
