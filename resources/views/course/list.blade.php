
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

    <div>
        <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">
            Course Management
        </p>

        <h1 class="mt-1 text-3xl font-bold text-slate-900">
            Courses
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            View, search and manage all courses.
        </p>
    </div>

    <a href="{{ route('courses.create') }}"
       class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
        + Create Course
    </a>

</div>

<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

    <div class="mb-5">
        <label for="course-search" class="mb-2 block text-sm font-semibold text-slate-700">
            Search Courses
        </label>

        <input
            type="text"
            id="course-search"
            placeholder="Search course by name..."
            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 sm:max-w-md"
        >
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200">

        <table class="w-full min-w-[750px] divide-y divide-slate-200 text-left text-sm">

            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-4 font-semibold">ID</th>
                    <th class="px-4 py-4 font-semibold">Name</th>
                    <th class="px-4 py-4 font-semibold">Duration</th>
                    <th class="px-4 py-4 font-semibold">Fee</th>
                    <th class="px-4 py-4 font-semibold">Difficulty</th>
                    <th class="px-4 py-4 font-semibold">Status</th>
                    <th class="px-4 py-4 font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-slate-100 bg-white">

                @forelse($courses as $course)

                    <tr class="transition hover:bg-slate-50">

                        <td class="px-4 py-4 text-slate-600">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-4 py-4 font-semibold text-slate-800">
                            {{ $course->name }}
                        </td>

                        <td class="px-4 py-4 text-slate-600">
                            {{ $course->duration }} weeks
                        </td>

                        <td class="px-4 py-4 text-slate-600">
                            {{ number_format((float)$course->fee, 2) }}
                        </td>

                        <td class="px-4 py-4 text-slate-600">
                            {{ $course->difficulty }}
                        </td>

                        <td class="px-4 py-4">
                            @if($course->is_active)
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="whitespace-nowrap px-4 py-4">

                            <a href="{{ route('courses.show', $course->id) }}"
                               class="mr-2 font-semibold text-indigo-600 hover:text-indigo-800">
                                View
                            </a>

                            @if(auth()->user()->role === 'admin' || $course->user_id == auth()->id())

                                <a href="{{ route('courses.edit', $course->id) }}"
                                   class="mr-2 font-semibold text-amber-600 hover:text-amber-800">
                                    Edit
                                </a>

                                <form action="{{ route('courses.destroy', $course->id) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Delete this course?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="font-semibold text-red-600 hover:text-red-800">
                                        Delete
                                    </button>

                                </form>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                            No courses found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('course-search');
    const tableBody = document.getElementById('course-results');

    const searchUrl = @json(route('courses.search'));
    const baseUrl = @json(url('/courses'));
    const csrfToken = @json(csrf_token());

    const isAdmin = @json(auth()->user()->role === 'admin');
    const currentUserId = @json(auth()->id());

    let debounceTimer;
    let controller;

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

    function createLink(text, url, className) {

        const link = document.createElement('a');

        link.href = url;
        link.textContent = text;
        link.className = className;

        return link;
    }

    function renderCourses(courses) {

        tableBody.replaceChildren();

        if (courses.length === 0) {
            showMessage('No courses found.');
            return;
        }

        courses.forEach((course, index) => {

            const row = document.createElement('tr');

            row.className = 'transition hover:bg-slate-50';

            // Display serial number instead of database ID
            addCell(row, index + 1);

            addCell(row, course.name);
            addCell(row, course.duration + ' weeks');
            addCell(row, Number(course.fee).toFixed(2));
            addCell(row, course.difficulty);

            const statusCell = document.createElement('td');

            statusCell.className = 'px-4 py-4';

            const status = document.createElement('span');

            status.textContent = course.is_active ? 'Active' : 'Inactive';

            status.className = course.is_active
                ? 'rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700'
                : 'rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700';

            statusCell.appendChild(status);
            row.appendChild(statusCell);

            const actions = document.createElement('td');

            actions.className = 'whitespace-nowrap px-4 py-4';

            const view = createLink(
                'View',
                `${baseUrl}/${course.id}`,
                'mr-2 font-semibold text-indigo-600 hover:text-indigo-800'
            );

            actions.appendChild(view);

            // Admin can manage all courses.
            // Normal users can manage only their own courses.
            if (isAdmin || Number(course.user_id) === Number(currentUserId)) {

                const edit = createLink(
                    'Edit',
                    `${baseUrl}/${course.id}/edit`,
                    'mr-2 font-semibold text-amber-600 hover:text-amber-800'
                );

                actions.appendChild(edit);

                const form = document.createElement('form');

                form.action = `${baseUrl}/${course.id}`;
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

                    if (!confirm('Delete this course?')) {
                        event.preventDefault();
                    }

                });

                form.append(csrf, method, button);

                actions.appendChild(form);
            }

            row.appendChild(actions);
            tableBody.appendChild(row);

        });
    }

    async function searchCourses() {

        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        const search = searchInput.value;

        try {

            const response = await fetch(
                `${searchUrl}?search=${encodeURIComponent(search)}`,
                {
                    signal: controller.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Unable to search courses.');
            }

            const courses = await response.json();

            renderCourses(courses);

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            showMessage('Error searching courses. Please try again.');
        }
    }

    searchInput.addEventListener('input', function () {

        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(searchCourses, 300);

    });

});
</script>
@endpush
