@extends('admin.layout')
@section('header', 'Add New Service')
@section('content')
<div class="card p-4" style="max-width: 600px;">
    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-bold">Service Title</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Civil Construction" required>
            @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Description</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Describe the service..." required></textarea>
            @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Icon (FontAwesome v6 HTML)</label>
                <input type="text" name="icon" class="form-control" placeholder="<i class='fa-solid fa-truck'></i>">
                <small class="text-muted">Optional</small>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Cover Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Optional</small>
                @error('image') <span class="text-danger small d-block">{{ $message }}</span> @enderror
            </div>
        </div>
        <hr>
        <button type="submit" class="btn btn-primary fw-bold px-4">Save Service</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary ms-2 fw-bold">Cancel</a>
    </form>
</div>
@endsection

