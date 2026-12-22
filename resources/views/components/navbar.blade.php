<nav class="bg-gray-900 text-white" aria-label="Main navigation">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a class="flex items-center gap-3 font-semibold text-white" href="{{ url('/') }}">
            <span class="grid h-10 w-10 place-items-center rounded-lg bg-blue-600 text-sm font-bold" aria-hidden="true">TI</span>
            <span>
                Training Institute
                <span class="block text-xs font-normal text-gray-400">Learning portal</span>
            </span>
        </a>

        <div class="flex flex-wrap items-center gap-1 md:justify-end">
        @auth
            <span class="mr-1 inline-flex items-center gap-2 rounded-full px-2 py-1 text-sm font-medium text-gray-200">
                <span class="grid h-8 w-8 place-items-center rounded-full bg-gray-700 text-xs font-bold text-white" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                {{ auth()->user()->name }}
            </span>
            <a class="{{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium" href="{{ route('courses.index') }}">Courses</a>
            @can('manage-students')
                <a class="{{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium" href="{{ route('students.index') }}">Students</a>
            @endcan
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-red-600 hover:text-white" type="submit">Log Out</button>
            </form>
        @endauth

        @guest
            <a class="{{ request()->routeIs('register') ? 'bg-gray-800 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium" href="{{ route('register') }}">Register</a>
            <a class="{{ request()->routeIs('login') ? 'bg-blue-700 text-white' : 'bg-blue-600 text-white hover:bg-blue-700' }} rounded-md px-4 py-2 text-sm font-medium" href="{{ route('login') }}">Login</a>
        @endguest
        </div>
    </div>
</nav>
