@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">{{ auth()->user()->isAdmin() ? 'All Courses' : 'My Courses' }}</h1>
            <p class="mt-1 text-sm text-gray-600">View, search and manage training courses.</p>
        </div>
        <x-button :href="route('courses.create')">Create Course</x-button>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off"
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none md:max-w-md">
        </div>

        {{-- On narrow screens only the table scrolls sideways, not the whole page. --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="border-b border-gray-200 bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Fee</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Active</th>
                        @if(auth()->user()->isAdmin())
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Owner</th>
                        @endif
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                {{-- Row and cell styles sit on the tbody so they also apply to rows added by JavaScript. --}}
                <tbody id="course-results"
                       class="divide-y divide-gray-200 whitespace-nowrap *:hover:bg-gray-50 [&_td]:px-4 [&_td]:py-3">
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td class="min-w-48 font-medium whitespace-normal">{{ $course->name }}</td>
                            <td>{{ $course->duration }} weeks</td>
                            <td>{{ number_format($course->fee, 2) }}</td>
                            <td>{{ $course->difficulty }}</td>
                            <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            @if(auth()->user()->isAdmin())
                                <td>{{ $course->user?->name ?? '-' }}</td>
                            @endif
                            <td>
                                <a href="{{ route('courses.show', $course) }}" class="rounded-md px-2 py-1 font-medium text-blue-600 hover:bg-blue-50">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="rounded-md px-2 py-1 font-medium text-blue-600 hover:bg-blue-50">Edit</a>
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
        </div>
    </div>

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
                showMessage('<span class="text-red-600">Could not load courses. Please try again.</span>');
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
                    <td class="min-w-48 font-medium whitespace-normal">${escapeHtml(course.name)}</td>
                    <td>${course.duration} weeks</td>
                    <td>${fee}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    ${isAdmin ? `<td>${escapeHtml(course.user?.name ?? '-')}</td>` : ''}
                    <td>
                        <a href="/courses/${course.id}" class="rounded-md px-2 py-1 font-medium text-blue-600 hover:bg-blue-50">View</a>
                        <a href="/courses/${course.id}/edit" class="rounded-md px-2 py-1 font-medium text-blue-600 hover:bg-blue-50">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline-flex"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md px-2 py-1 font-medium text-red-600 hover:bg-red-50">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection
