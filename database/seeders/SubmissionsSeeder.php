<?php

namespace Database\Seeders;

use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class SubmissionsSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()
            ->where('email', UsersSeeder::SEEDED_USER_EMAIL)
            ->first() ?? User::query()->first();

        if (! $user) {
            return;
        }

        foreach (Task::all() as $task) {
            Submission::firstOrCreate(
                ['user_id' => $user->id, 'task_id' => $task->id],
                ['code' => 'print("Hello World")', 'status' => 'accepted']
            );
        }
    }
}
