<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Workshop 5: only return the page. The students are loaded afterwards by
     * JavaScript from data(), so there is no student query here.
     */
    public function index()
    {
        return view('student.list');
    }

    /**
     * Workshop 5: search + server-side pagination, returned as JSON.
     * Example: /students/data?search=sharma&page=2
     */
    public function data(Request $request)
    {
        $perPage = 5;

        // Get the search term and the requested page from the request.
        $search = trim((string) $request->query('search', ''));
        $page = max(1, (int) $request->query('page', 1));

        // Create a Student query.
        $query = Student::query()->orderBy('id');

        // Apply the search condition if a search term exists.
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Total matching rows decide the last page (at least 1, so "Page 1" still shows with no results).
        $total = (clone $query)->count();
        $lastPage = max(1, (int) ceil($total / $perPage));

        // Apply pagination using skip() and take().
        $students = $query
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get(['id', 'name', 'email', 'phone']);

        // Return the students and pagination information as JSON.
        return response()->json([
            'students'     => $students,
            'current_page' => $page,
            'last_page'    => $lastPage,
            'per_page'     => $perPage,
            'total'        => $total,
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $student = Student::create($request->validate($this->rules()));

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        return view('student.detail', ['student' => $student]);
    }

    public function edit(Student $student)
    {
        return view('student.edit', ['student' => $student]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name'          => 'required|string|max:255',
            'email'         => [
                'required', 'email', 'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone'         => 'required|string|max:20',
            'address'       => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
