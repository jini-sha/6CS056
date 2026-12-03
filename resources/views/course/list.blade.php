<x-layouts.app title="Courses">
    <header class="page-heading page-heading-row">
        <div>
            <h1>Courses</h1>
            <p class="muted">Browse and manage your course collection.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">Add course</a>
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
        <tbody>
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
