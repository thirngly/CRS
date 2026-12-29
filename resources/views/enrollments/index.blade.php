@extends('layouts.app')
@section('title', 'All Enrollments')
@section('content')
<form method="GET" class="d-flex gap-2 mb-3" style="max-width: 420px;">
    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search student or course...">
    <button class="btn btn-primary">Search</button>
</form>
<div class="card stat-card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Student</th><th>Course</th><th>Status / Grade</th><th>Save</th></tr></thead>
        <tbody>
        @foreach($enrollments as $e)
            <tr>
                <td>{{ $e->student->student_code }} - {{ $e->student->name }}</td>
                <td>{{ $e->course->code }} - {{ $e->course->title }}</td>
                <td colspan="2">
                    <form action="{{ route('admin.enrollments.update', $e) }}" method="POST" class="d-flex gap-2">
                        @csrf @method('PATCH')
                        <select name="status" class="form-select form-select-sm" style="width:130px;">
                            <option value="enrolled" @selected($e->status=='enrolled')>Enrolled</option>
                            <option value="completed" @selected($e->status=='completed')>Completed</option>
                            <option value="dropped" @selected($e->status=='dropped')>Dropped</option>
                        </select>
                        <input type="text" name="grade" value="{{ $e->grade }}" placeholder="A" class="form-control form-control-sm" style="width:70px;">
                        <button class="btn btn-sm btn-primary">Save</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $enrollments->links() }}</div>
@endsection
