<x-layouts.app title="Login">
    <div class="mx-auto my-auto max-w-md w-full rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-6 text-center text-2xl font-bold text-gray-900 md:text-3xl">Login</h1>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />

            <x-button type="submit" class="w-full">Login</x-button>
            <p class="mt-4 text-center text-sm">
                <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">No account yet? Register</a>
            </p>
        </form>
    </div>
</x-layouts.app>
