<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Students</h1>
            <p class="mt-1 text-sm text-gray-600">View, search and manage student records.</p>
        </div>
        <x-button :href="route('students.create')">Create Student</x-button>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
            <input type="search" id="student-search" placeholder="Search students by name or email..." autocomplete="off"
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none md:max-w-md">
        </div>

        {{-- On narrow screens only the table scrolls sideways, not the whole page. --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="border-b border-gray-200 bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                {{-- Row and cell styles sit on the tbody so they also apply to rows added by JavaScript. --}}
                <tbody id="student-table-body"
                       class="divide-y divide-gray-200 whitespace-nowrap *:hover:bg-gray-50 [&_td]:px-4 [&_td]:py-3">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between gap-3 border-t border-gray-200 p-4 sm:justify-start">
            <x-button type="button" id="student-previous" disabled>Previous</x-button>
            <span id="student-page" class="text-sm text-gray-600">Page 1</span>
            <x-button type="button" id="student-next">Next</x-button>
        </div>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null; // AbortController of the request in progress
        let studentSearchTimeout;     // debounce timer

        const studentTableBody = document.querySelector('#student-table-body');

        async function loadStudents(page = 1) {
            // Get the current search value.
            const search = document.querySelector('#student-search').value.trim();

            // Build the URL containing search and page.
            const params = new URLSearchParams({ page: page });
            if (search !== '') {
                params.set('search', search);
            }

            // Abort the previous request and create a new AbortController.
            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            try {
                const response = await fetch(`/students/data?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                // Check whether the response was successful.
                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const data = await response.json();

                // Render the students.
                studentTableBody.innerHTML = renderStudents(data);

                // Update the pagination state and the controls.
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return; // cancelled on purpose by a newer request
                }
                console.error('Loading students failed:', error);
                // Nothing was loaded, so both page buttons are switched off.
                document.querySelector('#student-previous').disabled = true;
                document.querySelector('#student-next').disabled = true;
                studentTableBody.innerHTML = `
                    <tr><td colspan="5"><span class="text-red-600">Could not load students. Please try again.</span></td></tr>
                `;
            }
        }

        // Student data comes from users, so escape it before putting it into HTML.
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
            }[c]));
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td class="min-w-48 font-medium whitespace-normal">${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="/students/${student.id}" class="rounded-md px-2 py-1 font-medium text-blue-600 hover:bg-blue-50">View</a>
                            <a href="/students/${student.id}/edit" class="rounded-md px-2 py-1 font-medium text-blue-600 hover:bg-blue-50">Edit</a>
                            <form action="/students/${student.id}" method="POST" class="inline-flex"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md px-2 py-1 font-medium text-red-600 hover:bg-red-50">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page.
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page.
            nextButton.disabled = currentStudentPage >= lastStudentPage;

            // Display the current page.
            pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Load the first page with Fetch once the page is ready.
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced search: wait 400 ms after typing stops, always start again from page 1.
        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 400);
        });
    </script>
</x-layouts.app>
