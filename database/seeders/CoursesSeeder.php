<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CoursesSeeder extends Seeder
{
    public static function courseBlueprint(): array
    {
        return [
            ['title' => 'Python для начинающих', 'description' => 'Освой Python с нуля через практику'],
            ['title' => 'Python для веба', 'description' => 'Фреймворк Laravel и веб-разработка'],
            ['title' => 'Python Data Science', 'description' => 'Анализ данных, Pandas, Numpy, Matplotlib'],
        ];
    }

    public function run(): void
    {
        Course::query()
            ->where('title', 'Интерактивный курс по Python')
            ->delete();

        foreach (self::courseBlueprint() as $course) {
            Course::firstOrCreate(['title' => $course['title']], ['description' => $course['description']]);
        }
    }
}
