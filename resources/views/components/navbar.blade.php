<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:max-w-6xl lg:px-8">
        <a href="{{ url('/') }}" class="text-xl font-bold text-white">Training Institute</a>

        <div class="flex flex-wrap items-center gap-2">
            @auth
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                    Students
                </a>
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                    Courses
                </a>

                <span class="min-w-0 px-3 py-2 text-sm break-words text-gray-400">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white">Logout</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">Login</a>
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">Register</a>
            @endguest
        </div>
    </div>
</nav>
