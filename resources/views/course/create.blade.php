
@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

    <div>
        <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">
            Course Management
        </p>

        <h1 class="mt-1 text-3xl font-bold text-slate-900">
            Add New Course
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Enter the course information below.
        </p>
    </div>

    <a href="{{ route('courses.index') }}"
       class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
        Back to Courses
    </a>

</div>

<div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Please fix the following errors:</p>

            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <div class="grid gap-5 sm:grid-cols-2">

            <div class="sm:col-span-2">
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                    Course Name
                </label>

                <input id="name" type="text" name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter course name" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                    Description
                </label>

                <textarea id="description" name="description" rows="4"
                          placeholder="Describe the course"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="duration" class="mb-2 block text-sm font-semibold text-slate-700">
                    Duration (Weeks)
                </label>

                <input id="duration" type="number" name="duration"
                       value="{{ old('duration') }}"
                       min="1" placeholder="e.g. 12" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>

            <div>
                <label for="fee" class="mb-2 block text-sm font-semibold text-slate-700">
                    Fee
                </label>

                <input id="fee" type="number" step="0.01" name="fee"
                       value="{{ old('fee') }}"
                       min="0" placeholder="e.g. 5000" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>

            <div>
                <label for="difficulty" class="mb-2 block text-sm font-semibold text-slate-700">
                    Difficulty
                </label>

                <select id="difficulty" name="difficulty" required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

                    <option value="">Select Difficulty</option>

                    <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>
                        Easy
                    </option>

                    <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>
                        Medium
                    </option>

                    <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>
                        Hard
                    </option>

                </select>
            </div>

            <div>
                <label for="is_active" class="mb-2 block text-sm font-semibold text-slate-700">
                    Course Status
                </label>

                <select id="is_active" name="is_active" required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>
            </div>

        </div>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-100 pt-6">

            <button type="submit"
                    class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Save Course
            </button>

            <a href="{{ route('courses.index') }}"
               class="rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                Cancel
            </a>

        </div>

    </form>
</div>

@endsection
