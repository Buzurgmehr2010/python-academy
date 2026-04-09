<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\Lesson;

class TasksSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Lesson::all() as $lesson) {
            Task::firstOrCreate(
                ['lesson_id' => $lesson->id, 'title' => 'Задача 1'],
                ['description' => 'Описание задачи 1', 'difficulty' => 'easy']
            );
            Task::firstOrCreate(
                ['lesson_id' => $lesson->id, 'title' => 'Задача 2'],
                ['description' => 'Описание задачи 2', 'difficulty' => 'medium']
            );
        }
    }
}