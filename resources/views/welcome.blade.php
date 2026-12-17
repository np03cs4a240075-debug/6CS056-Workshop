
@extends('layouts.app')

@section('title', 'Welcome | Student Management System')

@section('content')

<div class="overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-700 via-indigo-600 to-violet-600 px-6 py-14 text-white shadow-xl sm:px-12 lg:px-16">

    @auth
        <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-indigo-200">
            Student Management Dashboard
        </p>

        <h1 class="text-3xl font-bold tracking-tight sm:text-5xl">
            Welcome back, {{ auth()->user()->name }}!
        </h1>

        <p class="mt-5 max-w-2xl text-base leading-7 text-indigo-100 sm:text-lg">
            Manage student information and courses from one simple and organised dashboard.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('students.index') }}"
               class="rounded-xl bg-white px-6 py-3 font-semibold text-indigo-700 shadow transition hover:bg-indigo-50">
                Manage Students
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded-xl border border-white/40 px-6 py-3 font-semibold text-white transition hover:bg-white/10">
                View Courses
            </a>
        </div>
    @else
        <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-indigo-200">
            Welcome to Student Portal
        </p>

        <h1 class="max-w-3xl text-3xl font-bold tracking-tight sm:text-5xl">
            Manage Learning.<br>
            Manage Progress.
        </h1>

        <p class="mt-5 max-w-2xl text-base leading-7 text-indigo-100 sm:text-lg">
            A simple and organised Student Management System to manage student information and courses efficiently.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('login') }}"
               class="rounded-xl bg-white px-6 py-3 font-semibold text-indigo-700 shadow transition hover:bg-indigo-50">
                Get Started
            </a>

            <a href="{{ route('register') }}"
               class="rounded-xl border border-white/40 px-6 py-3 font-semibold text-white transition hover:bg-white/10">
                Create Account
            </a>
        </div>
    @endauth

</div>

<div class="mt-10 grid gap-6 md:grid-cols-3">

    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-2xl">
            👨‍🎓
        </div>

        <h2 class="text-lg font-bold text-slate-900">
            Student Management
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-600">
            Add, view, update and manage student information easily.
        </p>
    </article>

    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-violet-100 text-2xl">
            📚
        </div>

        <h2 class="text-lg font-bold text-slate-900">
            Course Management
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-600">
            Organise courses, descriptions, duration, fees and difficulty.
        </p>
    </article>

    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-2xl">
            🔎
        </div>

        <h2 class="text-lg font-bold text-slate-900">
            Quick Search
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-600">
            Find the information you need with the search functionality.
        </p>
    </article>

</div>

@endsection
