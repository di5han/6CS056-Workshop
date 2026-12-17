@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <h1>Course List</h1>

    <x-alert />

    <a href="{{ route('courses.create') }}" class="button">Create Course</a>

    <br><br>

    <input
        type="text"
        id="courseSearch"
        placeholder="Search courses by name or description..."
        style="padding: 10px; width: 300px;"
    >

    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="courseTable">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ $course->fee }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a> |
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>

                        <form action="{{ route('courses.destroy', $course) }}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Delete this course?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                                <td colspan="7">No courses found.</td>
                            </tr>
                        `;
                        return;
                    }

                    courses.forEach(course => {
                        const row = document.createElement('tr');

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
                            cell.textContent = value;
                            row.appendChild(cell);
                        });

                        const actions = document.createElement('td');

                        actions.innerHTML = `
                            <a href="/courses/${course.id}">View</a> |
                            <a href="/courses/${course.id}/edit">Edit</a>
                            <form action="/courses/${course.id}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Delete this course?')">
                                @csrf
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit">Delete</button>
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