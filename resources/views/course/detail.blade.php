<x-layouts.app title="Course Details">
    <div class="mx-auto max-w-2xl">
        <h1 class="page-title mb-4">Course Details</h1>

        <div class="card space-y-2">
            <p><strong>ID:</strong> {{ $course->id }}</p>
            <p><strong>Name:</strong> {{ $course->name }}</p>
            <p><strong>Description:</strong> {{ $course->description }}</p>
            <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
            <p><strong>Fee:</strong> {{ number_format($course->fee, 2) }}</p>
            <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
            <p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>

            <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">Edit Course</a>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
        </div>
    </div>
</x-layouts.app>
