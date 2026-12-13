@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="page-heading">
    <div>
        <h1>Student Details</h1>
        <p class="subtitle">View complete student information.</p>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
</div>

<div class="detail-card">
    <div class="detail-grid">
        <div class="detail-item">
            <small>Student ID</small>
            <strong>{{ $student->id }}</strong>
        </div>

        <div class="detail-item">
            <small>Full Name</small>
            <strong>{{ $student->name }}</strong>
        </div>

        <div class="detail-item">
            <small>Email Address</small>
            <strong>{{ $student->email }}</strong>
        </div>

        <div class="detail-item">
            <small>Phone Number</small>
            <strong>{{ $student->phone ?: 'Not provided' }}</strong>
        </div>

        <div class="detail-item">
            <small>Date of Birth</small>
            <strong>{{ $student->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}</strong>
        </div>

        <div class="detail-item">
            <small>Age</small>
            <strong>{{ $student->age ?? 'Not available' }} years</strong>
        </div>

        <div class="detail-item" style="grid-column: 1 / -1;">
            <small>Address</small>
            <strong>{{ $student->address ?: 'Not provided' }}</strong>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('students.edit', $student->id) }}" class="btn">Edit Student</a>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection
