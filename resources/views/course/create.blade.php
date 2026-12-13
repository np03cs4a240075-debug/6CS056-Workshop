@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
<div class="page-heading">
    <div>
        <h1>Add New Course</h1>
        <p class="subtitle">Enter the course information below.</p>
    </div>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to Courses</a>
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

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div class="form-group full-width">
                <label for="name">Course Name</label>
                <input id="name" type="text" name="name"
                       value="{{ old('name') }}" placeholder="Enter course name" required>
            </div>

            <div class="form-group full-width">
                <label for="description">Description</label>
                <textarea id="description" name="description"
                          placeholder="Describe the course">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="duration">Duration (Weeks)</label>
                <input id="duration" type="number" name="duration"
                       value="{{ old('duration') }}" min="1" placeholder="e.g. 12">
            </div>

            <div class="form-group">
                <label for="fee">Fee</label>
                <input id="fee" type="number" step="0.01" name="fee"
                       value="{{ old('fee') }}" min="0" placeholder="e.g. 5000">
            </div>

            <div class="form-group">
                <label for="difficulty">Difficulty</label>
                <select id="difficulty" name="difficulty">
                    <option value="">Select Difficulty</option>
                    <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
                    <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
                </select>
            </div>

            <div class="form-group">
                <label for="is_active">Course Status</label>
                <select id="is_active" name="is_active">
                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Save Course</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
