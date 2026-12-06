<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseSearchTest extends TestCase
{
    use RefreshDatabase;

    private function courseFor(User $user, string $name): Course
    {
        return $user->courses()->create([
            'name' => $name,
            'duration' => 4,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
    }

    public function test_search_returns_matching_courses_as_json(): void
    {
        $user = User::factory()->create();
        $this->courseFor($user, 'Laravel Basics');
        $this->courseFor($user, 'Vue Basics');

        $this->actingAs($user)->getJson('/courses/search?search=laravel')
            ->assertOk()
            ->assertJsonCount(1, 'courses')
            ->assertJsonPath('courses.0.name', 'Laravel Basics');
    }

    public function test_empty_search_returns_all_own_courses(): void
    {
        $user = User::factory()->create();
        $this->courseFor($user, 'Laravel Basics');
        $this->courseFor($user, 'Vue Basics');

        $this->actingAs($user)->getJson('/courses/search?search=')
            ->assertOk()
            ->assertJsonCount(2, 'courses');
    }

    public function test_no_match_returns_empty_list(): void
    {
        $user = User::factory()->create();
        $this->courseFor($user, 'Laravel Basics');

        $this->actingAs($user)->getJson('/courses/search?search=xyz')
            ->assertOk()
            ->assertJsonCount(0, 'courses');
    }

    public function test_user_cannot_search_other_users_courses(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $this->courseFor($userA, 'Laravel for User A');
        $this->courseFor($userB, 'Laravel for User B');

        $this->actingAs($userA)->getJson('/courses/search?search=laravel')
            ->assertOk()
            ->assertJsonCount(1, 'courses')
            ->assertJsonPath('courses.0.name', 'Laravel for User A');
    }

    public function test_admin_searches_all_courses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->courseFor(User::factory()->create(), 'Laravel for User A');
        $this->courseFor(User::factory()->create(), 'Laravel for User B');

        $this->actingAs($admin)->getJson('/courses/search?search=laravel')
            ->assertOk()
            ->assertJsonCount(2, 'courses');
    }

    public function test_guest_cannot_search(): void
    {
        $this->getJson('/courses/search?search=laravel')->assertUnauthorized();
    }
}
