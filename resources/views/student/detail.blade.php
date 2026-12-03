<x-layouts.app title="Student Details">
    <header class="page-heading">
        <h1>Student details</h1>
    </header>

    <section class="detail-card">
        <h2>{{ $student->name }}</h2>
        <dl class="detail-grid">
            <div><dt>Email</dt><dd>{{ $student->email }}</dd></div>
            <div><dt>Phone</dt><dd>{{ $student->phone }}</dd></div>
            <div><dt>Date of birth</dt><dd>{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</dd></div>
            <div><dt>Age</dt><dd>{{ $student->age ?? 'Not available' }}</dd></div>
            <div class="detail-wide"><dt>Address</dt><dd>{{ $student->address ?: 'Not provided' }}</dd></div>
        </dl>

        <div class="form-actions">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">Edit student</a>
            <a href="{{ route('students.index') }}" class="text-link">Back to students</a>
        </div>
    </section>
</x-layouts.app>
