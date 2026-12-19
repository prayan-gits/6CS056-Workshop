<x-layouts.app title="Edit Student">
    <div class="mx-auto max-w-2xl">
        <h1 class="page-title mb-4">Edit Student</h1>

        <form action="{{ route('students.update', $student) }}" method="POST" class="card">
            @csrf
            @method('PUT')

            <x-students.form :student="$student" />

            <button type="submit" class="btn btn-primary">Update Student</button>
            <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</x-layouts.app>
