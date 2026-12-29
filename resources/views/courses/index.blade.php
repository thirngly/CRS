@extends('layouts.app')
@section('title', 'Course Catalog')
@section('content')
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search code, title, instructor..."></div>
    <div class="col-md-3">
        <select name="department_id" class="form-select">
            <option value="">All Departments</option>
            @foreach($departments as $d)
                <option value="{{ $d->id }}" @selected(request('department_id') == $d->id)>{{ $d->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="sort" class="form-select">
            <option value="code" @selected(request('sort')=='code')>Sort: Code</option>
            <option value="title" @selected(request('sort')=='title')>Sort: Title</option>
            <option value="credits" @selected(request('sort')=='credits')>Sort: Credits</option>
            <option value="capacity" @selected(request('sort')=='capacity')>Sort: Capacity</option>
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary">Filter</button>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.courses.create') }}" class="btn btn-success">+ New Course</a>
        @endif
    </div>
</form>

<div class="card stat-card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Code</th><th>Course</th><th>Dept</th><th>Schedule</th><th>Credits</th><th>Seats</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach($courses as $c)
            <tr>
                <td class="fw-semibold">{{ $c->code }}</td>
                <td>
                    <a href="{{ route('courses.show', $c) }}" class="text-decoration-none">{{ $c->title }}</a>
                    <div class="small text-muted">{{ $c->instructor }}</div>
                </td>
                <td>{{ $c->department->code }}</td>
                <td class="small">{{ $c->day_of_week }}<br>{{ substr($c->start_time, 0, 5) }}-{{ substr($c->end_time, 0, 5) }}</td>
                <td>{{ $c->credits }}</td>
                <td>{{ $c->enrolled_count }} / {{ $c->capacity }}</td>
                <td><span class="badge {{ $c->status === 'open' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($c->status) }}</span></td>
                <td class="text-end">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.courses.edit', $c) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.courses.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this course?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    @else
                        <form action="{{ route('enrollments.enroll', $c) }}" method="POST">@csrf
                            <button class="btn btn-sm btn-primary" @disabled($c->status !== 'open')>Enroll</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $courses->links() }}</div>
@endsection
