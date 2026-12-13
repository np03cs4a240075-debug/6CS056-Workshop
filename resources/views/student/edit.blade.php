@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="page-heading">
    <div>
        <h1>Edit Student</h1>
        <p class="subtitle">Update the student's information.</p>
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

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input id="name" type="text" name="name"
                       value="{{ old('name', $student->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email', $student->email) }}" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input id="phone" type="text" name="phone"
                       value="{{ old('phone', $student->phone) }}">
            </div>

            <div class="form-group">
                <label for="date_of_birth">Date of Birth</label>
                <input id="date_of_birth" type="date" name="date_of_birth"
                       value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}">
            </div>

            <div class="form-group full-width">
                <label for="address">Address</label>
                <textarea id="address" name="address">{{ old('address', $student->address) }}</textarea>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Update Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
