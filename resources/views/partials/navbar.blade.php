<nav class="bg-[#A3B18A] text-white">
  <div class="mx-auto flex w-full max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
    <a href="{{ url('/') }}" class="text-lg font-bold text-white">Training Institute</a>

    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('students.index') }}"
           class="rounded px-3 py-2 hover:bg-[#89966F] {{ request()->routeIs('students.*') ? 'bg-[#89966F] text-white' : '' }}">
            Students
        </a>

        <a href="{{ route('courses.index') }}"
           class="rounded px-3 py-2 hover:bg-[#89966F] {{ request()->routeIs('courses.*') ? 'bg-[#89966F] text-white' : '' }}">
            Courses
        </a>
    </div>
  </div>
</nav>
