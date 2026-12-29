@extends('layouts.app')
@section('title', $course->code . ' - ' . $course->title)
@section('content')
<div class="card stat-card p-4">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h4>{{ $course->code }}: {{ $course->title }}</h4>
            <p class="text-muted mb-0">{{ $course->department->name }} | Instructor: {{ $course->instructor }}</p>
        </div>
        <span class="badge {{ $course->status === 'open' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($course->status) }}</span>
    </div>
    @if($course->thumbnail)
        <img src="{{ asset('storage/' . $course->thumbnail) }}" class="rounded mb-3" style="max-height: 220px; object-fit: cover;">
    @endif
    <p>{{ $course->description ?? 'No description provided.' }}</p>
    <ul class="list-group list-group-flush mb-3">
        <li class="list-group-item"><strong>Credits:</strong> {{ $course->credits }}</li>
        <li class="list-group-item"><strong>Schedule:</strong> {{ $course->day_of_week }} {{ substr($course->start_time, 0, 5) }} - {{ substr($course->end_time, 0, 5) }} ({{ $course->room ?? 'TBA' }})</li>
        <li class="list-group-item"><strong>Seats Left:</strong> {{ $course->seatsLeft() }} / {{ $course->capacity }}</li>
        <li class="list-group-item"><strong>Prerequisite:</strong> {{ $course->prerequisite ? $course->prerequisite->code . ' - ' . $course->prerequisite->title : 'None' }}</li>
    </ul>
    @if(!auth()->user()->isAdmin())
        <form action="{{ route('enrollments.enroll', $course) }}" method="POST">@csrf
            <button class="btn btn-primary" @disabled($course->status !== 'open')>Enroll in Course</button>
        </form>
    @endif
</div>
@endsection
