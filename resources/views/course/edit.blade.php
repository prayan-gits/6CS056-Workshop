<x-layouts.app title="Edit Course">
    <div class="mx-auto max-w-2xl">
        <h1 class="page-title mb-4">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST" class="card">
            @csrf
            @method('PUT')

            @include('course._form')

            <button type="submit" class="btn btn-primary">Update Course</button>
            <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</x-layouts.app>
