<x-layouts.app title="Create Course">
    <header class="page-heading">
        <h1>Create course</h1>
        <p class="muted">Add a course to your collection.</p>
    </header>

    <form action="{{ route('courses.store') }}" method="POST" class="form-card">
        @csrf
        @include('course._form')

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create course</button>
            <a class="text-link" href="{{ route('courses.index') }}">Cancel</a>
        </div>
    </form>
</x-layouts.app>
