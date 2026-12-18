@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Manage available courses.</p>
        </div>

        <a href="{{ route('courses.create') }}" class="button">
            Create Course
        </a>
    </div>

    <x-alert />

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-5">

        <div class="mb-4">
            <input
                type="text"
                id="courseSearch"
                placeholder="Search courses by name or description..."
                class="w-full max-w-md rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-200"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] border-collapse text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="border-b border-gray-200 px-4 py-3 font-medium">ID</th>
                        <th class="border-b border-gray-200 px-4 py-3 font-medium">Name</th>
                        <th class="border-b border-gray-200 px-4 py-3 font-medium">Duration</th>
                        <th class="border-b border-gray-200 px-4 py-3 font-medium">Fee</th>
                        <th class="border-b border-gray-200 px-4 py-3 font-medium">Difficulty</th>
                        <th class="border-b border-gray-200 px-4 py-3 font-medium">Active</th>
                        <th class="border-b border-gray-200 px-4 py-3 font-medium">Actions</th>
                    </tr>
                </thead>

                <tbody id="courseTable" class="divide-y divide-gray-100">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $course->name }}</td>
                            <td class="px-4 py-3">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3">{{ $course->fee }}</td>
                            <td class="px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                            <td class="whitespace-nowrap px-4 py-3">
                                <a class="text-blue-700 hover:underline" href="{{ route('courses.show', $course) }}">View</a>
                                <span class="text-gray-300">|</span>
                                <a class="text-blue-700 hover:underline" href="{{ route('courses.edit', $course) }}">Edit</a>

                                <form action="{{ route('courses.destroy', $course) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Delete this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ml-2 bg-red-600 hover:bg-red-700">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('courseSearch');
        const courseTable = document.getElementById('courseTable');

        let debounceTimer;
        let controller;

        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);

            debounceTimer = setTimeout(async function () {

                if (controller) {
                    controller.abort();
                }

                controller = new AbortController();

                try {
                    const response = await fetch(
                        `{{ route('courses.search') }}?search=${encodeURIComponent(searchInput.value)}`,
                        {
                            signal: controller.signal,
                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Failed to fetch courses');
                    }

                    const courses = await response.json();

                    courseTable.innerHTML = '';

                    if (courses.length === 0) {
                        courseTable.innerHTML = `
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    No courses found.
                                </td>
                            </tr>
                        `;
                        return;
                    }

                    courses.forEach(course => {
                        const row = document.createElement('tr');
                        row.className = 'hover:bg-gray-50';

                        const values = [
                            course.id,
                            course.name,
                            course.duration + ' weeks',
                            course.fee,
                            course.difficulty,
                            course.is_active ? 'Yes' : 'No'
                        ];

                        values.forEach(value => {
                            const cell = document.createElement('td');
                            cell.className = 'px-4 py-3';
                            cell.textContent = value;
                            row.appendChild(cell);
                        });

                        const actions = document.createElement('td');
                        actions.className = 'whitespace-nowrap px-4 py-3';

                        actions.innerHTML = `
                            <a class="text-blue-700 hover:underline" href="/courses/${course.id}">View</a>
                            <span class="text-gray-300">|</span>
                            <a class="text-blue-700 hover:underline" href="/courses/${course.id}/edit">Edit</a>
                            <form action="/courses/${course.id}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Delete this course?')">
                                @csrf
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="ml-2 bg-red-600 hover:bg-red-700">Delete</button>
                            </form>
                        `;

                        row.appendChild(actions);
                        courseTable.appendChild(row);
                    });

                } catch (error) {
                    if (error.name !== 'AbortError') {
                        console.error(error);
                    }
                }

            }, 300);
        });
    </script>

@endsection