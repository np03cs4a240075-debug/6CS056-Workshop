
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

    <div>
        <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">
            Course Management
        </p>

        <h1 class="mt-1 text-3xl font-bold text-slate-900">
            Course Details
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            View complete course information.
        </p>
    </div>

    <a href="{{ route('courses.index') }}"
       class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
        Back to Courses
    </a>

</div>

<div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

    <div class="mb-8 flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-6">

        <div>
            <p class="text-sm text-slate-500">
                Course ID: #{{ $course->id }}
            </p>

            <h2 class="mt-1 text-2xl font-bold text-slate-900">
                {{ $course->name }}
            </h2>
        </div>

        @if($course->is_active)
            <span class="rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700">
                Active
            </span>
        @else
            <span class="rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-700">
                Inactive
            </span>
        @endif

    </div>

    <div class="grid gap-6 sm:grid-cols-2">

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Course Name
            </p>

            <p class="mt-2 font-semibold text-slate-800">
                {{ $course->name }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Duration
            </p>

            <p class="mt-2 font-semibold text-slate-800">
                {{ $course->duration }} weeks
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Fee
            </p>

            <p class="mt-2 font-semibold text-slate-800">
                {{ number_format((float)$course->fee, 2) }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Difficulty
            </p>

            <p class="mt-2 font-semibold text-slate-800">
                {{ $course->difficulty }}
            </p>
        </div>

        <div class="sm:col-span-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Description
            </p>

            <p class="mt-2 whitespace-pre-line leading-7 text-slate-700">
                {{ $course->description ?: 'No description provided.' }}
            </p>
        </div>

    </div>

    <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-100 pt-6">

        <a href="{{ route('courses.edit', $course->id) }}"
           class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
            Edit Course
        </a>

        <a href="{{ route('courses.index') }}"
           class="rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
            Back
        </a>

    </div>

</div>

@endsection
