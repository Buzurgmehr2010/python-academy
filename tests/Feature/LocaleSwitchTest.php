<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleSwitchTest extends TestCase
{
    use RefreshDatabase;

    public function test_locale_switch_route_stores_selected_locale_in_session(): void
    {
        $response = $this->from(route('site.layouts.app'))
            ->get(route('locale.switch', ['locale' => 'tg']));

        $response->assertRedirect(route('site.layouts.app'));
        $response->assertSessionHas('locale', 'tg');
    }

    public function test_locale_switch_from_legacy_ru_trainer_redirects_to_canonical_trainer_route(): void
    {
        $response = $this->withSession(['locale' => 'ru'])
            ->get(route('locale.switch', [
                'locale' => 'en',
                'redirect' => route('site.layouts.ru.trainer'),
            ]));

        $response->assertRedirect(route('site.layouts.trainer'));
        $response->assertSessionHas('locale', 'en');
    }

    public function test_locale_switch_from_legacy_ru_sandbox_redirects_to_canonical_sandbox_route_with_query(): void
    {
        $legacySandboxUrl = route('site.layouts.ru.sandbox', [
            'example' => 'demo',
            'example_title' => 'Test example',
        ]);

        $response = $this->withSession(['locale' => 'ru'])
            ->get(route('locale.switch', [
                'locale' => 'tg',
                'redirect' => $legacySandboxUrl,
            ]));

        $response->assertRedirect(route('site.layouts.sandbox', [
            'example' => 'demo',
            'example_title' => 'Test example',
        ]));
        $response->assertSessionHas('locale', 'tg');
    }

    public function test_public_page_uses_selected_locale_for_html_lang(): void
    {
        $response = $this->withSession(['locale' => 'en'])
            ->get(route('site.layouts.app'));

        $response->assertOk();
        $response->assertSee('lang="en"', false);
        $response->assertSee('🌐 EN');
    }

    public function test_auth_pages_render_in_selected_locale(): void
    {
        $loginResponse = $this->withSession(['locale' => 'en'])
            ->get(route('login'));

        $loginResponse->assertOk();
        $loginResponse->assertSee('lang="en"', false);
        $loginResponse->assertSee('Welcome');
        $loginResponse->assertSee('Sign in to access your courses');
        $loginResponse->assertSee('Remember me');
        $loginResponse->assertSee('Forgot your password?');

        $registerResponse = $this->withSession(['locale' => 'tg'])
            ->get(route('register'));

        $registerResponse->assertOk();
        $registerResponse->assertSee('lang="tg"', false);
        $registerResponse->assertSee('Эҷоди ҳисоб');
        $registerResponse->assertSee('Барои дастрасӣ ба курсҳо ва пайгирии пешрафт бақайдгирӣ кунед.');
        $registerResponse->assertSee('Гузарвожаро тасдиқ кунед');
        $registerResponse->assertSee('Аллакай ҳисоб доред?');
    }

    public function test_dashboard_uses_selected_locale_for_main_content(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
        ]);

        $englishResponse = $this->withSession(['locale' => 'en'])
            ->actingAs($user)
            ->get(route('dashboard'));

        $englishResponse->assertOk();
        $englishResponse->assertSee('lang="en"', false);
        $englishResponse->assertSee('Welcome, Test User!');
        $englishResponse->assertSee('Key metrics');
        $englishResponse->assertSee('Open public guide');
        $englishResponse->assertDontSee('Добро пожаловать, Test User!');

        $tajikResponse = $this->withSession(['locale' => 'tg'])
            ->actingAs($user)
            ->get(route('dashboard'));

        $tajikResponse->assertOk();
        $tajikResponse->assertSee('lang="tg"', false);
        $tajikResponse->assertSee('Хуш омадед, Test User!');
        $tajikResponse->assertSee('Нишондиҳандаҳои асосӣ');
        $tajikResponse->assertSee('Кушодани guide-и оммавӣ');
        $tajikResponse->assertDontSee('Добро пожаловать, Test User!');
    }

    public function test_crud_pages_use_selected_locale_for_main_content(): void
    {
        $user = User::factory()->create();

        $englishCoursesResponse = $this->withSession(['locale' => 'en'])
            ->actingAs($user)
            ->get(route('courses.index'));

        $englishCoursesResponse->assertOk();
        $englishCoursesResponse->assertSee('lang="en"', false);
        $englishCoursesResponse->assertSee('Course list');
        $englishCoursesResponse->assertSee('There are no courses yet. Add the first course to get started.');

        $englishModulesCreateResponse = $this->withSession(['locale' => 'en'])
            ->actingAs($user)
            ->get(route('modules.create'));

        $englishModulesCreateResponse->assertOk();
        $englishModulesCreateResponse->assertSee('Select a course and enter a module title.');
        $englishModulesCreateResponse->assertSee('Create at least one course first.');

        $englishUsersCreateResponse = $this->withSession(['locale' => 'en'])
            ->actingAs($user)
            ->get(route('users.create'));

        $englishUsersCreateResponse->assertOk();
        $englishUsersCreateResponse->assertSee('Specify name, email, and password.');
        $englishUsersCreateResponse->assertSee('Email');

        $tajikCoursesResponse = $this->withSession(['locale' => 'tg'])
            ->actingAs($user)
            ->get(route('courses.index'));

        $tajikCoursesResponse->assertOk();
        $tajikCoursesResponse->assertSee('lang="tg"', false);
        $tajikCoursesResponse->assertSee('Рӯйхати курсҳо');
        $tajikCoursesResponse->assertSee('Ҳоло курсҳо нестанд. Барои оғоз аввалин курсро илова кунед.');

        $tajikModulesCreateResponse = $this->withSession(['locale' => 'tg'])
            ->actingAs($user)
            ->get(route('modules.create'));

        $tajikModulesCreateResponse->assertOk();
        $tajikModulesCreateResponse->assertSee('Курсро интихоб кунед ва номи модулро ворид кунед.');
        $tajikModulesCreateResponse->assertSee('Аввал ҳадди ақал як курс созед.');

        $tajikUsersCreateResponse = $this->withSession(['locale' => 'tg'])
            ->actingAs($user)
            ->get(route('users.create'));

        $tajikUsersCreateResponse->assertOk();
        $tajikUsersCreateResponse->assertSee('Ном, email ва гузарвожаро нишон диҳед.');
        $tajikUsersCreateResponse->assertDontSee('Укажите имя, email и пароль.');
    }

    public function test_seeded_crud_content_is_translated_for_selected_locale(): void
    {
        $user = User::factory()->create();

        $course = Course::create([
            'title' => 'Python для начинающих',
            'description' => 'Освой Python с нуля через практику',
        ]);

        $module = Module::create([
            'course_id' => $course->id,
            'title' => 'Старт и базовый синтаксис',
        ]);

        $lesson = Lesson::create([
            'module_id' => $module->id,
            'title' => 'Урок 1: Установка и первый скрипт',
            'content' => 'seeded lesson content',
        ]);

        $task = Task::create([
            'lesson_id' => $lesson->id,
            'title' => 'Задание к уроку: Урок 1: Установка и первый скрипт',
            'description' => 'Выполни практическое задание по материалам урока. Покажи рабочее решение, учти основные граничные случаи и кратко объясни ход решения.',
            'difficulty' => 'medium',
        ]);

        $coursesResponse = $this->withSession(['locale' => 'en'])
            ->actingAs($user)
            ->get(route('courses.index'));

        $coursesResponse->assertOk();
        $coursesResponse->assertSee('Python for beginners');
        $coursesResponse->assertSee('Master Python from scratch through practice');
        $coursesResponse->assertDontSee('Освой Python с нуля через практику');

        $modulesResponse = $this->withSession(['locale' => 'en'])
            ->actingAs($user)
            ->get(route('modules.index'));

        $modulesResponse->assertOk();
        $modulesResponse->assertSee('Getting started and basic syntax');
        $modulesResponse->assertDontSee('Старт и базовый синтаксис');

        $taskResponse = $this->withSession(['locale' => 'en'])
            ->actingAs($user)
            ->get(route('tasks.show', $task));

        $taskResponse->assertOk();
        $taskResponse->assertSee('Task for lesson: Lesson 1: Installation and first script');
        $taskResponse->assertSee('Complete a practical task based on the lesson materials.');
        $taskResponse->assertDontSee('Задание к уроку: Урок 1: Установка и первый скрипт');
    }

    public function test_trainer_page_uses_selected_locale_for_main_content(): void
    {
        $response = $this->withSession(['locale' => 'en'])
            ->get(route('site.layouts.trainer'));

        $response->assertOk();
        $response->assertSee('Python trainer tasks');
        $response->assertSee('Search');
        $response->assertSee('Palindrome check');
        $response->assertSee('Navigation');
    }

    public function test_trainer_page_keeps_russian_tasks_for_russian_locale(): void
    {
        $response = $this->withSession(['locale' => 'ru'])
            ->get(route('site.layouts.trainer'));

        $response->assertOk();
        $response->assertSee('Проверка палиндрома');
        $response->assertSee('Поиск');
        $response->assertDontSee('Palindrome check');
    }

    public function test_public_content_pages_render_in_selected_locale(): void
    {
        $response = $this->withSession(['locale' => 'en'])
            ->get(route('site.layouts.app'));

        $response->assertOk();
        $response->assertSee('Interactive online');
        $response->assertSee('Who this course is for');
        $response->assertSee('Get a certificate');
        $response->assertSee('Certificate stating that');
        $response->assertSee('Authorized signature');

        $directoryResponse = $this->withSession(['locale' => 'en'])
            ->get(route('site.layouts.directory'));

        $directoryResponse->assertOk();
        $directoryResponse->assertSee('Python function reference');
        $directoryResponse->assertSee('Search functions');

        $functionResponse = $this->withSession(['locale' => 'en'])
            ->get(route('site.layouts.function', ['function' => 'print']));

        $functionResponse->assertOk();
        $functionResponse->assertSee('Syntax');
        $functionResponse->assertSee('Run in sandbox');
        $functionResponse->assertSee('The Python function or method');
        $functionResponse->assertDontSee('Выводит значения в стандартный поток вывода');

        $sandboxResponse = $this->withSession(['locale' => 'en'])
            ->get(route('site.layouts.sandbox'));

        $sandboxResponse->assertOk();
        $sandboxResponse->assertSee('Python sandbox');
        $sandboxResponse->assertSee('Ask Gemini');

        $guideResponse = $this->withSession(['locale' => 'en'])
            ->get(route('site.layouts.guide'));

        $guideResponse->assertOk();
        $guideResponse->assertSee('Interactive Python course');
        $guideResponse->assertSee('Course is empty');
        $guideResponse->assertSee('Reset progress');
        $guideResponse->assertDontSee('Introduction');

        $interviewResponse = $this->withSession(['locale' => 'en'])
            ->get(route('site.layouts.interview'));

        $interviewResponse->assertOk();
        $interviewResponse->assertSee('Interview questions');
        $interviewResponse->assertSee('Start training');
        $interviewResponse->assertSee('All questions');
        $interviewResponse->assertSee('What is Python and what are its main features?');

        $guideTajikResponse = $this->withSession(['locale' => 'tg'])
            ->get(route('site.layouts.guide'));

        $guideTajikResponse->assertOk();
        $guideTajikResponse->assertSee('Курси интерактивии Python');
        $guideTajikResponse->assertSee('Курс ҳоло холӣ аст');
        $guideTajikResponse->assertDontSee('Муқаддима');

        $appTajikResponse = $this->withSession(['locale' => 'tg'])
            ->get(route('site.layouts.app'));

        $appTajikResponse->assertOk();
        $appTajikResponse->assertSee('Сертификат тасдиқ мекунад, ки');
        $appTajikResponse->assertSee('Имзои ваколатдор');

        $interviewTajikResponse = $this->withSession(['locale' => 'tg'])
            ->get(route('site.layouts.interview'));

        $interviewTajikResponse->assertOk();
        $interviewTajikResponse->assertSee('Саволҳои мусоҳиба');
        $interviewTajikResponse->assertSee('Python чист ва хусусиятҳои асосии он кадоманд?');
        $interviewTajikResponse->assertDontSee('What is Python and what are its main features?');
    }
}
