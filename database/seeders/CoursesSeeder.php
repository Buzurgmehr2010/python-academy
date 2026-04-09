<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CoursesSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['title' => 'Python для начинающих', 'description' => 'Освой Python с нуля через практику'],
            ['title' => 'Python для веба', 'description' => 'Фреймворк Laravel и веб-разработка'],
            ['title' => 'Python Data Science', 'description' => 'Анализ данных, Pandas, Numpy, Matplotlib'],
        ];

        foreach ($courses as $course) {
            Course::firstOrCreate(['title' => $course['title']], ['description' => $course['description']]);
        }
    }
}