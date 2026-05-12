<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use Database\Seeders\CoursesSeeder;
use Database\Seeders\ModulesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseModuleVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_page_shows_modules_from_that_course(): void
    {
        $course = Course::create([
            'title' => 'Python для начинающих',
            'description' => 'Базовый курс',
        ]);

        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Старт и базовый синтаксис',
        ]);

        Lesson::create([
            'module_id' => $module->id,
            'title' => 'Урок 1',
            'content' => 'Контент урока',
        ]);

        $response = $this->get(route('courses.show', $course));

        $response->assertOk();
        $response->assertSee('Модули курса');
        $response->assertSee('Старт и базовый синтаксис');
        $response->assertSee('Уроков в модуле: 1');
    }

    public function test_modules_index_shows_course_overview_with_modules(): void
    {
        $course = Course::create([
            'title' => 'Python для веба',
            'description' => 'Веб-разработка',
        ]);

        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Маршруты, контроллеры и шаблоны',
        ]);

        Lesson::create([
            'module_id' => $module->id,
            'title' => 'Урок 1',
            'content' => 'Контент урока',
        ]);

        $response = $this->get(route('modules.index'));

        $response->assertOk();
        $response->assertSee('Какие модули уже входят в курсы');
        $response->assertSee('Python для веба');
        $response->assertSee('Маршруты, контроллеры и шаблоны');
        $response->assertSee('1 ур.');
    }

    public function test_guide_uses_database_modules_for_default_locale(): void
    {
        $course = Course::create([
            'title' => 'Python roadmap',
            'description' => 'Track',
        ]);

        $firstModule = Module::create([
            'course_id' => $course->id,
            'title' => 'Custom module A',
        ]);

        $secondModule = Module::create([
            'course_id' => $course->id,
            'title' => 'Custom module B',
        ]);

        Lesson::create([
            'module_id' => $firstModule->id,
            'title' => 'Lesson A1',
            'content' => 'Lesson A1 content',
        ]);

        Lesson::create([
            'module_id' => $secondModule->id,
            'title' => 'Lesson B1',
            'content' => 'Lesson B1 content',
        ]);

        $response = $this->withSession(['locale' => 'ru'])
            ->get(route('site.layouts.guide'));

        $response->assertOk();
        $response->assertSee('Custom module A');
        $response->assertSee('Custom module B');
        $response->assertSee('Lesson A1');
        $response->assertSee('Lesson B1');
    }

    public function test_guide_keeps_database_modules_after_locale_switch(): void
    {
        $course = Course::create([
            'title' => 'Python roadmap',
            'description' => 'Track',
        ]);

        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Custom module A',
        ]);

        Lesson::create([
            'module_id' => $module->id,
            'title' => 'Lesson A1',
            'content' => 'Lesson A1 content',
        ]);

        $response = $this->withSession(['locale' => 'en'])
            ->get(route('site.layouts.guide'));

        $response->assertOk();
        $response->assertSee('Interactive Python course');
        $response->assertSee('Custom module A');
        $response->assertSee('Lesson A1');
    }

    public function test_guide_is_empty_when_database_is_empty(): void
    {
        $response = $this->withSession(['locale' => 'en'])
            ->get(route('site.layouts.guide'));

        $response->assertOk();
        $response->assertSee('Interactive Python course');
        $response->assertSee('Course is empty');
        $response->assertDontSee('Introduction');
        $response->assertDontSee('Python Basics I');
    }

    public function test_guide_keeps_seed_database_modules_after_locale_switch(): void
    {
        foreach (CoursesSeeder::courseBlueprint() as $courseData) {
            $course = Course::create([
                'title' => $courseData['title'],
                'description' => $courseData['description'],
            ]);

            foreach (ModulesSeeder::modulesByCourse()[$course->title] ?? [] as $moduleTitle) {
                $module = Module::create([
                    'course_id' => $course->id,
                    'title' => $moduleTitle,
                ]);

                Lesson::create([
                    'module_id' => $module->id,
                    'title' => 'Seed lesson',
                    'content' => 'Seed lesson content',
                ]);
            }
        }

        $response = $this->withSession(['locale' => 'en'])
            ->get(route('site.layouts.guide'));

        $response->assertOk();
        $response->assertSee('Interactive Python course');
        $response->assertSee('Старт и базовый синтаксис');
        $response->assertSee('Условия, циклы и коллекции');
        $response->assertSee('Функции и работа с файлами');
        $response->assertDontSee('Introduction');
    }
}
