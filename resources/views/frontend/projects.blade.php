@extends('layouts.app')

@section('title', 'Completed Projects')

@section('content')

<!-- Page Header -->
<section class="bg-dark text-white py-5 mt-5" style="background-image: linear-gradient(rgba(11,43,84,0.85), rgba(11,43,84,0.85)), url('https://images.unsplash.com/photo-1541888086425-d81bb19240f5?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;">
    <div class="container py-5 text-center">
        <h1 class="display-4 fw-bolder text-warning">Project Portfolio</h1>
        <p class="lead text-light mb-0">Discover our legacy of engineered success.</p>
    </div>
</section>

<section class="py-5 my-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h5 class="text-warning fw-bold text-uppercase mb-2">Our Work</h5>
            <h2 class="section-title d-inline-block">Showcase of Excellence</h2>
        </div>
        
        <div class="row g-4 pt-3">
            @if(isset($projects) && count($projects) > 0)
                @foreach($projects as $project)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm rounded hover-lift transition-all overflow-hidden faru-card">
                            <div class="img-zoom-wrapper m-0">
                                <img src="{{ $project->image ? \App\Support\Media::url($project->image) : 'https://images.unsplash.com/photo-1581094288338-2314dddb7ece?w=800' }}" class="card-img-top rounded-0" alt="{{ $project->title }}" style="height: 250px; object-fit: cover;">
                            </div>
                            <div class="card-body p-4 bg-white position-relative">
                                <div class="position-absolute top-0 end-0 bg-warning text-dark px-3 py-1 fw-bold fs-6 shadow-sm" style="transform: translateY(-50%); margin-right: 20px;">
                                    {{ $project->date_completed ? \Carbon\Carbon::parse($project->date_completed)->format('Y') : 'Completed' }}
                                </div>
                                <h4 class="fw-bold mb-2">{{ $project->title }}</h4>
                                <p class="text-muted small fw-semibold"><i class="fa-solid fa-location-dot text-primary me-2"></i>{{ $project->location ?? 'Global' }}</p>
                                <hr class="border-secondary opacity-25">
                                <p class="text-secondary mb-3">{{ Str::limit($project->description, 120) }}</p>
                                <a href="{{ route('projects.show', $project) }}" class="btn btn-outline-primary btn-sm fw-bold w-100 mt-auto hover-lift">Read More <i class="fa-solid fa-arrow-right ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Fallback Static Data -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded hover-lift transition-all overflow-hidden faru-card">
                        <div class="img-zoom-wrapper m-0">
                            <img src="https://images.unsplash.com/photo-1508450859948-4e04fabaa4ea?q=80&w=2000&auto=format&fit=crop" class="card-img-top rounded-0" alt="Gold Mine Excavation" style="height: 250px; object-fit: cover;">
                        </div>
                        <div class="card-body p-4 bg-white position-relative">
                            <div class="position-absolute top-0 end-0 bg-warning text-dark px-3 py-1 fw-bold fs-6 shadow-sm" style="transform: translateY(-50%); margin-right: 20px;">
                                2024
                            </div>
                            <h4 class="fw-bold mb-2">Alpha Gold Mine Expansion</h4>
                            <p class="text-muted small fw-semibold"><i class="fa-solid fa-location-dot text-primary me-2"></i>Nevada, USA</p>
                            <p class="text-secondary mb-3">Massive operational expansion including deep shaft drilling, heavy machinery logistics, and structural reinforcement of the central processing facility.</p>
                            <a href="{{ route('projects') }}" class="btn btn-outline-primary btn-sm fw-bold w-100 mt-auto hover-lift">Read More <i class="fa-solid fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded hover-lift transition-all overflow-hidden faru-card">
                        <div class="img-zoom-wrapper m-0">
                            <img src="https://images.unsplash.com/photo-1590486803833-1c5dc8ddd4c8?q=80&w=2000&auto=format&fit=crop" class="card-img-top rounded-0" alt="Bridge Construction" style="height: 250px; object-fit: cover;">
                        </div>
                        <div class="card-body p-4 bg-white position-relative">
                            <div class="position-absolute top-0 end-0 bg-warning text-dark px-3 py-1 fw-bold fs-6 shadow-sm" style="transform: translateY(-50%); margin-right: 20px;">
                                2023
                            </div>
                            <h4 class="fw-bold mb-2">Nexus Highway Bridge</h4>
                            <p class="text-muted small fw-semibold"><i class="fa-solid fa-location-dot text-primary me-2"></i>Ontario, Canada</p>
                            <p class="text-secondary mb-3">Complete end-to-end design and civil engineering of a 2-mile suspension bridge designed to support 100-ton industrial transport vehicles effortlessly.</p>
                            <a href="{{ route('projects') }}" class="btn btn-outline-primary btn-sm fw-bold w-100 mt-auto hover-lift">Read More <i class="fa-solid fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded hover-lift transition-all overflow-hidden faru-card">
                        <div class="img-zoom-wrapper m-0">
                            <img src="https://images.unsplash.com/photo-1533422902776-5bc31215bb4b?q=80&w=2000&auto=format&fit=crop" class="card-img-top rounded-0" alt="Civil Site" style="height: 250px; object-fit: cover;">
                        </div>
                        <div class="card-body p-4 bg-white position-relative">
                            <div class="position-absolute top-0 end-0 bg-warning text-dark px-3 py-1 fw-bold fs-6 shadow-sm" style="transform: translateY(-50%); margin-right: 20px;">
                                2022
                            </div>
                            <h4 class="fw-bold mb-2">Central Ore Processing Plant</h4>
                            <p class="text-muted small fw-semibold"><i class="fa-solid fa-location-dot text-primary me-2"></i>Perth, Australia</p>
                            <p class="text-secondary mb-3">Earthworks, grading, and structural assembly of a state-of-the-art iron ore processing factory processing over 10,000 tons daily.</p>
                            <a href="{{ route('projects') }}" class="btn btn-outline-primary btn-sm fw-bold w-100 mt-auto hover-lift">Read More <i class="fa-solid fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

@endsection
