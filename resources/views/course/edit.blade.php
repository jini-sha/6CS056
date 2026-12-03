<x-layouts.app title="Edit Course">
    <header class="page-heading">
        <h1>Edit course</h1>
        <p class="muted">Update the course details below.</p>
    </header>

    <form action="{{ route('courses.update', $course) }}" method="POST" class="form-card">
        @csrf
        @method('PUT')
        @include('course._form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a class="text-link" href="{{ route('courses.show', $course) }}">Cancel</a>
        </div>
    </form>
</x-layouts.app>
