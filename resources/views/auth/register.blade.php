<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - UniPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 py-4">
<div class="card shadow-sm border-0 p-4" style="width: 420px;">
    <h4 class="mb-1 fw-bold">Student Registration</h4>
    <p class="text-muted small mb-4">Create your account to enroll in courses</p>
    @if($errors->any())
        <div class="alert alert-danger small"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-2"><label class="form-label">Full Name</label><input type="text" name="name" value="{{ old('name') }}" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Phone</label><input type="text" name="phone" value="{{ old('phone') }}" class="form-control"></div>
        <div class="mb-2"><label class="form-label">Avatar (optional)</label><input type="file" name="avatar" class="form-control" accept="image/*"></div>
        <div class="mb-2"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
        <button class="btn btn-primary w-100">Register</button>
    </form>
    <p class="text-center small mt-3 mb-0">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
</div>
</body>
</html>
