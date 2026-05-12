<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Task;
use Illuminate\Database\Seeder;

class TasksSeeder extends Seeder
{
    public function run(): void
    {
        $taskTemplate = [
            'description' => 'Выполни практическое задание по материалам урока. Покажи рабочее решение, учти основные граничные случаи и кратко объясни ход решения.',
            'difficulty' => 'medium',
        ];

        foreach (Lesson::all() as $lesson) {
            $attributes = [
                'lesson_id' => $lesson->id,
                'title' => 'Задание к уроку: '.$lesson->title,
                'description' => $taskTemplate['description'],
                'difficulty' => $taskTemplate['difficulty'],
            ];

            $task = Task::query()
                ->where('lesson_id', $lesson->id)
                ->orderBy('id')
                ->first();

            if ($task) {
                $task->update($attributes);

                Task::query()
                    ->where('lesson_id', $lesson->id)
                    ->whereKeyNot($task->id)
                    ->delete();

                continue;
            }

            Task::create($attributes);
        }
    }
}
