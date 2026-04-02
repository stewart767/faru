@extends('admin.auth.layout')
@section('title', 'Login')

@section('content')
<div class="auth-card card">
    <div class="auth-header">
        <h3 class="fw-bold mb-0 text-warning"><i class="fa-solid fa-helmet-safety me-2"></i>FARU ADMIN</h3>
        <p class="mb-0 text-white-50 small mt-2">Sign in to manage the system</p>
    </div>
    <div class="card-body p-4 p-md-5">
        
        @if(session('error'))
            <div class="alert alert-danger py-2 small fw-bold"><i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold small text-muted text-uppercase">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user text-secondary"></i></span>
                    <input type="text" name="username" class="form-control border-start-0 ps-0" value="{{ old('username') }}" required autofocus placeholder="admin">
                </div>
                @error('username') <span class="text-danger small fw-bold mt-1 d-block">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small text-muted text-uppercase">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-secondary"></i></span>
                    <input type="password" name="password" class="form-control border-start-0 ps-0" required placeholder="••••••••">
                </div>
                @error('password') <span class="text-danger small fw-bold mt-1 d-block">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label fw-semibold small" for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn btn-warning w-100 fw-bold py-2 mb-3 text-dark">Sign In</button>
            
            @if(\App\Models\User::count() === 0)
                <div class="text-center mt-3">
                    <a href="{{ route('admin.register') }}" class="text-decoration-none small fw-bold text-primary">No admin found? Setup First Account.</a>
                </div>
            @endif
        </form>
    </div>
</div>
@endsection
