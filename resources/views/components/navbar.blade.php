<nav class="bg-gray-900 text-white shadow-md">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-4 sm:px-6 md:flex-row lg:px-8">

        <a href="{{ auth()->check() ? route('courses.index') : route('login') }}"
           class="text-xl font-bold tracking-wide">
            Course Management System
        </a>

        <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3">

            @guest
                <a href="{{ route('login') }}"
                   class="rounded-md px-4 py-2 transition hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="rounded-md px-4 py-2 transition hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}">
                    Register
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-4 py-2 transition hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="rounded-md px-4 py-2 transition hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-md px-4 py-2 transition hover:bg-red-700">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>