
<header class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 shadow-sm backdrop-blur">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">

        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white shadow-sm">
                S
            </span>

            <span class="text-lg font-bold tracking-tight text-slate-900">
                Student Portal
            </span>
        </a>

        <nav class="flex flex-wrap items-center gap-2 text-sm font-medium">

            @guest
                <a href="{{ url('/') }}"
                   class="rounded-lg px-3 py-2 text-slate-600 transition hover:bg-slate-100 hover:text-indigo-600">
                    Home
                </a>

                <a href="{{ route('login') }}"
                   class="rounded-lg px-3 py-2 text-slate-600 transition hover:bg-slate-100 hover:text-indigo-600">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="rounded-lg bg-indigo-600 px-4 py-2 text-white transition hover:bg-indigo-700">
                    Register
                </a>
            @endguest

            @auth
                <a href="{{ url('/') }}"
                   class="rounded-lg px-3 py-2 text-slate-600 transition hover:bg-slate-100 hover:text-indigo-600">
                    Dashboard
                </a>

                <a href="{{ route('students.index') }}"
                   class="rounded-lg px-3 py-2 text-slate-600 transition hover:bg-slate-100 hover:text-indigo-600">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="rounded-lg px-3 py-2 text-slate-600 transition hover:bg-slate-100 hover:text-indigo-600">
                    Courses
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="rounded-lg border border-red-200 px-4 py-2 text-red-600 transition hover:bg-red-50">
                        Logout
                    </button>
                </form>
            @endauth

        </nav>
    </div>
</header>
