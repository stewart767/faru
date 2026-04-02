@extends('admin.layout')
@section('header', 'Create Page')
@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between mb-4">
        <h5 class="fw-bold text-dark">New Page</h5>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary fw-bold"><i class="fa-solid fa-arrow-left me-2"></i>Back to Pages</a>
    </div>

    <form action="{{ route('admin.pages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">Page Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                    @error('title')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Slug (Optional)</label>
                    <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug') }}" placeholder="Auto-generated if left blank">
                    <small class="text-muted">Will be used in the URL. Leave blank to generate automatically from title.</small>
                    @error('slug')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Content</label>
                    <textarea name="content" class="form-control" rows="15">{{ old('content') }}</textarea>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card p-3 mb-3 bg-light">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Banner Image (Optional)</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                    <div class="mb-3 form-check form-switch mt-3">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
                        <label class="form-check-label fw-bold" for="isActive">Publish Page</label>
                    </div>
                </div>

                <div class="card p-3 bg-light">
                    <h6 class="fw-bold mb-3">SEO Details</h6>
                    <div class="mb-3">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="3">{{ old('meta_description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Keywords</label>
                        <textarea name="meta_keywords" class="form-control" rows="2">{{ old('meta_keywords') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <hr>
        <button type="submit" class="btn btn-primary fw-bold px-4">Create Page</button>
    </form>
</div>
@endsection
