<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Submission;
use App\Models\User;
use App\Models\Task;

class SubmissionsSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        foreach (Task::all() as $task) {
            Submission::firstOrCreate(
                ['user_id' => $user->id, 'task_id' => $task->id],
                ['code' => 'print("Hello World")', 'status' => 'accepted']
            );
        }
    }
}