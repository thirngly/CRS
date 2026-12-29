@extends('layouts.app')
@section('title', 'Enrollment Report')
@section('content')
<div class="d-flex justify-content-between mb-3 no-print">
    <h5>All Enrollments ({{ $enrollments->count() }})</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.csv') }}" class="btn btn-success btn-sm">Export CSV</a>
        <button onclick="window.print()" class="btn btn-primary btn-sm">Print Report</button>
    </div>
</div>
<div class="card stat-card"><div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead class="table-light"><tr><th>Student</th><th>Course</th><th>Dept</th><th>Credits</th><th>Status</th><th>Grade</th></tr></thead>
        <tbody>
        @foreach($enrollments as $e)
            <tr>
                <td>{{ $e->student->student_code }} - {{ $e->student->name }}</td>
                <td>{{ $e->course->code }} - {{ $e->course->title }}</td>
                <td>{{ $e->course->department->code }}</td>
                <td>{{ $e->course->credits }}</td>
                <td><span class="badge bg-secondary">{{ ucfirst($e->status) }}</span></td>
                <td>{{ $e->grade ?? '-' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div></div>
@endsection
