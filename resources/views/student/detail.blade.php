@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Student Details</h1>
        <p class="mt-1 text-sm text-gray-500">View information about this student.</p>
    </div>

    <x-alert />

    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm text-gray-500">ID</p>
                <p class="mt-1 font-medium text-gray-800">{{ $student->id }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="mt-1 font-medium text-gray-800">{{ $student->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="mt-1 text-gray-800">{{ $student->email }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="mt-1 text-gray-800">{{ $student->phone ?? 'N/A' }}</p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm text-gray-500">Address</p>
                <p class="mt-1 text-gray-800">{{ $student->address ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="mt-1 text-gray-800">
                    {{ $student->date_of_birth?->format('Y-m-d') ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Age</p>
                <p class="mt-1 text-gray-800">{{ $student->age ?? 'N/A' }}</p>
            </div>

        </div>

        <div class="mt-6 flex flex-wrap gap-3 border-t border-gray-100 pt-5">
            <a href="{{ route('students.edit', $student) }}" class="button">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                Back to Students
            </a>
        </div>

    </div>

@endsection