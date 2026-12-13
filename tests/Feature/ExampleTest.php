<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_opens_the_courses_page_for_a_logged_in_user(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertRedirect('/courses');
    }

    public function test_home_leads_guests_to_the_login_page(): void
    {
        $this->followingRedirects()
            ->get('/')
            ->assertOk()
            ->assertViewIs('auth.login');
    }
}
