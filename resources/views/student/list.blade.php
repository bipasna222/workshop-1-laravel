@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-600">Manage and search registered students.</p>
            </div>

            <a href="{{ route('students.create') }}"
               class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                Add Student
            </a>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

            <div class="mb-5 max-w-md">
                <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">
                    Search Students
                </label>

                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students..."
                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Email</th>
                            <th class="px-4 py-3 font-semibold">Phone</th>
                            <th class="px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-table-body" class="divide-y divide-gray-200">
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                Loading students...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="student-pagination" class="mt-5 flex flex-wrap items-center justify-between gap-3">
                <button type="button" id="student-previous" disabled
                    class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50">
                    Previous
                </button>

                <span id="student-page" class="text-sm text-gray-600">Page 1</span>

                <button type="button" id="student-next" disabled
                    class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50">
                    Next
                </button>
            </div>

        </div>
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
                '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Loading students...</td></tr>';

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
                        '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
                } else {
                    tableBody.innerHTML = data.students.map(student => `
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.id)}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                            <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.email)}</td>
                            <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.phone)}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <a class="font-medium text-blue-600 hover:text-blue-800" href="/students/${encodeURIComponent(student.id)}">View</a>
                                <a class="ml-3 font-medium text-indigo-600 hover:text-indigo-800" href="/students/${encodeURIComponent(student.id)}/edit">Edit</a>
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
                    '<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Error loading students. Please try again.</td></tr>';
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
