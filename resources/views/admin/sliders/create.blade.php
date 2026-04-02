@extends('admin.layout')
@section('header', 'Create Slider')
@section('content')

<div class="row">
    <div class="col-lg-8">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h5 class="fw-bold mb-0"><i class="fa-solid fa-image text-warning me-2"></i> New Slider Banner</h5>
                <a href="{{ route('admin.sliders.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Back to Sliders</a>
            </div>

            <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Hero Image <span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                    <small class="text-muted d-block mt-1">Recommended size: 1920x1080px (High Quality JPEG/PNG).</small>
                    @error('image') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Main Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Building the Future">
                    @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Subtitle / Description</label>
                    <textarea name="subtitle" class="form-control" rows="3" placeholder="Brief descriptive text for the banner">{{ old('subtitle') }}</textarea>
                    @error('subtitle') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Button Text</label>
                        <input type="text" name="link_text" class="form-control" value="{{ old('link_text') }}" placeholder="e.g. Explore Services">
                        @error('link_text') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Button Link</label>
                        <input type="url" name="link_url" class="form-control" value="{{ old('link_url') }}" placeholder="e.g. https://farumining.com/services">
                        @error('link_url') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check form-switch fs-5">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
                        <label class="form-check-label fs-6 mt-1" for="isActive">Set as Active (Visible to public)</label>
                    </div>
                </div>

                <div class="text-end border-top pt-4">
                    <button type="submit" class="btn btn-primary fw-bold px-5 py-2"><i class="fa-solid fa-save me-2"></i> Save Slider</button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card p-4 bg-light">
            <h6 class="fw-bold text-dark"><i class="fa-solid fa-lightbulb text-warning me-2"></i> Design Tips</h6>
            <hr>
            <ul class="small text-muted ps-3 mb-0">
                <li class="mb-2"><strong>Contrast is key:</strong> Your text will be white and yellow. Ensure your uploaded image is dark enough for the text to be legible.</li>
                <li class="mb-2"><strong>Image sizing:</strong> Upload landscape images (16:9 ratio). Portrait images will be cropped automatically to fit desktop screens.</li>
                <li><strong>Less is more:</strong> Keep the main title under 5 words for maximum impact.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
