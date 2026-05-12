<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Progress;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudIndexLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_index_pages_render_readable_tables(): void
    {
        $user = User::factory()->create([
            'name' => 'Иван Петров',
            'email' => 'ivan@example.com',
        ]);

        $course = Course::create([
            'title' => 'Python для начинающих',
            'description' => 'Освой Python с нуля',
        ]);

        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Старт и базовый синтаксис',
        ]);

        $lesson = Lesson::create([
            'module_id' => $module->id,
            'title' => 'Урок 1: Переменные',
            'content' => 'Контент по переменным',
        ]);

        $task = Task::create([
            'lesson_id' => $lesson->id,
            'title' => 'Практика по переменным',
            'description' => 'Описание задания',
            'difficulty' => 'easy',
        ]);

        $submission = Submission::create([
            'user_id' => $user->id,
            'task_id' => $task->id,
            'code' => 'print("hello")',
            'status' => 'accepted',
        ]);

        $progress = Progress::create([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
            'completed' => true,
        ]);

        $certificate = Certificate::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'unique_id' => 'CERT-001',
        ]);

        $pages = [
            [route('courses.index'), 'Структура', 'Python для начинающих'],
            [route('lessons.index'), 'Содержание', 'Урок 1: Переменные'],
            [route('tasks.index'), 'Сложность', 'Практика по переменным'],
            [route('users.index'), 'Email', 'ivan@example.com'],
            [route('progress.index'), 'Статус', 'Прогресс #'.$progress->id],
            [route('certificates.index'), 'Код', 'CERT-001'],
            [route('submissions.index'), 'Решение', 'Решение #'.$submission->id],
            [route('modules.index'), 'Все модули', 'Старт и базовый синтаксис'],
        ];

        foreach ($pages as [$url, $heading, $content]) {
            $response = $this->get($url);

            $response->assertOk();
            $response->assertSee($heading);
            $response->assertSee($content);
            $response->assertSee('Действия');
        }
    }
}
