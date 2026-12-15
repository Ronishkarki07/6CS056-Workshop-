<nav class="site-nav" aria-label="Main navigation">
    <a class="brand" href="{{ url('/') }}">
        <span class="brand-mark" aria-hidden="true">TI</span>
        <span class="brand-copy">Training Institute<span>Learning portal</span></span>
    </a>

    <div class="nav-links">
        @auth
            <span class="user-chip">
                <span class="user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                {{ auth()->user()->name }}
            </span>
            <a class="nav-link" href="{{ route('courses.index') }}">Courses</a>
            @can('manage-students')
                <a class="nav-link" href="{{ route('students.index') }}">Students</a>
            @endcan
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log Out</button>
            </form>
        @endauth

        @guest
            <a class="nav-link" href="{{ route('register') }}">Register</a>
            <a class="button-link" href="{{ route('login') }}">Login</a>
        @endguest
    </div>
</nav>
