<header class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a class="text-lg font-bold tracking-tight" href="{{ auth()->check() ? route('courses.index') : route('login') }}">Training Institute</a>
        <nav aria-label="Main navigation" class="flex flex-wrap items-center gap-1 text-sm font-medium">
            @guest
                <a @class(['rounded-md px-3 py-2 hover:bg-gray-700', 'bg-gray-700' => request()->routeIs('register')]) href="{{ route('register') }}">Register</a>
                <a @class(['rounded-md px-3 py-2 hover:bg-gray-700', 'bg-gray-700' => request()->routeIs('login')]) href="{{ route('login') }}">Login</a>
            @endguest
            @auth
                <a @class(['rounded-md px-3 py-2 hover:bg-gray-700', 'bg-gray-700' => request()->routeIs('courses.*')]) href="{{ route('courses.index') }}">Courses</a>
                <a @class(['rounded-md px-3 py-2 hover:bg-gray-700', 'bg-gray-700' => request()->routeIs('students.*')]) href="{{ route('students.index') }}">Students</a>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="cursor-pointer rounded-md px-3 py-2 hover:bg-gray-700" type="submit">Log out</button>
                </form>
            @endauth
        </nav>
    </div>
</header>
