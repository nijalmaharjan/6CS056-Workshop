<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_only_returns_the_page_without_students(): void
    {
        $student = Student::factory()->create(['name' => 'Page Load Check']);

        $this->actingAs(User::factory()->create())->get('/students')
            ->assertOk()
            ->assertViewIs('student.list')
            ->assertSee('student-table-body')
            ->assertDontSee('Page Load Check');
    }

    public function test_first_page_returns_five_students_and_page_info(): void
    {
        Student::factory()->count(12)->create();

        $this->actingAs(User::factory()->create())->getJson('/students/data?page=1')
            ->assertOk()
            ->assertJsonCount(5, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 3)
            ->assertJsonPath('total', 12);
    }

    public function test_last_page_returns_the_remaining_students(): void
    {
        Student::factory()->count(12)->create();

        $this->actingAs(User::factory()->create())->getJson('/students/data?page=3')
            ->assertOk()
            ->assertJsonCount(2, 'students')
            ->assertJsonPath('current_page', 3);
    }

    public function test_search_filters_students(): void
    {
        Student::factory()->count(8)->create();
        Student::factory()->create(['name' => 'Searchable Person', 'email' => 'searchable@example.com']);

        $this->actingAs(User::factory()->create())->getJson('/students/data?search=searchable&page=1')
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.name', 'Searchable Person')
            ->assertJsonPath('last_page', 1);
    }

    public function test_search_with_no_results(): void
    {
        Student::factory()->count(3)->create();

        $this->actingAs(User::factory()->create())->getJson('/students/data?search=zzzz-none&page=1')
            ->assertOk()
            ->assertJsonCount(0, 'students')
            ->assertJsonPath('last_page', 1);
    }

    public function test_guest_cannot_load_student_data(): void
    {
        $this->getJson('/students/data?page=1')->assertUnauthorized();
    }
}
