@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Student</h1>

        @include('partials.errors')

        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name"
                    value="{{ old('name', $student->name) }}"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email', $student->email) }}"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label for="phone" class="mb-1 block text-sm font-medium text-gray-700">Phone</label>
                <input type="text" id="phone" name="phone"
                    value="{{ old('phone', $student->phone) }}"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label for="address" class="mb-1 block text-sm font-medium text-gray-700">Address</label>
                <textarea id="address" name="address"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">{{ old('address', $student->address) }}</textarea>
            </div>

            <div class="mb-6">
                <label for="date_of_birth" class="mb-1 block text-sm font-medium text-gray-700">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth"
                    value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit"
                    class="rounded-md bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                    Update Student
                </button>

                <a href="{{ route('students.index') }}"
                    class="rounded-md bg-gray-200 px-5 py-2 text-center text-gray-700 hover:bg-gray-300">
                    Back to Students
                </a>
            </div>
        </form>
    </div>
@endsection