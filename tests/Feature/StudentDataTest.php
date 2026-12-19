<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudentDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Five students, which gives 3 pages of 2.
        foreach (['Alex', 'Maya', 'Sam', 'Nina', 'Ravi'] as $name) {
            Student::create([
                'name' => $name,
                'email' => strtolower($name).'@example.com',
                'phone' => '9800000000',
                'address' => 'Kathmandu',
                'date_of_birth' => '2004-01-01',
            ]);
        }

        $this->actingAs(User::factory()->create());
    }

    public function test_index_does_not_query_students(): void
    {
        DB::enableQueryLog();

        $this->get(route('students.index'))->assertOk();

        $this->assertStringNotContainsString('students', json_encode(DB::getQueryLog()));
    }

    public function test_students_are_paginated(): void
    {
        $this->getJson('/students/data')
            ->assertOk()
            ->assertJsonCount(2, 'students')
            ->assertJson(['current_page' => 1, 'last_page' => 3]);

        $this->getJson('/students/data?page=3')
            ->assertJsonCount(1, 'students')
            ->assertJson(['current_page' => 3, 'last_page' => 3]);
    }

    public function test_search_filters_students_and_page_count(): void
    {
        $this->getJson('/students/data?search=alex')
            ->assertJsonCount(1, 'students')
            ->assertJson(['current_page' => 1, 'last_page' => 1]);
    }

    public function test_search_without_matches_returns_one_empty_page(): void
    {
        $this->getJson('/students/data?search=nobody')
            ->assertJsonCount(0, 'students')
            ->assertJson(['current_page' => 1, 'last_page' => 1]);
    }

    public function test_invalid_page_is_rejected(): void
    {
        $this->getJson('/students/data?page=0')->assertUnprocessable();
    }

    public function test_guests_cannot_load_students(): void
    {
        auth()->logout();

        $this->getJson('/students/data')->assertUnauthorized();
    }
}
