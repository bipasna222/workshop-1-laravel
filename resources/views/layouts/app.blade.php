<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-gray-50">

    <nav class="bg-gray-900 text-white">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-4 px-4 py-4 sm:px-6 md:flex-row lg:px-8">

            <span class="text-xl font-bold">
                Training Institute
            </span>

            <div class="flex flex-col items-center gap-3 sm:flex-row sm:gap-6">

                @auth
                    <a href="{{ route('courses.index') }}"
                       class="rounded px-3 py-2 hover:bg-gray-700">
                        Courses
                    </a>

                    <a href="{{ route('students.index') }}"
                       class="rounded px-3 py-2 hover:bg-gray-700">
                        Students
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="rounded bg-red-600 px-4 py-2 text-white hover:bg-red-700">
                            Log Out
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('register') }}"
                       class="rounded px-3 py-2 hover:bg-gray-700">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="rounded px-3 py-2 hover:bg-gray-700">
                        Login
                    </a>
                @endguest

            </div>
        </div>
    </nav>

    <main class="w-full flex-1">
        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

            @if(session('success'))
                <p class="mb-4 rounded border border-green-200 bg-green-100 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </p>
            @endif

            @yield('content')

        </div>
    </main>

    <footer class="border-t border-gray-200 bg-white px-4 py-4 text-center text-sm text-gray-500">
        © {{ date('Y') }} Training Institute. All rights reserved.
    </footer>

</body>
</html>
