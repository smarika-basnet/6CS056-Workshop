<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-4 px-4 py-4 sm:px-6 md:flex-row lg:px-8">
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight text-white">Training Institute</a>
        <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3">
        @auth
            <a href="{{ route('students.index') }}"
               class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Students</a>
            <a href="{{ route('courses.index') }}"
               class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Courses</a>
            <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                @csrf
                <button type="submit" class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 transition hover:bg-gray-800 hover:text-white focus:outline-none focus:ring-2 focus:ring-white">Log Out</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 transition hover:bg-gray-800 hover:text-white">Register</a>
            <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 transition hover:bg-gray-800 hover:text-white">Log In</a>
        @endguest
        </div>
    </div>
</nav>
