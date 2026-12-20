<x-layouts.app title="Course Details">
    <header class="mb-5">
        <h1 class="mb-2 text-2xl font-bold">Course details</h1>
    </header>

    <section class="rounded-lg border bg-white p-5 shadow-sm sm:p-7">
        <h2>{{ $course->name }}</h2>
        <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2"><dt class="text-sm text-gray-500">Description</dt><dd class="mt-1 font-medium">{{ $course->description ?: 'No description provided.' }}</dd></div>
            <div><dt class="text-sm text-gray-500">Duration</dt><dd class="mt-1 font-medium">{{ $course->duration }} weeks</dd></div>
            <div><dt class="text-sm text-gray-500">Fee</dt><dd class="mt-1 font-medium">{{ number_format($course->fee, 2) }}</dd></div>
            <div><dt class="text-sm text-gray-500">Difficulty</dt><dd class="mt-1 font-medium">{{ $course->difficulty }}</dd></div>
            <div><dt class="text-sm text-gray-500">Status</dt><dd class="mt-1 font-medium">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd></div>
        </dl>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <a href="{{ route('courses.edit', $course) }}" class="rounded bg-[#A3B18A] px-4 py-2 text-white hover:bg-[#89966F]">Edit course</a>
            <a href="{{ route('courses.index') }}" class="rounded bg-gray-100 px-4 py-2 hover:bg-gray-200">Back to courses</a>
        </div>
    </section>
</x-layouts.app>
