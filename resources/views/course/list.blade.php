<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="page-title">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">View, search and manage your courses.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">Create Course</a>
    </div>

    <div class="max-w-md">
        <label class="label" for="course-search">Search Courses</label>
        <input type="search" class="input" id="course-search" placeholder="Search by course name..." autocomplete="off">
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    @if(auth()->user()->role === 'admin')
                        <th>Owner</th>
                    @endif
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        @if(auth()->user()->role === 'admin')
                            <td>{{ $course->user->name }}</td>
                        @endif
                        <td>{{ $course->duration }} weeks</td>
                        <td>Rs. {{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary btn-sm">View</a>
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        const isAdmin = @json(auth()->user()->role === 'admin');
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            // Cancel the previous request so an old response can't replace newer results.
            courseController?.abort();
            courseController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const courses = await response.json();

                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : '<tr><td colspan="8">No courses found.</td></tr>';
            } catch (error) {
                // A cancelled request is expected, not an error.
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                courseResults.innerHTML =
                    '<tr><td colspan="8" class="error">Could not load courses. Please try again.</td></tr>';
            }
        }

        // Debounce: only search once the user has stopped typing for 300ms.
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value.trim()), 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    ${isAdmin ? `<td>${escapeHtml(course.user.name)}</td>` : ''}
                    <td>${course.duration} weeks</td>
                    <td>Rs. ${fee}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="/courses/${course.id}" class="btn btn-secondary btn-sm">View</a>
                        <a href="/courses/${course.id}/edit" class="btn btn-secondary btn-sm">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
