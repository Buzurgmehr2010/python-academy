<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Module;
use Illuminate\Database\Seeder;

class ModulesSeeder extends Seeder
{
    public static function modulesByCourse(): array
    {
        return [
            'Python для начинающих' => [
                'Старт и базовый синтаксис',
                'Условия, циклы и коллекции',
                'Функции и работа с файлами',
            ],
            'Python для веба' => [
                'Основы веб-разработки и HTTP',
                'Маршруты, контроллеры и шаблоны',
                'База данных, формы и авторизация',
            ],
            'Python Data Science' => [
                'NumPy и численные вычисления',
                'Pandas и подготовка данных',
                'Визуализация и аналитический отчет',
            ],
        ];
    }

    public function run(): void
    {
        // Удаляем старые модули, чтобы не оставались записи из новых сидов.
        Module::query()->delete();

        foreach (Course::all() as $course) {
            $titles = self::modulesByCourse()[$course->title] ?? [
                'Подготовка окружения',
                'Практика ключевых навыков',
                'Финальный мини-проект',
            ];

            foreach ($titles as $title) {
                Module::create([
                    'course_id' => $course->id,
                    'title' => $title,
                ]);
            }
        }
    }
}
