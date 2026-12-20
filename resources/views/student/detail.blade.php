<x-layouts.app title="Student Details">
    <header class="mb-5">
        <h1 class="mb-2 text-2xl font-bold">Student details</h1>
    </header>

    <section class="rounded-lg border bg-white p-5 shadow-sm sm:p-7">
        <h2>{{ $student->name }}</h2>
        <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div><dt class="text-sm text-gray-500">Email</dt><dd class="mt-1 font-medium">{{ $student->email }}</dd></div>
            <div><dt class="text-sm text-gray-500">Phone</dt><dd class="mt-1 font-medium">{{ $student->phone }}</dd></div>
            <div><dt class="text-sm text-gray-500">Date of birth</dt><dd class="mt-1 font-medium">{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</dd></div>
            <div><dt class="text-sm text-gray-500">Age</dt><dd class="mt-1 font-medium">{{ $student->age ?? 'Not available' }}</dd></div>
            <div class="md:col-span-2"><dt class="text-sm text-gray-500">Address</dt><dd class="mt-1 font-medium">{{ $student->address ?: 'Not provided' }}</dd></div>
        </dl>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <a href="{{ route('students.edit', $student) }}" class="rounded bg-[#A3B18A] px-4 py-2 text-white hover:bg-[#89966F]">Edit student</a>
            <a href="{{ route('students.index') }}" class="rounded bg-gray-100 px-4 py-2 hover:bg-gray-200">Back to students</a>
        </div>
    </section>
</x-layouts.app>
