<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavbarTest extends TestCase
{
    use RefreshDatabase;

    public function test_navbar_shows_the_name_of_whoever_is_logged_in(): void
    {
        foreach (User::factory()->count(3)->create() as $user) {
            $this->actingAs($user)
                ->get(route('courses.index'))
                ->assertOk()
                ->assertSee("{$user->name} (user)");
        }
    }

    public function test_navbar_shows_no_name_to_guests(): void
    {
        $this->get(route('login'))->assertOk()->assertDontSee('user-name');
    }

    public function test_newly_registered_user_sees_their_own_name(): void
    {
        $password = fake()->password(10);

        $this->followingRedirects()->post(route('register'), [
            'name' => 'New Person',
            'email' => fake()->safeEmail(),
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertOk()->assertSee('New Person (user)');
    }
}
