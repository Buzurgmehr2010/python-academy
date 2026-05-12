<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UsersSeeder::class,
            CoursesSeeder::class,
            ModulesSeeder::class,
            LessonsSeeder::class,
            TasksSeeder::class,
            SubmissionsSeeder::class,
            ProgressSeeder::class,
            CertificatesSeeder::class,
        ]);
    }
}
