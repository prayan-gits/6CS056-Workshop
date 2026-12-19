<x-layouts.app title="Create Course">
    <div class="mx-auto max-w-2xl">
        <h1 class="page-title mb-4">Create Course</h1>

        <form action="{{ route('courses.store') }}" method="POST" class="card">
            @csrf

            @include('course._form')

            <button type="submit" class="btn btn-primary">Create Course</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</x-layouts.app>
