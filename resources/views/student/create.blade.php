<x-layouts.app title="Create Student">
    <header class="mb-5">
        <h1 class="mb-2 text-2xl font-bold">Add student</h1>
    </header>

    <form action="{{ route('students.store') }}" method="POST" class="mx-auto max-w-2xl space-y-4 rounded-lg border bg-white p-5 shadow-sm sm:p-7">
        @csrf
        <x-students.form :student="new \App\Models\Student()" />

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <button type="submit" class="rounded bg-[#A3B18A] px-4 py-2 text-white hover:bg-[#89966F]">Add student</button>
            <a class="rounded bg-gray-100 px-4 py-2 text-gray-800 hover:bg-gray-200" href="{{ route('students.index') }}">Cancel</a>
        </div>
    </form>
</x-layouts.app>
