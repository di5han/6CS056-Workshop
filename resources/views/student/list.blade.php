@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Manage registered students.</p>
        </div>

        <a href="{{ route('students.create') }}" class="button">
            Create Student
        </a>
    </div>

    <x-alert />

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-5">

        <div class="mb-4">
            <input
                type="text"
                id="studentSearch"
                placeholder="Search by name, email or phone..."
                class="w-full max-w-md rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-200"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] border-collapse text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="border-b border-gray-200 px-4 py-3 font-medium">ID</th>
                        <th class="border-b border-gray-200 px-4 py-3 font-medium">Name</th>
                        <th class="border-b border-gray-200 px-4 py-3 font-medium">Email</th>
                        <th class="border-b border-gray-200 px-4 py-3 font-medium">Phone</th>
                        <th class="border-b border-gray-200 px-4 py-3 font-medium">Age</th>
                        <th class="border-b border-gray-200 px-4 py-3 font-medium">Actions</th>
                    </tr>
                </thead>

                <tbody id="studentTable" class="divide-y divide-gray-100">
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                            Loading students...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-4">
            <span id="pageInfo" class="text-sm text-gray-600">Page 1</span>

            <div class="flex gap-2">
                <button type="button" id="previousPage">Previous</button>
                <button type="button" id="nextPage">Next</button>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('studentSearch');
        const studentTable = document.getElementById('studentTable');
        const previousButton = document.getElementById('previousPage');
        const nextButton = document.getElementById('nextPage');
        const pageInfo = document.getElementById('pageInfo');

        let currentPage = 1;
        let lastPage = 1;
        let debounceTimer;
        let controller;

        async function loadStudents(page = 1) {

            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            try {
                const response = await fetch(
                    `{{ route('students.search') }}?search=${encodeURIComponent(searchInput.value)}&page=${page}`,
                    {
                        signal: controller.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to fetch students');
                }

                const data = await response.json();

                currentPage = data.current_page;
                lastPage = data.last_page;

                studentTable.innerHTML = '';

                if (data.students.length === 0) {
                    studentTable.innerHTML = `
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                No students found.
                            </td>
                        </tr>
                    `;
                }

                data.students.forEach(student => {

                    const row = document.createElement('tr');
                    row.className = 'hover:bg-gray-50';

                    const values = [
                        student.id,
                        student.name,
                        student.email,
                        student.phone || 'N/A',
                        student.age ?? 'N/A'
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
                        <a class="text-blue-700 hover:underline" href="/students/${student.id}">View</a>
                        <span class="text-gray-300">|</span>
                        <a class="text-blue-700 hover:underline" href="/students/${student.id}/edit">Edit</a>

                        <form action="/students/${student.id}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Delete this student?')">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="ml-2 bg-red-600 hover:bg-red-700">Delete</button>
                        </form>
                    `;

                    row.appendChild(actions);
                    studentTable.appendChild(row);
                });

                pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;

                previousButton.disabled = currentPage <= 1;
                nextButton.disabled = currentPage >= lastPage;

            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);
                    studentTable.innerHTML = `
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-red-600">
                                Error loading students.
                            </td>
                        </tr>
                    `;
                }
            }
        }

        searchInput.addEventListener('input', function () {

            clearTimeout(debounceTimer);

            debounceTimer = setTimeout(function () {
                loadStudents(1);
            }, 300);

        });

        previousButton.addEventListener('click', function () {
            if (currentPage > 1) {
                loadStudents(currentPage - 1);
            }
        });

        nextButton.addEventListener('click', function () {
            if (currentPage < lastPage) {
                loadStudents(currentPage + 1);
            }
        });

        loadStudents();

    </script>

@endsection