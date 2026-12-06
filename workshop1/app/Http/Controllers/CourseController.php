<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Validation rules
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',

            'description' => 'nullable|string',

            'duration' => 'required|integer|min:1|max:104',

            'fee' => 'required|numeric|min:0|max:999999.99',

            'difficulty' => 'required|in:Easy,Medium,Hard',

            'is_active' => 'sometimes|boolean',
        ];
    }

    // Display courses
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {

            // Admin can see all courses
            $courses = Course::latest()->paginate(10);

        } else {

            // Regular user sees only their courses
            $courses = $request->user()
                ->courses()
                ->latest()
                ->paginate(10);

        }

        return view('courses.index', compact('courses'));
    }

    // Search courses
public function search(Request $request)
{
    // Get search term
    $search = $request->input('search', '');

    // Get logged-in user
    $user = $request->user();

    // Build query based on user role
    if ($user->role === 'admin') {

        // Admin can search all courses
        $query = Course::query();

    } else {

        // Normal users can search only their courses
        $query = $user->courses();

    }

    // Search courses by name
    $query->where('name', 'LIKE', '%' . $search . '%');

    // Get matching courses
    $courses = $query->latest()->get();

    // Return JSON response
    return response()->json($courses);
}

    // Display create form
    public function create()
    {
        return view('courses.create');
    }

    // Store new course
    public function store(Request $request)
{
    $data = $request->validate($this->rules());

    $data['is_active'] = $request->boolean('is_active');

    $request->user()->courses()->create($data);

    return redirect()
        ->route('courses.index')
        ->with('success', 'Course created successfully.');
}

    // Display one course
    public function show(Course $course)
    {
        // Check permission
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    // Display edit form
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $data = $request->validate($this->rules());

        $data['is_active'] = $request->boolean('is_active');

        $course->update($data);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    // Delete course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}