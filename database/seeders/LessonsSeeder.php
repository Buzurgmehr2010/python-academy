<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lesson;
use App\Models\Module;

class LessonsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Module::all() as $module) {
            Lesson::firstOrCreate(
                ['module_id' => $module->id, 'title' => 'Тема 1'],
                ['content' => 'Контент первой темы']
            );
            Lesson::firstOrCreate(
                ['module_id' => $module->id, 'title' => 'Тема 2'],
                ['content' => 'Контент второй темы']
            );
        }
    }
}