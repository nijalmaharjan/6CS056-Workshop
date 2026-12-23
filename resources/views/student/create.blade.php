<x-layouts.app title="Create Student">
    <div class="mx-auto w-full md:max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">Create Student</h1>

        <form action="{{ route('students.store') }}" method="POST"
              class="w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <div class="flex flex-col gap-3 sm:flex-row">
                <x-button type="submit">Create Student</x-button>
                <x-button variant="secondary" :href="route('students.index')">Cancel</x-button>
            </div>
        </form>
    </div>
</x-layouts.app>
