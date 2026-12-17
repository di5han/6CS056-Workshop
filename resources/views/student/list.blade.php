@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <h1>Student List</h1>

    <x-alert />

    <a href="{{ route('students.create') }}" class="button">Create Student</a>

    <br><br>

    <input
        type="text"
        id="studentSearch"
        placeholder="Search by name, email or phone..."
        style="padding: 10px; width: 300px;"
    >

    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="studentTable">
            <tr>
                <td colspan="6">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <br>

    <button type="button" id="previousPage">Previous</button>

    <span id="pageInfo">Page 1</span>

    <button type="button" id="nextPage">Next</button>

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
                            <td colspan="6">No students found.</td>
                        </tr>
                    `;
                }

                data.students.forEach(student => {

                    const row = document.createElement('tr');

                    const values = [
                        student.id,
                        student.name,
                        student.email,
                        student.phone || 'N/A',
                        student.age ?? 'N/A'
                    ];

                    values.forEach(value => {
                        const cell = document.createElement('td');
                        cell.textContent = value;
                        row.appendChild(cell);
                    });

                    const actions = document.createElement('td');

                    actions.innerHTML = `
                        <a href="/students/${student.id}">View</a> |
                        <a href="/students/${student.id}/edit">Edit</a>

                        <form action="/students/${student.id}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Delete this student?')">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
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
                            <td colspan="6">Error loading students.</td>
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