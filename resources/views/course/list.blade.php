<x-layouts.app title="Courses">
    <header class="page-heading page-heading-row">
        <div>
            <h1>Courses</h1>
            <p class="muted">Browse and manage available courses.</p>
        </div>
        <div class="page-heading-actions">
            <div class="form-group search-group">
                <label for="course-search">Search courses</label>
                <input type="search" id="course-search" placeholder="Search by course name...">
            </div>
            <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Create course</a>
        </div>

    </header>

    <div class="table-wrap"><table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a class="btn" href="{{ route('courses.show', $course) }}">View</a>
                        <a class="btn" href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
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
                <tr>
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
            <tr>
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
            <tr>
            
            <td>${course.id}</td>
            <td>${course.name}</td>
            <td>${course.duration}</td>
            <td>Rs. ${Number(course.fee).toFixed(2)}</td>
            <td>${course.difficulty}</td>
            <td>${course.is_active ? 'Yes' : 'No'}</td>
            <td>
            <a class="btn" href="/courses/${course.id}">View</a>
            <a class="btn" href="/courses/${course.id}/edit">Edit</a>
            <form action="/courses/${course.id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
            <input type="hidden" name="_token" value="${csrfToken}"
            autocomplete="off">
            <input type="hidden" name="_method" value="DELETE">
            <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            </td>
            </tr>
            `
}
</script>

