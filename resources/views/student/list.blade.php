<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="page-title">Students</h1>
            <p class="mt-1 text-sm text-gray-600">View, search and manage student records.</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Create Student</a>
    </div>

    <div class="max-w-md">
        <label class="label" for="student-search">Search Students</label>
        <input type="search" class="input" id="student-search" placeholder="Search students..." autocomplete="off">
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                {{-- Students will be loaded using Fetch API --}}
            </tbody>
        </table>
    </div>

    <div id="student-pagination" class="mt-4 flex items-center gap-3 text-sm">
        <button type="button" id="student-previous" class="btn btn-secondary btn-sm" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn btn-secondary btn-sm" disabled>Next</button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');

        async function loadStudents(page = 1) {
            // Cancel the previous request so an old response can't replace newer results.
            studentController?.abort();
            studentController = new AbortController();

            const params = new URLSearchParams({ page });
            const search = studentSearch.value.trim();

            if (search) {
                params.set('search', search);
            }

            try {
                const response = await fetch(`/students/data?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                // A cancelled request is expected, not an error.
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                studentTableBody.innerHTML =
                    '<tr><td colspan="5" class="error">Could not load students. Please try again.</td></tr>';
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5">No students found.</td></tr>';
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="/students/${student.id}" class="btn btn-secondary btn-sm">View</a>
                            <a href="/students/${student.id}/edit" class="btn btn-secondary btn-sm">Edit</a>
                            <form action="/students/${student.id}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page and Next on the last page.
            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;

            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounce: wait until the user stops typing, then search from page 1.
        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
</x-layouts.app>
