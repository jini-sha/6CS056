<nav class="bg-[#A3B18A] text-white">
  <div class="mx-auto flex w-full max-w-6xl flex-col gap-3 px-4 py-4 md:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
    <a href="{{ url('/') }}" class="text-lg font-bold text-white">Training Institute</a>
    <div class="flex flex-wrap items-center gap-2">
        @guest
            <a href="{{ route('register') }}" class="rounded px-3 py-2 hover:bg-[#89966F] {{ request()->routeIs('register') ? 'bg-[#89966F] text-white' : '' }}">Register</a>
            <a href="{{ route('login') }}" class="rounded px-3 py-2 hover:bg-[#89966F] {{ request()->routeIs('login') ? 'bg-[#89966F] text-white' : '' }}">Login</a>
        @endguest
        @auth
            <a href="{{ route('courses.index') }}" class="rounded px-3 py-2 hover:bg-[#89966F] {{ request()->routeIs('courses.*') ? 'bg-[#89966F] text-white' : '' }}">Courses</a>
            <a href="{{ route('students.index') }}" class="rounded px-3 py-2 hover:bg-[#89966F] {{ request()->routeIs('students.*') ? 'bg-[#89966F] text-white' : '' }}">Students</a>
            <form method="POST" action="{{ route('logout') }}" class="">
                @csrf
                <button type="submit" class="rounded px-3 py-2 hover:bg-[#89966F]">Log Out</button>
            </form>
        @endauth
    </div>
</nav>
