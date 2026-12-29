@extends('layouts.app')
@section('title', 'Student Dashboard')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card stat-card p-3"><div class="text-muted small">Student Code</div><h4 class="mb-0">{{ auth()->user()->student_code }}</h4></div></div>
    <div class="col-md-4"><div class="card stat-card p-3"><div class="text-muted small">Enrolled Courses</div><h4 class="mb-0">{{ $myEnrollments->count() }}</h4></div></div>
    <div class="col-md-4"><div class="card stat-card p-3"><div class="text-muted small">Credits Used</div><h4 class="mb-0">{{ $usedCredits }} / {{ auth()->user()->max_credits }}</h4></div></div>
</div>
<div class="card stat-card"><div class="card-body">
    <div class="d-flex justify-content-between mb-3">
        <h6 class="mb-0">My Current Schedule</h6>
        <a href="{{ route('courses.index') }}" class="btn btn-sm btn-primary">Browse Courses</a>
    </div>
    <table class="table table-hover mb-0">
        <thead class="table-light"><tr><th>Code</th><th>Course</th><th>Schedule</th><th>Credits</th><th>Action</th></tr></thead>
        <tbody>
        @forelse($myEnrollments as $e)
            <tr>
                <td>{{ $e->course->code }}</td>
                <td>{{ $e->course->title }}</td>
                <td>{{ $e->course->day_of_week }} {{ substr($e->course->start_time, 0, 5) }}-{{ substr($e->course->end_time, 0, 5) }}</td>
                <td>{{ $e->course->credits }}</td>
                <td>
                    <form action="{{ route('enrollments.drop', $e) }}" method="POST">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Drop</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted text-center">You are not enrolled in any courses yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
