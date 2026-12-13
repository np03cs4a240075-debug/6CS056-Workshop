<header class="topbar">
    <a href="{{ url('/') }}" class="brand">
        <span class="brand-mark">S</span>
        <span>Student Portal</span>
    </a>

    <nav class="nav-links">
        @guest
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endguest

        @auth
            <a href="{{ url('/') }}">Dashboard</a>
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('courses.index') }}">Courses</a>

            <form class="nav-logout" action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
    </nav>
</header>
