@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mx-auto w-full md:max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST"
              class="w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            @csrf
            @method('PUT')

            @include('course._form')

            <div class="flex flex-col gap-3 sm:flex-row">
                <x-button type="submit">Update Course</x-button>
                <x-button variant="secondary" :href="route('courses.show', $course)">Cancel</x-button>
            </div>
        </form>
    </div>
@endsection
