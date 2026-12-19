<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        User::factory()->create(['email' => 'admin@example.com'])->forceFill(['role' => 'admin'])->save();

        $courses = [
            'user1@example.com' => ['Laravel Basics', 'Advanced Laravel', 'JavaScript Fundamentals'],
            'user2@example.com' => ['Laravel API Development', 'Python for Beginners'],
        ];

        foreach ($courses as $email => $names) {
            $user = User::factory()->create(['email' => $email]);

            foreach ($names as $name) {
                $user->courses()->create(['name' => $name, 'duration' => 8, 'fee' => 15000, 'difficulty' => 'Easy']);
            }
        }
    }

    private function searchAs(string $email, string $search)
    {
        return $this->actingAs(User::firstWhere('email', $email))
            ->getJson(route('courses.search', ['search' => $search]))
            ->assertOk();
    }

    public function test_course_page_loads(): void
    {
        $this->actingAs(User::firstWhere('email', 'user1@example.com'))
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Laravel Basics')
            ->assertSee('course-search');
    }

    public function test_user_only_finds_their_own_courses(): void
    {
        $this->searchAs('user1@example.com', 'laravel')
            ->assertJsonCount(2)
            ->assertJsonMissing(['name' => 'Laravel API Development']);
    }

    public function test_admin_finds_all_courses_without_leaking_user_details(): void
    {
        $this->searchAs('admin@example.com', 'laravel')
            ->assertJsonCount(3)
            ->assertJsonMissing(['email' => 'user1@example.com']);
    }

    public function test_empty_search_returns_all_and_unknown_search_returns_none(): void
    {
        $this->searchAs('user1@example.com', '')->assertJsonCount(3);
        $this->searchAs('user1@example.com', 'no such course')->assertJsonCount(0);
    }

    public function test_guests_cannot_search(): void
    {
        $this->getJson(route('courses.search'))->assertUnauthorized();
    }
}
