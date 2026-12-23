@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <h1 class="mb-6 text-2xl font-bold text-gray-900">
            Create Course
        </h1>

        @include('partials.errors')

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="name" class="mb-1 block text-sm font-medium text-gray-700">
                    Name
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
            </div>

            <div class="mb-4">
                <label for="description" class="mb-1 block text-sm font-medium text-gray-700">
                    Description
                </label>
                <textarea
                    id="description"
                    name="description"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="duration" class="mb-1 block text-sm font-medium text-gray-700">
                    Duration
                </label>
                <input
                    type="number"
                    id="duration"
                    name="duration"
                    value="{{ old('duration') }}"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
            </div>

            <div class="mb-4">
                <label for="fee" class="mb-1 block text-sm font-medium text-gray-700">
                    Fee
                </label>
                <input
                    type="number"
                    step="0.01"
                    id="fee"
                    name="fee"
                    value="{{ old('fee') }}"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
            </div>

            <div class="mb-4">
                <label for="difficulty" class="mb-1 block text-sm font-medium text-gray-700">
                    Difficulty
                </label>
                <select
                    id="difficulty"
                    name="difficulty"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
                    @foreach(['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}"
                            {{ old('difficulty') === $level ? 'selected' : '' }}>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="hidden" name="is_active" value="0">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', true) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    >
                    Is Active
                </label>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button
                    type="submit"
                    class="rounded-md bg-blue-600 px-5 py-2 text-white hover:bg-blue-700"
                >
                    Create Course
                </button>

                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-md bg-gray-200 px-5 py-2 text-center text-gray-700 hover:bg-gray-300"
                >
                    Back to Courses
                </a>
            </div>
        </form>
    </div>
@endsection