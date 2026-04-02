@extends('admin.layout')
@section('header', 'My Profile')
@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-4 border-bottom pb-3"><i class="fa-solid fa-user-gear text-primary me-2"></i> Edit Credentials</h5>
            
            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-user text-secondary"></i></span>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-at text-secondary"></i></span>
                        <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
                    </div>
                    @error('username') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-envelope text-secondary"></i></span>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                    @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <h6 class="fw-bold text-danger mb-3 mt-4 border-bottom pb-2">Change Password</h6>
                <p class="small text-muted mb-3">Leave password fields blank if you do not want to change your password.</p>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">New Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-secondary"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                    </div>
                    @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Confirm New Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-secondary"></i></span>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary fw-bold px-4"><i class="fa-solid fa-save me-2"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
