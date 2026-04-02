@extends('layouts.app')

@section('title', 'Our Services')

@section('content')

<!-- Page Header -->
<section class="bg-dark text-white py-5 mt-5" style="background-image: linear-gradient(rgba(11,43,84,0.85), rgba(11,43,84,0.85)), url('https://images.unsplash.com/photo-1579728261899-232d3083bd68?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;">
    <div class="container py-5 text-center">
        <h1 class="display-4 fw-bolder text-warning">Our Services</h1>
        <p class="lead text-light mb-0">Comprehensive Heavy Industry Solutions</p>
    </div>
</section>

<section class="py-5 bg-light my-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h5 class="text-warning fw-bold text-uppercase mb-2">Capabilities</h5>
            <h2 class="section-title d-inline-block">What We Provide</h2>
        </div>
        
        <div class="row g-4">
            @if(isset($services) && count($services) > 0)
                @foreach($services as $service)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="faru-card p-4 border-bottom border-warning border-4">
                            <div class="card-icon">{!! $service->icon ?? '<i class="fa-solid fa-gear"></i>' !!}</div>
                            <h4 class="fw-bold mb-3 text-dark">{{ $service->title }}</h4>
                            <p class="text-secondary mb-4">{{ $service->description }}</p>
                            @if($service->image)
                                <img src="{{ asset($service->image) }}" class="img-fluid rounded mt-2" alt="{{ $service->title }}">
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Fallback Data Setup -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="faru-card p-4 border-bottom border-warning border-4">
                        <div class="card-icon"><i class="fa-solid fa-cubes"></i></div>
                        <h4 class="fw-bold mb-3 text-dark">Mining Operations</h4>
                        <p class="text-secondary mb-4">Full-cycle mineral extraction, shaft sinking, and surface mining utilizing high-efficiency equipment tailored for the world's most demanding terrains.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="faru-card p-4 border-bottom border-warning border-4">
                        <div class="card-icon"><i class="fa-solid fa-truck-monster"></i></div>
                        <h4 class="fw-bold mb-3 text-dark">Equipment Supply</h4>
                        <p class="text-secondary mb-4">Expert procurement and leasing of heavy yellow machinery, powerful bulldozers, industrial excavators, and comprehensive maintenance support fleets.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="faru-card p-4 border-bottom border-warning border-4">
                        <div class="card-icon"><i class="fa-solid fa-building"></i></div>
                        <h4 class="fw-bold mb-3 text-dark">Civil Construction</h4>
                        <p class="text-secondary mb-4">Mastering complex infrastructures: from deep foundations to commercial high-rises and reinforced industrial factories, we deliver structural excellence.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="faru-card p-4 border-bottom border-warning border-4">
                        <div class="card-icon"><i class="fa-solid fa-road"></i></div>
                        <h4 class="fw-bold mb-3 text-dark">Road Construction</h4>
                        <p class="text-secondary mb-4">Designing and constructing durable highway systems, expansive bridge networks, and heavy-duty industrial access roads built to withstand extreme loads.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="faru-card p-4 border-bottom border-warning border-4">
                        <div class="card-icon"><i class="fa-solid fa-mountain-city"></i></div>
                        <h4 class="fw-bold mb-3 text-dark">Earthworks & Excavation</h4>
                        <p class="text-secondary mb-4">Precision grading, massive trenching operations, leveling, and reliable site preparation utilizing advanced topographic technologies.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="faru-card p-4 border-bottom border-warning border-4">
                        <div class="card-icon"><i class="fa-solid fa-truck-fast"></i></div>
                        <h4 class="fw-bold mb-3 text-dark">Logistics & Transport</h4>
                        <p class="text-secondary mb-4">Seamless, secure, and rapid deployment of heavy mining materials, raw resources, and massive construction apparatus across challenging landscapes.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 mt-5 bg-warning text-dark text-center">
    <div class="container py-4">
        <h3 class="fw-bolder mb-3 display-6">Need a custom engineering solution?</h3>
        <p class="lead mb-4 fw-semibold text-dark opacity-75">Connect with our dedicated project managers for a personalized consultation.</p>
        <a href="{{ route('contact') }}" class="btn btn-dark btn-lg shadow hover-lift px-5 py-3 fw-bold border-0">Contact Our Team</a>
    </div>
</section>

@endsection
