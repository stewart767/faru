@extends('admin.layout')
@section('header', 'Edit Project')
@section('content')
<div class="card p-4" style="max-width: 800px;">
    <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Project Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $project->title) }}" required>
                @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Location</label>
                <input type="text" name="location" class="form-control" value="{{ old('location', $project->location) }}">
                @error('location') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
            <textarea name="description" class="form-control" rows="5" required>{{ old('description', $project->description) }}</textarea>
            @error('description') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Date Completed</label>
                <input type="date" name="date_completed" class="form-control" value="{{ old('date_completed', $project->date_completed ? \Carbon\Carbon::parse($project->date_completed)->format('Y-m-d') : '') }}">
                <small class="text-muted">Leave blank if ongoing</small>
                @error('date_completed') <span class="text-danger small d-block">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Cover Image</label>
                @if($project->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $project->image) }}" class="img-thumbnail" style="max-height: 120px;">
                    </div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Upload a new image to replace current</small>
                @error('image') <span class="text-danger small d-block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Project Licence</label>
                @if($project->licence)
                    <div class="mb-2">
                        <a href="{{ asset('storage/' . $project->licence) }}" target="_blank" class="btn btn-sm btn-outline-info">
                            <i class="fa-solid fa-file-pdf me-1"></i> View Current Licence
                        </a>
                    </div>
                @endif
                <input type="file" name="licence" class="form-control" accept=".pdf,.doc,.docx,.jpg,.png">
                <small class="text-muted">Upload a new licence to replace current</small>
                @error('licence') <span class="text-danger small d-block">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <hr>
        <button type="submit" class="btn btn-primary fw-bold px-4">Update Project</button>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary ms-2 fw-bold">Cancel</a>
    </form>
</div>
@endsection
