
@extends('layouts.app')

@section('title', 'Add Student')

@section('content')

<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

    <div>
        <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">
            Student Management
        </p>

        <h1 class="mt-1 text-3xl font-bold text-slate-900">
            Add New Student
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Enter the student's information below.
        </p>
    </div>

    <a href="{{ route('students.index') }}"
       class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
        Back to Students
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

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div class="grid gap-5 sm:grid-cols-2">

            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                    Full Name
                </label>

                <input id="name" type="text" name="name"
                       value="{{ old('name') }}"
                       placeholder="Student name" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                    Email Address
                </label>

                <input id="email" type="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="student@example.com" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>

            <div>
                <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">
                    Phone Number
                </label>

                <input id="phone" type="text" name="phone"
                       value="{{ old('phone') }}"
                       placeholder="Phone number" required
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>

            <div>
                <label for="date_of_birth" class="mb-2 block text-sm font-semibold text-slate-700">
                    Date of Birth
                </label>

                <input id="date_of_birth" type="date" name="date_of_birth"
                       value="{{ old('date_of_birth') }}"
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>

            <div class="sm:col-span-2">
                <label for="address" class="mb-2 block text-sm font-semibold text-slate-700">
                    Address
                </label>

                <textarea id="address" name="address" rows="4"
                          placeholder="Enter student's address"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">{{ old('address') }}</textarea>
            </div>

        </div>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-100 pt-6">

            <button type="submit"
                    class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Save Student
            </button>

            <a href="{{ route('students.index') }}"
               class="rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                Cancel
            </a>

        </div>

    </form>
</div>

@endsection
