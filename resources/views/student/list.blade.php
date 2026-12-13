

@extends('layouts.app')

@section('title', 'Student List')

@section('content')

<h1>Student List</h1>

<a href="{{ route('students.create') }}">Add New Student</a>

<br><br>

@if(session('success'))
    <x-alert>{{ session('success') }}</x-alert>
@endif

<label for="student-search">Search Students:</label>

<input
    type="text"
    id="student-search"
    placeholder="Search by name, email, phone or address..."
>

<br><br>

<table border="1" cellpadding="10">

    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Date of Birth</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="student-table-body">
        <tr>
            <td colspan="7">Loading students...</td>
        </tr>
    </tbody>

</table>

<br>

<button type="button" id="previous-page">Previous</button>

<span id="page-info">Page 1 of 1</span>

<button type="button" id="next-page">Next</button>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('student-search');
    const tableBody = document.getElementById('student-table-body');

    const previousButton = document.getElementById('previous-page');
    const nextButton = document.getElementById('next-page');

    const pageInfo = document.getElementById('page-info');

    const dataUrl = @json(route('students.data'));
    const baseUrl = @json(url('/students'));

    let currentStudentPage = 1;
    let lastStudentPage = 1;

    let debounceTimer;
    let studentController;

    function addCell(row, value) {

        const cell = document.createElement('td');

        cell.textContent = value ?? '';

        row.appendChild(cell);
    }

    function renderStudents(students) {

        tableBody.replaceChildren();

        if (students.length === 0) {

            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 7;
            cell.textContent = 'No students found.';

            row.appendChild(cell);
            tableBody.appendChild(row);

            return;
        }

        students.forEach(student => {

            const row = document.createElement('tr');

            addCell(row, student.id);
            addCell(row, student.name);
            addCell(row, student.email);
            addCell(row, student.phone);
            addCell(row, student.address);
            addCell(row, student.date_of_birth);

            const actions = document.createElement('td');

            const view = document.createElement('a');

            view.href = `${baseUrl}/${student.id}`;
            view.textContent = 'View';

            const edit = document.createElement('a');

            edit.href = `${baseUrl}/${student.id}/edit`;
            edit.textContent = 'Edit';

            actions.append(view, ' | ', edit, ' | ');

            const form = document.createElement('form');

            form.action = `${baseUrl}/${student.id}`;
            form.method = 'POST';
            form.style.display = 'inline';

            const csrf = document.createElement('input');

            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = @json(csrf_token());

            const method = document.createElement('input');

            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';

            const button = document.createElement('button');

            button.type = 'submit';
            button.textContent = 'Delete';

            button.addEventListener('click', function (event) {

                if (!confirm('Are you sure you want to delete this student?')) {
                    event.preventDefault();
                }

            });

            form.append(csrf, method, button);

            actions.appendChild(form);

            row.appendChild(actions);

            tableBody.appendChild(row);

        });
    }

    async function loadStudents() {

        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        const params = new URLSearchParams({
            page: currentStudentPage,
            search: searchInput.value
        });

        try {

            const response = await fetch(
                `${dataUrl}?${params.toString()}`,
                {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Unable to load students.');
            }

            const data = await response.json();

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            renderStudents(data.students);

            pageInfo.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

            previousButton.disabled = currentStudentPage <= 1;

            nextButton.disabled =
                currentStudentPage >= lastStudentPage;

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            tableBody.replaceChildren();

            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 7;
            cell.textContent = 'Error loading students. Please try again.';

            row.appendChild(cell);
            tableBody.appendChild(row);
        }
    }

    // Search with debounce
    searchInput.addEventListener('input', function () {

        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(function () {

            currentStudentPage = 1;

            loadStudents();

        }, 300);

    });

    // Previous page
    previousButton.addEventListener('click', function () {

        if (currentStudentPage > 1) {

            currentStudentPage--;

            loadStudents();
        }

    });

    // Next page
    nextButton.addEventListener('click', function () {

        if (currentStudentPage < lastStudentPage) {

            currentStudentPage++;

            loadStudents();
        }

    });

    // Load first page when page opens
    loadStudents();

});
</script>
@endpush
