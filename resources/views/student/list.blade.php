
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

    <div>
        <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">
            Student Management
        </p>

        <h1 class="mt-1 text-3xl font-bold text-slate-900">
            Students
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            View, search and manage student records.
        </p>
    </div>

    <a href="{{ route('students.create') }}"
       class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
        + Add New Student
    </a>

</div>

<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

    <div class="mb-5">
        <label for="student-search" class="mb-2 block text-sm font-semibold text-slate-700">
            Search Students
        </label>

        <input
            type="text"
            id="student-search"
            placeholder="Search by name, email, phone or address..."
            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 sm:max-w-md"
        >
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200">

        <table class="w-full min-w-[850px] divide-y divide-slate-200 text-left text-sm">

            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-4 font-semibold">ID</th>
                    <th class="px-4 py-4 font-semibold">Name</th>
                    <th class="px-4 py-4 font-semibold">Email</th>
                    <th class="px-4 py-4 font-semibold">Phone</th>
                    <th class="px-4 py-4 font-semibold">Address</th>
                    <th class="px-4 py-4 font-semibold">Date of Birth</th>
                    <th class="px-4 py-4 font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body" class="divide-y divide-slate-100 bg-white">
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                        Loading students...
                    </td>
                </tr>
            </tbody>

        </table>
    </div>

    <div class="mt-5 flex flex-col items-center justify-between gap-4 sm:flex-row">

        <p id="page-info" class="text-sm text-slate-500">
            Page 1 of 1
        </p>

        <div class="flex gap-2">

            <button
                type="button"
                id="previous-page"
                disabled
                class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40">
                Previous
            </button>

            <button
                type="button"
                id="next-page"
                disabled
                class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40">
                Next
            </button>

        </div>

    </div>

</div>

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
    const csrfToken = @json(csrf_token());

    let currentStudentPage = 1;
    let lastStudentPage = 1;

    let debounceTimer;
    let studentController;

    function addCell(row, value) {
        const cell = document.createElement('td');

        cell.className = 'px-4 py-4 text-slate-600';
        cell.textContent = value ?? '';

        row.appendChild(cell);
    }

    function showMessage(message) {
        tableBody.replaceChildren();

        const row = document.createElement('tr');
        const cell = document.createElement('td');

        cell.colSpan = 7;
        cell.className = 'px-4 py-8 text-center text-slate-500';
        cell.textContent = message;

        row.appendChild(cell);
        tableBody.appendChild(row);
    }

    function createActionLink(text, url, className) {
        const link = document.createElement('a');

        link.href = url;
        link.textContent = text;
        link.className = className;

        return link;
    }

    function renderStudents(students) {

        tableBody.replaceChildren();

        if (students.length === 0) {
            showMessage('No students found.');
            return;
        }

        students.forEach(student => {

            const row = document.createElement('tr');

            row.className = 'transition hover:bg-slate-50';

            addCell(row, student.id);
            addCell(row, student.name);
            addCell(row, student.email);
            addCell(row, student.phone);
            addCell(row, student.address);
            addCell(row, student.date_of_birth);

            const actions = document.createElement('td');

            actions.className = 'whitespace-nowrap px-4 py-4';

            const view = createActionLink(
                'View',
                `${baseUrl}/${student.id}`,
                'mr-3 font-semibold text-indigo-600 hover:text-indigo-800'
            );

            const edit = createActionLink(
                'Edit',
                `${baseUrl}/${student.id}/edit`,
                'mr-3 font-semibold text-amber-600 hover:text-amber-800'
            );

            actions.append(view, edit);

            const form = document.createElement('form');

            form.action = `${baseUrl}/${student.id}`;
            form.method = 'POST';
            form.className = 'inline';

            const csrf = document.createElement('input');

            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = csrfToken;

            const method = document.createElement('input');

            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';

            const button = document.createElement('button');

            button.type = 'submit';
            button.textContent = 'Delete';
            button.className = 'font-semibold text-red-600 hover:text-red-800';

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

            showMessage('Error loading students. Please try again.');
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
