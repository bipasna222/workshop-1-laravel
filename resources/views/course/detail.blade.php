@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
            <p class="mt-1 text-sm text-gray-500">View complete information about this course.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back to Courses
            </a>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            <div>
                <p class="text-sm font-medium text-gray-500">Course ID</p>
                <p class="mt-1 text-lg font-semibold text-gray-900">{{ $course->id }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Course Name</p>
                <p class="mt-1 text-lg font-semibold text-gray-900">{{ $course->name }}</p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm font-medium text-gray-500">Description</p>
                <p class="mt-1 leading-relaxed text-gray-800">{{ $course->description }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Duration</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->duration }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Fee</p>
                <p class="mt-1 font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Difficulty</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->difficulty }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Active Status</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</p>
            </div>

        </div>
    </div>
@endsection
