<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Course Registration Portal')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; font-family: system-ui, -apple-system, sans-serif; }
        .sidebar { width: 240px; min-height: 100vh; background: #0f172a; color: #cbd5e1; }
        .sidebar a { color: #cbd5e1; text-decoration: none; display: block; padding: 10px 18px; border-radius: 6px; margin: 2px 10px; }
        .sidebar a:hover, .sidebar a.active { background: #1e293b; color: #fff; }
        .stat-card { border: 0; border-radius: 12px; box-shadow: 0 2px 8px rgba(15,23,42,.06); }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
<div class="d-flex">
    <nav class="sidebar py-4 no-print">
        <h5 class="px-4 text-white mb-4">UniPortal</h5>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Course Catalog</a>
        <a href="{{ route('enrollments.mine') }}" class="{{ request()->routeIs('enrollments.mine') ? 'active' : '' }}">My Enrollments</a>
        @if(auth()->user()->isAdmin())
            <hr class="border-secondary mx-3">
            <small class="px-4 text-uppercase text-secondary">Admin</small>
            <a href="{{ route('admin.courses.create') }}">+ Add Course</a>
            <a href="{{ route('admin.students.index') }}">Students</a>
            <a href="{{ route('admin.enrollments.index') }}">All Enrollments</a>
            <a href="{{ route('admin.reports.index') }}">Reports</a>
        @endif
        <hr class="border-secondary mx-3">
        <form action="{{ route('logout') }}" method="POST" class="px-3">
            @csrf
            <button class="btn btn-outline-light btn-sm w-100">Logout</button>
        </form>
    </nav>

    <main class="flex-grow-1">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center no-print">
            <h5 class="mb-0">@yield('title', 'Dashboard')</h5>
            <div class="d-flex align-items-center gap-2">
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="rounded-circle" width="32" height="32" style="object-fit:cover;">
                @endif
                <span class="fw-medium">{{ auth()->user()->name }}</span>
                <span class="badge bg-primary text-uppercase">{{ auth()->user()->role }}</span>
            </div>
        </header>

        <div class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
