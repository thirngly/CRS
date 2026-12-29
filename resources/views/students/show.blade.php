@extends('layouts.app')
@section('title', $student->name)
@section('content')
<div class="card stat-card p-4 mb-3">
    <h5>{{ $student->name }} ({{ $student->student_code }})</h5>
    <p class="mb-0 text-muted">{{ $student->email }} | {{ $student->phone ?? 'No phone' }} | Max Credits: {{ $student->max_credits }}</p>
</div>
<div class="card stat-card"><div class="card-body">
    <h6>Enrollments</h6>
    <table class="table table-hover mb-0">
        <thead class="table-light"><tr><th>Course</th><th>Status</th><th>Grade</th></tr></thead>
        <tbody>
        @forelse($student->enrollments as $e)
            <tr><td>{{ $e->course->code }} - {{ $e->course->title }}</td><td>{{ ucfirst($e->status) }}</td><td>{{ $e->grade ?? '-' }}</td></tr>
        @empty
            <tr><td colspan="3" class="text-muted text-center">No enrollments.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
