@extends('layouts.app')
@section('title', isset($course) ? 'Edit Course' : 'Add Course')
@section('content')
<div class="card stat-card p-4" style="max-width: 780px;">
    <form method="POST" enctype="multipart/form-data" action="{{ isset($course) ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
        @csrf
        @if(isset($course)) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Course Code</label><input type="text" name="code" value="{{ old('code', $course->code ?? '') }}" class="form-control" required></div>
            <div class="col-md-8"><label class="form-label">Title</label><input type="text" name="title" value="{{ old('title', $course->title ?? '') }}" class="form-control" required></div>
            <div class="col-md-6">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select" required>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" @selected(old('department_id', $course->department_id ?? '') == $d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Prerequisite (optional)</label>
                <select name="prerequisite_id" class="form-select">
                    <option value="">None</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" @selected(old('prerequisite_id', $course->prerequisite_id ?? '') == $c->id)>{{ $c->code }} - {{ $c->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Credits</label><input type="number" name="credits" value="{{ old('credits', $course->credits ?? 3) }}" class="form-control" min="1" max="6" required></div>
            <div class="col-md-4"><label class="form-label">Capacity</label><input type="number" name="capacity" value="{{ old('capacity', $course->capacity ?? 30) }}" class="form-control" min="1" required></div>
            <div class="col-md-4"><label class="form-label">Instructor</label><input type="text" name="instructor" value="{{ old('instructor', $course->instructor ?? '') }}" class="form-control" required></div>
            <div class="col-md-4">
                <label class="form-label">Day</label>
                <select name="day_of_week" class="form-select" required>
                    @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                        <option value="{{ $day }}" @selected(old('day_of_week', $course->day_of_week ?? '') == $day)>{{ $day }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Start Time</label><input type="time" name="start_time" value="{{ old('start_time', isset($course) ? substr($course->start_time, 0, 5) : '08:00') }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">End Time</label><input type="time" name="end_time" value="{{ old('end_time', isset($course) ? substr($course->end_time, 0, 5) : '10:00') }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Room</label><input type="text" name="room" value="{{ old('room', $course->room ?? '') }}" class="form-control"></div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="open" @selected(old('status', $course->status ?? 'open') == 'open')>Open</option>
                    <option value="closed" @selected(old('status', $course->status ?? '') == 'closed')>Closed</option>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label">Thumbnail</label><input type="file" name="thumbnail" class="form-control" accept="image/*"></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description', $course->description ?? '') }}</textarea></div>
        </div>
        <div class="mt-3">
            <button class="btn btn-primary">{{ isset($course) ? 'Update Course' : 'Create Course' }}</button>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
