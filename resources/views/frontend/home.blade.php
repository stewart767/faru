@extends('layouts.app')

@section('content')

<!-- Hero Section -->
@if(isset($sliders) && $sliders->count() > 0)
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            @foreach($sliders as $index => $slider)
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}" aria-current="{{ $index == 0 ? 'true' : 'false' }}" aria-label="Slide {{ $index + 1 }}"></button>
            @endforeach
        </div>
        <div class="carousel-inner">
            @foreach($sliders as $index => $slider)
                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                    <section class="hero-section" style="background-image: url(&quot;{{ e(\App\Support\Media::url($slider->image)) }}&quot;);">
                        <div class="hero-overlay"></div>
                        <div class="container hero-content">
                            <div class="row">
                                <div class="col-lg-8">
                                    <h1 class="hero-title text-white fw-bolder mb-3 display-3">{{ $slider->title }}</h1>
                                    @if($slider->subtitle)
                                        <p class="hero-subtitle text-light mb-5 fs-5 w-75">{{ $slider->subtitle }}</p>
                                    @endif
                                    @if($slider->link_text && $slider->link_url)
                                        <div class="hero-actions d-flex flex-wrap gap-3">
                                            <a href="{{ $slider->link_url }}" class="btn btn-warning btn-lg fw-bold px-4 py-3 shadow transition-all hover-lift text-dark">{{ $slider->link_text }}</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            @endforeach
        </div>
        @if($sliders->count() > 1)
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" style="width: 5%;">
                <span class="carousel-control-prev-icon" aria-hidden="true" style="width: 3rem; height: 3rem;"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" style="width: 5%;">
                <span class="carousel-control-next-icon" aria-hidden="true" style="width: 3rem; height: 3rem;"></span>
                <span class="visually-hidden">Next</span>
            </button>
        @endif
    </div>
@else
    <!-- Fallback Static Hero Section -->
    <section class="hero-section" style="background-image: url('https://images.unsplash.com/photo-1541888086425-d81bb19240f5?q=80&w=2070&auto=format&fit=crop');">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <div class="row">
                <div class="col-lg-8">
                    <span class="badge bg-warning text-dark px-3 py-2 fs-6 rounded-pill mb-4"><i class="fa-solid fa-award me-2"></i>ISO Certified Excellence</span>
                    <h1 class="hero-title text-white fw-bolder mb-3 display-3">Building the Future.<br><span class="text-warning">Mining Excellence.</span></h1>
                    <p class="hero-subtitle text-light mb-5 fs-5 w-75">Industry leaders delivering robust civil engineering, earthworks, and heavy mining operations globally tailored for long-term sustainability.</p>
                    <div class="hero-actions d-flex flex-wrap gap-3">
                        <a href="{{ route('services') }}" class="btn btn-warning btn-lg fw-bold px-4 py-3 shadow transition-all hover-lift text-dark">Explore Our Services</a>
                        <a href="{{ route('projects') }}" class="btn btn-outline-light btn-lg fw-bold px-4 py-3 transition-all hover-lift">View Past Projects</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

<!-- Features/Counter Strip -->
<div class="bg-primary text-white py-5 mt-n5 position-relative" style="z-index: 10; margin-top: -50px; background-color: var(--primary-color) !important;">
    <div class="container border-top border-warning border-4 pt-4">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-4 mb-md-0">
                <h2 class="display-5 fw-bold text-warning mb-0">25+</h2>
                <p class="text-uppercase small fw-bold tracking-wide">Years Experience</p>
            </div>
            <div class="col-md-3 col-6 mb-4 mb-md-0">
                <h2 class="display-5 fw-bold text-warning mb-0">150+</h2>
                <p class="text-uppercase small fw-bold tracking-wide">Projects Completed</p>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="display-5 fw-bold text-warning mb-0">500+</h2>
                <p class="text-uppercase small fw-bold tracking-wide">Machines Deployed</p>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="display-5 fw-bold text-warning mb-0">100%</h2>
                <p class="text-uppercase small fw-bold tracking-wide">Safety Record</p>
            </div>
        </div>
    </div>
</div>

<!-- About Introduction -->
<section class="py-5 my-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0 pe-lg-5">
                <h5 class="text-warning fw-bold text-uppercase mb-2">Who We Are</h5>
                <h2 class="section-title mb-4">{{ $about->company_overview_heading ?? '' }}</h2>
                <div class="text-secondary lh-lg mb-4">
                    {!! \Illuminate\Support\Str::words(strip_tags($about->legacy_content ?? ''), 40, '...') !!}
                </div>
                <a href="{{ route('about') }}" class="btn btn-outline-dark fw-bold px-4 py-2 hover-lift transition-all">Read More About Us</a>
            </div>
            <div class="col-lg-6 position-relative">
                <div class="img-zoom-wrapper rounded shadow-lg">
                    <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?q=80&w=2070&auto=format&fit=crop" class="img-fluid rounded w-100" alt="Construction Site" style="min-height: 400px; object-fit: cover;">
                </div>
                <div class="position-absolute bg-warning text-dark p-4 rounded shadow" style="bottom: -20px; left: -20px;">
                    <h3 class="fw-bolder mb-0">Top Tier</h3>
                    <p class="mb-0 fw-semibold text-uppercase">Contractor</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Preview -->
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h5 class="text-warning fw-bold text-uppercase mb-2">What We Do</h5>
            <h2 class="section-title d-inline-block">Our Core Services</h2>
        </div>
        
        <div class="row g-4">
            @if(isset($services) && count($services) > 0)
                @foreach($services as $service)
                    <div class="col-lg-4 col-md-6">
                        <div class="faru-card p-4 h-100 d-flex flex-column">
                            <div class="card-icon">{!! $service->icon ?? '<i class="fa-solid fa-gear"></i>' !!}</div>
                            <h4 class="fw-bold mb-3">{{ $service->title }}</h4>
                            <p class="text-secondary mb-4">{{ \Illuminate\Support\Str::limit($service->description, 100) }}</p>
                            <a href="{{ route('services') }}" class="text-primary text-decoration-none fw-bold hover-text-warning mt-auto">Read More <i class="fa-solid fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Fallback Static Services -->
                <div class="col-lg-4 col-md-6">
                    <div class="faru-card p-4">
                        <div class="card-icon"><i class="fa-solid fa-cubes"></i></div>
                        <h4 class="fw-bold mb-3">Mining Operations</h4>
                        <p class="text-secondary mb-4">Full-cycle mineral extraction, shaft sinking, and surface mining with high-efficiency equipment.</p>
                        <a href="{{ route('services') }}" class="text-primary text-decoration-none fw-bold hover-text-warning">Read More <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
                <!-- More hardcoded data would go here if needed... -->
            @endif
        </div>
        
        <div class="text-center mt-5">
            <a href="{{ route('services') }}" class="btn btn-outline-primary fw-bold px-5 py-3 shadow-sm hover-lift">View All Services</a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 text-white position-relative" style="background-color: var(--primary-color);">
    <div class="container py-5 text-center">
        <h2 class="display-5 fw-bold mb-4">Ready to Start Your Next Project?</h2>
        <p class="lead mb-5 opacity-75 mx-auto" style="max-width: 700px;">Contact our engineering team today to discuss your project requirements, get a detailed quote, and discover why we are the trusted partner.</p>
        <a href="{{ route('contact') }}" class="btn btn-warning btn-lg fw-bold px-5 py-3 shadow hover-lift text-dark">Request A Quote Now</a>
    </div>
</section>

@endsection
