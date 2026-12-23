<x-layouts.app title="Register">
    <div class="mx-auto my-auto max-w-md w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-6 text-center text-2xl font-bold text-gray-900 md:text-3xl">Register</h1>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <x-form-input name="name" label="Name" />
            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />
            <x-form-input name="password_confirmation" label="Confirm Password" type="password" />

            <x-button type="submit" class="w-full">Register</x-button>
            <p class="mt-4 text-center text-sm">
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Already have an account? Log in</a>
            </p>
        </form>
    </div>
</x-layouts.app>
