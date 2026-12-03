<x-layouts.app title="Create Student">
    <header class="page-heading">
        <h1>Add student</h1>
        <p class="muted">Create a student record for the shared directory.</p>
    </header>

    <form action="{{ route('students.store') }}" method="POST" class="form-card">
        @csrf
        <x-students.form :student="new \App\Models\Student()" />

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Add student</button>
            <a class="text-link" href="{{ route('students.index') }}">Cancel</a>
        </div>
    </form>
</x-layouts.app>
