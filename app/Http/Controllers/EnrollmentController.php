<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function enroll(Course $course)
    {
        $user = auth()->user();

        if ($course->status !== 'open') {
            return back()->with('error', 'This course is closed for registration.');
        }

        $exists = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'enrolled')
            ->exists();
        if ($exists) {
            return back()->with('error', 'You are already enrolled in this course.');
        }

        if ($course->seatsLeft() <= 0) {
            return back()->with('error', 'No seats available in this course.');
        }

        if ($course->prerequisite_id) {
            $passed = Enrollment::where('user_id', $user->id)
                ->where('course_id', $course->prerequisite_id)
                ->where('status', 'completed')
                ->exists();
            if (!$passed) {
                $preCode = $course->prerequisite->code;
                return back()->with('error', "Prerequisite required: complete {$preCode} first.");
            }
        }

        if ($user->activeCredits() + $course->credits > $user->max_credits) {
            return back()->with('error', "Credit limit exceeded (max {$user->max_credits} credits).");
        }

        $conflict = $user->enrollments()
            ->where('status', 'enrolled')
            ->with('course')
            ->get()
            ->first(function ($e) use ($course) {
                $c = $e->course;
                return $c->day_of_week === $course->day_of_week
                    && $c->start_time < $course->end_time
                    && $course->start_time < $c->end_time;
            });

        if ($conflict) {
            return back()->with('error', "Schedule conflict with {$conflict->course->code} ({$conflict->course->day_of_week}).");
        }

        Enrollment::updateOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['status' => 'enrolled', 'enrolled_at' => now()]
        );

        return back()->with('success', "Enrolled in {$course->code} - {$course->title}.");
    }

    public function drop(Enrollment $enrollment)
    {
        if (!auth()->user()->isAdmin() && $enrollment->user_id !== auth()->id()) {
            abort(403);
        }

        $enrollment->update(['status' => 'dropped']);
        return back()->with('success', 'Course dropped.');
    }

    public function myCourses()
    {
        $enrollments = auth()->user()->enrollments()
            ->with('course.department')
            ->latest()
            ->paginate(10);
        return view('enrollments.mine', compact('enrollments'));
    }

    public function index(Request $request)
    {
        $query = Enrollment::with(['student', 'course.department']);

        if ($search = $request->input('search')) {
            $query->whereHas('student', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('student_code', 'like', "%{$search}%"))
                  ->orWhereHas('course', fn ($q) => $q->where('code', 'like', "%{$search}%")->orWhere('title', 'like', "%{$search}%"));
        }

        $enrollments = $query->latest()->paginate(15)->withQueryString();
        return view('enrollments.index', compact('enrollments'));
    }

    public function updateStatus(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate([
            'status' => 'required|in:enrolled,completed,dropped',
            'grade' => 'nullable|string|max:2',
        ]);
        $enrollment->update($data);
        return back()->with('success', 'Enrollment updated.');
    }
}
