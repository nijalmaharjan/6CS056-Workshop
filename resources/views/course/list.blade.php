@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>{{ auth()->user()->isAdmin() ? 'All Courses' : 'My Courses' }}</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="form-group search-box">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off">
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                @if(auth()->user()->isAdmin())
                    <th>Owner</th>
                @endif
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    @if(auth()->user()->isAdmin())
                        <td>{{ $course->user?->name ?? '-' }}</td>
                    @endif
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const isAdmin = @json(auth()->user()->isAdmin());
        const columnCount = isAdmin ? 8 : 7;

        let searchTimeout;           // debounce timer
        let courseController = null; // AbortController of the request in progress

        async function searchCourses(search) {
            // Cancel the previous request so an old response can never overwrite a newer one.
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal,
                });

                // fetch() only throws on network errors, so check the status code ourselves.
                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const data = await response.json();

                if (data.courses.length === 0) {
                    showMessage('No courses found.');
                    return;
                }

                courseResults.innerHTML = data.courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return; // cancelled on purpose by a newer search
                }
                console.error('Course search failed:', error);
                showMessage('<span class="error">Could not load courses. Please try again.</span>');
            }
        }

        // Debounce: only search 400 ms after the user stops typing.
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            const value = this.value.trim();
            searchTimeout = setTimeout(function () {
                searchCourses(value);
            }, 400);
        });

        function showMessage(html) {
            courseResults.innerHTML = `<tr><td colspan="${columnCount}">${html}</td></tr>`;
        }

        // Course names come from users, so escape them before putting them into HTML.
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
            }[c]));
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2, maximumFractionDigits: 2,
            });

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.duration} weeks</td>
                    <td>${fee}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    ${isAdmin ? `<td>${escapeHtml(course.user?.name ?? '-')}</td>` : ''}
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline-form"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection
