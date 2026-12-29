@extends('layouts.app')
@section('title', 'My Enrollments')
@section('content')
<div class="card stat-card"><div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead class="table-light"><tr><th>Course</th><th>Department</th><th>Credits</th><th>Status</th><th>Grade</th><th>Action</th></tr></thead>
        <tbody>
        @forelse($enrollments as $e)
            <tr>
                <td>{{ $e->course->code }} - {{ $e->course->title }}</td>
                <td>{{ $e->course->department->code }}</td>
                <td>{{ $e->course->credits }}</td>
                <td><span class="badge bg-secondary">{{ ucfirst($e->status) }}</span></td>
                <td>{{ $e->grade ?? '-' }}</td>
                <td>
                    @if($e->status === 'enrolled')
                        <form action="{{ route('enrollments.drop', $e) }}" method="POST">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Drop</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">No enrollment history yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $enrollments->links() }}</div>
@endsection
