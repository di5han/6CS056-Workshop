@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Edit Course</h1>
            <p class="mt-1 text-sm text-gray-500">Update the course information below.</p>
        </div>

        <x-alert />

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            @include('course._form', ['course' => $course])
        </div>
    </div>
@endsection