<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <a href="{{ url('/') }}" class="text-xl font-bold">Training Institute</a>

        <div class="flex flex-col gap-1 text-sm font-medium sm:flex-row sm:items-center sm:gap-4">
            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                    Students
                </a>
                <span class="rounded-md px-3 py-2 text-gray-300">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full cursor-pointer rounded-md px-3 py-2 text-left">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
