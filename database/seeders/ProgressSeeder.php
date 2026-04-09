<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Progress;
use App\Models\User;
use App\Models\Lesson;

class ProgressSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        foreach (Lesson::all() as $lesson) {
            Progress::firstOrCreate(
                ['user_id' => $user->id, 'lesson_id' => $lesson->id],
                ['completed' => rand(0,1)]
            );
        }
    }
}