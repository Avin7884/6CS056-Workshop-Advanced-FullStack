<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Training Institute')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container nav">
            <a class="brand" href="{{ route('students.index') }}">Training Institute</a>
            <nav aria-label="Main navigation">
                <a class="{{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">Students</a>
                <a class="{{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Courses</a>
            </nav>
        </div>
    </header>

    <main class="container page">
        @if (session('success'))
            <p class="notice" role="status">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
