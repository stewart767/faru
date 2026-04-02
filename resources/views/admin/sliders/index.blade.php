@extends('admin.layout')
@section('header', 'Manage Sliders')
@section('content')

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0"><i class="fa-solid fa-images text-warning me-2"></i> Homepage Sliders</h5>
        <a href="{{ route('admin.sliders.create') }}" class="btn btn-warning fw-bold text-dark"><i class="fa-solid fa-plus me-1"></i> Add New Slider</a>
    </div>

    @if($sliders->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 150px;">Image</th>
                        <th>Title & Subtitle</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sliders as $slider)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $slider->image) }}" class="img-thumbnail" style="max-height: 80px; width: auto;" alt="Slider image">
                            </td>
                            <td>
                                <h6 class="fw-bold mb-1">{{ $slider->title }}</h6>
                                <p class="small text-muted mb-0 text-truncate" style="max-width: 300px;">{{ $slider->subtitle }}</p>
                                @if($slider->link_text)
                                    <span class="badge bg-secondary mt-1"><i class="fa-solid fa-link me-1"></i>{{ $slider->link_text }}</span>
                                @endif
                            </td>
                            <td>
                                @if($slider->is_active)
                                    <span class="badge bg-success rounded-pill px-3">Active</span>
                                @else
                                    <span class="badge bg-danger rounded-pill px-3">Hidden</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-edit"></i> Edit</a>
                                <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this slider? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-5 bg-light rounded shadow-sm">
            <i class="fa-regular fa-images fs-1 text-muted mb-3"></i>
            <h5 class="fw-bold text-secondary">No sliders found</h5>
            <p class="text-muted">The homepage will display the static default banner until a slider is created.</p>
            <a href="{{ route('admin.sliders.create') }}" class="btn btn-warning fw-bold text-dark mt-2">Create First Slider</a>
        </div>
    @endif
</div>
@endsection
