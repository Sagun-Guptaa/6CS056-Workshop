<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 flex flex-col">
    <nav class="bg-gray-900 text-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between">
            <a href="{{ url('/') }}" class="text-lg font-semibold tracking-wide text-white">
                Training Institute
            </a>

            <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-3">
                @auth
                    <a href="{{ route('courses.index') }}"
                       class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-gray-800 {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">
                        Courses
                    </a>
                    <a href="{{ route('students.index') }}"
                       class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-gray-800 {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">
                        Students
                    </a>
                    <span class="px-3 py-2 text-sm text-gray-300">
                        Logged in as {{ auth()->user()->name }} ({{ auth()->user()->role }})
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="md:ml-2">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-md bg-gray-700 px-3 py-2 text-left text-sm font-medium text-white transition hover:bg-gray-600 md:w-auto">
                            Log Out
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}"
                       class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-gray-800 {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-gray-800 {{ request()->routeIs('register') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">
                        Register
                    </a>
                @endguest
            </div>
        </div>
    </nav>

    <main class="mx-auto flex w-full max-w-6xl flex-1 flex-col px-4 py-6 sm:px-6 sm:py-8">
        @if(session('success'))
            <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-gray-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-4 text-center text-sm text-gray-500 sm:px-6">
            &copy; {{ date('Y') }} Training Institute. All rights reserved.
        </div>
    </footer>
</body>
</html>
