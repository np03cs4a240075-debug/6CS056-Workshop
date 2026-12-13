
@extends('layouts.app')

@section('title', 'Course List')

@section('content')

<h1>Courses</h1>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<a href="{{ route('courses.create') }}">Create Course</a>

<br><br>

<label for="course-search">Search Courses:</label>

<input
    type="text"
    id="course-search"
    placeholder="Search course by name..."
>

<br><br>

<table border="1" cellpadding="10">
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

    <tbody id="course-results">

        @forelse($courses as $course)

        <tr>
            <td>{{ $course->id }}</td>
            <td>{{ $course->name }}</td>
            <td>{{ $course->duration }} weeks</td>
            <td>{{ $course->fee }}</td>
            <td>{{ $course->difficulty }}</td>
            <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

            <td>
                <a href="{{ route('courses.show', $course->id) }}">View</a> |

                <a href="{{ route('courses.edit', $course->id) }}">Edit</a> |

                <form
                    action="{{ route('courses.destroy', $course->id) }}"
                    method="POST"
                    style="display:inline;"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        onclick="return confirm('Delete this course?')"
                    >
                        Delete
                    </button>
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

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('course-search');
    const tableBody = document.getElementById('course-results');

    const searchUrl = @json(route('courses.search'));
    const baseUrl = @json(url('/courses'));

    let debounceTimer;
    let controller;

    function addCell(row, value) {
        const cell = document.createElement('td');
        cell.textContent = value ?? '';
        row.appendChild(cell);
    }

    function renderCourses(courses) {

        tableBody.replaceChildren();

        if (courses.length === 0) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 7;
            cell.textContent = 'No courses found.';

            row.appendChild(cell);
            tableBody.appendChild(row);

            return;
        }

        courses.forEach(course => {

            const row = document.createElement('tr');

            addCell(row, course.id);
            addCell(row, course.name);
            addCell(row, course.duration + ' weeks');
            addCell(row, course.fee);
            addCell(row, course.difficulty);
            addCell(row, course.is_active ? 'Yes' : 'No');

            const actions = document.createElement('td');

            const view = document.createElement('a');
            view.href = `${baseUrl}/${course.id}`;
            view.textContent = 'View';

            const edit = document.createElement('a');
            edit.href = `${baseUrl}/${course.id}/edit`;
            edit.textContent = 'Edit';

            actions.append(view, ' | ', edit, ' | ');

            const form = document.createElement('form');

            form.action = `${baseUrl}/${course.id}`;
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
                if (!confirm('Delete this course?')) {
                    event.preventDefault();
                }
            });

            form.append(csrf, method, button);
            actions.appendChild(form);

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
        }
    }

    searchInput.addEventListener('input', function () {

        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(searchCourses, 300);

    });

});
</script>
@endpush
