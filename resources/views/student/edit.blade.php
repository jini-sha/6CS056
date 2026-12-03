<x-layouts.app title="Edit Student">
    <header class="page-heading">
        <h1>Edit student</h1>
        <p class="muted">Update {{ $student->name }}'s details.</p>
    </header>

    <form action="{{ route('students.update', $student) }}" method="POST" class="form-card">
        @csrf
        @method('PUT')
        <x-students.form :student="$student" />

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a class="text-link" href="{{ route('students.show', $student) }}">Cancel</a>
        </div>
    </form>
</x-layouts.app>
