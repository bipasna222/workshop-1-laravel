@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Student Details</h1>
            <p class="mt-1 text-sm text-gray-500">View student information.</p>
        </div>

        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm font-medium text-gray-500">Student ID</p>
                    <p class="mt-1 text-base font-semibold text-gray-800">{{ $student->id }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Name</p>
                    <p class="mt-1 text-base font-semibold text-gray-800">{{ $student->name }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Email</p>
                    <p class="mt-1 text-base text-gray-800">{{ $student->email }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Phone</p>
                    <p class="mt-1 text-base text-gray-800">{{ $student->phone }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Address</p>
                    <p class="mt-1 text-base text-gray-800">{{ $student->address }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                    <p class="mt-1 text-base text-gray-800">
                        {{ $student->date_of_birth?->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Age</p>
                    <p class="mt-1 text-base text-gray-800">
                        {{ $student->age ?? 'Not available' }}
                    </p>
                </div>

            </div>

            <div class="mt-8 pt-5 border-t border-gray-200 flex flex-wrap gap-3">
                <a href="{{ route('students.edit', $student) }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                   class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                    Back to Students
                </a>
            </div>
        </div>
    </div>
@endsection