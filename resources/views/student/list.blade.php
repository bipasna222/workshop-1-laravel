@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <a href="{{ route('students.create') }}">Create Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <table border="1" cellpadding="10">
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
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button" id="student-next" disabled>
            Next
        </button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let searchTimeout = null;

        const searchInput = document.getElementById('student-search');
        const tableBody = document.getElementById('student-table-body');
        const previousButton = document.getElementById('student-previous');
        const nextButton = document.getElementById('student-next');
        const pageText = document.getElementById('student-page');

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const search = searchInput.value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            tableBody.innerHTML =
                '<tr><td colspan="5">Loading students...</td></tr>';

            try {
                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    { signal: studentController.signal }
                );

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                if (data.students.length === 0) {
                    tableBody.innerHTML =
                        '<tr><td colspan="5">No students found.</td></tr>';
                } else {
                    tableBody.innerHTML = data.students.map(student => `
                        <tr>
                            <td>${escapeHtml(student.id)}</td>
                            <td>${escapeHtml(student.name)}</td>
                            <td>${escapeHtml(student.email)}</td>
                            <td>${escapeHtml(student.phone)}</td>
                            <td>
                                <a href="/students/${encodeURIComponent(student.id)}">View</a>
                                <a href="/students/${encodeURIComponent(student.id)}/edit">Edit</a>
                            </td>
                        </tr>
                    `).join('');
                }

                pageText.textContent =
                    `Page ${currentStudentPage} of ${lastStudentPage}`;

                previousButton.disabled = currentStudentPage <= 1;
                nextButton.disabled = currentStudentPage >= lastStudentPage;

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                tableBody.innerHTML =
                    '<tr><td colspan="5">Error loading students. Please try again.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 400);
        });

        previousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        nextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        loadStudents(1);
    </script>
@endsection
