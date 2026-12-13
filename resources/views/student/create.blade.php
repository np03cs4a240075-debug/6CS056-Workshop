@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
<div class="page-heading">
    <div>
        <h1>Add New Student</h1>
        <p class="subtitle">Enter the student's information below.</p>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
</div>

<div class="form-card">
    @if($errors->any())
        <div class="alert alert-error">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input id="name" type="text" name="name"
                       value="{{ old('name') }}" placeholder="Student name" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email') }}" placeholder="student@example.com" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input id="phone" type="text" name="phone"
                       value="{{ old('phone') }}" placeholder="Phone number">
            </div>

            <div class="form-group">
                <label for="date_of_birth">Date of Birth</label>
                <input id="date_of_birth" type="date" name="date_of_birth"
                       value="{{ old('date_of_birth') }}">
            </div>

            <div class="form-group full-width">
                <label for="address">Address</label>
                <textarea id="address" name="address"
                          placeholder="Enter student's address">{{ old('address') }}</textarea>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Save Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
