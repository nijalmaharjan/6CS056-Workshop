<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Admin sees every course, a normal user only sees the courses they own.
        $courses = $user->isAdmin()
            ? Course::with('user')->latest()->get()
            : $user->courses()->latest()->get();

        return view('course.list', ['courses' => $courses]);
    }

    /**
     * Workshop 5: search courses by name and return them as JSON for the Fetch API.
     * Example: /courses/search?search=laravel
     */
    public function search(Request $request)
    {
        // Extract the search parameter.
        $search = trim((string) $request->query('search', ''));

        // Build the course query. The same rule as index():
        // admin searches every course, a normal user only searches their own courses.
        $user = $request->user();

        $query = $user->isAdmin()
            ? Course::with('user:id,name')
            : $user->courses();

        // Courses whose name contains the search term (an empty search returns all of them).
        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        // Return the matching courses as JSON.
        return response()->json([
            'courses' => $query->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        // Creating through the relationship fills user_id with the logged-in user.
        $course = $request->user()->courses()->create($request->validate($this->rules()));

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration'    => 'required|integer|min:1',
            'fee'         => 'required|numeric|min:0',
            'difficulty'  => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active'   => 'boolean',
        ];
    }
}
