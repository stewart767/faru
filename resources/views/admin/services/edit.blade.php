@extends('admin.layout')
@section('header', 'Edit Service')
@section('content')
<div class="card p-4" style="max-width: 600px;">
    <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-bold">Service Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $service->title) }}" required>
            @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description', $service->description) }}</textarea>
            @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Icon (FontAwesome v6 HTML)</label>
                <input type="text" name="icon" class="form-control" value="{{ old('icon', $service->icon) }}">
                <small class="text-muted">Optional</small>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Cover Image</label>
                @if($service->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $service->image) }}" class="img-thumbnail" style="max-height: 100px;">
                    </div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Upload a new image to replace</small>
                @error('image') <span class="text-danger small d-block">{{ $message }}</span> @enderror
            </div>
        </div>
        <hr>
        <button type="submit" class="btn btn-primary fw-bold px-4">Update Service</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary ms-2 fw-bold">Cancel</a>
    </form>
</div>
@endsection

