@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gray-50 text-gray-900">
    <x-navbar />

    {{-- Full width with small padding on mobile, wider spacing and a maximum width on larger screens. --}}
    <main class="mx-auto flex w-full flex-1 flex-col px-4 py-6 sm:px-6 md:py-8 lg:max-w-6xl lg:px-8">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
