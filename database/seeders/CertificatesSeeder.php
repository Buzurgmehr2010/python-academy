<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Certificate;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Str;

class CertificatesSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        foreach (Course::all() as $course) {
            Certificate::firstOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                ['unique_id' => Str::uuid()]
            );
        }
    }
}