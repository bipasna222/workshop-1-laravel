<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Training Institute')</title>
</head>
<body>
    <nav>
        <nav>
    <a href="{{ route('students.index') }}">Students</a> |
    <a href="{{ route('courses.index') }}">Courses</a>
</nav>
    </nav>
    <hr>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @yield('content')
</body>
</html>