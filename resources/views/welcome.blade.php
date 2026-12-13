@extends('layouts.app')

@section('title', 'Welcome | Student Management System')

@section('content')
    @auth
        <section class="welcome-hero">
            <h1>Welcome back, {{ auth()->user()->name }}!</h1>
            <p>
                Manage students and courses from one simple and organised dashboard.
                Keep your academic information organised in one place.
            </p>
            <a href="{{ route('students.index') }}" class="btn">Manage Students</a>
            <a href="{{ route('courses.index') }}" class="btn">View Courses</a>
        </section>
    @else
        <section class="welcome-hero">
            <h1>Manage Learning.<br>Manage Progress.</h1>
            <p>
                A simple and organised Student Management System to manage student
                information and courses efficiently.
            </p>
            <a href="{{ route('login') }}" class="btn">Get Started</a>
            <a href="{{ route('register') }}" class="btn">Create Account</a>
        </section>
    @endauth

    <section class="feature-grid">
        <article class="feature-card">
            <div class="feature-icon">👨‍🎓</div>
            <h3>Student Management</h3>
            <p>Add, view, update and manage student information easily.</p>
        </article>

        <article class="feature-card">
            <div class="feature-icon">📚</div>
            <h3>Course Management</h3>
            <p>Organise courses, descriptions, duration, fees and difficulty.</p>
        </article>

        <article class="feature-card">
            <div class="feature-icon">🔎</div>
            <h3>Quick Search</h3>
            <p>Find the information you need with the search functionality.</p>
        </article>
    </section>
@endsection
