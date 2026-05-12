<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CertificatesSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()
            ->where('email', UsersSeeder::SEEDED_USER_EMAIL)
            ->first() ?? User::query()->first();

        if (! $user) {
            return;
        }

        foreach (Course::all() as $course) {
            Certificate::firstOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                ['unique_id' => Str::uuid()]
            );
        }
    }
}
