<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    /**
     * Two normal users with their own courses, to show that
     * a user's search never returns another user's courses.
     */
    public function run(): void
    {
        $courses = [
            'user1@example.com' => [
                ['Laravel Basics', 8, 15000, 'Easy'],
                ['Advanced Laravel', 12, 25000, 'Hard'],
                ['JavaScript Fundamentals', 6, 12000, 'Easy'],
            ],
            'user2@example.com' => [
                ['Laravel API Development', 10, 20000, 'Medium'],
                ['Python for Beginners', 8, 14000, 'Easy'],
            ],
        ];

        foreach ($courses as $email => $userCourses) {
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => fake()->name(),
                    // Set SEED_USER_PASSWORD in .env to be able to log in as these users.
                    'password' => Hash::make(config('app.seed_user_password') ?: Str::password()),
                ]
            );

            foreach ($userCourses as [$name, $duration, $fee, $difficulty]) {
                $user->courses()->updateOrCreate(
                    ['name' => $name],
                    ['duration' => $duration, 'fee' => $fee, 'difficulty' => $difficulty]
                );
            }
        }
    }
}
