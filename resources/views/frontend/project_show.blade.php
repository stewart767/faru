@extends('layouts.app')

@section('title', $project->title)

@section('content')

<section class="bg-dark text-white py-5 mt-5" style="background-image: linear-gradient(rgba(11,43,84,0.85), rgba(11,43,84,0.85)), url('{{ $project->image ? \App\Support\Media::url($project->image) : 'https://images.unsplash.com/photo-1541888086425-d81bb19240f5?q=80&w=2070&auto=format&fit=crop' }}'); background-size: cover; background-position: center;">
    <div class="container py-5 text-center">
        <h1 class="display-4 fw-bolder text-warning">{{ $project->title }}</h1>
        <p class="lead text-light mb-0"><i class="fa-solid fa-location-dot text-warning me-2"></i>{{ $project->location ?? 'Global' }}</p>
    </div>
</section>

<section class="py-5 my-5">
    <div class="container">
        <a href="{{ route('projects') }}" class="btn btn-outline-secondary mb-4"><i class="fa-solid fa-arrow-left me-2"></i>Back to Projects</a>
        
        <div class="row">
            <div class="col-lg-8 mb-5 mb-lg-0">
                <img src="{{ $project->image ? \App\Support\Media::url($project->image) : 'https://images.unsplash.com/photo-1541888086425-d81bb19240f5?w=1200' }}" alt="{{ $project->title }}" class="img-fluid rounded shadow-sm mb-4 w-100" style="object-fit: cover; max-height: 500px;">
                
                <h3 class="fw-bold mb-4">Project Overview</h3>
                <div class="text-secondary lh-lg fs-5">
                    {!! nl2br(e($project->description)) !!}
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card bg-light border-0 shadow-sm p-4 sticky-top" style="top: 100px;">
                    <h4 class="fw-bold border-bottom border-warning pb-3 mb-4">Project Details</h4>
                    
                    <div class="mb-3">
                        <h6 class="text-muted text-uppercase fw-bold mb-1">Status</h6>
                        <p class="fs-5 fw-semibold mb-0">
                            @if($project->date_completed)
                                <span class="badge bg-success">Completed</span>
                            @else
                                <span class="badge bg-warning text-dark">Ongoing</span>
                            @endif
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-muted text-uppercase fw-bold mb-1">Completion Date</h6>
                        <p class="fs-5 fw-semibold mb-0">{{ $project->date_completed ? \Carbon\Carbon::parse($project->date_completed)->format('F j, Y') : 'N/A' }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="text-muted text-uppercase fw-bold mb-1">Location</h6>
                        <p class="fs-5 fw-semibold mb-0">{{ $project->location ?? 'N/A' }}</p>
                    </div>

                    @if($project->licence)
                    <div class="mb-4">
                        <h6 class="text-muted text-uppercase fw-bold mb-1">Documents</h6>
                        <a href="{{ \App\Support\Media::url($project->licence) }}" target="_blank" class="btn btn-outline-info w-100"><i class="fa-solid fa-file-pdf me-2"></i>View / Download Licence</a>
                    </div>
                    @endif

                    <a href="{{ route('contact') }}" class="btn btn-warning w-100 fw-bold py-3 hover-lift shadow-sm text-dark mt-2">
                        Discuss Similar Project
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
