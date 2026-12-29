<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with(['department', 'prerequisite'])
            ->withCount(['enrollments as enrolled_count' => fn ($q) => $q->where('status', 'enrolled')]);

        if ($search = $request->input('search')) {
            $query->where(fn ($q) => $q
                ->where('code', 'like', "%{$search}%")
                ->orWhere('title', 'like', "%{$search}%")
                ->orWhere('instructor', 'like', "%{$search}%")
            );
        }

        if ($dept = $request->input('department_id')) {
            $query->where('department_id', $dept);
        }

        $sort = in_array($request->input('sort'), ['code', 'title', 'credits', 'capacity'])
            ? $request->input('sort')
            : 'code';
        $dir = $request->input('dir') === 'desc' ? 'desc' : 'asc';

        $courses = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();
        $departments = Department::orderBy('name')->get();

        return view('courses.index', compact('courses', 'departments'));
    }

    public function show(Course $course)
    {
        $course->load(['department', 'prerequisite', 'enrollments.student']);
        return view('courses.show', compact('course'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        $courses = Course::orderBy('code')->get();
        return view('courses.form', compact('departments', 'courses'));
    }

    public function store(Request $request)
    {
        $data = $this->validateCourse($request);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('courses', 'public');
        }

        Course::create($data);
        return redirect()->route('courses.index')->with('success', 'Course created.');
    }

    public function edit(Course $course)
    {
        $departments = Department::orderBy('name')->get();
        $courses = Course::where('id', '!=', $course->id)->orderBy('code')->get();
        return view('courses.form', compact('course', 'departments', 'courses'));
    }

    public function update(Request $request, Course $course)
    {
        $data = $this->validateCourse($request, $course->id);

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) Storage::disk('public')->delete($course->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('courses', 'public');
        }

        $course->update($data);
        return redirect()->route('courses.index')->with('success', 'Course updated.');
    }

    public function destroy(Course $course)
    {
        if ($course->thumbnail) Storage::disk('public')->delete($course->thumbnail);
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted.');
    }

    private function validateCourse(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'department_id' => 'required|exists:departments,id',
            'prerequisite_id' => 'nullable|exists:courses,id',
            'code' => 'required|string|max:20|unique:courses,code,' . $ignoreId,
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:6',
            'capacity' => 'required|integer|min:1|max:500',
            'instructor' => 'required|string|max:100',
            'day_of_week' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'room' => 'nullable|string|max:50',
            'status' => 'required|in:open,closed',
            'thumbnail' => 'nullable|image|max:2048',
        ]);
    }
}
