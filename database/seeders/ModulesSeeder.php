<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\Course;

class ModulesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Course::all() as $course) {
            Module::firstOrCreate(['course_id' => $course->id, 'title' => 'Модуль 1']);
            Module::firstOrCreate(['course_id' => $course->id, 'title' => 'Модуль 2']);
        }
    }
}