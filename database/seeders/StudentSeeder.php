<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Five students, which gives 3 pages of 2.
     */
    public function run(): void
    {
        $students = [
            ['Shreeya Parajuli', 'shreeya@example.com', '9800000001'],
            ['Alex Thapa', 'alex@example.com', '9800000002'],
            ['Maya Gurung', 'maya@example.com', '9800000003'],
            ['Sam Karki', 'sam@example.com', '9800000004'],
            ['Nina Rai', 'nina@example.com', '9800000005'],
        ];

        // Matched on email, so the seeder can be run more than once.
        foreach ($students as [$name, $email, $phone]) {
            Student::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'phone' => $phone, 'address' => 'Kathmandu', 'date_of_birth' => '2004-01-01']
            );
        }
    }
}
