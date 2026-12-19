<x-layouts.app title="Student Details">
    <div class="mx-auto max-w-2xl">
        <h1 class="page-title mb-4">Student Details</h1>

        <div class="card space-y-2">
            <p><strong>ID:</strong> {{ $student->id }}</p>
            <p><strong>Name:</strong> {{ $student->name }}</p>
            <p><strong>Email:</strong> {{ $student->email }}</p>
            <p><strong>Phone:</strong> {{ $student->phone }}</p>
            <p><strong>Address:</strong> {{ $student->address }}</p>
            <p><strong>Date of Birth:</strong> {{ $student->date_of_birth?->format('d M Y') }}</p>
            <p><strong>Age:</strong> {{ $student->age ?? 'Not available' }}</p>

            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">Edit Student</a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
        </div>
    </div>
</x-layouts.app>
