<x-layouts.app title="Course Details">
    <header class="page-heading">
        <h1>Course details</h1>
    </header>

    <section class="detail-card">
        <h2>{{ $course->name }}</h2>
        <dl class="detail-grid">
            <div class="detail-wide"><dt>Description</dt><dd>{{ $course->description ?: 'No description provided.' }}</dd></div>
            <div><dt>Duration</dt><dd>{{ $course->duration }} weeks</dd></div>
            <div><dt>Fee</dt><dd>{{ number_format($course->fee, 2) }}</dd></div>
            <div><dt>Difficulty</dt><dd>{{ $course->difficulty }}</dd></div>
            <div><dt>Status</dt><dd>{{ $course->is_active ? 'Active' : 'Inactive' }}</dd></div>
        </dl>

        <div class="form-actions">
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">Edit course</a>
            <a href="{{ route('courses.index') }}" class="text-link">Back to courses</a>
        </div>
    </section>
</x-layouts.app>
