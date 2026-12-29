@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card stat-card p-3"><div class="text-muted small">Students</div><h3 class="mb-0">{{ $stats['students'] }}</h3></div></div>
    <div class="col-md-3"><div class="card stat-card p-3"><div class="text-muted small">Courses</div><h3 class="mb-0">{{ $stats['courses'] }}</h3></div></div>
    <div class="col-md-3"><div class="card stat-card p-3"><div class="text-muted small">Active Enrollments</div><h3 class="mb-0">{{ $stats['enrollments'] }}</h3></div></div>
    <div class="col-md-3"><div class="card stat-card p-3"><div class="text-muted small">Open Courses</div><h3 class="mb-0">{{ $stats['open_courses'] }}</h3></div></div>
</div>
<div class="card stat-card"><div class="card-body">
    <h6 class="mb-3">Recent Enrollments</h6>
    <table class="table table-hover mb-0">
        <thead class="table-light"><tr><th>Student</th><th>Course</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
        @forelse($recent as $e)
            <tr>
                <td>{{ $e->student->name }}</td>
                <td>{{ $e->course->code }} - {{ $e->course->title }}</td>
                <td><span class="badge bg-info">{{ ucfirst($e->status) }}</span></td>
                <td>{{ $e->created_at->format('Y-m-d') }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-muted text-center">No enrollments yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
