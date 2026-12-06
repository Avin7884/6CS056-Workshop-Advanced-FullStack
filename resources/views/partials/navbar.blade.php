<header class="site-header">
    <div class="container nav">
        <a class="brand" href="{{ auth()->check() ? route('courses.index') : route('login') }}">Training Institute</a>
        <nav aria-label="Main navigation">
            @guest
                <a class="{{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Register</a>
                <a class="{{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
            @endguest
            @auth
                <a class="{{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Courses</a>
                <a class="{{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">Students</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="link-button nav-logout" type="submit">Log out</button>
                </form>
            @endauth
        </nav>
    </div>
</header>
