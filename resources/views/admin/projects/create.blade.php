@extends('admin.layout')
@section('header', 'Add New Project')
@section('content')
<div class="card p-4" style="max-width: 800px;">
    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Project Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Location</label>
                <input type="text" name="location" class="form-control" value="{{ old('location') }}" placeholder="e.g. New York, NY">
                @error('location') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
            <textarea name="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
            @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Date Completed</label>
                <input type="date" name="date_completed" class="form-control" value="{{ old('date_completed') }}">
                <small class="text-muted">Leave blank if ongoing</small>
                @error('date_completed') <span class="text-danger small d-block">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Project Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                @error('image') <span class="text-danger small d-block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Project Licence</label>
                <input type="file" name="licence" class="form-control" accept=".pdf,.doc,.docx,.jpg,.png">
                <small class="text-muted">Optional upload (PDF, DOCX, Image)</small>
                @error('licence') <span class="text-danger small d-block">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <hr>
        <button type="submit" class="btn btn-primary fw-bold px-4">Save Project</button>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary ms-2 fw-bold">Cancel</a>
    </form>
</div>
@endsection
