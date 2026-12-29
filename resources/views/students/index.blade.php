@extends('layouts.app')
@section('title', 'Students')
@section('content')
<form method="GET" class="d-flex gap-2 mb-3" style="max-width: 420px;">
    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, email, code...">
    <button class="btn btn-primary">Search</button>
</form>
<div class="card stat-card"><div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead class="table-light"><tr><th>Code</th><th>Name</th><th>Email</th><th>Max Credits</th><th></th></tr></thead>
        <tbody>
        @foreach($students as $s)
            <tr>
                <td>{{ $s->student_code }}</td>
                <td><a href="{{ route('admin.students.show', $s) }}">{{ $s->name }}</a></td>
                <td>{{ $s->email }}</td>
                <td>{{ $s->max_credits }}</td>
                <td class="text-end">
                    <a href="{{ route('admin.students.edit', $s) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    <form action="{{ route('admin.students.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete student?')">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $students->links() }}</div>
@endsection
