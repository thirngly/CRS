<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - UniPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
<div class="card shadow-sm border-0 p-4" style="width: 380px;">
    <h4 class="mb-1 fw-bold">UniPortal</h4>
    <p class="text-muted small mb-4">Course Registration System</p>
    @if($errors->any())
        <div class="alert alert-danger small">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">Sign In</button>
    </form>
    <p class="text-center small mt-3 mb-0">New student? <a href="{{ route('register') }}">Create an account</a></p>
</div>
</body>
</html>
