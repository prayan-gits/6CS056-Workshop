<x-layouts.app title="Create Student">
    <div class="mx-auto max-w-2xl">
        <h1 class="page-title mb-4">Create Student</h1>

        <form action="{{ route('students.store') }}" method="POST" class="card">
            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <button type="submit" class="btn btn-primary">Create Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</x-layouts.app>
