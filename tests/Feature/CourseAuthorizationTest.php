<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private array $data = [
        'name' => 'Vue Basics',
        'description' => 'Intro course',
        'duration' => 4,
        'fee' => 150,
        'difficulty' => 'Easy',
        'is_active' => 1,
    ];

    private function courseFor(User $user, string $name): Course
    {
        return $user->courses()->create(['name' => $name] + $this->data);
    }

    public function test_new_course_gets_logged_in_user_as_owner(): void
    {
        $user = User::factory()->create();

        // a user_id sent in the form must be ignored
        $this->actingAs($user)->post('/courses', $this->data + ['user_id' => 999])
            ->assertRedirect('/courses');

        $this->assertDatabaseHas('courses', ['name' => 'Vue Basics', 'user_id' => $user->id]);
    }

    public function test_user_only_sees_own_courses(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $this->courseFor($alice, 'Alice Course');
        $this->courseFor($bob, 'Bob Course');

        $this->actingAs($alice)->get('/courses')
            ->assertSee('Alice Course')
            ->assertDontSee('Bob Course');
    }

    public function test_user_cannot_touch_someone_elses_course(): void
    {
        $alice = User::factory()->create();
        $bobCourse = $this->courseFor(User::factory()->create(), 'Bob Course');

        $this->actingAs($alice)->get("/courses/{$bobCourse->id}")->assertForbidden();
        $this->actingAs($alice)->get("/courses/{$bobCourse->id}/edit")->assertForbidden();
        $this->actingAs($alice)->put("/courses/{$bobCourse->id}", $this->data)->assertForbidden();
        $this->actingAs($alice)->delete("/courses/{$bobCourse->id}")->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $bobCourse->id, 'name' => 'Bob Course']);
    }

    public function test_admin_can_see_and_manage_every_course(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $this->courseFor(User::factory()->create(), 'Bob Course');

        $this->actingAs($admin)->get('/courses')->assertSee('Bob Course');
        $this->actingAs($admin)->get("/courses/{$course->id}/edit")->assertOk();
        $this->actingAs($admin)->put("/courses/{$course->id}", ['name' => 'Edited by Admin'] + $this->data)
            ->assertRedirect("/courses/{$course->id}");
        $this->actingAs($admin)->delete("/courses/{$course->id}")->assertRedirect('/courses');

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }
}
