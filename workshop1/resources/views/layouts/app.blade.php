
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Training Institute')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-gray-50 text-gray-900">

    <!-- Navigation -->
    <nav class="bg-gray-900 text-white shadow-md">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-4 px-4 py-4 sm:px-6 md:flex-row lg:px-8">

            <a href="/" class="text-2xl font-bold tracking-wide text-white transition hover:text-blue-300">
                Training Institute
            </a>

            <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-4">

                @guest
                    <a href="{{ route('register') }}"
                       class="{{ request()->routeIs('register') ? 'rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white' : 'rounded-md px-4 py-2 text-sm font-medium text-gray-200 transition hover:bg-gray-700 hover:text-white' }}">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="{{ request()->routeIs('login') ? 'rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white' : 'rounded-md px-4 py-2 text-sm font-medium text-gray-200 transition hover:bg-gray-700 hover:text-white' }}">
                        Login
                    </a>
                @endguest

                @auth
                    <a href="{{ route('courses.index') }}"
                       class="{{ request()->routeIs('courses.*') ? 'rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white' : 'rounded-md px-4 py-2 text-sm font-medium text-gray-200 transition hover:bg-gray-700 hover:text-white' }}">
                        Courses
                    </a>

                    <a href="{{ route('students.index') }}"
                       class="{{ request()->routeIs('students.*') ? 'rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white' : 'rounded-md px-4 py-2 text-sm font-medium text-gray-200 transition hover:bg-gray-700 hover:text-white' }}">
                        Students
                    </a>

                    <span class="px-3 py-2 text-sm text-gray-300">
                        {{ Auth::user()->name }} ({{ Auth::user()->role }})
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="cursor-pointer rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700">
                            Logout
                        </button>
                    </form>
                @endauth

            </div>
        </div>
    </nav>

    <!-- Main content -->
    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8">

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any() && !request()->routeIs('login', 'register'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                Please check the form for errors.
            </div>
        @endif

        @yield('content')

    </main>

    <!-- Footer -->
    <footer class="border-t border-gray-200 bg-gray-100 px-4 py-5 text-center text-sm text-gray-500">
        <p>&copy; {{ date('Y') }} Training Institute. All rights reserved.</p>
    </footer>

    @yield('scripts')

</body>
</html>
