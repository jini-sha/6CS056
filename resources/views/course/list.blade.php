<x-layouts.app title="Courses">
    <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Courses</h1>
            <p class="mt-1 text-gray-600">Browse and manage available courses.</p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="w-full sm:w-auto">
                <label class="mb-1 block text-sm font-medium" for="course-search">Search courses</label>
                <input class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-[#A3B18A] focus:outline-none focus:ring-2 focus:ring-[#A3B18A]/40" type="search" id="course-search" placeholder="Search by course name...">
            </div>
            <a href="{{ route('courses.create') }}" class="rounded bg-[#A3B18A] px-4 py-2 text-center text-white hover:bg-[#89966F]">+ Create course</a>
        </div>

    </header>

    <div class="overflow-x-auto rounded-sm border bg-white shadow-sm"><table class="w-full min-w-[650px] text-left text-sm">
        <thead>
            <tr class="hover:bg-gray-50">
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">ID</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Name</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Duration</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Fee</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Difficulty</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Active</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap border-b px-4 py-3">{{ $course->id }}</td>
                    <td class="whitespace-nowrap border-b px-4 py-3">{{ $course->name }}</td>
                    <td class="whitespace-nowrap border-b px-4 py-3">{{ $course->duration }} weeks</td>
                    <td class="whitespace-nowrap border-b px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                    <td class="whitespace-nowrap border-b px-4 py-3">{{ $course->difficulty }}</td>
                    <td class="whitespace-nowrap border-b px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="whitespace-nowrap border-b px-4 py-3">
                        <a class="mr-2 text-[#68764F] hover:underline" href="{{ route('courses.show', $course) }}">View</a>
                        <a class="mr-2 text-[#68764F] hover:underline" href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr class="hover:bg-gray-50">
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table></div>
</x-layouts.app>

<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');
let searchController = null;
async function searchCourses(search) {
    if (searchController) {
        searchController.abort();
    }
    searchController = new AbortController();
    const params = new URLSearchParams({
        search: search
    });

    try {
        const response = await fetch(`/courses/search?${params}`, {
            signal: searchController.signal
        });
        if (!response.ok) {
            throw new Error('Failed to fetch courses');
        }
        const courses = await response.json();

        courseResults.innerHTML = '';

        if (courses.length === 0) {
            courseResults.innerHTML = `
                <tr class="hover:bg-gray-50">
                    <td colspan="7">No courses found.</td>
                </tr>
            `;
            return;
        }
        courses.forEach(course => {
            courseResults.innerHTML += buildTableRow(course);
        });
    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }
        console.error(error);
        courseResults.innerHTML = `
            <tr class="hover:bg-gray-50">
                <td colspan="7">Something went wrong.</td>
            </tr>
        `;
    }
}
// searchInput.addEventListener('input', function() {
// searchCourses(this.value);
// });

// debouncing
let searchTimeout;

searchInput.addEventListener('input', function() {
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        searchCourses(this.value);
    }, 500);
});

function buildTableRow(course) {
   const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        return `
            <tr class="hover:bg-gray-50">
            
            <td class="whitespace-nowrap border-b px-4 py-3">${course.id}</td>
            <td class="whitespace-nowrap border-b px-4 py-3">${course.name}</td>
            <td class="whitespace-nowrap border-b px-4 py-3">${course.duration}</td>
            <td class="whitespace-nowrap border-b px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
            <td class="whitespace-nowrap border-b px-4 py-3">${course.difficulty}</td>
            <td class="whitespace-nowrap border-b px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
            <td class="whitespace-nowrap border-b px-4 py-3">
            <a class="mr-2 text-[#68764F] hover:underline" href="/courses/${course.id}">View</a>
            <a class="mr-2 text-[#68764F] hover:underline" href="/courses/${course.id}/edit">Edit</a>
            <form action="/courses/${course.id}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this record?')">
            <input type="hidden" name="_token" value="${csrfToken}"
            autocomplete="off">
            <input type="hidden" name="_method" value="DELETE">
            <button type="submit" class="rounded bg-red-100 px-3 py-2 text-sm text-red-700 hover:bg-red-200">Delete</button>
            </form>
            </td>
            </tr>
            `
}
</script>

