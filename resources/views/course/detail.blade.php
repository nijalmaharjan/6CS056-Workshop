@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="mx-auto w-full md:max-w-3xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">Course Details</h1>

        <div class="w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <dt class="text-sm text-gray-500">ID</dt>
                    <dd class="mt-1 font-medium break-words text-gray-900">{{ $course->id }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Name</dt>
                    <dd class="mt-1 text-lg font-semibold break-words text-gray-900">{{ $course->name }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-500">Description</dt>
                    <dd class="mt-1 font-medium break-words text-gray-900">{{ $course->description }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Duration</dt>
                    <dd class="mt-1 font-medium break-words text-gray-900">{{ $course->duration }} weeks</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Fee</dt>
                    <dd class="mt-1 text-lg font-semibold break-words text-gray-900">{{ number_format($course->fee, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Difficulty</dt>
                    <dd class="mt-1 font-medium break-words text-gray-900">{{ $course->difficulty }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Active</dt>
                    <dd class="mt-1 font-medium break-words text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Owner</dt>
                    <dd class="mt-1 font-medium break-words text-gray-900">{{ $course->user?->name ?? '-' }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">
                <x-button :href="route('courses.edit', $course)">Edit Course</x-button>
                <x-button variant="secondary" :href="route('courses.index')">Back to Courses</x-button>
            </div>
        </div>
    </div>
@endsection
