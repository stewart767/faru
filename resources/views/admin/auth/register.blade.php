@extends('admin.auth.layout')
@section('title', 'Setup Admin')

@section('content')
<div class="auth-card card">
    <div class="auth-header">
        <h3 class="fw-bold mb-0 text-warning"><i class="fa-solid fa-helmet-safety me-2"></i>FARU ADMIN</h3>
        <p class="mb-0 text-white-50 small mt-2">Setup First Administrator Account</p>
    </div>
    <div class="card-body p-4">
        
        <form method="POST" action="{{ route('admin.register.submit') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold small text-muted text-uppercase">Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus placeholder="John Doe">
                @error('name') <span class="text-danger small fw-bold mt-1 d-block">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-muted text-uppercase">Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" required placeholder="superadmin">
                @error('username') <span class="text-danger small fw-bold mt-1 d-block">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-muted text-uppercase">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="admin@farumining.com">
                @error('email') <span class="text-danger small fw-bold mt-1 d-block">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-muted text-uppercase">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Minimum 8 characters">
                @error('password') <span class="text-danger small fw-bold mt-1 d-block">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small text-muted text-uppercase">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required placeholder="Re-type password">
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Create Account</button>
            
            <div class="text-center mt-3">
                <a href="{{ route('admin.login') }}" class="text-decoration-none small text-secondary">Back to login</a>
            </div>
        </form>
    </div>
</div>
@endsection
