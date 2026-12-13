@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<div class="page-heading">
    <div>
        <h1>Edit Course</h1>
        <p class="subtitle">Update course information.</p>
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

    <form action="{{ route('courses.update', $course->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group full-width">
                <label for="name">Course Name</label>
                <input id="name" type="text" name="name"
                       value="{{ old('name', $course->name) }}" required>
            </div>

            <div class="form-group full-width">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="duration">Duration (Weeks)</label>
                <input id="duration" type="number" name="duration"
                       value="{{ old('duration', $course->duration) }}" min="1">
            </div>

            <div class="form-group">
                <label for="fee">Fee</label>
                <input id="fee" type="number" step="0.01" name="fee"
                       value="{{ old('fee', $course->fee) }}" min="0">
            </div>

            <div class="form-group">
                <label for="difficulty">Difficulty</label>
                <select id="difficulty" name="difficulty">
                    <option value="Easy" {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>
                    <option value="Medium" {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Hard" {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>Hard</option>
                </select>
            </div>

            <div class="form-group">
                <label for="is_active">Course Status</label>
                <select id="is_active" name="is_active">
                    <option value="1" {{ (string)old('is_active', (int)$course->is_active) === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ (string)old('is_active', (int)$course->is_active) === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Update Course</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
