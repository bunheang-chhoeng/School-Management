    <!DOCTYPE html>
    <html>

    <head>
        <title>School Management</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="bg-gray-100 font-sans">


        <nav class="bg-blue-600 text-white shadow-lg sticky top-0 z-50">
            <div class="max-w-6xl mx-auto px-6 py-4">
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-bold">School Management</h1>
                    <ul class="flex space-x-6">

                        {{-- ADMIN ONLY --}}
                        @hasrole('admin')
                            <li><a href="/dashboard" class="hover:text-blue-200 transition">Dashboard</a></li>
                            <li><a href="/students" class="hover:text-blue-200 transition">Students</a></li>
                            <li><a href="/classes" class="hover:text-blue-200 transition">Classes</a></li>
                            <li><a href="/teachers" class="hover:text-blue-200 transition">Teachers</a></li>
                            <li><a href="/subjects" class="hover:text-blue-200 transition">Subjects</a></li>
                            <li><a href="/scores" class="hover:text-blue-200 transition">Scores</a></li>
                            @can('attendance.view')
                                <li>
                                    <a href="/attendances" class="hover:text-blue-200 transition">Attendances</a>
                                </li>
                            @endcan
                            <li><a href="/parents" class="hover:text-blue-200 transition">Parents</a></li>
                        @endhasrole


                        {{-- TEACHER ONLY --}}
                        @hasrole('teacher')
                            <li>
                                <a href="/my-schedule" class="hover:text-blue-200 transition">My Schedule</a>
                            </li>
                            <li><a href="/scores/create" class="hover:text-blue-200 transition">Mark Score</a></li>
                            @can('attendance.mark')
                                <li>
                                    <a href="/attendances/create" class="hover:text-blue-200 transition">Mark Attendance</a>
                                </li>
                            @endcan
                        @endhasrole


                        {{-- COMMON (both roles if needed) --}}
                        @auth
                            <div class="flex items-center space-x-4">
                                <span class="text-blue-200 text-sm">{{ auth()->user()->name }}</span>

                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="hover:text-blue-200 transition">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="hover:text-blue-200 transition">Login</a>
                        @endauth

                    </ul>
                </div>
            </div>

        </nav>


        <div class="max-w-5xl mx-auto mt-10">
            @yield('content')
        </div>
        @stack('scripts')
    </body>

    </html>
