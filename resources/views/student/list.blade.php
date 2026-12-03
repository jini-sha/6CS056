<x-layouts.app title="Students">
    <header class="page-heading page-heading-row">
        <div>
            <h1>Students</h1>
            <p class="muted">Keep student contact details in one place.</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Add student</a>
    </header>

    <div class="table-wrap"><table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>
                        <a class="btn" href="{{ route('students.show', $student) }}">View</a>
                        <a class="btn" href="{{ route('students.edit', $student) }}">Edit</a>
                        <x-delete-form :action="route('students.destroy', $student)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table></div>
</x-layouts.app>
