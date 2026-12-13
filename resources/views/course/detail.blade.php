@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
<div class="page-heading">
    <div>
        <h1>Course Details</h1>
        <p class="subtitle">View complete course information.</p>
    </div>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
</div>

<div class="detail-card">
    <div class="detail-grid">
        <div class="detail-item">
            <small>Course ID</small>
            <strong>{{ $course->id }}</strong>
        </div>

        <div class="detail-item">
            <small>Course Name</small>
            <strong>{{ $course->name }}</strong>
        </div>

        <div class="detail-item">
            <small>Duration</small>
            <strong>{{ $course->duration }} weeks</strong>
        </div>

        <div class="detail-item">
            <small>Fee</small>
            <strong>{{ number_format((float)$course->fee, 2) }}</strong>
        </div>

        <div class="detail-item">
            <small>Difficulty</small>
            <strong>{{ $course->difficulty }}</strong>
        </div>

        <div class="detail-item">
            <small>Status</small>
            @if($course->is_active)
                <span class="badge badge-active">Active</span>
            @else
                <span class="badge badge-inactive">Inactive</span>
            @endif
        </div>

        <div class="detail-item" style="grid-column: 1 / -1;">
            <small>Description</small>
            <strong>{{ $course->description ?: 'No description provided.' }}</strong>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('courses.edit', $course->id) }}" class="btn">Edit Course</a>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection
