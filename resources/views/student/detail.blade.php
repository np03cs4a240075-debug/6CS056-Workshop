
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

    <div>
        <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">
            Student Management
        </p>

        <h1 class="mt-1 text-3xl font-bold text-slate-900">
            Student Details
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            View complete student information.
        </p>
    </div>

    <a href="{{ route('students.index') }}"
       class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
        Back to Students
    </a>

</div>

<div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

    <div class="mb-8 flex items-center gap-4 border-b border-slate-100 pb-6">

        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-2xl font-bold text-indigo-700">
            {{ strtoupper(substr($student->name, 0, 1)) }}
        </div>

        <div>
            <h2 class="text-xl font-bold text-slate-900">
                {{ $student->name }}
            </h2>

            <p class="text-sm text-slate-500">
                Student ID: #{{ $student->id }}
            </p>
        </div>

    </div>

    <div class="grid gap-6 sm:grid-cols-2">

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Full Name
            </p>
            <p class="mt-2 font-semibold text-slate-800">
                {{ $student->name }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Email Address
            </p>
            <p class="mt-2 break-all font-semibold text-slate-800">
                {{ $student->email }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Phone Number
            </p>
            <p class="mt-2 font-semibold text-slate-800">
                {{ $student->phone ?: 'Not provided' }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Date of Birth
            </p>
            <p class="mt-2 font-semibold text-slate-800">
                {{ $student->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}
            </p>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Age
            </p>
            <p class="mt-2 font-semibold text-slate-800">
                {{ $student->age ?? 'Not available' }}
                @if($student->age !== null)
                    years
                @endif
            </p>
        </div>

        <div class="sm:col-span-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                Address
            </p>
            <p class="mt-2 whitespace-pre-line font-semibold text-slate-800">
                {{ $student->address ?: 'Not provided' }}
            </p>
        </div>

    </div>

    <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-100 pt-6">

        <a href="{{ route('students.edit', $student->id) }}"
           class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
            Edit Student
        </a>

        <a href="{{ route('students.index') }}"
           class="rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
            Back
        </a>

    </div>

</div>

@endsection
