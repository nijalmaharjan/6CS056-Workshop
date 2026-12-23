<x-layouts.app title="Student Details">
    <div class="mx-auto w-full md:max-w-3xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">Student Details</h1>

        <div class="w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <dt class="text-sm text-gray-500">ID</dt>
                    <dd class="mt-1 font-medium break-words text-gray-900">{{ $student->id }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Name</dt>
                    <dd class="mt-1 text-lg font-semibold break-words text-gray-900">{{ $student->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Email</dt>
                    <dd class="mt-1 text-lg font-semibold break-words text-gray-900">{{ $student->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Phone</dt>
                    <dd class="mt-1 font-medium break-words text-gray-900">{{ $student->phone }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-500">Address</dt>
                    <dd class="mt-1 font-medium break-words text-gray-900">{{ $student->address }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Date of Birth</dt>
                    <dd class="mt-1 font-medium break-words text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Age</dt>
                    <dd class="mt-1 font-medium break-words text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">
                <x-button :href="route('students.edit', $student)">Edit Student</x-button>
                <x-button variant="secondary" :href="route('students.index')">Back to Students</x-button>
            </div>
        </div>
    </div>
</x-layouts.app>
