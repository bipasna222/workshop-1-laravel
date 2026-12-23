@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-600">Manage and search available courses.</p>
            </div>

            <a href="{{ route('courses.create') }}"
               class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                Add Course
            </a>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

            <div class="mb-5 max-w-md">
                <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">
                    Search Courses
                </label>

                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 whitespace-nowrap">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Duration</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Fee</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Difficulty</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Active</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results" class="divide-y divide-gray-200">
                        @forelse($courses as $course)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $course->id }}</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $course->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $course->duration }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ number_format($course->fee, 2) }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $course->difficulty }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="font-medium text-indigo-600 hover:text-indigo-800">Edit</a>

                                        <form action="{{ route('courses.destroy', $course) }}" method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-red-600 hover:text-red-800">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let searchController;

        async function searchCourses(search) {
            if (searchController) {
                searchController.abort();
            }

            searchController = new AbortController();
            const controller = searchController;

            const params = new URLSearchParams({
                search: search
            });

            try {
                const response = await fetch(
                    `{{ route('courses.search') }}?${params}`,
                    {
                        signal: controller.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to fetch courses.');
                }

                const courses = await response.json();

                courseResults.innerHTML = '';

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courses.forEach(course => {
                    courseResults.innerHTML += buildTableRow(course);
                });

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-sm text-red-600">Something went wrong. Please try again.</td>
                    </tr>
                `;
            }
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 500);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">${course.id}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">${course.name}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${course.duration}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${course.difficulty}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3 text-sm">
                        <div class="flex items-center gap-3">
                            <a href="/courses/${course.id}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                            <a href="/courses/${course.id}/edit" class="font-medium text-indigo-600 hover:text-indigo-800">Edit</a>

                            <form action="/courses/${course.id}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="font-medium text-red-600 hover:text-red-800">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection
