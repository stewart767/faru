@extends('admin.layout')
@section('header', 'Edit Slider')
@section('content')

<div class="row">
    <div class="col-lg-8">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h5 class="fw-bold mb-0"><i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Slider Banner</h5>
                <a href="{{ route('admin.sliders.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Back</a>
            </div>

            <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Current Image</label>
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $slider->image) }}" class="img-thumbnail rounded shadow-sm" style="max-height: 200px;" alt="Current Slider">
                    </div>
                    <label class="form-label fw-bold mt-2">Replace Hero Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <small class="text-muted d-block mt-1">Leave empty to keep current image. Recommended size: 1920x1080px.</small>
                    @error('image') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Main Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $slider->title) }}" required>
                    @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Subtitle / Description</label>
                    <textarea name="subtitle" class="form-control" rows="3">{{ old('subtitle', $slider->subtitle) }}</textarea>
                    @error('subtitle') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Button Text</label>
                        <input type="text" name="link_text" class="form-control" value="{{ old('link_text', $slider->link_text) }}">
                        @error('link_text') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Button Link</label>
                        <input type="url" name="link_url" class="form-control" value="{{ old('link_url', $slider->link_url) }}">
                        @error('link_url') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check form-switch fs-5">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" {{ $slider->is_active ? 'checked' : '' }}>
                        <label class="form-check-label fs-6 mt-1" for="isActive">Set as Active (Visible to public)</label>
                    </div>
                </div>

                <div class="text-end border-top pt-4">
                    <button type="submit" class="btn btn-primary fw-bold px-5 py-2"><i class="fa-solid fa-save me-2"></i> Update Slider</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
