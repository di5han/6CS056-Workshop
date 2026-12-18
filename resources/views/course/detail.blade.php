@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Course Details</h1>
        <p class="mt-1 text-sm text-gray-500">View information about this course.</p>
    </div>

    <x-alert />

    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm text-gray-500">ID</p>
                <p class="mt-1 font-medium text-gray-800">{{ $course->id }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Course Name</p>
                <p class="mt-1 font-medium text-gray-800">{{ $course->name }}</p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm text-gray-500">Description</p>
                <p class="mt-1 text-gray-800">{{ $course->description ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Duration</p>
                <p class="mt-1 text-gray-800">{{ $course->duration }} weeks</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Fee</p>
                <p class="mt-1 text-gray-800">{{ $course->fee }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Difficulty</p>
                <p class="mt-1 text-gray-800">{{ $course->difficulty }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Active</p>
                <p class="mt-1 text-gray-800">{{ $course->is_active ? 'Yes' : 'No' }}</p>
            </div>

        </div>

        <div class="mt-6 flex flex-wrap gap-3 border-t border-gray-100 pt-5">
            <a href="{{ route('courses.edit', $course) }}" class="button">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                Back to Courses
            </a>
        </div>

    </div>

@endsection