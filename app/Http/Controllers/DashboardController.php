<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $stats = [
                'students' => User::where('role', 'student')->count(),
                'courses' => Course::count(),
                'enrollments' => Enrollment::where('status', 'enrolled')->count(),
                'open_courses' => Course::where('status', 'open')->count(),
            ];
            $recent = Enrollment::with(['student', 'course'])->latest()->take(8)->get();
            return view('dashboard.admin', compact('stats', 'recent'));
        }

        $myEnrollments = $user->enrollments()->where('status', 'enrolled')->with('course.department')->get();
        $usedCredits = $user->activeCredits();
        return view('dashboard.student', compact('myEnrollments', 'usedCredits'));
    }
}
