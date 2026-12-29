@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
<div class="card stat-card p-4" style="max-width: 500px;">
    <form method="POST" action="{{ route('admin.students.update', $student) }}">
        @csrf @method('PUT')
        <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" value="{{ old('name', $student->name) }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email', $student->email) }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" value="{{ old('phone', $student->phone) }}" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Max Credits</label><input type="number" name="max_credits" value="{{ old('max_credits', $student->max_credits) }}" class="form-control" min="3" max="30" required></div>
        <button class="btn btn-primary">Save Changes</button>
    </form>
</div>
@endsection
