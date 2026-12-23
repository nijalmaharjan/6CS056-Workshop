@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="mx-auto w-full md:max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">Create Course</h1>

        <form action="{{ route('courses.store') }}" method="POST"
              class="w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            @csrf

            @include('course._form')

            <div class="flex flex-col gap-3 sm:flex-row">
                <x-button type="submit">Create Course</x-button>
                <x-button variant="secondary" :href="route('courses.index')">Cancel</x-button>
            </div>
        </form>
    </div>
@endsection
