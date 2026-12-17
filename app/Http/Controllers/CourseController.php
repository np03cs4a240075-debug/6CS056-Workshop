<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Display all courses to all users
    public function index()
    {
        $courses = Course::orderBy('id', 'asc')->get();

        return view('course.list', compact('courses'));
    }

    // Workshop 5: Course Search using Fetch API
    public function search(Request $request)
    {
        $search = $request->query('search', '');

        $courses = Course::where('name', 'like', '%' . $search . '%')
            ->orderBy('id', 'asc')
            ->get([
                'id',
                'name',
                'duration',
                'fee',
                'difficulty',
                'is_active'
            ]);

        return response()->json($courses);
    }

    // Display course creation form
    public function create()
    {
        return view('course.create');
    }

    // Store a new course
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course added successfully!');
    }

    // Display course details
    
     public function show(Course $course)
     {
    return view('course.detail', compact('course'));
     }


    // Display course edit form
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate($this->rules());

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    // Course validation rules
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'required|boolean',
        ];
    }
}
